<?php

namespace App\Services;

use App\Models\Report;

class UrgencyCalculator
{
    /**
     * Hitung skor urgensi (1-10) dan kembalikan struktur klasifikasi urgensi laporan.
     *
     * @return array{score: int, level: string, label: string, color: string, bg: string, border: string}
     */
    public static function calculate(Report|array $report): array
    {
        $category = is_array($report) ? ($report['category'] ?? '') : ($report->category ?? '');
        $title = is_array($report) ? ($report['title'] ?? '') : ($report->title ?? '');
        $description = is_array($report) ? ($report['description'] ?? '') : ($report->description ?? '');
        $upvotes = is_array($report) ? ($report['upvote_count'] ?? 0) : ($report->upvote_count ?? 0);

        // 1. Bobot Kategori Dasar (Skala 1 - 6)
        $normalizedCat = strtolower(trim((string) $category));
        $categoryScore = match (true) {
            str_contains($normalizedCat, 'b3') || str_contains($normalizedCat, 'berbahaya') || str_contains($normalizedCat, 'bencana') => 6,
            str_contains($normalizedCat, 'udara') => 5,
            str_contains($normalizedCat, 'air') => 5,
            str_contains($normalizedCat, 'drainase') || str_contains($normalizedCat, 'sungai') => 4,
            str_contains($normalizedCat, 'sampah') => 3,
            default => 2,
        };

        // 2. Analisis Kata Kunci (Keywords) pada Judul dan Deskripsi
        $text = strtolower("{$title} {$description}");
        $keywordScore = 0;

        $criticalKeywords = [
            'darurat', 'korban', 'kebakaran', 'meledak', 'racun', 'beracun',
            'limbah b3', 'longsor', 'banjir bandang', 'runtuh', 'nyawa',
        ];
        foreach ($criticalKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $keywordScore += 3;
                break; // Maksimal 1 trigger krisis
            }
        }

        $highKeywords = [
            'banjir', 'bau busuk', 'sesak napas', 'tersumbat total', 'pencemaran',
            'asap pekat', 'tumpukan liar', 'bangkai', 'infeksi', 'penyakit', 'kritis',
        ];
        foreach ($highKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $keywordScore += 2;
                break;
            }
        }

        $moderateKeywords = ['bau', 'asap', 'mampet', 'becek', 'rusak', 'kotor', 'tumpah', 'meluap'];
        foreach ($moderateKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $keywordScore += 1;
                break;
            }
        }

        // Batasi bonus kata kunci maksimal 4 poin
        $keywordScore = min($keywordScore, 4);

        // 3. Pengaruh Dukungan Publik (Upvote Influence)
        // Setiap 5 dukungan menambah 1 poin urgensi (maksimal +2)
        $upvoteScore = min((int) floor(((int) $upvotes) / 5), 2);

        // 4. Hitung Total Skor (Dijepit antara 1 sampai 10)
        $totalScore = max(1, min(10, $categoryScore + $keywordScore + $upvoteScore));

        // 5. Klasifikasi Urgensi
        if ($totalScore >= 8) {
            return [
                'score' => $totalScore,
                'level' => 'critical',
                'label' => 'DARURAT',
                'color' => '#991b1b',
                'bg' => '#fee2e2',
                'border' => '#fca5a5',
            ];
        }

        if ($totalScore >= 6) {
            return [
                'score' => $totalScore,
                'level' => 'high',
                'label' => 'TINGGI',
                'color' => '#c2410c',
                'bg' => '#ffedd5',
                'border' => '#fdba74',
            ];
        }

        if ($totalScore >= 4) {
            return [
                'score' => $totalScore,
                'level' => 'medium',
                'label' => 'SEDANG',
                'color' => '#b45309',
                'bg' => '#fef3c7',
                'border' => '#fde68a',
            ];
        }

        return [
            'score' => $totalScore,
            'level' => 'low',
            'label' => 'RENDAH',
            'color' => '#15803d',
            'bg' => '#dcfce7',
            'border' => '#86efac',
        ];
    }
}
