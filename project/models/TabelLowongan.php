<?php
declare(strict_types=1);

require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/Lowongan.php';
require_once __DIR__ . '/KontrakLowonganModel.php';

class TabelLowongan implements KontrakLowonganModel {
    private PDO $db;
    public function __construct() { $this->db = DB::getConnection(); }

    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan((int)$row['id'], $row['namaPosisi'], $row['departemen'], $row['deskripsi'], $row['status']);
    }
    public function getAllLowongan(): array {
        $stmt = $this->db->query('SELECT * FROM lowongan ORDER BY id DESC');
        $list = [];
        foreach ($stmt->fetchAll() as $row) { $list[] = $this->mapRowToLowongan($row); }
        return $list;
    }
    public function getLowonganById(int $id): ?Lowongan {
        $stmt = $this->db->prepare('SELECT * FROM lowongan WHERE id=:id LIMIT 1');
        $stmt->execute([':id'=>$id]);
        $row = $stmt->fetch();
        return $row ? $this->mapRowToLowongan($row) : null;
    }
    public function addLowongan(string $namaPosisi, string $departemen, string $deskripsi, string $status): void {
        $stmt = $this->db->prepare('INSERT INTO lowongan (namaPosisi, departemen, deskripsi, status) VALUES (:posisi, :departemen, :deskripsi, :status)');
        $stmt->execute([':posisi'=>$namaPosisi, ':departemen'=>$departemen, ':deskripsi'=>$deskripsi, ':status'=>$status]);
    }
    public function updateLowongan(int $id, string $namaPosisi, string $departemen, string $deskripsi, string $status): void {
        $stmt = $this->db->prepare('UPDATE lowongan SET namaPosisi=:posisi, departemen=:departemen, deskripsi=:deskripsi, status=:status WHERE id=:id');
        $stmt->execute([':posisi'=>$namaPosisi, ':departemen'=>$departemen, ':deskripsi'=>$deskripsi, ':status'=>$status, ':id'=>$id]);
    }
    public function deleteLowongan(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM lowongan WHERE id=:id');
        $stmt->execute([':id'=>$id]);
    }
}
