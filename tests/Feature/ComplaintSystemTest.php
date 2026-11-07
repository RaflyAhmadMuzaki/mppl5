<?php

namespace Tests\Feature;

use App\Mail\StatusUpdateMail;
use App\Models\OtpCode;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ComplaintSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_sanctum_token(): void
    {
        $user = User::factory()->create([
            'email' => 'warga@example.com',
            'password' => bcrypt('password123'),
            'role' => 'masyarakat',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'warga@example.com',
            'password' => 'password123',
            'role' => 'masyarakat',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'token',
                'token_type',
                'user' => ['id', 'nama', 'email', 'role'],
            ])
            ->assertJson([
                'success' => true,
                'user' => [
                    'email' => 'warga@example.com',
                    'role' => 'masyarakat',
                ],
            ]);
    }

    public function test_login_rejects_mismatched_role(): void
    {
        User::factory()->create([
            'email' => 'warga@example.com',
            'password' => bcrypt('password123'),
            'role' => 'masyarakat',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'warga@example.com',
            'password' => 'password123',
            'role' => 'admin', // Mismatched role
        ]);

        $response->assertStatus(403);
    }

    public function test_masyarakat_only_sees_their_own_complaints(): void
    {
        $user1 = User::factory()->create(['role' => 'masyarakat']);
        $user2 = User::factory()->create(['role' => 'masyarakat']);

        Report::create([
            'ticket_id' => 'LAP-2026-0001',
            'type' => 'PENGADUAN',
            'title' => 'Sampah Menumpuk di RT 01',
            'description' => 'Deskripsi laporan warga 1',
            'incident_date' => '2026-10-10',
            'category' => 'Sampah',
            'district' => 'Sukajadi',
            'agency' => 'DLH',
            'address' => 'Jl. Merdeka 10',
            'user_id' => $user1->id,
            'status' => 'pending',
        ]);

        Report::create([
            'ticket_id' => 'LAP-2026-0002',
            'type' => 'PENGADUAN',
            'title' => 'Lampu Jalan Padam',
            'description' => 'Deskripsi laporan warga 2',
            'incident_date' => '2026-10-10',
            'category' => 'Infrastruktur',
            'district' => 'Cicendo',
            'agency' => 'Dishub',
            'address' => 'Jl. Pajajaran 12',
            'user_id' => $user2->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user1, 'sanctum')->getJson('/api/reports?my_only=1');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', 'LAP-2026-0001');
    }

    public function test_public_visitor_can_see_all_public_complaints(): void
    {
        Report::create([
            'ticket_id' => 'LAP-2026-PUB1',
            'type' => 'PENGADUAN',
            'title' => 'Pohon Tumbang',
            'description' => 'Pohon tumbang menghalangi jalan',
            'incident_date' => '2026-10-10',
            'category' => 'Ruang Terbuka',
            'district' => 'Sukajadi',
            'agency' => 'DLH',
            'address' => 'Jl. Riau No. 12',
            'is_secret' => false,
            'status' => 'pending',
        ]);

        $response = $this->getJson('/api/reports');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.id', 'LAP-2026-PUB1');
    }

    public function test_guest_cannot_submit_report_without_authentication(): void
    {
        $response = $this->postJson('/api/reports', [
            'type' => 'PENGADUAN',
            'title' => 'Laporan Tanpa Login',
            'description' => 'Uji coba lapor tanpa login',
            'incident_date' => '2026-10-28',
            'category' => 'Sampah',
            'district' => 'Bandung',
            'agency' => 'DLH',
            'address' => 'Jl. Merdeka',
        ]);

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_admin_sees_all_complaints_with_user_relation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'masyarakat', 'nama' => 'Budi Warga']);

        Report::create([
            'ticket_id' => 'LAP-2026-0001',
            'type' => 'PENGADUAN',
            'title' => 'Sampah Menumpuk di RT 01',
            'description' => 'Deskripsi laporan warga',
            'incident_date' => '2026-10-10',
            'category' => 'Sampah',
            'district' => 'Sukajadi',
            'agency' => 'DLH',
            'address' => 'Jl. Merdeka 10',
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/reports');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.user.nama', 'Budi Warga');
    }

    public function test_complaint_status_updates_to_selesai_without_deleting(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $report = Report::create([
            'ticket_id' => 'LAP-2026-9999',
            'type' => 'PENGADUAN',
            'title' => 'Saluran Air Mampet',
            'description' => 'Deskripsi aduan',
            'incident_date' => '2026-10-10',
            'category' => 'Drainase',
            'district' => 'Coblong',
            'agency' => 'Dinas PUPR',
            'address' => 'Jl. Dago 50',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/reports/{$report->ticket_id}/status", [
            'status' => 'selesai',
            'officer_note' => 'Pembersihan saluran telah rampung.',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('report.status', 'selesai');

        // Pastikan data TETAP ADA di database dan memiliki timestamp completed_at
        $this->assertDatabaseHas('reports', [
            'ticket_id' => 'LAP-2026-9999',
            'status' => 'selesai',
        ]);

        $updated = Report::where('ticket_id', 'LAP-2026-9999')->first();
        $this->assertNotNull($updated);
        $this->assertNotNull($updated->completed_at);
    }

    public function test_non_admin_cannot_update_complaint_status(): void
    {
        $warga = User::factory()->create(['role' => 'masyarakat']);

        $report = Report::create([
            'ticket_id' => 'LAP-2026-8888',
            'type' => 'PENGADUAN',
            'title' => 'Laporan Uji Non Admin',
            'description' => 'Deskripsi',
            'incident_date' => '2026-10-10',
            'category' => 'Sampah',
            'district' => 'Coblong',
            'agency' => 'DLH',
            'address' => 'Jl. Dago',
            'status' => 'pending',
        ]);

        // Unauthenticated request -> 401
        $this->putJson("/api/reports/{$report->ticket_id}/status", [
            'status' => 'selesai',
        ])->assertStatus(401);

        // Authenticated as citizen -> 403
        $this->actingAs($warga, 'sanctum')->putJson("/api/reports/{$report->ticket_id}/status", [
            'status' => 'selesai',
        ])->assertStatus(403);
    }

    public function test_report_strictly_uses_authenticated_user_id_ignoring_payload(): void
    {
        $legitUser = User::factory()->create(['role' => 'masyarakat']);
        $victimUser = User::factory()->create(['role' => 'masyarakat']);

        $response = $this->actingAs($legitUser, 'sanctum')->postJson('/api/reports', [
            'type' => 'PENGADUAN',
            'title' => 'Uji Coba Anti Impersonasi',
            'description' => 'Deskripsi pengujian keamanan user_id',
            'incident_date' => '2026-10-28',
            'category' => 'Sampah',
            'district' => 'Bandung',
            'agency' => 'DLH',
            'address' => 'Jl. Riau 1',
            'user_id' => $victimUser->id, // Mencoba impersonasi ke victimUser
        ]);

        $response->assertStatus(201);

        $savedReport = Report::where('title', 'Uji Coba Anti Impersonasi')->first();
        $this->assertNotNull($savedReport);
        // Pastikan user_id milik legitUser, bukan victimUser
        $this->assertEquals($legitUser->id, $savedReport->user_id);
    }

    public function test_upvote_increments_count_and_prevents_duplicate(): void
    {
        $report = Report::create([
            'ticket_id' => 'LAP-UPVOTE-01',
            'type' => 'PENGADUAN',
            'title' => 'Laporan Menumpuk',
            'description' => 'Deskripsi untuk upvote',
            'incident_date' => '2026-10-10',
            'category' => 'Sampah',
            'district' => 'Coblong',
            'agency' => 'DLH',
            'address' => 'Jl. Dago',
            'status' => 'pending',
            'upvote_count' => 0,
        ]);

        // First upvote -> 200 OK
        $response1 = $this->postJson("/api/reports/{$report->ticket_id}/upvote");
        $response1->assertStatus(200)
            ->assertJson([
                'success' => true,
                'upvote_count' => 1,
            ]);

        $this->assertEquals(1, $report->fresh()->upvote_count);

        // Second upvote from same client IP -> 422 Prevent duplicate
        $response2 = $this->postJson("/api/reports/{$report->ticket_id}/upvote");
        $response2->assertStatus(422)
            ->assertJson([
                'success' => false,
                'upvote_count' => 1,
            ]);

        $this->assertEquals(1, $report->fresh()->upvote_count);
    }

    public function test_urgency_score_is_calculated_and_included_in_response(): void
    {
        $report = Report::create([
            'ticket_id' => 'LAP-URGENT-01',
            'type' => 'PENGADUAN',
            'title' => 'Pencemaran Limbah B3 Beracun di Sungai',
            'description' => 'Terjadi darurat tumpahan cairan berbahaya yang mengancam nyawa warga',
            'incident_date' => '2026-10-10',
            'category' => 'Limbah Berbahaya',
            'district' => 'Coblong',
            'agency' => 'DLH',
            'address' => 'Jl. Industri',
            'status' => 'pending',
        ]);

        $response = $this->getJson("/api/reports/{$report->ticket_id}");
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'report' => [
                    'id',
                    'urgency' => ['score', 'level', 'label', 'color', 'bg'],
                    'upvote_count',
                ],
            ]);

        $urgency = $response->json('report.urgency');
        $this->assertGreaterThanOrEqual(8, $urgency['score']);
        $this->assertEquals('DARURAT', $urgency['label']);
    }

    public function test_status_update_sends_email_notification_to_reporter(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $reporter = User::factory()->create([
            'email' => 'pelapor@example.com',
            'role' => 'masyarakat',
        ]);

        $report = Report::create([
            'ticket_id' => 'LAP-STATUS-01',
            'type' => 'PENGADUAN',
            'title' => 'Saluran Air Mampet',
            'description' => 'Air meluap',
            'incident_date' => '2026-10-10',
            'category' => 'Drainase',
            'district' => 'Coblong',
            'agency' => 'PUPR',
            'address' => 'Jl. Dipatiukur',
            'status' => 'pending',
            'user_id' => $reporter->id,
        ]);

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/reports/{$report->ticket_id}/status", [
            'status' => 'Diproses',
            'officer_note' => 'Petugas telah dikerahkan ke lokasi untuk pembersihan saluran.',
        ]);

        $response->assertStatus(200);

        Mail::assertSent(StatusUpdateMail::class, function ($mail) {
            return $mail->hasTo('pelapor@example.com') && $mail->newStatus === 'proses';
        });
    }

    public function test_unregistered_email_is_auto_registered_on_otp_verification(): void
    {
        $email = 'wargabaru@example.com';
        $otpCode = '123456';

        OtpCode::create([
            'email' => $email,
            'otp_code' => $otpCode,
            'expires_at' => now()->addMinutes(5),
            'is_used' => false,
        ]);

        $this->assertDatabaseMissing('users', ['email' => $email]);

        $response = $this->postJson('/api/verify-otp', [
            'email' => $email,
            'otp_code' => $otpCode,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'token',
                'token_type',
                'user' => ['id', 'name', 'email', 'role'],
            ])
            ->assertJson([
                'success' => true,
                'user' => [
                    'email' => $email,
                    'role' => 'masyarakat',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'masyarakat',
        ]);

        // Verifikasi OTP sudah ditandai used
        $this->assertTrue(OtpCode::where('email', $email)->first()->is_used);
    }

    public function test_existing_user_logs_in_normally_on_otp_verification(): void
    {
        $existing = User::factory()->create([
            'email' => 'warga.lama@example.com',
            'role' => 'masyarakat',
        ]);

        $otpCode = '654321';
        OtpCode::create([
            'email' => $existing->email,
            'otp_code' => $otpCode,
            'expires_at' => now()->addMinutes(5),
            'is_used' => false,
        ]);

        $response = $this->postJson('/api/verify-otp', [
            'email' => $existing->email,
            'otp_code' => $otpCode,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'user' => [
                    'id' => $existing->id,
                    'email' => $existing->email,
                ],
            ]);

        $this->assertEquals(1, User::where('email', $existing->email)->count());
    }
}
