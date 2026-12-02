<?php

class HasilRanking
{
    private int $hasilId;
    private int $userId;
    private int $laptopId;
    private int $budget;
    private float $skor;
    private int $peringkat;
    private string $tanggal;
    private array $daftarHasil = [];

    public function __construct(
        int $hasilId = 0,
        int $userId = 0,
        int $laptopId = 0,
        int $budget = 0,
        float $skor = 0.0,
        int $peringkat = 0,
        string $tanggal = ''
    ) {
        $this->hasilId = $hasilId;
        $this->userId = $userId;
        $this->laptopId = $laptopId;
        $this->budget = $budget;
        $this->skor = $skor;
        $this->peringkat = $peringkat;
        $this->tanggal = $tanggal !== '' ? $tanggal : date('Y-m-d H:i:s');
    }

    public function getSkor(): float { return $this->skor; }
    public function getPeringkat(): int { return $this->peringkat; }

    /**
     * Menghitung skor AHP tiap kandidat laptop sesuai budget.
     *
     * @param Laptop[] $kandidatLaptop
     * @param array $nilaiKriteriaLaptop Format: [laptop_id => [kriteria_id => nilai_terbobot]]
     * @param array $bobotKriteria Format: [kriteria_id => bobot]
     */
    public function hitungSkor(int $budget, array $kandidatLaptop = [], array $nilaiKriteriaLaptop = [], array $bobotKriteria = []): void
    {
        $this->budget = $budget;
        $this->tanggal = date('Y-m-d H:i:s');
        $hasil = [];

        foreach ($kandidatLaptop as $laptop) {
            if (!($laptop instanceof Laptop) || $laptop->getHarga() > $budget) {
                continue;
            }

            $idLaptop = $laptop->getLaptopId();
            $totalSkor = 0.0;

            foreach ($bobotKriteria as $idKriteria => $bobot) {
                $nilai = (float) ($nilaiKriteriaLaptop[$idLaptop][$idKriteria] ?? 0.0);
                $totalSkor += $nilai * (float) $bobot;
            }

            $hasil[] = [
                'user_id'   => $this->userId,
                'laptop_id' => $idLaptop,
                'laptop'    => $laptop,
                'budget'    => $budget,
                'skor'      => round($totalSkor, 4),
                'peringkat' => 0,
                'tanggal'   => $this->tanggal,
            ];
        }

        $this->daftarHasil = $hasil;
    }

    /**
     * Mengurutkan daftar hasil dari skor AHP tertinggi dan menetapkan peringkat 1, 2, 3, ...
     */
    public function urutkan(): array
    {
        usort($this->daftarHasil, fn($a, $b) => $b['skor'] <=> $a['skor']);

        foreach ($this->daftarHasil as $index => &$item) {
            $item['peringkat'] = $index + 1;
        }
        unset($item);

        if (!empty($this->daftarHasil)) {
            $this->laptopId = $this->daftarHasil[0]['laptop_id'];
            $this->skor = $this->daftarHasil[0]['skor'];
            $this->peringkat = $this->daftarHasil[0]['peringkat'];
        }

        return $this->daftarHasil;
    }
}