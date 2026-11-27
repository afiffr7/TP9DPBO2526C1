<?php

interface KontrakView {
    // Mengisi template daftar dengan baris HTML dan jumlah data dari Presenter.
    public function renderDaftar(string $tableRowsHtml, int $totalData): string;
    // Mengisi template form dengan judul, aksi, dan nilai field.
    public function renderForm(string $title, string $action, array $formData = []): string;
}
?>
