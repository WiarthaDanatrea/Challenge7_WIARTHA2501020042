<?php
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(int|float $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

function hargaSetelahDiskon(int|float $harga, int|float $diskon): int
{
    return (int) round($harga - ($harga * $diskon / 100));
}

function diskonBelanja(int|float $totalBelanja): int
{
    if ($totalBelanja >= 5000000) {
        return (int) round($totalBelanja * 0.05);
    } elseif ($totalBelanja >= 1000000) {
        return 50000;
    }
    return 0;
}

function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        $_SESSION["tujuan_setelah_login"] = "keranjang.php";
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

function jumlahJenisProduk(): int
{
    return count($_SESSION["keranjang"] ?? []);
}

function cekTimeoutSession(int $batasDetik = 900): void
{
    if (isset($_SESSION["pengguna"])) {
        $sekarang = time();
        if (isset($_SESSION["aktivitas_terakhir"]) && ($sekarang - $_SESSION["aktivitas_terakhir"]) > $batasDetik) {
            $_SESSION = [];
            session_destroy();
            session_start();
            aturFlash("Sesi Anda berakhir karena tidak aktif selama 15 menit. Silakan login kembali.", "gagal");
            pindahKe("login.php");
        }
        $_SESSION["aktivitas_terakhir"] = $sekarang;
    }
}