<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;

class EmergencyController extends Controller
{
    public function index()
    {
        $contacts = EmergencyContact::orderBy('sort_order')->get();

        $firstAidGuides = [
            [
                'id' => 'luka-bakar',
                'title' => 'Luka Bakar Ringan',
                'icon' => 'flame',
                'color' => '#EF4444',
                'summary' => 'Dinginkan segera dengan air mengalir, jangan olesi bahan dapur.',
                'steps' => [
                    'Aliri area luka dengan air dingin mengalir selama 10–20 menit.',
                    'Lepaskan cincin, jam tangan, atau kain yang tidak menempel pada luka.',
                    'Tutup longgar dengan kasa steril tanpa memecahkan lepuhan kulit.',
                    'Segera ke IGD jika luka melepuh luas atau mengenai wajah/sendi.',
                ],
            ],
            [
                'id' => 'tersedak',
                'title' => 'Tersedak (Heimlich Maneuver)',
                'icon' => 'wind',
                'color' => '#F59E0B',
                'summary' => 'Bantu dorong sumbatan jalan napas dengan tekanan perut ke atas.',
                'steps' => [
                    'Berdiri di belakang korban, lingkarkan kedua lengan di pinggangnya.',
                    'Kepalkan satu tangan dan letakkan tepat di atas pusar korban.',
                    'Genggam kepalan dengan tangan lain, lalu hentakkan ke dalam dan ke atas.',
                    'Ulangi hingga benda keluar atau segera hubungi 119 jika korban pingsan.',
                ],
            ],
            [
                'id' => 'pingsan',
                'title' => 'Penanganan Orang Pingsan',
                'icon' => 'heart-pulse',
                'color' => '#10B981',
                'summary' => 'Baringkan di tempat teduh dan tinggikan kaki untuk aliran darah ke otak.',
                'steps' => [
                    'Baringkan korban telentang di area aman dan berventilasi baik.',
                    'Angkat kedua kaki sekitar 30 cm lebih tinggi dari posisi jantung.',
                    'Longgarkan pakaian ketat di sekitar leher, dada, atau pinggang.',
                    'Jika tidak sadar dalam 1–2 menit atau napas terhenti, segera hubungi 112/119.',
                ],
            ],
            [
                'id' => 'mimisan',
                'title' => 'Pertolongan Pertama Mimisan',
                'icon' => 'droplet',
                'color' => '#EC4899',
                'summary' => 'Condongkan badan ke depan dan pencet cuping hidung, jangan mendongak.',
                'steps' => [
                    'Duduk tegak dan condongkan tubuh sedikit ke depan agar darah tidak tertelan.',
                    'Pencet lembut bagian lunak hidung (cuping) selama 10–15 menit.',
                    'Bernapaslah melalui mulut dan tempelkan kompres dingin di pangkal hidung.',
                    'Cari pertolongan medis jika perdarahan tidak berhenti setelah 20 menit.',
                ],
            ],
        ];

        return view('emergency.index', compact('contacts', 'firstAidGuides'));
    }
}
