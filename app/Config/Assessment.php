<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Daftar jenis assessment pada menu Mental Health Check.
 * Tambahkan entri baru di sini (dan route-nya) untuk assessment berikutnya.
 */
class Assessment extends BaseConfig
{
    /**
     * Tampilkan skor & kategori ke mahasiswa (halaman hasil, PDF, riwayat)?
     * false = mahasiswa hanya melihat saran. Skor & kategori tetap dihitung, disimpan,
     * dan tampil di rekap admin. Ubah ke true untuk menampilkannya lagi.
     */
    public bool $tampilkanSkor = false;

    /** Keterangan di halaman hasil & PDF semua assessment. */
    public string $keteranganHasil = 'Ini merupakan skrining kondisi awal saja, dan hasilnya bukan merupakan diagnosa suatu masalah/gangguan. Oleh karena itu, untuk hasil yang lebih akurat diperlukan asesmen yang lebih lengkap.';

    /**
     * @var array<string, array{nama:string, singkatan:string, deskripsi:string, icon:string, color:string, jumlah_item:string, durasi:string, url:string, aktif:bool}>
     */
    public array $jenis = [
        'dass' => [
            'nama'        => 'Depresi, kecemasan, dan stres',
            'singkatan'   => 'Tekanan Psikologis',
            'deskripsi'   => 'Mengukur tingkat depresi, kecemasan, dan stres yang kamu rasakan dalam 1 minggu terakhir.',
            'icon'        => 'tabler-brain',
            'color'       => '#1a5f7a',
            'jumlah_item' => '21 pernyataan',
            'durasi'      => '± 5 menit',
            'url'         => 'skrining/dass',
            'aktif'       => true,
        ],
        'internet' => [
            'nama'        => 'Kebiasaan & dampak penggunaan internet',
            'singkatan'   => 'Pola Penggunaan Internet',
            'deskripsi'   => 'Mengenali kebiasaan penggunaan internetmu dan dampaknya terhadap belajar, tidur, dan hubungan sosial.',
            'icon'        => 'tabler-world-www',
            'color'       => '#2d9b6e',
            'jumlah_item' => '18 pertanyaan',
            'durasi'      => '± 5 menit',
            'url'         => 'skrining/internet',
            'aktif'       => true,
        ],
    ];
}
