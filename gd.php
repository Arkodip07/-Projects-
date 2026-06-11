<?php
$img = imagecreatetruecolor(400, 400);

// Colors
$purple = imagecolorallocate($img, 128, 0, 128);
$black = imagecolorallocate($img, 0, 0, 0);
$white = imagecolorallocate($img, 255, 255, 255);

// Background
imagefill($img, 0, 0, $white);

// Face
imagefilledellipse($img, 200, 200, 300, 300, $purple);

// Eyes
imagefilledellipse($img, 150, 150, 20, 20, $black);
imagefilledellipse($img, 250, 150, 20, 20, $black);

//Simple Smile (filled arc)
imagefilledarc($img, 200, 230, 150, 100, 0, 180, $black, IMG_ARC_PIE);

// Output
header("Content-Type: image/png");
imagepng($img);                 

imagedestroy($img);
?>