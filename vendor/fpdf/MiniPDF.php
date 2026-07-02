<?php
/**
 * File: vendor/fpdf/MiniPDF.php
 * Fungsi: Library PDF generator sederhana dan mandiri (tanpa dependency
 * eksternal / composer) untuk memenuhi kebutuhan Report Data dalam format PDF.
 * Mendukung: multi halaman, teks dengan posisi bebas, dan garis.
 *
 * Cara pakai singkat:
 *   $pdf = new MiniPDF();
 *   $pdf->addPage();
 *   $pdf->text(40, 800, 12, "Judul Laporan");
 *   $pdf->line(40, 790, 555, 790);
 *   $pdf->output('laporan.pdf');
 */

class MiniPDF
{
    private $pages = [];      // isi content stream tiap halaman
    private $currentPage = -1;
    private $pageWidth = 595;  // A4 pt (landscape lebih lebar, diatur di constructor)
    private $pageHeight = 842;

    public function __construct($orientation = 'P')
    {
        if ($orientation === 'L') {
            $this->pageWidth = 842;
            $this->pageHeight = 595;
        }
    }

    public function addPage()
    {
        $this->pages[] = "";
        $this->currentPage++;
    }

    /** Escape karakter khusus PDF string: ( ) \ */
    private function esc($s)
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
    }

    /**
     * Menulis teks pada koordinat (x,y) dihitung dari kiri-bawah halaman.
     */
    public function text($x, $y, $size, $str, $bold = false)
    {
        $font = $bold ? 'F2' : 'F1';
        $str = $this->esc($str);
        $this->pages[$this->currentPage] .= "BT /{$font} {$size} Tf {$x} {$y} Td ({$str}) Tj ET\n";
    }

    /** Menggambar garis lurus */
    public function line($x1, $y1, $x2, $y2)
    {
        $this->pages[$this->currentPage] .= "{$x1} {$y1} m {$x2} {$y2} l S\n";
    }

    public function getPageWidth() { return $this->pageWidth; }
    public function getPageHeight() { return $this->pageHeight; }

    /**
     * Membangun struktur PDF (objects, xref, trailer) dan mengirim/menyimpan file.
     * $dest: 'D' = download langsung ke browser, 'F' = simpan ke file di server.
     */
    public function output($filename = 'document.pdf', $dest = 'D')
    {
        $objects = [];

        // Object 1: Catalog
        $objects[1] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";

        // Object 2: Pages (kids diisi setelah tahu jumlah halaman)
        $kids = [];
        $pageObjStart = 4; // object 3 = font1, akan digeser -> lihat di bawah
        // Kita susun: obj3=font Helvetica, obj4=font Helvetica-Bold, lalu page objects & content mulai obj5
        $numPages = count($this->pages);
        $pageObjIds = [];
        $contentObjIds = [];
        $nextId = 5;
        for ($i = 0; $i < $numPages; $i++) {
            $pageObjIds[] = $nextId++;
            $contentObjIds[] = $nextId++;
        }
        foreach ($pageObjIds as $pid) { $kids[] = "{$pid} 0 R"; }
        $kidsStr = implode(' ', $kids);
        $objects[2] = "2 0 obj\n<< /Type /Pages /Kids [{$kidsStr}] /Count {$numPages} >>\nendobj\n";

        // Object 3 & 4: Fonts
        $objects[3] = "3 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
        $objects[4] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

        // Page & content objects
        for ($i = 0; $i < $numPages; $i++) {
            $pid = $pageObjIds[$i];
            $cid = $contentObjIds[$i];
            $w = $this->pageWidth;
            $h = $this->pageHeight;
            $objects[$pid] = "{$pid} 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$w} {$h}] "
                . "/Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$cid} 0 R >>\nendobj\n";

            $stream = $this->pages[$i];
            $len = strlen($stream);
            $objects[$cid] = "{$cid} 0 obj\n<< /Length {$len} >>\nstream\n{$stream}endstream\nendobj\n";
        }

        // Susun file PDF final
        $pdf = "%PDF-1.4\n";
        $offsets = [];
        ksort($objects);
        foreach ($objects as $id => $obj) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefStart = strlen($pdf);
        $totalObjs = max(array_keys($objects)) + 1;
        $pdf .= "xref\n0 {$totalObjs}\n0000000000 65535 f \n";
        for ($i = 1; $i < $totalObjs; $i++) {
            $off = $offsets[$i] ?? 0;
            $pdf .= sprintf("%010d 00000 n \n", $off);
        }
        $pdf .= "trailer\n<< /Size {$totalObjs} /Root 1 0 R >>\nstartxref\n{$xrefStart}\n%%EOF";

        if ($dest === 'F') {
            file_put_contents($filename, $pdf);
            return $filename;
        }

        // Download ke browser
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }
}
