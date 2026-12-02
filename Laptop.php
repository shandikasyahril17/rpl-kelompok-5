<?php

class Laptop
{
    private int $laptopId;
    private string $nama;
    private string $merek;
    private int $harga;
    private string $prosesor;
    private string $gpu;
    private string $ram;
    private string $penyimpanan;
    private string $layar;

    public function __construct(
        int $laptopId = 0,
        string $nama = '',
        string $merek = '',
        int $harga = 0,
        string $prosesor = '',
        string $gpu = '',
        string $ram = '',
        string $penyimpanan = '',
        string $layar = ''
    ) {
        $this->laptopId = $laptopId;
        $this->nama = $nama;
        $this->merek = $merek;
        $this->harga = $harga;
        $this->prosesor = $prosesor;
        $this->gpu = $gpu;
        $this->ram = $ram;
        $this->penyimpanan = $penyimpanan;
        $this->layar = $layar;
    }

    public function getLaptopId(): int { return $this->laptopId; }
    public function getNama(): string { return $this->nama; }
    public function getMerek(): string { return $this->merek; }
    public function getHarga(): int { return $this->harga; }
    public function getProsesor(): string { return $this->prosesor; }
    public function getGpu(): string { return $this->gpu; }
    public function getRam(): string { return $this->ram; }
    public function getPenyimpanan(): string { return $this->penyimpanan; }
    public function getLayar(): string { return $this->layar; }

    /**
     * Menambah data laptop dan mengembalikan objek Laptop baru.
     */
    public function tambah(array $data): Laptop
    {
        $newId = $data['laptop_id'] ?? 1;
        return new Laptop(
            (int) $newId,
            (string) ($data['nama'] ?? ''),
            (string) ($data['merek'] ?? ''),
            (int) ($data['harga'] ?? 0),
            (string) ($data['prosesor'] ?? ''),
            (string) ($data['gpu'] ?? ''),
            (string) ($data['ram'] ?? ''),
            (string) ($data['penyimpanan'] ?? ''),
            (string) ($data['layar'] ?? '')
        );
    }

    /**
     * Mengubah data atribut laptop saat ini.
     */
    public function ubah(array $data): bool
    {
        if (empty($data['nama']) || empty($data['merek']) || (($data['harga'] ?? 0) <= 0)) {
            return false;
        }

        $this->nama = (string) $data['nama'];
        $this->merek = (string) $data['merek'];
        $this->harga = (int) $data['harga'];
        $this->prosesor = (string) ($data['prosesor'] ?? $this->prosesor);
        $this->gpu = (string) ($data['gpu'] ?? $this->gpu);
        $this->ram = (string) ($data['ram'] ?? $this->ram);
        $this->penyimpanan = (string) ($data['penyimpanan'] ?? $this->penyimpanan);
        $this->layar = (string) ($data['layar'] ?? $this->layar);

        return true;
    }

    public function hapus(int $id): bool
    {
        return $id > 0 && $this->laptopId === $id;
    }

    /**
     * Mengambil seluruh data laptop (List/array of Laptop).
     * @return Laptop[]
     */
    public function getAll(array $daftarLaptop = []): array
    {
        return $daftarLaptop;
    }

    public function getDetail(int $id, array $daftarLaptop = []): ?Laptop
    {
        foreach ($daftarLaptop as $laptop) {
            if ($laptop instanceof Laptop && $laptop->getLaptopId() === $id) {
                return $laptop;
            }
        }
        return null;
    }

    /**
     * Menyaring laptop dengan harga <= budget ($b).
     * @param Laptop[] $daftarLaptop
     * @return Laptop[]
     */
    public function getByBudget(int $b, array $daftarLaptop = []): array
    {
        if ($b <= 0) {
            return [];
        }

        return array_values(array_filter(
            $daftarLaptop,
            fn($laptop) => $laptop instanceof Laptop && $laptop->getHarga() <= $b
        ));
    }
}