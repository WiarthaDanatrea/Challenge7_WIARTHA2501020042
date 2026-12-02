<?php
require_once __DIR__ . '/includes/awal.php';

$judulHalaman = "Katalog";
$halamanAktif = "index.php";

require __DIR__ . '/includes/header.php';
?>

<div class="flex flex-wrap items-center justify-between gap-2 mb-6">
    <h1 class="text-3xl font-bold">Katalog Produk</h1>
    <span class="text-sm text-slate-500"><?= e($namaToko) ?></span>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($produk as $kode => $item): ?>
        <?php $hargaAkhir = hargaSetelahDiskon($item["harga"], $item["diskon"]); ?>
        <article class="bg-white rounded-xl shadow overflow-hidden flex flex-col">
            <div class="bg-slate-50 text-6xl text-center py-8 relative">
                <?= $item["ikon"] ?>
                <?php if ($item["diskon"] > 0): ?>
                    <span class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                        Diskon <?= $item["diskon"] ?>%
                    </span>
                <?php endif; ?>
            </div>
            <div class="p-4 flex flex-col flex-1">
                <h2 class="font-semibold text-lg mb-1"><?= e($item["nama"]) ?></h2>
                <p class="text-xs text-slate-500 mb-3">Stok: <?= $item["stok"] ?></p>

                <?php if ($item["diskon"] > 0): ?>
                    <p class="text-xs text-slate-400 line-through"><?= formatRupiah($item["harga"]) ?></p>
                <?php endif; ?>
                <p class="text-xl font-bold text-blue-700 mb-4"><?= formatRupiah($hargaAkhir) ?></p>

                <?php if ($item["stok"] > 0): ?>
                    <form action="keranjang-aksi.php" method="post" class="mt-auto">
                        <input type="hidden" name="kode" value="<?= e($kode) ?>">
                        <button name="aksi" value="tambah" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg cursor-pointer">
                            + Keranjang
                        </button>
                    </form>
                <?php else: ?>
                    <p class="mt-auto text-center text-red-600 font-semibold py-2 bg-red-50 rounded-lg">Stok Habis</p>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>