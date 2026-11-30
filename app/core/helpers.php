<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function base_url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(Controller::csrfToken()) . '">';
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function get_initials(string $fullName): string
{
    $words = preg_split('/\s+/', trim($fullName), -1, PREG_SPLIT_NO_EMPTY);
    if (!$words) {
        return 'SV';
    }
    return mb_strtoupper(mb_substr(end($words), 0, 1, 'UTF-8'), 'UTF-8');
}

function format_price_or_exchange(?float $price, string $hinhThuc = 'trao_doi'): string
{
    if ($hinhThuc === 'tang') {
        return 'Tặng';
    }
    if ($price !== null && $price > 0) {
        return number_format($price, 0, ',', '.') . 'đ';
    }
    return $hinhThuc === 'ban' ? 'Liên hệ' : 'Trao đổi';
}