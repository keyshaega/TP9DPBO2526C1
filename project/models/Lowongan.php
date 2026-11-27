<?php
declare(strict_types=1);

class Lowongan {
    public function __construct(
        private int $id,
        private string $namaPosisi,
        private string $departemen,
        private string $deskripsi,
        private string $status
    ) {}
    public function getId(): int { return $this->id; }
    public function getNamaPosisi(): string { return $this->namaPosisi; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getDeskripsi(): string { return $this->deskripsi; }
    public function getStatus(): string { return $this->status; }
}
