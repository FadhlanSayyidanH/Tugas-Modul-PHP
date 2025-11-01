<?php
    $jumlah = $_POST['jumlahBarang'] ?? 0;
    $metode = $_POST['metodeBayar'] ?? '';
    $harga = $_POST['hargaBarang'] ?? 0;

    $totalHarga = $jumlah * $harga;

    // Logika diskon
    if ($jumlah > 20 && $metode == "Kredit") {
        $diskonPersen = 5;
    } elseif ($jumlah > 5 || $metode == "Cash") {
        $diskonPersen = 12;
    } else {
        $diskonPersen = 0;
    }

    $diskon = ($diskonPersen / 100) * $totalHarga;
    $totalBayar = $totalHarga - $diskon;

    echo json_encode([
        "status" => "ok",
        "totalHarga" => $totalHarga,
        "diskon" => $diskon,
        "totalBayar" => $totalBayar
    ]);
?>
