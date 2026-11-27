<?php
declare(strict_types=1);

require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/Kandidat.php';
require_once __DIR__ . '/KontrakModel.php';

class TabelKandidat implements KontrakModel {
    private PDO $db;
    public function __construct() { $this->db = DB::getConnection(); }

    private function mapRowToKandidat(array $row): Kandidat {
        return new Kandidat((int)$row['id'], $row['nama'], $row['posisi'], $row['domisili'],
            (int)$row['skorTes'], (int)$row['pengalamanTahun']);
    }
    public function getAllKandidat(): array {
        $stmt = $this->db->query('SELECT * FROM kandidat ORDER BY skorTes DESC, id ASC');
        $list = [];
        foreach ($stmt->fetchAll() as $row) { $list[] = $this->mapRowToKandidat($row); }
        return $list;
    }
    public function getKandidatById(int $id): ?Kandidat {
        $stmt = $this->db->prepare('SELECT * FROM kandidat WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->mapRowToKandidat($row) : null;
    }
    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $stmt = $this->db->prepare('INSERT INTO kandidat (nama, posisi, domisili, skorTes, pengalamanTahun) VALUES (:nama, :posisi, :domisili, :skor, :pengalaman)');
        $stmt->execute([':nama'=>$nama, ':posisi'=>$posisi, ':domisili'=>$domisili, ':skor'=>$skorTes, ':pengalaman'=>$pengalamanTahun]);
    }
    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $stmt = $this->db->prepare('UPDATE kandidat SET nama=:nama, posisi=:posisi, domisili=:domisili, skorTes=:skor, pengalamanTahun=:pengalaman WHERE id=:id');
        $stmt->execute([':nama'=>$nama, ':posisi'=>$posisi, ':domisili'=>$domisili, ':skor'=>$skorTes, ':pengalaman'=>$pengalamanTahun, ':id'=>$id]);
    }
    public function deleteKandidat(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM kandidat WHERE id=:id');
        $stmt->execute([':id'=>$id]);
    }
}
