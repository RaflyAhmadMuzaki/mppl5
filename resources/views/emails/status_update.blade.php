<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembaruan Status Laporan SIMPEL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            padding: 24px;
        }
        .wrapper {
            max-width: 580px;
            margin: 0 auto;
        }
        .card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #7f1d1d 0%, #c1121f 100%);
            padding: 32px 36px;
            text-align: center;
        }
        .header-logo {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 6px 16px;
            margin-bottom: 12px;
        }
        .header-logo span {
            font-size: 18px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 2px;
        }
        .header h1 {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
        }
        .header p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 4px;
        }
        .body {
            padding: 32px 36px;
        }
        .greeting {
            font-size: 15px;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .status-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        .badge-pending { background: #fef3c7; color: #b45309; }
        .badge-proses { background: #dbeafe; color: #1e40af; }
        .badge-selesai { background: #dcfce7; color: #15803d; }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #64748b;
            font-weight: 500;
        }
        .detail-value {
            color: #0f172a;
            font-weight: 600;
            text-align: right;
        }
        .note-box {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 0 8px 8px 0;
            padding: 16px;
            margin-bottom: 24px;
        }
        .note-title {
            font-size: 12px;
            font-weight: 700;
            color: #92400e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .note-text {
            font-size: 13px;
            color: #78350f;
            line-height: 1.6;
        }
        .footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px 36px;
            text-align: center;
        }
        .footer p {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.6;
        }
        .footer a {
            color: #c1121f;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <div class="header">
            <div class="header-logo">
                <span>SIMPEL</span>
            </div>
            <h1>Pembaruan Status Aduan</h1>
            <p>Sistem Informasi Pelaporan Lingkungan Kota</p>
        </div>

        <div class="body">
            <p class="greeting">
                Yth. Pelapor SIMPEL,<br>
                Laporan aduan lingkungan yang Anda kirimkan telah diperiksa dan diperbarui oleh petugas dinas berwenang:
            </p>

            <div class="status-box">
                @php
                    $normStatus = strtolower($status ?? $report->status);
                    $badgeClass = match($normStatus) {
                        'selesai', 'completed' => 'badge-selesai',
                        'proses', 'diproses' => 'badge-proses',
                        default => 'badge-pending'
                    };
                    $badgeText = match($normStatus) {
                        'selesai', 'completed' => 'Selesai Ditangani',
                        'proses', 'diproses' => 'Sedang Diproses Lapangan',
                        default => 'Menunggu Verifikasi'
                    };
                @endphp
                <span class="status-badge {{ $badgeClass }}">{{ $badgeText }}</span>

                <div class="detail-row">
                    <span class="detail-label">Nomor Tiket</span>
                    <span class="detail-value" style="font-family:monospace; color:#c1121f;">{{ $report->ticket_id }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Judul Aduan</span>
                    <span class="detail-value">{{ $report->title }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Kategori</span>
                    <span class="detail-value">{{ $report->category }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Wilayah Kejadian</span>
                    <span class="detail-value">{{ $report->district }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Instansi Tujuan</span>
                    <span class="detail-value">{{ $report->agency }}</span>
                </div>
            </div>

            @if(!empty($officerNote))
            <div class="note-box">
                <div class="note-title">Catatan Resmi Petugas Lapangan:</div>
                <p class="note-text">{{ $officerNote }}</p>
            </div>
            @endif

            <p class="greeting" style="font-size:13px; color:#64748b; margin-bottom:0;">
                Anda dapat memantau transparansi tindak lanjut aduan Anda secara langsung melalui portal resmi SIMPEL menggunakan Nomor Tiket di atas. Terima kasih atas kepedulian Anda terhadap kelestarian kota.
            </p>
        </div>

        <div class="footer">
            <p>
                Email notifikasi resmi ini dikirimkan secara otomatis oleh sistem <strong>SIMPEL</strong>.<br>
                Mohon tidak membalas email ini secara langsung.
            </p>
            <p style="margin-top: 6px;">
                &copy; {{ date('Y') }} SIMPEL - Dinas Lingkungan Hidup Kota.
            </p>
        </div>
    </div>
</div>
</body>
</html>

