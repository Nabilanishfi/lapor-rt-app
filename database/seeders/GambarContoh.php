<?php

declare(strict_types=1);

namespace Database\Seeders;

use RuntimeException;

/** Draws offline placeholder photos with GD, so the demo never shows a broken image. */
class GambarContoh
{
    /**
     * Shapes on an 800x600 canvas. r = rectangle [x1, y1, x2, y2], e = ellipse [cx, cy, diameter],
     * l = line [x1, y1, x2, y2]. A trailing true paints it in the background colour.
     */
    private const BENTUK = [
        'lemari' => [['r', 270, 110, 530, 460], ['l', 400, 120, 400, 450], ['r', 370, 270, 385, 310, true], ['r', 415, 270, 430, 310, true], ['r', 290, 460, 310, 490], ['r', 490, 460, 510, 490]],
        'kasur' => [['r', 170, 270, 205, 440], ['r', 595, 320, 630, 440], ['r', 205, 340, 595, 385], ['r', 220, 295, 320, 335], ['e', 225, 460, 40], ['e', 575, 460, 40]],
        'ac' => [['r', 180, 190, 620, 330], ['r', 200, 295, 600, 310, true], ['l', 270, 360, 250, 440], ['l', 400, 360, 400, 450], ['l', 530, 360, 550, 440]],
        'kursi' => [['r', 180, 190, 290, 310], ['r', 345, 190, 455, 310], ['r', 510, 190, 620, 310], ['r', 170, 340, 630, 375], ['l', 210, 375, 210, 470], ['l', 590, 375, 590, 470]],
        'meja' => [['r', 180, 250, 620, 285], ['r', 200, 285, 225, 470], ['r', 460, 285, 600, 400], ['r', 505, 330, 555, 345, true], ['r', 575, 400, 600, 470]],
        'tv' => [['r', 190, 140, 610, 390], ['r', 212, 162, 588, 368, true], ['r', 380, 390, 420, 440], ['r', 310, 440, 490, 460]],
        'dispenser' => [['e', 400, 170, 130], ['r', 320, 220, 480, 480], ['r', 345, 270, 455, 340, true], ['r', 370, 270, 385, 290], ['r', 415, 270, 430, 290]],
        'kursiroda' => [['e', 340, 370, 220], ['e', 340, 370, 170, true], ['e', 340, 370, 30], ['e', 540, 440, 80], ['r', 300, 170, 330, 330], ['r', 300, 300, 500, 330], ['l', 495, 325, 545, 430], ['l', 270, 175, 315, 175]],
        'kipas' => [['e', 400, 240, 270], ['e', 400, 240, 230, true], ['e', 400, 180, 80], ['e', 345, 275, 80], ['e', 455, 275, 80], ['e', 400, 240, 50], ['r', 388, 370, 412, 470], ['r', 330, 465, 470, 485]],
        'apar' => [['r', 340, 220, 460, 480], ['e', 400, 220, 120], ['r', 385, 125, 415, 170], ['l', 400, 135, 500, 135], ['l', 400, 150, 320, 270], ['r', 360, 300, 440, 370, true]],
    ];

    public function buat(string $jenis, int $urutan): string
    {
        $kanvas = imagecreatetruecolor(800, 600);
        $latar = [[225, 246, 244], [214, 240, 238], [235, 248, 247]][$urutan % 3];
        $warnaLatar = (int) imagecolorallocate($kanvas, ...$latar);
        $teal = (int) imagecolorallocate($kanvas, 2, 129, 131);

        imagefill($kanvas, 0, 0, $warnaLatar);
        imagefilledellipse($kanvas, 400, 495, 520, 40, (int) imagecolorallocate($kanvas, 190, 228, 225));
        imagesetthickness($kanvas, 16);

        foreach (self::BENTUK[$jenis] as $bentuk) {
            [$tipe, $a, $b, $c] = $bentuk;
            $d = (int) ($bentuk[4] ?? 0);
            $warna = end($bentuk) === true ? $warnaLatar : $teal;

            match ($tipe) {
                'r' => imagefilledrectangle($kanvas, $a, $b, $c, $d, $warna),
                'e' => imagefilledellipse($kanvas, $a, $b, $c, $c, $warna),
                'l' => imageline($kanvas, $a, $b, $c, $d, $warna),
            };
        }

        $this->tulisan($kanvas, 'FOTO CONTOH');

        $berkas = tempnam(sys_get_temp_dir(), 'rt');

        if ($berkas === false || ! imagejpeg($kanvas, $berkas, 82)) {
            throw new RuntimeException('Gambar contoh gagal dibuat.');
        }

        return $berkas;
    }

    /** GD's built-in font is tiny, so draw it small and scale up. No font file needed. */
    private function tulisan(\GdImage $kanvas, string $teks): void
    {
        $lebar = max(1, imagefontwidth(5) * strlen($teks) + 4);
        $kecil = imagecreatetruecolor($lebar, 18);
        imagefill($kecil, 0, 0, (int) imagecolorallocate($kecil, 255, 255, 255));
        imagestring($kecil, 5, 2, 1, $teks, (int) imagecolorallocate($kecil, 6, 48, 47));

        imagecopyresized($kanvas, $kecil, 400 - $lebar, 530, 0, 0, $lebar * 2, 36, $lebar, 18);
    }
}
