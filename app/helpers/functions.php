<?php
// ============================================================
// ODE — Global Helper Functions
// ============================================================

function dd($data, $die = true): void {
    echo '<pre style="background:#1a1e25; color:#e8eaed; padding:12px; border-radius:6px; font-family:monospace;">';
    print_r($data);
    echo '</pre>';
    if ($die) die();
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function format_currency(float $amount, bool $withSymbol = true): string {
    $formatted = number_format($amount, 2);
    return $withSymbol ? '$' . $formatted : $formatted;
}

function format_date(string $date, string $format = 'M j, Y g:i A'): string {
    $timestamp = strtotime($date);
    return $timestamp ? date($format, $timestamp) : $date;
}

function truncate(string $str, int $length = 100, string $suffix = '...'): string {
    if (mb_strlen($str) <= $length) return $str;
    return mb_substr($str, 0, $length) . $suffix;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function flash(string $key, string $message): void {
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function is_authenticated(): bool {
    return isset($_SESSION['user_id']);
}

function current_user_id(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function current_user_name(): string {
    return $_SESSION['user_name'] ?? 'Guest';
}

function current_user_role(): string {
    return $_SESSION['user_role'] ?? 'viewer';
}

function is_admin(): bool {
    return current_user_role() === 'admin';
}

function slugify(string $text): string {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text ?: 'n-a';
}

function log_message(string $level, string $message, array $context = []): void {
    $logFile = LOGS_PATH . '/app.log';
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
    $entry = "[$timestamp] [$level] $message$contextStr" . PHP_EOL;
    error_log($entry, 3, $logFile);
}

function env(string $key, $default = null) {
    $value = getenv($key);
    if ($value === false) return $default;
    return $value;
}