<?php
// Model konkret untuk operasi kandidat; kelas dasar DB menyediakan PDO.
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModel.php';
require_once __DIR__ . '/Kandidat.php';

class TabelKandidat extends DB implements KontrakModel {

    // Meneruskan konfigurasi koneksi database kepada kelas dasar.
    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToKandidat(array $row): Kandidat {
        // Mengubah satu baris hasil SQL menjadi entitas yang dipakai Presenter.
        return new Kandidat(
            (int)$row['id'],
            $row['nama'],
            $row['posisi'],
            $row['domisili'],
            (int)$row['skorTes'],
            (int)$row['pengalamanTahun']
        );
    }

    public function getAllKandidat(): array {
        // Mengambil kandidat berdasarkan skor, lalu memetakan baris ke objek Model.
        $query = "SELECT * FROM kandidat ORDER BY skorTes DESC, id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();
    
        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToKandidat($row);
        }
        return $list;
    }

    public function getKandidatById(int $id): ?Kandidat {
        // Mengambil satu kandidat untuk pengisian form edit; null berarti ID tidak ada.
        $query = "SELECT * FROM kandidat WHERE id = :id LIMIT 1";
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToKandidat($rows[0]);

    }

    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        // Menyimpan kandidat baru; ID dibuat otomatis oleh database.
        $query = "INSERT INTO kandidat(nama, posisi, domisili, skorTes, pengalamanTahun) VALUES(:nama, :posisi, :domisili, :skorTes, :pengalamanTahun)";
        $this->executeQuery($query, [
            ':nama' => $nama,
            ':posisi' => $posisi,
            ':domisili' => $domisili,
            ':skorTes' => $skorTes,
            ':pengalamanTahun' => $pengalamanTahun
            ]);
    }

    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        // Memperbarui atribut kandidat dengan ID yang dipilih.
        $query = "UPDATE kandidat SET nama = :nama, posisi = :posisi, domisili = :domisili, skorTes = :skorTes, pengalamanTahun = :pengalamanTahun WHERE id = :id";
        $this->executeQuery($query, [
        ':id' => $id,
        ':nama' => $nama, ':posisi' => $posisi,
        ':domisili' => $domisili,
        ':skorTes' => $skorTes,
        ':pengalamanTahun' => $pengalamanTahun
        ]);
    }

    public function deleteKandidat(int $id): void {
        // Menghapus kandidat berdasarkan ID.
        $query = "DELETE FROM kandidat WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
    }
}
?>

