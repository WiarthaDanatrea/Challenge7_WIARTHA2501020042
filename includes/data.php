<?php
$namaToko = "Executor Computer";

$produkDefault = [
    "PC-OFF1" => [
        "nama"   => "Paket PC Office Core i5 Gen 10 + Monitor 22\"",
        "harga"  => 4850000,
        "diskon" => 10,
        "stok"   => 4,
        "ikon"   => "🖥️",
    ],
    "PC-GAM1" => [
        "nama"   => "Rakitan Gaming Ryzen 5 5600 + RTX 3060 12GB",
        "harga"  => 11500000,
        "diskon" => 5,
        "stok"   => 2,
        "ikon"   => "🎮",
    ],
    "SSD-512" => [
        "nama"   => "SSD NVMe Gen4 512GB High Speed",
        "harga"  => 650000,
        "diskon" => 0,
        "stok"   => 8,
        "ikon"   => "💾",
    ],
    "RAM-16G" => [
        "nama"   => "RAM DDR4 16GB (2x8GB) 3200MHz RGB",
        "harga"  => 780000,
        "diskon" => 5,
        "stok"   => 5,
        "ikon"   => "⚡",
    ],
    "KB-MECH" => [
        "nama"   => "Mechanical Keyboard Wireless 75% Hot-Swap",
        "harga"  => 550000,
        "diskon" => 10,
        "stok"   => 3,
        "ikon"   => "⌨️",
    ],
    "MS-PRO" => [
        "nama"   => "Mouse Gaming Wireless Lightweight 60g",
        "harga"  => 420000,
        "diskon" => 0,
        "stok"   => 0,
        "ikon"   => "🖱️",
    ],
];

if (!isset($_SESSION["stok_produk"])) {
    $_SESSION["stok_produk"] = $produkDefault;
}

$produk = &$_SESSION["stok_produk"];

$pengguna = [
    "wiartha" => [
        "nama"     => "Wiartha Danatrea",
        "password" => password_hash("executor123", PASSWORD_DEFAULT),
    ],
    "admin" => [
        "nama"     => "Admin Executor",
        "password" => password_hash("rahasia123", PASSWORD_DEFAULT),
    ],
    "ayu" => [
        "nama"     => "Putu Ayu",
        "password" => password_hash("pembeli123", PASSWORD_DEFAULT),
    ],
];