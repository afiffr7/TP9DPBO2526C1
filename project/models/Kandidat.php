<?php

class Kandidat {
    // ID boleh null ketika objek dibuat sebelum disimpan ke database.
    private ?int $id;
    private string $nama;
    private string $posisi;
    private string $domisili;
    private int $skorTes;
    private int $pengalamanTahun;

    public function __construct(
        ?int $id,
        string $nama,
        string $posisi,
        string $domisili,
        int $skorTes,
        int $pengalamanTahun
    ) {
        // Menyalin nilai kolom kandidat ke properti objek.
        $this->id = $id;
        $this->nama = $nama;
        $this->posisi = $posisi;
        $this->domisili = $domisili;
        $this->skorTes = $skorTes;
        $this->pengalamanTahun = $pengalamanTahun;
    }

    // Getter menyediakan akses terkontrol ke data kandidat.
    public function getId(): ?int { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getPosisi(): string { return $this->posisi; }
    public function getDomisili(): string { return $this->domisili; }
    public function getSkorTes(): int { return $this->skorTes; }
    public function getPengalamanTahun(): int { return $this->pengalamanTahun; }

    // Setter mengubah atribut yang dapat diedit; ID dikelola oleh database.
    public function setNama(string $nama): void { $this->nama = $nama; }
    public function setPosisi(string $posisi): void { $this->posisi = $posisi; }
    public function setDomisili(string $domisili): void { $this->domisili = $domisili; }
    public function setSkorTes(int $skorTes): void { $this->skorTes = $skorTes; }
    public function setPengalamanTahun(int $pengalamanTahun): void { $this->pengalamanTahun = $pengalamanTahun; }
}
?>
