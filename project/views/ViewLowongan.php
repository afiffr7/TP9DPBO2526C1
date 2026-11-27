<?php
// View lowongan hanya menggabungkan data Presenter dengan template HTML.
require_once __DIR__ . '/KontrakView.php';

class ViewLowongan implements KontrakView {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        // Path template dapat dikonfigurasi, dengan template lowongan sebagai default.
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_lowongan.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_lowongan.html';
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string {
        // Menyisipkan baris dan jumlah data yang telah dihitung Presenter.
        $template = file_get_contents($this->skinPath);

        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderForm(string $title, string $action, array $formData = []): string {
        // Memasukkan nilai lowongan yang sudah disiapkan Presenter ke placeholder form.
        $template = file_get_contents($this->formPath);

        $tokens = [
            '{{FORM_TITLE}}' => htmlspecialchars($title),
            '{{ACTION}}'     => htmlspecialchars($action),
            '{{ID}}'         => htmlspecialchars((string)($formData['id'] ?? '')),
            '{{JUDUL}}'      => htmlspecialchars((string)($formData['judul'] ?? '')),
            '{{DESKRIPSI}}'  => htmlspecialchars((string)($formData['deskripsi'] ?? '')),
            '{{KATEGORI}}'   => htmlspecialchars((string)($formData['kategori'] ?? '')),
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
?>
