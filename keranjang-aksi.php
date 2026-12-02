<?php
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

$aksiTanpaKode = ["kosongkan", "checkout"];

if (!in_array($aksi, $aksiTanpaKode, true) && !isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

$keranjang = $_SESSION["keranjang"] ?? [];

switch ($aksi) {
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    case "kurangi":
        if (isset($keranjang[$kode])) {
            $keranjang[$kode]--;
            if ($keranjang[$kode] <= 0) {
                unset($keranjang[$kode]);
                aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
            }
        }
        break;

    case "hapus":
        unset($keranjang[$kode]);
        aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;

    case "checkout":
        if (count($keranjang) === 0) {
            aturFlash("Keranjang masih kosong.", "gagal");
            pindahKe("keranjang.php");
        }

        $itemNota     = [];
        $totalBelanja = 0;

        foreach ($keranjang as $kodeItem => $qty) {
            if ($qty > $produk[$kodeItem]["stok"]) {
                aturFlash("Stok " . $produk[$kodeItem]["nama"] . " tidak mencukupi.", "gagal");
                pindahKe("keranjang.php");
            }

            $hargaSatuan = hargaSetelahDiskon($produk[$kodeItem]["harga"], $produk[$kodeItem]["diskon"]);
            $subtotal    = $hargaSatuan * $qty;
            $totalBelanja += $subtotal;

            $itemNota[] = [
                "nama"     => $produk[$kodeItem]["nama"],
                "ikon"     => $produk[$kodeItem]["ikon"],
                "jumlah"   => $qty,
                "harga"    => $hargaSatuan,
                "subtotal" => $subtotal,
            ];

            $produk[$kodeItem]["stok"] -= $qty;
        }

        $potongan   = diskonBelanja($totalBelanja);
        $totalBayar = $totalBelanja - $potongan;

        $_SESSION["nota_terakhir"] = [
            "nomor"        => "INV-" . date("Ymd-His"),
            "tanggal"      => date("d/m/Y H:i"),
            "pembeli"      => $_SESSION["pengguna"]["nama"],
            "items"        => $itemNota,
            "totalBelanja" => $totalBelanja,
            "potongan"     => $potongan,
            "totalBayar"   => $totalBayar,
        ];

        $keranjang = [];
        aturFlash("Checkout berhasil! Nota belanja telah dibuat.");
        break;
}

$_SESSION["keranjang"] = $keranjang;
pindahKe("keranjang.php");