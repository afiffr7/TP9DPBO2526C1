<?php

interface KontrakLowongan {

    // Mengambil seluruh lowongan sebagai objek Model.
    /**
     * @return Lowongan[]
     */
    public function getAllLowongan(): array;

    /** Mengambil satu lowongan berdasarkan ID, atau null jika tidak ditemukan. */
    public function getLowonganById(int $id): ?Lowongan;

    // Operasi CRUD; detail persistence diserahkan kepada implementasi Model.
    public function addLowongan(string $judul, string $deskripsi, string $kategori): void;
    public function updateLowongan(int $id, string $judul, string $deskripsi, string $kategori): void;
    public function deleteLowongan(int $id): void;
}
?>
