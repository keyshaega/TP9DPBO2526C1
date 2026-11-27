<?php
declare(strict_types=1);

interface KontrakLowonganView {
    public function renderDaftarLowongan(string $rowsHtml, int $total): string;
    public function renderFormLowongan(string $judul, string $aksi, array $data): string;
}
