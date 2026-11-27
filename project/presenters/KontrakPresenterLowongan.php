<?php

interface KontrakPresenterLowongan {
    // Menyediakan operasi untuk menampilkan layar dan memproses aksi CRUD lowongan.
    public function tampilkanLowongan(): string;
    public function tampilkanFormLowongan(?int $id = null): string;
    public function tambahLowongan(string $judul, string $deskripsi, string $kategori): void;
    public function ubahLowongan(int $id, string $judul, string $deskripsi, string $kategori): void;
    public function hapusLowongan(int $id): void;
}
?>
