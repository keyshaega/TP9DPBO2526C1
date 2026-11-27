<?php
declare(strict_types=1);

interface KontrakLowonganModel {
    public function getAllLowongan(): array;
    public function getLowonganById(int $id): ?Lowongan;
    public function addLowongan(string $namaPosisi, string $departemen, string $deskripsi, string $status): void;
    public function updateLowongan(int $id, string $namaPosisi, string $departemen, string $deskripsi, string $status): void;
    public function deleteLowongan(int $id): void;
}
