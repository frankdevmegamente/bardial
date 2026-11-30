<?php
/**
 * URL helpers compartidos.
 *
 * En algunos servidores includes/config.php ya define estas funciones;
 * en local solo define las constantes de BD. Por eso se declaran con
 * function_exists() para evitar redeclaraciones.
 */

if (!function_exists('siteBaseUrl')) {
    function siteBaseUrl(): string
    {
        static $base = null;
        if ($base !== null) {
            return $base;
        }

        $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '.'));
        $appRoot = str_replace('\\', '/', dirname(__DIR__));

        if ($docRoot && strpos($appRoot, $docRoot) === 0) {
            $rel = substr($appRoot, strlen($docRoot));
        } else {
            $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
            $rel = rtrim(str_replace(basename($script), '', $script), '/');
        }

        $rel = trim($rel, '/');
        $base = $rel === ''
            ? ''
            : '/' . implode('/', array_map('rawurlencode', explode('/', $rel)));
        return $base;
    }
}

if (!function_exists('siteAbsoluteUrl')) {
    function siteAbsoluteUrl(): string
    {
        static $abs = null;
        if ($abs !== null) {
            return $abs;
        }

        if (defined('SITE_URL') && SITE_URL !== '') {
            $abs = rtrim(SITE_URL, '/');
        } else {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
                $scheme = 'https';
            }
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $abs = $scheme . '://' . $host . siteBaseUrl();
        }
        return $abs;
    }
}

if (!function_exists('propertyAbsoluteUrl')) {
    function propertyAbsoluteUrl(int $id): string
    {
        return siteAbsoluteUrl() . '/detalles.php?id=' . $id;
    }
}

if (!function_exists('assetUrl')) {
    function assetUrl(string $path): string
    {
        $path = trim($path);
        if ($path === '' || preg_match('#^https?://#i', $path) || strpos($path, 'data:') === 0) {
            return $path;
        }
        $path = ltrim($path, '/');
        return siteBaseUrl() . '/' . $path;
    }
}

if (!function_exists('propertyImgUrl')) {
    function propertyImgUrl($img): string
    {
        return assetUrl((string)($img ?? ''));
    }
}
