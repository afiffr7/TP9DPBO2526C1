<?php
// Presenter lowongan mengoordinasikan Model dan View sesuai request dari front controller.
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakLowongan.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private KontrakLowongan $model;
    private KontrakView $view;

    public function __construct(KontrakLowongan $model, KontrakView $view) {
        // Model dan View diberikan dari luar agar tanggung jawab presenter tetap terpisah.
        $this->model = $model;
        $this->view = $view;
    }

    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        // Mengubah data Model menjadi baris HTML; teks dinetralkan sebelum ditampilkan.
        $id = (int)$lowongan->getId();
        $judul = htmlspecialchars($lowongan->getJudul(), ENT_QUOTES, 'UTF-8');
        $deskripsi = htmlspecialchars($lowongan->getDeskripsi(), ENT_QUOTES, 'UTF-8');
        $kategori = htmlspecialchars($lowongan->getKategori(), ENT_QUOTES, 'UTF-8');

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$judul}</strong></td>
            <td>{$deskripsi}</td>
            <td>{$kategori}</td>
            <td class='col-actions'>
                <a href='index.php?screen=edit&id={$id}&tabel=lowongan' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <input type='hidden' name='tabel' value='lowongan'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanLowongan(): string {
        // Model memasok data, Presenter membentuk baris, lalu View merender template daftar.
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);

        $rowsHtml = '';
        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="5" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string {
        // Form edit diisi dari Model; form tambah menggunakan data kosong.
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header("Location: index.php?tabel=lowongan");
                exit();
            }

            $formData = [
                'id' => $lowongan->getId(),
                'judul' => $lowongan->getJudul(),
                'deskripsi' => $lowongan->getDeskripsi(),
                'kategori' => $lowongan->getKategori(),
            ];
            return $this->view->renderForm("Ubah Data Lowongan", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Lowongan Baru", "tambah", []);
    }

    public function tambahLowongan(string $judul, string $deskripsi, string $kategori): void {
        // Meneruskan data baru ke Model dan kembali ke daftar lowongan.
        $this->model->addLowongan($judul, $deskripsi, $kategori);
        header("Location: index.php?tabel=lowongan");
        exit();
    }

    public function ubahLowongan(int $id, string $judul, string $deskripsi, string $kategori): void {
        // Meneruskan perubahan atribut ke Model dan kembali ke daftar lowongan.
        $this->model->updateLowongan($id, $judul, $deskripsi, $kategori);
        header("Location: index.php?tabel=lowongan");
        exit();
    }

    public function hapusLowongan(int $id): void {
        // Meminta Model menghapus data berdasarkan ID lalu kembali ke daftar lowongan.
        $this->model->deleteLowongan($id);
        header("Location: index.php?tabel=lowongan");
        exit();
    }
}
?>