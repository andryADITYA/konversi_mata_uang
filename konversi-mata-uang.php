<!DOCTYPE html>
<html>

<head>
    <title>Konversi Mata Uang ke Rupiah</title>
</head>

<body>
    <h2>Konversi Mata Uang Asing ke Rupiah</h2>

    <?php
    $rate = [
        'usd' => 14367,
        'jpy' => 1192,
        'cny' => 2262,
        'krw' => 11.87,
        'myr' => 3416,
        'sgd' => 10621,
        'gbp' => 19074,
        'eur' => 15891
    ];

    $jumlahMataUang = [
        'usd' => 8,
        'jpy' => 7,
        'cny' => 10,
        'krw' => 5000,
        'myr' => 3,
        'sgd' => 2,
        'gbp' => 5,
        'eur' => 4
    ];

    function konversiKeRupiah($jumlah, $mataUang, $rate)
    {
        if (isset($rate[$mataUang])) {
            $hasil = $jumlah * $rate[$mataUang];
            return number_format($hasil, 0, ',', '.');
        } else {
            return "Mata uang tidak dikenal.";
        }
    }

    foreach ($jumlahMataUang as $kode => $jumlah) {
        $hasil = konversiKeRupiah($jumlah, $kode, $rate);
        echo "$jumlah $kode dikonversi menjadi Rp $hasil<br>";
    }
    ?>
</body>

</html>