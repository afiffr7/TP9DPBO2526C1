<?php


class Lowongan {
    // ID dapat null sebelum data baru mendapatkan ID dari database.
    private ?int $id;
    private string $judul;
    private string $deskripsi;
    private string $kategori;

    public function __construct(
        ?int $id,
        string $judul,
        string $deskripsi,
        string $kategori
    ) {
        // Menginisialisasi atribut lowongan dari data database atau form.
        $this->id = $id;
        $this->judul = $judul;
        $this->deskripsi = $deskripsi;
        $this->kategori = $kategori;
    }

    // Getter dipakai Presenter untuk menampilkan nilai atribut.
    public function getId(): ?int { return $this->id; }
    public function getJudul(): string { return $this->judul; }
    public function getDeskripsi(): string { return $this->deskripsi; }
    public function getKategori(): string { return $this->kategori; }

    // Setter menyediakan perubahan atribut selain ID.
    public function setJudul(string $judul): void { $this->judul = $judul; }
    public function setDeskripsi(string $deskripsi): void { $this->deskripsi = $deskripsi; }
    public function setKategori(string $kategori): void { $this->kategori = $kategori; }
}

?>