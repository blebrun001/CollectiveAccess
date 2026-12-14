<?php
/** Serve private storage only after the normal Providence authentication. */
require __DIR__.'/setup.php';
$app = AppController::getInstance();
$request = $app->getRequest();
if (!$request->doAuthentication(['noPublicUsers' => true]) || !$request->isLoggedIn()) {
    $app->getResponse()->sendResponse();
    exit;
}
$relative = (string)($_GET['path'] ?? '');
if ($relative === '' || str_contains($relative, "\0")) { http_response_code(404); exit; }
$root = realpath(__DIR__.'/media');
$path = realpath($root.'/'.$relative);
if (!$root || !$path || !str_starts_with($path, $root.'/') || !is_file($path) || !is_readable($path)) { http_response_code(404); exit; }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
header('Content-Type: '.$mime);
header('Content-Length: '.filesize($path));
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
readfile($path);
