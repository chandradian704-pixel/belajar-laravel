<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OutgoingLetterSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('outgoing_letters')->updateOrInsert(
            ['nomor_surat' => '001/DS/X/2026'],
            [
                'tanggal' => '2026-10-05',
                'tujuan' => 'Kecamatan Bondowoso',
                'perihal' => 'Laporan Kegiatan Desa',
                'keterangan' => 'Laporan kegiatan desa bulan Oktober',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('outgoing_letters')->updateOrInsert(
            ['nomor_surat' => '002/DS/X/2026'],
            [
                'tanggal' => '2026-10-10',
                'tujuan' => 'Dinas Sosial Kabupaten Bondowoso',
                'perihal' => 'Permohonan Bantuan Sosial',
                'keterangan' => 'Permohonan bantuan untuk warga',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('outgoing_letters')->updateOrInsert(
            ['nomor_surat' => '003/DS/X/2026'],
            [
                'tanggal' => '2026-10-15',
                'tujuan' => 'Bupati Bondowoso',
                'perihal' => 'Undangan Kegiatan',
                'keterangan' => 'Undangan menghadiri kegiatan desa',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}