<?php
// Presenter kandidat menjembatani request dari router, Model kandidat, dan View.
require_once __DIR__ . '/KontrakPresenter.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterKandidat implements KontrakPresenter {
    private KontrakModel $model;
    private KontrakView $view;

    public function __construct(KontrakModel $model, KontrakView $view) {
        // Dependensi Model dan View diinjeksi agar presenter tidak mengelola detail keduanya.
        $this->model = $model;
        $this->view = $view;
    }

    /** Membentuk baris tabel dari objek Model dan meng-escape teks untuk output HTML. */
    private function buildRowHtml(int $no, Kandidat $kandidat): string {
        $id = (int)$kandidat->getId();
        $nama = htmlspecialchars($kandidat->getNama());
        $posisi = htmlspecialchars($kandidat->getPosisi());
        $domisili = htmlspecialchars($kandidat->getDomisili());
        $skorTes = number_format($kandidat->getSkorTes()) . ' / 100';
        $pengalaman = number_format($kandidat->getPengalamanTahun()) . ' Tahun';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$nama}</strong></td>
            <td>{$posisi}</td>
            <td>{$domisili}</td>
            <td>{$skorTes}</td>
            <td>{$pengalaman}</td>
            <td class='col-actions'>
                <a href='index.php?screen=edit&id={$id}&tabel=kandidat' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus kandidat ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <input type='hidden' name='tabel' value='kandidat'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanKandidat(): string {
        // Alur baca MVP: Model mengambil data, Presenter merakit baris, View mengisi template.
        $listKandidat = $this->model->getAllKandidat();
        $totalKandidat = count($listKandidat);
    
        $rowsHtml = '';
        if (empty($listKandidat)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data kandidat.</td></tr>';
        } else {
            $no = 1;
            foreach ($listKandidat as $kandidat) {
                $rowsHtml .= $this->buildRowHtml($no, $kandidat);
                $no++;
            }
        }
    
        return $this->view->renderDaftar($rowsHtml, $totalKandidat);
    }

    public function tampilkanFormKandidat(?int $id = null): string {
        // Saat edit, ambil Model dan petakan atributnya ke data form; selain itu tampilkan form kosong.
        if ($id !== null) {
            $kandidat = $this->model->getKandidatById($id);
            if ($kandidat === null) {
                header("Location: index.php?tabel=kandidat");
                exit();
            }
    
            $formData = [
                'id'              => $kandidat->getId(),
                'nama'            => $kandidat->getNama(),
                'posisi'          => $kandidat->getPosisi(),
                'domisili'        => $kandidat->getDomisili(),
                'skorTes'         => $kandidat->getSkorTes(),
                'pengalamanTahun' => $kandidat->getPengalamanTahun(),
            ];
            return $this->view->renderForm("Ubah Data Kandidat", "ubah", $formData);
        }
    
        return $this->view->renderForm("Tambah Kandidat Baru", "tambah", []);
    }

    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        // Alur tulis MVP: Presenter meneruskan input ke Model lalu kembali ke daftar kandidat.
        $this->model->addKandidat($nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
        header("Location: index.php?tabel=kandidat");
        exit();
    }

    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        // Meneruskan perubahan ke Model dan mengarahkan pengguna kembali ke daftar.
        $this->model->updateKandidat($id, $nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
        header("Location: index.php?tabel=kandidat");
        exit();
    }

    public function hapusKandidat(int $id): void {
        // Meneruskan penghapusan ke Model dan mengarahkan pengguna kembali ke daftar.
        $this->model->deleteKandidat($id);
        header("Location: index.php?tabel=kandidat");
        exit();
    }
}
?>

