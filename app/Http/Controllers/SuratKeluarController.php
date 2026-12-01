<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    private function dataSurat(): array
    {
        return [
            [
                'id' => 1,
                'nomor_surat' => '001/UN/X/2026',
                'tanggal' => '2026-10-05',
                'tujuan' => 'Dinas Pendidikan',
                'perihal' => 'Permohonan Kerja Sama',
                'keterangan' => 'Permohonan kerja sama kegiatan pendidikan.',
            ],
            [
                'id' => 2,
                'nomor_surat' => '002/UN/X/2026',
                'tanggal' => '2026-10-06',
                'tujuan' => 'Fakultas Teknik',
                'perihal' => 'Surat Tugas',
                'keterangan' => 'Penugasan kegiatan akademik.',
            ],
            [
                'id' => 3,
                'nomor_surat' => '003/UN/X/2026',
                'tanggal' => '2026-10-07',
                'tujuan' => 'LPPM',
                'perihal' => 'Pemberitahuan Penelitian',
                'keterangan' => 'Pemberitahuan pelaksanaan kegiatan penelitian.',
            ],
        ];
    }

    public function index()
    {
        $suratKeluar = $this->dataSurat();

        return view('surat-keluar.index', compact('suratKeluar'));
    }

    public function show($id)
    {
        $surat = collect($this->dataSurat())
            ->firstWhere('id', $id);

        return view('surat-keluar.show', compact('surat'));
    }
}
