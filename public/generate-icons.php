<?php
/**
 * Run this script to generate apple-touch-icon.png from favicon.svg
 * Usage: php public/generate-icons.php
 * Requires: PHP GD extension
 */

$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 180 180">
  <rect width="180" height="180" rx="40" fill="#00685f"/>
  <path d="M50 95l25 25 55-55" stroke="white" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
</svg>';

$im = imagecreatetruecolor(180, 180);
$bg = imagecolorallocate($im, 0, 104, 95); // #00685f
imagefill($im, 0, 0, $bg);

// Draw checkmark
$white = imagecolorallocate($im, 255, 255, 255);
imagesetthickness($im, 16);
imageline($im, 50, 95, 75, 120, $white);
imageline($im, 75, 120, 130, 65, $white);

// Round corners (simplified)
header('Content-Type: image/png');
imagepng($im, __DIR__ . '/apple-touch-icon.png');
imagedestroy($im);

echo "Generated apple-touch-icon.png\n";
