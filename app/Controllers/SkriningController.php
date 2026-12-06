<?php

namespace App\Controllers;

use App\Libraries\PolaInternet;
use App\Models\DassAssessmentModel;

/**
 * Menu Mental Health Check: memilih jenis assessment dan riwayat hasil mahasiswa.
 * Logika tiap assessment ada di App\Controllers\Skrining\*. Wajib login mahasiswa (filter).
 */
class SkriningController extends BaseController
{
    public function pilih(): string
    {
        return view('skrining/pilih', [
            'daftarJenis'   => config('Assessment')->jenis,
            'jumlahRiwayat' => count($this->riwayatSaya()),
        ]);
    }

    /** GET /skrining/riwayat — semua hasil Mental Health Check milik mahasiswa yang login. */
    public function riwayat(): string
    {
        return view('skrining/riwayat', [
            'daftarJenis' => config('Assessment')->jenis,
            'riwayat'     => $this->riwayatSaya(),
        ]);
    }

    /** Hasil semua jenis assessment milik mahasiswa ini, terbaru dulu, dengan ringkasan satu baris. */
    private function riwayatSaya(): array
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');
        $out = [];

        foreach ($db->table('skrining_publik')->where('user_id', $uid)->get()->getResultArray() as $r) {
            $out[] = [
                'jenis'   => 'dass',
                'id'      => (int) $r['id'],
                'tanggal' => $r['created_at'],
                'ringkas' => 'Depresi: ' . DassAssessmentModel::labelKategori($r['kategori_depresi'])
                    . ' · Kecemasan: ' . DassAssessmentModel::labelKategori($r['kategori_anxiety'])
                    . ' · Stres: ' . DassAssessmentModel::labelKategori($r['kategori_stress']),
            ];
        }

        foreach ($db->table('skrining_internet')->where('user_id', $uid)->get()->getResultArray() as $r) {
            $out[] = [
                'jenis'   => 'internet',
                'id'      => (int) $r['id'],
                'tanggal' => $r['created_at'],
                'ringkas' => PolaInternet::labelKategori($r['kategori']) . ' (skor ' . (int) $r['skor_total'] . ')',
            ];
        }

        usort($out, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));

        // Skor & kategori tidak ditampilkan ke mahasiswa bila tampilkanSkor = false
        if (! config('Assessment')->tampilkanSkor) {
            foreach ($out as &$r) {
                $r['ringkas'] = '';
            }
            unset($r);
        }
        return $out;
    }
}
