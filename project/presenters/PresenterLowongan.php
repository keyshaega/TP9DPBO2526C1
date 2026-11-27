<?php
declare(strict_types=1);

require_once __DIR__ . '/KontrakLowonganPresenter.php';
require_once __DIR__ . '/../models/KontrakLowonganModel.php';
require_once __DIR__ . '/../views/KontrakLowonganView.php';

class PresenterLowongan implements KontrakLowonganPresenter {
    private KontrakLowonganModel $model;
    private KontrakLowonganView $view;
    public function __construct(KontrakLowonganModel $model, KontrakLowonganView $view) { $this->model=$model; $this->view=$view; }
    private function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
    private function buildRowHtml(int $no, Lowongan $l): string {
        $id=$l->getId();
        $statusClass=$l->getStatus()==='Dibuka'?'open':'closed';
        return '<tr><td>'.$no.'</td><td>'.$this->e($l->getNamaPosisi()).'</td><td>'.$this->e($l->getDepartemen()).'</td><td>'.$this->e($l->getDeskripsi()).'</td><td><span class="status '.$statusClass.'">'.$this->e($l->getStatus()).'</span></td><td class="actions"><a href="index.php?modul=lowongan&aksi=form_ubah&id='.$id.'">Edit</a><form method="post" onsubmit="return confirm(\'Hapus lowongan ini?\')"><input type="hidden" name="modul" value="lowongan"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="'.$id.'"><button class="link danger" type="submit">Hapus</button></form></td></tr>';
    }
    public function tampilkanLowongan(): string {
        $list=$this->model->getAllLowongan(); $rows='';
        if(!$list) $rows='<tr><td colspan="6" class="empty">Belum ada data lowongan.</td></tr>';
        else { $no=1; foreach($list as $item) $rows.=$this->buildRowHtml($no++,$item); }
        return $this->view->renderDaftarLowongan($rows,count($list));
    }
    public function tampilkanFormLowongan(?int $id=null): string {
        if($id!==null) {
            $l=$this->model->getLowonganById($id);
            if(!$l) { header('Location: index.php?modul=lowongan'); exit; }
            return $this->view->renderFormLowongan('Ubah Data Lowongan','ubah',['id'=>$l->getId(),'namaPosisi'=>$l->getNamaPosisi(),'departemen'=>$l->getDepartemen(),'deskripsi'=>$l->getDeskripsi(),'status'=>$l->getStatus()]);
        }
        return $this->view->renderFormLowongan('Tambah Lowongan Baru','tambah',[]);
    }
    public function tambahLowongan(string $p,string $d,string $desc,string $s): void { $this->validasi($p,$d,$desc,$s); $this->model->addLowongan(trim($p),trim($d),trim($desc),$s); }
    public function ubahLowongan(int $id,string $p,string $d,string $desc,string $s): void { if($id<1) throw new InvalidArgumentException('ID tidak valid.'); $this->validasi($p,$d,$desc,$s); $this->model->updateLowongan($id,trim($p),trim($d),trim($desc),$s); }
    public function hapusLowongan(int $id): void { if($id<1) throw new InvalidArgumentException('ID tidak valid.'); $this->model->deleteLowongan($id); }
    private function validasi(string $p,string $d,string $desc,string $s): void {
        if(trim($p)===''||trim($d)===''||trim($desc)==='') throw new InvalidArgumentException('Semua kolom wajib diisi.');
        if(!in_array($s,['Dibuka','Ditutup'],true)) throw new InvalidArgumentException('Status tidak valid.');
    }
}
