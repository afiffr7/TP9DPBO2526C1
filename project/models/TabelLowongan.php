<?php
// Model konkret untuk persistence lowongan; operasi dipanggil melalui kontrak oleh Presenter.
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakLowongan.php';
require_once __DIR__ . '/Lowongan.php';

class TabelLowongan extends DB implements KontrakLowongan {

    // Meneruskan konfigurasi database kepada adapter DB.
    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToLowongan(array $row): Lowongan {
        // Mengubah baris database menjadi entitas Lowongan untuk lapisan Presenter.
        return new Lowongan(
            (int)$row['id'],
            $row['judul'],
            $row['deskripsi'],
            $row['kategori']
        );
    }

    public function getAllLowongan(): array {
        // Mengambil semua lowongan, lalu mengubah setiap baris menjadi objek Model.
        $query = "SELECT * FROM lowongan ORDER BY id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();
    
        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan {
        // Mengambil satu record untuk form edit; null dikembalikan jika tidak ditemukan.
        $query = "SELECT * FROM lowongan WHERE id = :id LIMIT 1";
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $judul, string $deskripsi, string $kategori): void {
        // Menyimpan lowongan baru; kolom ID diisi otomatis oleh database.
        $query = "INSERT INTO lowongan (judul, deskripsi, kategori) VALUES (:judul, :deskripsi, :kategori)";
        $this->executeQuery($query, [
            ':judul' => $judul,
            ':deskripsi' => $deskripsi,
            ':kategori' => $kategori
        ]);
    }

    public function updateLowongan(int $id, string $judul, string $deskripsi, string $kategori): void {
        // Memperbarui kolom lowongan sesuai ID yang diterima dari Presenter.
        $query = "UPDATE lowongan SET judul = :judul, deskripsi = :deskripsi, kategori = :kategori WHERE id = :id";
        $this->executeQuery($query, [
            ':id' => $id,
            ':judul' => $judul,
            ':deskripsi' => $deskripsi,
            ':kategori' => $kategori
        ]);
    }

    public function deleteLowongan(int $id): void {
        // Menghapus satu lowongan berdasarkan ID.
        $query = "DELETE FROM lowongan WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
    }
}
?>

