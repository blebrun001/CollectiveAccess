<?php

declare(strict_types=1);

$target = $argv[1] ?? null;
if (!$target) {
    fwrite(STDERR, "Usage: create-watermark.php TARGET.png\n");
    exit(1);
}

$width = 360;
$height = 56;
$image = imagecreatetruecolor($width, $height);
imagealphablending($image, false);
imagesavealpha($image, true);
$transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
imagefilledrectangle($image, 0, 0, $width, $height, $transparent);
imagealphablending($image, true);

$font = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
$text = '© IPHES-CERCA';
$fontSize = 27;
$box = imagettfbbox($fontSize, 0, $font, $text);
$textWidth = $box[2] - $box[0];
$textHeight = $box[1] - $box[7];
$x = (int)(($width - $textWidth) / 2);
$y = (int)(($height + $textHeight) / 2) - 3;

$shadow = imagecolorallocatealpha($image, 0, 0, 0, 50);
$white = imagecolorallocatealpha($image, 255, 255, 255, 8);
imagettftext($image, $fontSize, 0, $x + 2, $y + 2, $shadow, $font, $text);
imagettftext($image, $fontSize, 0, $x, $y, $white, $font, $text);

if (!is_dir(dirname($target))) {
    mkdir(dirname($target), 0755, true);
}
imagepng($image, $target);
imagedestroy($image);
