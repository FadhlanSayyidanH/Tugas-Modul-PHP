<?php
    $barang = [
        "A001" => ["nama" => "Mouse", "harga" => 5000000],
        "A002" => ["nama"=> "Headphone", "harga" => 750000],
        "A003" => ["nama" => "CPU", "harga" => 2300000]
    ];

    if (isset($_POST['kodeBarang'])) {
        $kode = strtoupper(trim($_POST['kodeBarang']));

        if (isset($barang[$kode])) {
            echo json_encode([
                "status" => "ok",
                "nama" => $barang[$kode]['nama'],
                "harga" => $barang[$kode]['harga']
            ]);
        } else {
            echo json_encode(["status" => "not_found"]);
        }
    }
?>