<?php
// File ini dipanggil PERTAMA KALI oleh setiap halaman.
session_start();

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';

// Cek otomatis logout jika tidak aktif selama 15 menit (Tantangan 5)
cekTimeoutSession(900);