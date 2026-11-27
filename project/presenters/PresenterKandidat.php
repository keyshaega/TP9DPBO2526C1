<?php
declare(strict_types=1);

require_once __DIR__ . '/KontrakPresenter.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterKandidat implements KontrakPresenter {
    private KontrakModel $model;
    private KontrakView $view;
    public function __construct(KontrakModel $model, KontrakView $view) { $this->model=$model; $this->view=$view; }

    private function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
    private function buildRowHtml(int $no, Kandidat $kandidat): string {
        $id=$kandidat->getId();
        return '<tr><td>'.$no.'</td><td>'.$this->e($kandidat->getNama()).'</td><td>'.$this->e($kandidat->getPosisi()).'</td><td>'.$this->e($kandidat->getDomisili()).'</td><td>'.$kandidat->getSkorTes().'/100</td><td>'.$kandidat->getPengalamanTahun().' tahun</td><td class="actions"><a href="index.php?modul=kandidat&aksi=form_ubah&id='.$id.'">Edit</a><form method="post" onsubmit="return confirm(\'Hapus kandidat ini?\')"><input type="hidden" name="modul" value="kandidat"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="'.$id.'"><button class="link danger" type="submit">Hapus</button></form></td></tr>';
    }
    public function tampilkanKandidat(): string {
        $list=$this->model->getAllKandidat(); $rows='';
        if (!$list) { $rows='<tr><td colspan="7" class="empty">Belum ada data kandidat.</td></tr>'; }
        else { $no=1; foreach ($list as $item) { $rows.=$this->buildRowHtml($no++, $item); } }
        return $this->view->renderDaftar($rows, count($list));
    }
    public function tampilkanFormKandidat(?int $id=null): string {
        if ($id !== null) {
            $k=$this->model->getKandidatById($id);
            if (!$k) { header('Location: index.php?modul=kandidat'); exit; }
            return $this->view->renderForm('Ubah Data Kandidat','ubah',['id'=>$k->getId(),'nama'=>$k->getNama(),'posisi'=>$k->getPosisi(),'domisili'=>$k->getDomisili(),'skorTes'=>$k->getSkorTes(),'pengalamanTahun'=>$k->getPengalamanTahun()]);
        }
        return $this->view->renderForm('Tambah Kandidat Baru','tambah',[]);
    }
    public function tambahKandidat(string $nama,string $posisi,string $domisili,int $skorTes,int $pengalamanTahun): void {
        $this->validasi($nama,$posisi,$domisili,$skorTes,$pengalamanTahun);
        $this->model->addKandidat(trim($nama),trim($posisi),trim($domisili),$skorTes,$pengalamanTahun);
    }
    public function ubahKandidat(int $id,string $nama,string $posisi,string $domisili,int $skorTes,int $pengalamanTahun): void {
        if ($id<1) throw new InvalidArgumentException('ID kandidat tidak valid.');
        $this->validasi($nama,$posisi,$domisili,$skorTes,$pengalamanTahun);
        $this->model->updateKandidat($id,trim($nama),trim($posisi),trim($domisili),$skorTes,$pengalamanTahun);
    }
    public function hapusKandidat(int $id): void { if($id<1) throw new InvalidArgumentException('ID tidak valid.'); $this->model->deleteKandidat($id); }
    private function validasi(string $nama,string $posisi,string $domisili,int $skor,int $pengalaman): void {
        if(trim($nama)===''||trim($posisi)===''||trim($domisili)==='') throw new InvalidArgumentException('Semua kolom wajib diisi.');
        if($skor<0||$skor>100) throw new InvalidArgumentException('Skor tes harus 0 sampai 100.');
        if($pengalaman<0) throw new InvalidArgumentException('Pengalaman tidak boleh negatif.');
    }
}
