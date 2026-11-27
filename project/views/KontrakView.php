<?php
declare(strict_types=1);

interface KontrakView {
    public function renderDaftar(string $rowsHtml, int $total): string;
    public function renderForm(string $judul, string $aksi, array $data): string;
}
