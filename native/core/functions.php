<?php

// ─── URL helpers ──────────────────────────────────────────────────────────────

function base_url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

function url(string $path = ''): string
{
    return base_url($path);
}

// ─── Output helpers ───────────────────────────────────────────────────────────

function esc(?string $str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function view(string $template, array $data = [], bool $withLayout = true): void
{
    extract($data);

    if ($withLayout) {
        ob_start();
        require BASE_PATH . '/views/' . $template . '.php';
        $content = ob_get_clean();
        require BASE_PATH . '/views/layouts/main.php';
    } else {
        require BASE_PATH . '/views/' . $template . '.php';
    }
}

// ─── Redirect ─────────────────────────────────────────────────────────────────

function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

// ─── Flash messages ───────────────────────────────────────────────────────────

function setFlash(string $key, string $message): void
{
    $_SESSION['_flash'][$key] = $message;
}

function getFlash(string $key): ?string
{
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function hasFlash(string $key): bool
{
    return isset($_SESSION['_flash'][$key]);
}

// ─── Old input ────────────────────────────────────────────────────────────────

function setOld(array $data): void
{
    $_SESSION['_old'] = $data;
}

function old(string $key, mixed $default = ''): string
{
    $value = $_SESSION['_old'][$key] ?? $default;
    unset($_SESSION['_old'][$key]);
    return esc((string)$value);
}

function clearOld(): void
{
    unset($_SESSION['_old']);
}

// ─── Auth ─────────────────────────────────────────────────────────────────────

function isLoggedIn(): bool
{
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function requireAuth(): void
{
    if (! isLoggedIn()) {
        setFlash('error', 'Silakan login terlebih dahulu');
        redirect('login');
    }
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isAdmin(): bool
{
    return (currentUser()['role'] ?? '') === 'admin';
}

// ─── CSRF (sederhana) ─────────────────────────────────────────────────────────

function csrfToken(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . csrfToken() . '">';
}

function verifyCsrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (! hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die('<h1>403 - CSRF token mismatch</h1>');
    }
}
