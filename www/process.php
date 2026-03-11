<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}

$url = trim($_POST['url'] ?? '');
$minWidth = (int)($_POST['min_width'] ?? 0);
$minHeight = (int)($_POST['min_height'] ?? 0);
$text = trim($_POST['text'] ?? '');

if (!$url) {
    exit("URL is required");
}

$html = @file_get_contents($url);

if (!$html) {
    exit("Invalid URL or page cannot be loaded");
}

preg_match_all('/<img[^>]+src="([^">]+)"/i', $html, $matches);

$images = $matches[1];

foreach ($images as $img) {

    $imgData = @file_get_contents($img);

    if (!$imgData) {
        continue;
    }

    $image = @imagecreatefromstring($imgData);

    if (!$image) {
        continue;
    }

    $width = imagesx($image);
    $height = imagesy($image);

    if ($width < $minWidth || $height < $minHeight) {
        imagedestroy($image);
        continue;
    }

    $newImage = imagecreatetruecolor(200, 200);

    imagecopyresampled(
        $newImage,
        $image,
        0, 0,
        0, 0,
        200, 200,
        $width, $height
    );

    $color = imagecolorallocate($newImage, 255, 255, 255);

    if ($text) {
        imagestring($newImage, 5, 10, 10, $text, $color);
    }

    $filename = "images/" . time() . rand(1000, 9999) . ".jpg";

    imagejpeg($newImage, $filename);

    echo "<img src='$filename'>";

    imagedestroy($image);
    imagedestroy($newImage);
}
?>