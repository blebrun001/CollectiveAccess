<?php
$filePath = $this->getVar('version_path');
$downloadName = $this->getVar('version_download_name');

if (!headers_sent()) {
	header('Content-Type: application/octet-stream');
	header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
	header('Cache-Control: no-store, no-cache, must-revalidate, private');
	header('Pragma: no-cache');
	header('Content-Disposition: attachment; filename="'.$downloadName.'"');
}

set_time_limit(0);
$stream = @fopen($filePath, 'rb');
while (is_resource($stream) && !feof($stream)) {
	print @fread($stream, 8192);
	ob_flush();
	flush();
}
exit;
