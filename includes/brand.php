<?php
/**
 * Configuración única de marca para piezas generadas (lona, QR, etc.).
 * Cambiar estos valores aquí propaga el teléfono, correo y eslogan a la lona.
 */
define('BARDIAL_BRAND_NAME', 'BARDIAL');
define('BARDIAL_BRAND_SUBTITLE', 'BIENES RAÍCES');
define('BARDIAL_PHONE', '+34 900 123 456');
define('BARDIAL_EMAIL', 'info@bardial.com');
define('BARDIAL_SLOGAN', 'Vida exquisita, definida por la excelencia.');

function brandPhoneHref(): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', BARDIAL_PHONE);
}

function brandEmailHref(): string
{
    return 'mailto:' . BARDIAL_EMAIL;
}
