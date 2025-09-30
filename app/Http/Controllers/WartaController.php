<?php

// app/Http/Controllers/WartaController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WartaController extends Controller
{
    public function index(Request $request)
    {
        // Informasi Terbaru
        $informasiTerbaru = [
            [
                'id' => 1,
                'title' => 'informasi 1',
                'tanggal' => 'Minggu, 17 september 2025',
                'isi' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum,
                          arcu sed malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
                          Integer non mi in leo tincidunt luctus. Suspendisse potenti. Sed interdum dui et risus
                          tincidunt, at vulputate ligula feugiat.",
            ],
            [
                'id' => 2,
                'title' => 'informasi 2',
                'tanggal' => 'Minggu, 24 september 2025',
                'isi' => "Nulla tincidunt luctus mauris, nec vestibulum nisi. Cras et efficitur sem.
                          Donec viverra, lacus ut varius aliquet, est ex bibendum odio, eu dictum magna lorem ut sapien.",
            ],
            [
                'id' => 3,
                'title' => 'informasi 3',
                'tanggal' => 'Minggu, 1 oktober 2025',
                'isi' => "Etiam at eros in lectus gravida ultrices vitae id ligula. Morbi euismod turpis
                          vel mauris dictum vulputate. Donec facilisis euismod felis.",
            ],
        ];

        // Warta Jemaat Sebelumnya (PAKAI STRUKTUR SAMA)
        // Tips: buat id berbeda agar tidak tabrakan (mis. 101–103)
        $wartaSblm = [
            [
                'id' => 101,
                'title' => 'Warta Jemaat 1',
                'tanggal' => 'Minggu, 10 september 2025',
                'isi' => "Contoh isi Warta Jemaat 1. Pellentesque habitant morbi tristique senectus
                          et netus et malesuada fames ac turpis egestas.",
            ],
            [
                'id' => 102,
                'title' => 'Warta Jemaat 2',
                'tanggal' => 'Minggu, 3 september 2025',
                'isi' => "Contoh isi Warta Jemaat 2. Integer varius nisl id libero facilisis,
                          sed dictum ligula tincidunt.",
            ],
            [
                'id' => 103,
                'title' => 'Warta Jemaat 3',
                'tanggal' => 'Minggu, 27 agustus 2025',
                'isi' => "Contoh isi Warta Jemaat 3. Donec facilisis euismod felis, nec facilisis
                          lorem aliquam eget.",
            ],
        ];

        // Gabungkan semua item supaya pemilihan cukup dengan satu parameter ?item=
        $allItems = array_merge($informasiTerbaru, $wartaSblm);

        // Ambil pilihan user (?item=...), default ke item pertama dari Informasi Terbaru
        $selectedId = (int) ($request->query('item') ?? $informasiTerbaru[0]['id']);

        // Cari item terpilih di gabungan data
        $selected = collect($allItems)->firstWhere('id', $selectedId) ?? $informasiTerbaru[0];

        return view('TampilanUtama.wartajemaat', [
            'informasiTerbaru' => $informasiTerbaru,
            'wartaSblm'        => $wartaSblm,
            'selected'         => $selected,
        ]);
    }
}

