<?php

define('__CA_DB_HOST__', getenv('CA_DB_HOST') ?: 'database');
define('__CA_DB_PORT__', getenv('CA_DB_PORT') ?: '3306');
define('__CA_DB_USER__', getenv('CA_DB_USER') ?: 'collectiveaccess');
define('__CA_DB_PASSWORD__', getenv('CA_DB_PASSWORD') ?: '');
define('__CA_DB_DATABASE__', getenv('CA_DB_NAME') ?: 'collectiveaccess');

define('__CA_APP_DISPLAY_NAME__', 'Archiphes');
define('__CA_ADMIN_EMAIL__', getenv('CA_ADMIN_EMAIL') ?: 'archives-photo@localhost');
define('__CA_SMTP_SERVER__', getenv('CA_SMTP_SERVER') ?: 'mailpit');
define('__CA_SMTP_PORT__', getenv('CA_SMTP_PORT') ?: '1025');
define('__CA_SMTP_AUTH__', '');
define('__CA_SMTP_USER__', '');
define('__CA_SMTP_PASSWORD__', '');
define('__CA_SMTP_SSL__', '');
define('__CA_QUEUE_ENABLED__', 0);
define('__CA_DEFAULT_LOCALE__', 'en_US');
define('__CA_USE_CLEAN_URLS__', 0);
define('__CA_APP_NAME__', 'iphes_photo_public');
define('__CA_GOOGLE_MAPS_KEY__', '');
define('__CA_GOOGLE_RECAPTCHA_KEY__', '');
define('__CA_GOOGLE_RECAPTCHA_SECRET_KEY__', '');
define('__CA_CACHE_BACKEND__', 'file');
define('__CA_DB_USE_SSL__', false);
define('__CA_DB_SSL_VERIFY_CERT__', false);

$_CA_THEMES_BY_DEVICE = [
    '_default_' => 'archiphes',
];

date_default_timezone_set('Europe/Madrid');

require __DIR__ . '/app/helpers/post-setup.php';
