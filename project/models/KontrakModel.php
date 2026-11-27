<?php
declare(strict_types=1);

interface KontrakModel {
    public function getAllKandidat(): array;
    public function getKandidatById(int $id): ?Kandidat;
    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void;
    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void;
    public function deleteKandidat(int $id): void;
}
