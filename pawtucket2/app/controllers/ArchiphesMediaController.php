<?php
require_once __CA_LIB_DIR__.'/pawtucket/BasePawtucketController.php';
require_once __CA_APP_DIR__.'/helpers/archiphesAccessHelpers.php';

/** Serve only explicitly allowed versions; raw media paths are blocked by Apache. */
class ArchiphesMediaController extends BasePawtucketController {
    public function Image() {
        $id = (int)$this->request->getParameter('id', pInteger);
        $size = (string)$this->request->getParameter('size', pString);
        $access = caGetUserAccessValues($this->request);
        $object = new ca_objects($id);
        if (!$object->isLoaded() || $object->get('deleted') || !in_array((int)$object->get('access'), array_map('intval', $access), true)) {
            http_response_code(404); exit;
        }
        $mode = archiphesAccessMode($object);
        if ($mode === 'request_only' || !in_array($size, ['small', 'full'], true)) { http_response_code(403); exit; }
        if ($size === 'full' && $mode !== 'open_hd') { http_response_code(403); exit; }
        $rep = $object->getPrimaryRepresentationInstance(['checkAccess' => $access]);
        if (!$rep || !in_array((int)$rep->get('access'), array_map('intval', $access), true)) { http_response_code(404); exit; }
        $version = $size === 'small' ? 'large' : 'original';
        $mime = (string)$rep->getMediaInfo('media', $version, 'MIMETYPE');
        $path = $rep->getMediaPath('media', $version);
        if (!$path || !is_file($path) || !is_readable($path)) { http_response_code(404); exit; }
        $temporary = null;
        if ($size === 'full' && $mime === 'image/tiff') {
            // Browsers cannot display TIFF reliably. Convert the original at its
            // full dimensions; the original remains available for download.
            $temporary = tempnam(sys_get_temp_dir(), 'archiphes-');
            if (!$temporary) { http_response_code(500); exit; }
            $process = proc_open(['gm', 'convert', $path, '-auto-orient', '-quality', '90', 'jpg:'.$temporary],
                [0 => ['file', '/dev/null', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']], $pipes);
            if (!is_resource($process) || proc_close($process) !== 0 || !filesize($temporary)) {
                @unlink($temporary); http_response_code(500); exit;
            }
            $path = $temporary;
            $mime = 'image/jpeg';
        }
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) { http_response_code(404); exit; }
        header('Content-Type: '.$mime);
        header('Content-Length: '.filesize($path));
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        if ($temporary) @unlink($temporary);
        exit;
    }
}
