<?php

class Belanja {
    public $nama_barang;
    public $jumlah;
    public $harga;
    public $total;

    public function __destruct() {
        echo "Destructor : Data Belanja '$this->nama_barang' dihapus.\n";
    }

    public function __construct($nama_barang, $jumlah, $harga) {
        $this->nama_barang = $nama_barang;
        $this->jumlah = $jumlah;
        $this->harga = $harga;
        $this->total = $harga * $jumlah;
        echo "Constructor : Data Belanja '$this->nama_barang' dibuat.\n";
    }

    function getInfo() {
        return $this->nama_barang . " (" . $this->harga . " x " . $this->jumlah . ") = " . $this->total;
    }

    function get_nama_barang() {
        return $this->nama_barang;
    }

    function get_jumlah() {
        return $this->jumlah;
    }

    function get_harga() {
        return $this->harga;
    }
}

echo "Masukkan jumlah barang belanja yang dibeli: ";
$jml = (int)trim(fgets(STDIN));

$barang = [];
$totalBelanja = 0;

for ($i = 1; $i <= $jml; $i++) {
    echo "\nBarang ke-$i\n";
    echo "Nama barang: ";
    $namaBarang = trim(fgets(STDIN));

    echo "Harga Satuan: ";
    $harga = (int)trim(fgets(STDIN));

    echo "Jumlah: ";
    $jumlah = (int)trim(fgets(STDIN));

    $mie = new Belanja($namaBarang, $jumlah, $harga);
    $barang[] = $mie;
    $totalBelanja += $mie->total;
}

echo "\n---------- Daftar Belanja ----------\n";
foreach ($barang as $item) {
    echo $item->getInfo() . "\n";
}

echo "------------------------------------\n";
echo "Total Belanja adalah : " . $totalBelanja . "\n";
?>