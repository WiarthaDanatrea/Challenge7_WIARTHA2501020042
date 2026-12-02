<?php
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";
$keranjang    = $_SESSION["keranjang"] ?? [];
$totalBelanja = 0;

foreach ($keranjang as $kode => $jumlah) {
    $totalBelanja += hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]) * $jumlah;
}

$potongan   = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;

$nota = $_SESSION["nota_terakhir"] ?? null;
unset($_SESSION["nota_terakhir"]);

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

<?php if ($nota !== null): ?>
    <div class="bg-white rounded-xl shadow border border-green-200 p-6 max-w-2xl mb-8">
        <div class="flex justify-between items-start border-b pb-4 mb-4">
            <div>
                <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded">CHECKOUT BERHASIL</span>
                <h2 class="text-xl font-bold mt-2">Nota — <?= e($namaToko) ?></h2>
                <p class="text-sm text-slate-500">No. Nota: <?= e($nota["nomor"]) ?> &bull; <?= e($nota["tanggal"]) ?></p>
            </div>
            <div class="text-right text-sm">
                <p class="text-slate-500">Pelanggan:</p>
                <p class="font-semibold"><?= e($nota["pembeli"]) ?></p>
            </div>
        </div>

        <table class="w-full text-left text-sm mb-4">
            <thead>
                <tr class="border-b text-slate-500">
                    <th class="py-2">Produk</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($nota["items"] as $item): ?>
                    <tr class="border-b">
                        <td class="py-2"><?= $item["ikon"] ?> <?= e($item["nama"]) ?></td>
                        <td class="text-center"><?= $item["jumlah"] ?></td>
                        <td class="text-right"><?= formatRupiah($item["harga"]) ?></td>
                        <td class="text-right font-medium"><?= formatRupiah($item["subtotal"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="space-y-1 text-sm">
            <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($nota["totalBelanja"]) ?></span></p>
            <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($nota["potongan"]) ?></span></p>
            <p class="flex justify-between text-lg font-bold border-t pt-2 mt-2"><span>Total bayar</span><span class="text-blue-700"><?= formatRupiah($nota["totalBayar"]) ?></span></p>
        </div>

        <div class="mt-6">
            <a href="index.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Kembali ke Katalog
            </a>
        </div>
    </div>
<?php endif; ?>

<?php if (count($keranjang) === 0): ?>

    <?php if ($nota === null): ?>
        <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
            <p class="mb-3">Keranjang masih kosong.</p>
            <a href="index.php" class="text-blue-600 underline">Lihat katalog</a>
        </div>
    <?php endif; ?>

<?php else: ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <div class="flex flex-wrap justify-between items-center bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 mb-4 text-sm">
            <span>Jenis item berbeda: <strong><?= jumlahJenisProduk() ?></strong></span>
            <span>Total barang: <strong><?= jumlahDiKeranjang() ?></strong></span>
        </div>

        <table class="w-full text-left">
            <tr class="border-b text-sm text-slate-500">
                <th class="py-2">Produk</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($keranjang as $kode => $jumlah): ?>
                <?php $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]); ?>
                <tr class="border-b">
                    <td class="py-2"><?= $produk[$kode]["ikon"] ?> <?= e($produk[$kode]["nama"]) ?></td>
                    <td class="text-center">
                        <form action="keranjang-aksi.php" method="post" class="inline-flex items-center gap-2">
                            <input type="hidden" name="kode" value="<?= e($kode) ?>">
                            <button name="aksi" value="kurangi" class="px-2 bg-slate-200 rounded cursor-pointer">-</button>
                            <?= $jumlah ?>
                            <button name="aksi" value="tambah" class="px-2 bg-slate-200 rounded cursor-pointer">+</button>
                        </form>
                    </td>
                    <td class="text-right"><?= formatRupiah($hargaAkhir * $jumlah) ?></td>
                    <td class="text-right">
                        <form action="keranjang-aksi.php" method="post">
                            <input type="hidden" name="kode" value="<?= e($kode) ?>">
                            <button name="aksi" value="hapus" class="text-red-600 text-sm pl-3 cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="mt-4 space-y-1">
            <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($totalBelanja) ?></span></p>
            <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($potongan) ?></span></p>
            <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($totalBayar) ?></span></p>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t pt-4">
            <form action="keranjang-aksi.php" method="post">
                <button name="aksi" value="kosongkan" class="text-sm text-slate-500 underline cursor-pointer">Kosongkan keranjang</button>
            </form>

            <form action="keranjang-aksi.php" method="post">
                <button name="aksi" value="checkout" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg cursor-pointer">
                    Checkout
                </button>
            </form>
        </div>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>