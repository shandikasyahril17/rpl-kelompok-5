<?php

class Laporan
{
    private int $userId;
    private string $tanggal;
    private string $format;
    private array $kontenLaporan = [];

    public function __construct(int $userId = 0, string $tanggal = '', string $format = 'PDF')
    {
        $this->userId = $userId;
        $this->tanggal = $tanggal !== '' ? $tanggal : date('Y-m-d H:i:s');
        $this->format = strtoupper($format);
    }

    public function susunLaporan(array $bobotKriteria = [], array $rankingLaptop = [], string $statusKonsistensi = ''): void
    {
        $this->tanggal = date('Y-m-d H:i:s');
        $this->kontenLaporan = [
            'judul'        => 'LAPORAN HASIL PERANKINGAN',
            'toko'         => 'Toko Enter Komputer',
            'user_id'      => $this->userId,
            'tanggal'      => $this->tanggal,
            'format'       => $this->format,
            'bobot'        => $bobotKriteria,
            'ranking'      => $rankingLaptop,
            'konsistensi'  => $statusKonsistensi,
        ];
    }

    public function cetak(): void
    {
        // Pada aplikasi web, memicu tampilan cetak browser (window.print()) atau merender view cetak
        $this->kontenLaporan['mode'] = 'print';
    }

    public function unduhPDF(): void
    {
        // Pada aplikasi web, dapat diintegrasikan dengan library seperti Dompdf atau TCPDF
        $this->format = 'PDF';
        $this->kontenLaporan['mode'] = 'download_pdf';
    }

    public function getKontenLaporan(): array
    {
        return $this->kontenLaporan;
    }
}