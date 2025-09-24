<?php

class Karyawan {
    private $nama;
    private $golongan;
    private $totalLembur;
    private $gajiPokok;
    private $totalGaji;

    // Constructor
    public function __construct($nama, $golongan, $totalLembur) {
        $this->nama = $nama;
        $this->golongan = $golongan;
        $this->totalLembur = $totalLembur;
        $this->gajiPokok = $this->getGajiPokok($golongan);
        $this->totalGaji = $this->gajiPokok + ($totalLembur * 15000);

        echo "Constructor : Data Karyawan '$this->nama' dibuat.\n";
    }

    // Destructor
    public function __destruct() {
        echo "Destructor : Data Karyawan '$this->nama' dihapus.\n";
    }

    // Setter & Getter
    public function setNama($nama) { $this->nama = $nama; }
    public function getNama() { return $this->nama; }

    public function setGolongan($golongan) { $this->golongan = $golongan; }
    public function getGolongan() { return $this->golongan; }

    public function setTotalLembur($totalLembur) { $this->totalLembur = $totalLembur; }
    public function getTotalLembur() { return $this->totalLembur; }

    public function getTotalGaji() { return $this->totalGaji; }

    // Method untuk menentukan gaji pokok berdasarkan golongan
    private function getGajiPokok($gol) {
        $dataGaji = [
            "Ib" => 1250000, "Ic" => 1300000, "Id" => 1350000,
            "IIa" => 2000000, "IIb" => 2100000, "IIc" => 2200000, "IId" => 2300000,
            "IIIa" => 2400000, "IIIb" => 2500000, "IIIc" => 2600000, "IIId" => 2700000,
            "IVa" => 2800000, "IVb" => 2900000, "IVc" => 3000000, "IVd" => 3100000
        ];

        if (isset($dataGaji[$gol])) {
            return $dataGaji[$gol];
        } else {
            return 0; // default kalau golongan tidak ditemukan
        }
    }

    // Info lengkap
    public function getInfo() {
        return str_pad($this->nama, 12) . " | " .
               str_pad($this->golongan, 6) . " | " .
               str_pad($this->totalLembur, 14) . " | Rp " .
               number_format($this->totalGaji, 0, ',', '.');
    }
}

// Input jumlah karyawan
echo "Masukkan jumlah karyawan: ";
$jml = (int)trim(fgets(STDIN));

$karyawan = [];

for ($i = 1; $i <= $jml; $i++) {
    echo "\nData Karyawan ke-$i\n";
    echo "Nama Karyawan: ";
    $nama = trim(fgets(STDIN));

    echo "Golongan: ";
    $gol = trim(fgets(STDIN));

    echo "Total Jam Lembur: ";
    $lembur = (int)trim(fgets(STDIN));

    $k = new Karyawan($nama, $gol, $lembur);
    $karyawan[] = $k;
}

// Output
echo "\n----------------- Daftar Gaji Karyawan -----------------\n";
echo str_pad("Nama", 12) . " | " . str_pad("Gol", 6) . " | " .
     str_pad("Total Lembur", 14) . " | Total Gaji\n";
echo "---------------------------------------------------------\n";

foreach ($karyawan as $k) {
    echo $k->getInfo() . "\n";
}

echo "---------------------------------------------------------\n";

?>
