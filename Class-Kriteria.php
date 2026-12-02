<?php

class Kriteria
{
    private int $kriteriaId;
    private string $nama;
    private string $jenis; // 'benefit' atau 'cost'

    public function __construct(int $kriteriaId = 0, string $nama = '', string $jenis = 'benefit')
    {
        $this->kriteriaId = $kriteriaId;
        $this->nama = $nama;
        $this->jenis = strtolower($jenis);
    }

    public function getKriteriaId(): int { return $this->kriteriaId; }
    public function getNama(): string { return $this->nama; }
    public function getJenis(): string { return $this->jenis; }

    public function tambah(array $data): Kriteria
    {
        $jenis = strtolower($data['jenis'] ?? 'benefit');
        if (!in_array($jenis, ['benefit', 'cost'], true)) {
            $jenis = 'benefit';
        }

        return new Kriteria(
            (int) ($data['kriteria_id'] ?? 1),
            (string) ($data['nama'] ?? ''),
            $jenis
        );
    }

    public function ubah(array $data): bool
    {
        $nama = trim((string) ($data['nama'] ?? ''));
        $jenis = strtolower((string) ($data['jenis'] ?? ''));

        if ($nama === '' || !in_array($jenis, ['benefit', 'cost'], true)) {
            return false;
        }

        $this->nama = $nama;
        $this->jenis = $jenis;
        return true;
    }

    public function hapus(int $id): bool
    {
        return $id > 0 && $this->kriteriaId === $id;
    }

    /**
     * @return Kriteria[]
     */
    public function getAll(array $daftarKriteria = []): array
    {
        return $daftarKriteria;
    }
}