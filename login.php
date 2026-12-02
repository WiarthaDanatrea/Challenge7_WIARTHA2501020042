<?php
require_once __DIR__ . '/includes/awal.php';

if (isset($_SESSION["pengguna"])) {
    pindahKe("index.php");
}

$judulHalaman = "Login";
$halamanAktif = "login.php";
$error        = "";
$username     = $_COOKIE["ingat_username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $akun     = $pengguna[$username] ?? null;

    if ($akun !== null && password_verify($password, $akun["password"])) {
        session_regenerate_id(true);

        $_SESSION["pengguna"] = [
            "username" => $username,
            "nama"     => $akun["nama"],
        ];
        $_SESSION["aktivitas_terakhir"] = time();

        if (isset($_POST["ingat"])) {
            setcookie("ingat_username", $username, time() + 60 * 60 * 24 * 30, "/");
        } else {
            setcookie("ingat_username", "", time() - 3600, "/");
        }

        $tujuan = $_SESSION["tujuan_setelah_login"] ?? "index.php";
        unset($_SESSION["tujuan_setelah_login"]);

        aturFlash("Selamat datang, " . $akun["nama"] . "!");
        pindahKe($tujuan);
    }

    $error = "Username atau password salah.";
}

require __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-xl shadow p-6 max-w-sm mx-auto">
    <h1 class="text-2xl font-bold mb-4">Login</h1>

    <?php if ($error !== ""): ?>
        <p class="bg-red-50 text-red-700 border border-red-200 rounded-lg p-3 mb-4 text-sm"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="login.php" method="post" class="space-y-4">
        <div>
            <label for="username" class="block font-semibold mb-1 text-sm">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-blue-600">
        </div>
        <div>
            <label for="password" class="block font-semibold mb-1 text-sm">Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-blue-600">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
            <input type="checkbox" name="ingat" <?= isset($_COOKIE["ingat_username"]) ? "checked" : "" ?>>
            Ingat username saya
        </label>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg cursor-pointer">
            Masuk
        </button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>