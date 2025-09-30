<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RenunganController extends Controller
{
    public function index(Request $request)
    {
        // Daftar Informasi Terbaru (contoh data)
        $informasiTerbaru = [
            [
                'id'      => 1,
                'title'   => 'informasi 1',
                'tanggal' => 'Minggu, 17 september 2025',
                'isi'     => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum,
                              arcu sed malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
                              Integer non mi in leo tincidunt luctus. Suspendisse potenti. Sed interdum dui et risus
                              tincidunt, at vulputate ligula feugiat.",
            ],
            [
                'id'      => 2,
                'title'   => 'informasi 2',
                'tanggal' => 'Minggu, 24 september 2025',
                'isi'     => "Nulla tincidunt luctus mauris, nec vestibulum nisi. Cras et efficitur sem.
                              Donec viverra, lacus ut varius aliquet, est ex bibendum odio, eu dictum magna lorem ut sapien.",
            ],
            [
                'id'      => 3,
                'title'   => 'informasi 3',
                'tanggal' => 'Minggu, 1 oktober 2025',
                'isi'     => "Etiam at eros in lectus gravida ultrices vitae id ligula. Morbi euismod turpis
                              vel mauris dictum vulputate. Donec facilisis euismod felis.",
            ],
        ];

        // Renungan Sebelumnya (struktur sama supaya bisa dipilih juga)
        $renunganSblm = [
            [
                'id'      => 101,
                'title'   => 'Renungan 1',
                'tanggal' => 'Minggu, 10 september 2025',
                'isi'     => "Contoh isi renungan 1. Pellentesque habitant morbi tristique senectus
                              et netus et malesuada fames ac turpis egestas.",
            ],
            [
                'id'      => 102,
                'title'   => 'Renungan 2',
                'tanggal' => 'Minggu, 3 september 2025',
                'isi'     => "Contoh isi renungan 2. Integer varius nisl id libero facilisis,
                              sed dictum ligula tincidunt.",
            ],
            [
                'id'      => 103,
                'title'   => 'Renungan 3',
                'tanggal' => 'Minggu, 27 agustus 2025',
                'isi'     => "Contoh isi renungan 3. Donec facilisis euismod felis, nec facilisis
                              lorem aliquam eget.",
            ],
        ];

        // Gabungkan semua supaya pemilihan cukup 1 parameter (?item=)
        $all = array_merge($informasiTerbaru, $renunganSblm);

        // Item terpilih (default = item pertama Informasi Terbaru)
        $selectedId = (int) ($request->query('item') ?? $informasiTerbaru[0]['id']);
        $selected   = collect($all)->firstWhere('id', $selectedId) ?? $informasiTerbaru[0];

        return view('TampilanUtama.renungan', [
            'informasiTerbaru' => $informasiTerbaru,
            'renunganSblm'     => $renunganSblm,
            'selected'         => $selected,
        ]);
    }
}
