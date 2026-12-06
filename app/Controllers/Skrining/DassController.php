<?php

namespace App\Controllers\Skrining;

use App\Libraries\DassDeskripsi;
use App\Models\DassItemModel;
use App\Models\SkriningPublikModel;

/**
 * Skrining DASS-21 publik. Hasil disimpan di tabel `skrining_publik` (+ `skrining_publik_jawaban`).
 */
class DassController extends BaseSkriningController
{
    protected function kodeJenis(): string
    {
        return 'dass';
    }

    protected function modelHasil(): \CodeIgniter\Model
    {
        return new SkriningPublikModel();
    }

    public function index(): string
    {
        $items = (new DassItemModel())->orderBy('nomor')->findAll();

        $old = $this->oldDataDiri();
        foreach ($items as $it) {
            $old['dass_item_' . $it['id']] = old('dass_item_' . $it['id']);
        }

        return view('skrining/dass/index', [
            'dassItems'        => $items,
            'prodiPerFakultas' => $this->prodiPerFakultas(),
            'identitas'        => $this->identitas(),
            'old'              => $old,
        ]);
    }

    public function submit()
    {
        if ($this->masihCooldown()) {
            return redirect()->back()->withInput()
                ->with('error', 'Mohon tunggu sebentar sebelum mengirim skrining lagi.');
        }

        $post = $this->request->getPost();
        [$dataDiri, $errors] = $this->validasiDataDiri($post);

        $items   = (new DassItemModel())->findAll();
        $jawaban = [];
        foreach ($items as $item) {
            $v = $post['dass_item_' . $item['id']] ?? null;
            if ($v !== null && in_array((string) $v, ['0', '1', '2', '3'], true)) {
                $jawaban[(int) $item['id']] = (int) $v;
            }
        }
        if (count($jawaban) !== count($items)) {
            $errors[] = 'Semua ' . count($items) . ' pernyataan wajib dijawab.';
        }

        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $hasil = (new SkriningPublikModel())->simpanSkrining($dataDiri, $jawaban);
        $this->simpanHasilSession($hasil);

        return redirect()->to(base_url('skrining/dass/hasil'));
    }

    /** Hasil terakhir (tanpa $id) atau hasil dari riwayat milik mahasiswa ($id). */
    public function hasil(?int $id = null)
    {
        $hasil = $this->ambilHasil($id);
        if (! $hasil) {
            return $this->hasilTidakAda($id);
        }

        return view('skrining/dass/hasil', [
            'hasil'       => $hasil,
            'urlPdf'      => $this->urlPdf($id),
            'dariRiwayat' => $id !== null,
        ]);
    }

    public function pdf(?int $id = null)
    {
        $hasil = $this->ambilHasil($id);
        if (! $hasil) {
            return $this->hasilTidakAda($id);
        }

        $html = view('skrining/dass/pdf_content', [
            'hasil' => $hasil,
            'desk'  => DassDeskripsi::susun($hasil),
        ]);

        $this->kirimPdf('Hasil Mental Health Check (Tekanan Psikologis)', $html, 'hasil-tekanan-psikologis.pdf');
    }
}
