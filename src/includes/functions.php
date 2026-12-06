<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
date_default_timezone_set('Asia/Jakarta');
const DENDA_PER_HARI = 1000;

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function login_required() { if (empty($_SESSION['user'])) { header('Location: login.php'); exit; } }
function roles(array $r) {
    login_required();
    if (!in_array($_SESSION['user']['role'], $r, true)) { http_response_code(403); exit('Akses ditolak'); }
}
function flash($m, $t = 'success') { $_SESSION['flash'] = [$m, $t]; }
function msg() {
    if (isset($_SESSION['flash'])) {
        [$m, $t] = $_SESSION['flash'];
        echo '<div class="alert alert-' . e($t) . '">' . e($m) . '</div>';
        unset($_SESSION['flash']);
    }
}
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field() { return '<input type="hidden" name="_t" value="' . csrf() . '">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf(), $_POST['_t'] ?? '')) {
    http_response_code(419); exit('Token tidak valid. Muat ulang halaman lalu coba lagi.');
}
function rupiah($n) { return 'Rp' . number_format((int)$n, 0, ',', '.'); }
function tgl($d) { return $d ? date('d M Y', strtotime($d)) : '-'; }
function hari_telat($tempo, $sampai = null) {
    $sampai = $sampai ?: date('Y-m-d');
    return max(0, (int)floor((strtotime($sampai) - strtotime($tempo)) / 86400));
}
function cover_style($id) { $h = ($id * 47) % 360; return "background:linear-gradient(135deg,hsl($h 65% 52%),hsl(" . (($h + 40) % 360) . " 70% 38%))"; }
function scalar($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s->fetchColumn(); }
