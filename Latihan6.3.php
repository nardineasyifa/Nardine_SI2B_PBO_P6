<?php
class KonversiSuhu {
    public $celsius;

    // Constructor untuk set nilai suhu
    function __construct($celsius) {
        $this->celsius = $celsius;
    }

    // Fungsi untuk menghitung konversi
    function hitung() {
        // Deklarasi array jenis suhu
        $konversi = ["celsius", "reamur", "fahrenheit", "kelvin"];

        echo "<h2>Konversi Suhu dari Celcius</h2>";

        // Perulangan untuk cetak semua hasil konversi
        foreach ($konversi as $jenis) {
            if ($jenis == "celsius") {
                $hasil = $this->celsius;
                echo "Suhu dalam Celsius = $hasil derajat<br>";
            } elseif ($jenis == "reamur") {
                $hasil = (4/5) * $this->celsius;
                echo "Suhu dalam Reamur = $hasil derajat<br>";
            } elseif ($jenis == "fahrenheit") {
                $hasil = (9/5) * $this->celsius + 32;
                echo "Suhu dalam Fahrenheit = $hasil derajat<br>";
            } elseif ($jenis == "kelvin") {
                $hasil = $this->celsius + 273.15;
                echo "Suhu dalam Kelvin = $hasil derajat<br>";
            }
        }

        echo "<br>Sekian konversi suhu yang bisa dilakukan";
    }
}

// Ambil input dari GET, default = 36
$celsius = isset($_GET['celsius']) ? $_GET['celsius'] : 36;

// Buat objek
$suhu = new KonversiSuhu($celsius);
$suhu->hitung();
?>
