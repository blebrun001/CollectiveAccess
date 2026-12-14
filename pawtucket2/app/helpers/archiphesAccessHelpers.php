<?php
/** Access is per photograph. Missing or unknown values fail closed. */
function archiphesAccessMode($object): string {
    $mode = trim((string)$object->get('ca_objects.arch_access_mode', ['returnIdno' => true]));
    return in_array($mode, ['request_only', 'sd_request', 'open_hd'], true) ? $mode : 'request_only';
}
function archiphesImageTag($request, $object, string $title, string $size = 'small'): string {
    if (!$object || !$object->isLoaded() || archiphesAccessMode($object) === 'request_only') return '';
    $url = caNavUrl($request, '', 'ArchiphesMedia', 'Image', ['id' => (int)$object->getPrimaryKey(), 'size' => $size]);
    return '<img src="'.htmlspecialchars($url, ENT_QUOTES, 'UTF-8').'" alt="'.htmlspecialchars($title, ENT_QUOTES, 'UTF-8').'" loading="lazy" decoding="async">';
}
