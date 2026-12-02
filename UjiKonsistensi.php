<?php

class UjiKonsistensi
{
    private int $ujiId;
    private float $lambdaMax = 0.0;
    private float $ci = 0.0;
    private float $cr = 0.0;
    private float $ri = 0.0;
    private bool $konsisten = false;

    // Tabel Random Index (RI) standar Saaty untuk ukuran matriks n = 1..10
    private const RI_TABLE = [
        1  => 0.00,
        2  => 0.00,
        3  => 0.58,
        4  => 0.90,
        5  => 1.12,
        6  => 1.24,
        7  => 1.32,
        8  => 1.41,
        9  => 1.45,
        10 => 1.49,
    ];

    public function __construct(int $ujiId = 0)
    {
        $this->ujiId = $ujiId;
    }

    public function getUjiId(): int { return $this->ujiId; }
    public function getCi(): float { return $this->ci; }
    public function getCr(): float { return $this->cr; }
    public function getRi(): float { return $this->ri; }

    /**
     * Menghitung lambda_max dari matriks perbandingan berpasangan dan vektor bobot prioritas.
     *
     * @param array[] $matriks Matriks n x n
     * @param float[] $bobot Array bobot kriteria berukuran n
     */
    public function hitungLambdaMax(array $matriks = [], array $bobot = []): float
    {
        $n = count($bobot);
        if ($n === 0 || count($matriks) !== $n) {
            $this->lambdaMax = 0.0;
            return $this->lambdaMax;
        }

        $jumlahTertimbang = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $totalBaris = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $totalBaris += ($matriks[$i][$j] ?? 0.0) * ($bobot[$j] ?? 0.0);
            }
            if (($bobot[$i] ?? 0.0) > 0) {
                $jumlahTertimbang += $totalBaris / $bobot[$i];
            }
        }

        $this->lambdaMax = $jumlahTertimbang / $n;
        return $this->lambdaMax;
    }

    /**
     * CI = (lambda_max - n) / (n - 1)
     */
    public function hitungCI(int $n = 0): float
    {
        if ($n <= 2) {
            $this->ci = 0.0;
            return $this->ci;
        }

        $this->ci = ($this->lambdaMax - $n) / ($n - 1);
        return $this->ci;
    }

    /**
     * CR = CI / RI
     */
    public function hitungCR(int $n = 0): float
    {
        $this->ri = self::RI_TABLE[$n] ?? 0.90;

        if ($this->ri <= 0.0) {
            $this->cr = 0.0;
            return $this->cr;
        }

        $this->cr = $this->ci / $this->ri;
        return $this->cr;
    }

    /**
     * Matriks konsisten jika CR <= 0.1.
     */
    public function cekKonsistensi(): bool
    {
        $this->konsisten = ($this->cr <= 0.1);
        return $this->konsisten;
    }
}