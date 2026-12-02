<?php

class MatriksPerbandingan
{
    private int $matriksId;
    private int $kriteria1Id;
    private int $kriteria2Id;
    private float $nilai; // Skala 1 - 9 atau kebalikannya (1/n)
    private array $matriks = [];

    public function __construct(
        int $matriksId = 0,
        int $kriteria1Id = 0,
        int $kriteria2Id = 0,
        float $nilai = 1.0
    ) {
        $this->matriksId = $matriksId;
        $this->kriteria1Id = $kriteria1Id;
        $this->kriteria2Id = $kriteria2Id;
        $this->nilai = $nilai;
    }

    /**
     * Mengisi nilai perbandingan antar dua kriteria (skala 1 sampai 9).
     */
    public function inputNilai(int $k1, int $k2, int $n): bool
    {
        if ($n < 1 || $n > 9 || $k1 <= 0 || $k2 <= 0) {
            return false;
        }

        $this->kriteria1Id = $k1;
        $this->kriteria2Id = $k2;
        $this->nilai = ($k1 === $k2) ? 1.0 : (float) $n;

        $this->matriks[$k1][$k2] = $this->nilai;
        $this->hitungKebalikan();

        return true;
    }

    /**
     * Mengisi nilai kebalikan secara otomatis pada pasangan (k2, k1).
     */
    public function hitungKebalikan(): void
    {
        if ($this->kriteria1Id > 0 && $this->kriteria2Id > 0 && $this->nilai > 0) {
            if ($this->kriteria1Id === $this->kriteria2Id) {
                $this->matriks[$this->kriteria1Id][$this->kriteria2Id] = 1.0;
            } else {
                $this->matriks[$this->kriteria2Id][$this->kriteria1Id] = 1.0 / $this->nilai;
            }
        }
    }

    public function simpan(): bool
    {
        return !empty($this->matriks);
    }

    public function getMatriks(): array
    {
        return $this->matriks;
    }
}