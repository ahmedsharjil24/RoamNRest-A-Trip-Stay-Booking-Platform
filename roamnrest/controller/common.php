<?php
// STUB (Sharjil's file): e(), redirect, flash, current_user, require_role, CSRF.
// Rakib's helpers at the bottom (money, badges, api_json) can stay in a separate file when merging.
require_once __DIR__ . '/../model/dbModel.php';

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($page) { header('Location: ' . $page); exit; }
function flash($message, $type = 'ok') { $_SESSION['flash'] = ['m' => $message, 't' => $type]; }
function take_flash() { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

// Re-checks the user in the database on every request: blocked/pending accounts lose the session at the next click.
function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    $user = db_one('SELECT * FROM users WHERE user_id = ?', 'i', [$_SESSION['user_id']]);
    if (!$user || $user['status'] !== 'active') { unset($_SESSION['user_id'], $_SESSION['role']); return null; }
    $_SESSION['role'] = $user['role'];
    return $user;
}
function require_role($roles) {
    $user = current_user();
    if (!$user || !in_array($user['role'], (array)$roles, true)) redirect('login.php');
    return $user;
}
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function check_csrf() {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Invalid form token. Please reload the page.');
    }
}

// ---------- Rakib's small helpers ----------
function money($n) { $n = (float)$n; return '৳' . number_format($n, $n == floor($n) ? 0 : 2); }
function page_no() { return max(1, (int)($_GET['page'] ?? 1)); }
function badge($text, $type = 'gray') { return '<span class="b b-' . e($type) . '">' . e($text) . '</span>'; }
function pay_badge($status) {
    $map = ['unpaid' => ['Unpaid', 'warn'], 'paid' => ['Paid', 'ok'], 'refund_due' => ['Refund due', 'info'], 'refunded' => ['Refunded', 'gray']];
    $m = $map[$status] ?? [$status, 'gray'];
    return badge($m[0], $m[1]);
}
function api_json($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data);
    exit;
}
