<?php
declare(strict_types=1);

interface KontrakLowonganPresenter {
    public function tampilkanLowongan(): string;
    public function tampilkanFormLowongan(?int $id = null): string;
    public function tambahLowongan(string $namaPosisi, string $departemen, string $deskripsi, string $status): void;
    public function ubahLowongan(int $id, string $namaPosisi, string $departemen, string $deskripsi, string $status): void;
    public function hapusLowongan(int $id): void;
}
