<?php

class BobotKriteria
{
    private int $bobotId;
    private int $kriteriaId;
    private int $ujiId;
    private float $bobot;
    private array $daftarBobot = [];

    public function __construct(
        int $bobotId = 0,
        int $kriteriaId = 0,
        int $ujiId = 0,
        float $bobot = 0.0
    ) {
        $this->bobotId = $bobotId;
        $this->kriteriaId = $kriteriaId;
        $this->ujiId = $ujiId;
        $this->bobot = $bobot;
    }

    public function getBobotId(): int { return $this->bobotId; }
    public function getKriteriaId(): int { return $this->kriteriaId; }
    public function getUjiId(): int { return $this->ujiId; }
    public function getBobot(): float { return $this->bobot; }

    /**
     * Menghitung bobot prioritas dengan metode rata-rata baris pada matriks ternormalisasi.
     *
     * @param array[] $matriks Matriks n x n
     */
    public function hitungBobot(array $matriks = []): void
    {
        $n = count($matriks);
        if ($n === 0) {
            $this->daftarBobot = [];
            return;
        }

        // Hitung jumlah tiap kolom
        $jumlahKolom = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $jumlahKolom[$j] += (float) ($matriks[$i][$j] ?? 0.0);
            }
        }

        // Normalisasi & hitung rata-rata tiap baris
        $bobotPrioritas = [];
        for ($i = 0; $i < $n; $i++) {
            $jumlahBarisNormalisasi = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $kolom = $jumlahKolom[$j] > 0 ? $jumlahKolom[$j] : 1.0;
                $jumlahBarisNormalisasi += ((float) ($matriks[$i][$j] ?? 0.0)) / $kolom;
            }
            $bobotPrioritas[$i] = $jumlahBarisNormalisasi / $n;
        }

        $this->daftarBobot = $bobotPrioritas;
        if (!empty($bobotPrioritas)) {
            $this->bobot = $bobotPrioritas[0];
        }
    }

    public function simpanBobot(): bool
    {
        return !empty($this->daftarBobot);
    }

    public function getBobotList(): array
    {
        return $this->daftarBobot;
    }

    /**
     * Mengambil hasil ranking yang tersimpan/terhitung.
     */
    public function getHasilRanking(array $hasilRanking = []): array
    {
        return $hasilRanking;
    }
}