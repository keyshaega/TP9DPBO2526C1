<?php
declare(strict_types=1);

require_once __DIR__ . '/KontrakLowonganView.php';

class ViewLowongan implements KontrakLowonganView {
    private function loadTemplate(string $file, array $tokens): string {
        $html = file_get_contents(__DIR__ . '/../template/' . $file);
        $search = array_map(fn($key) => '{{' . $key . '}}', array_keys($tokens));
        $replace = array_map(fn($value) => (string)$value, array_values($tokens));
        return str_replace($search, $replace, $html);
    }
    public function renderDaftarLowongan(string $rowsHtml, int $total): string {
        return $this->loadTemplate('lowongan_list.html', ['TABLE_ROWS'=>$rowsHtml, 'TOTAL_DATA'=>$total]);
    }
    public function renderFormLowongan(string $judul, string $aksi, array $data): string {
        $data = array_merge(['id'=>'','namaPosisi'=>'','departemen'=>'','deskripsi'=>'','status'=>'Dibuka'], $data);
        $tokens = ['JUDUL'=>$judul, 'ACTION'=>$aksi,
            'STATUS_DIBUKA'=>($data['status']==='Dibuka'?'selected':''),
            'STATUS_DITUTUP'=>($data['status']==='Ditutup'?'selected':'')];
        $keys = array_map(fn($key) => strtoupper($key), array_keys($data));
        $values = array_map(fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'), array_values($data));
        return $this->loadTemplate('lowongan_form.html', array_merge($tokens, array_combine($keys, $values)));
    }
}
