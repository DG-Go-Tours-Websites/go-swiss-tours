<?php

// Downloads the photos listed in database/seed-images/sources.php from goswisstours.com, converts them to JPEG
// (database/seed-images/{stem}.jpg, kept out of git) and writes database/seed-images/credits.json (shown on /photo-credits).
// Usage: php scripts/source-import/fetch-seed-images.php

$dir = __DIR__.'/../../database/seed-images';
$sources = require $dir.'/sources.php';
$credits = [];
foreach ($sources as $stem => [$path, $alt]) {
    $url = 'https://goswisstours.com/wp-content/uploads/'.implode('/', array_map('rawurlencode', explode('/', $path)));
    $ctx = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0\r\n", 'timeout' => 90]]);
    $bytes = @file_get_contents($url, false, $ctx);
    $img = $bytes ? @imagecreatefromstring($bytes) : false;
    if (! $img) {
        fwrite(STDERR, "FAILED $stem ($url)\n");
        continue;
    }
    imagepalettetotruecolor($img);
    $flat = imagecreatetruecolor(imagesx($img), imagesy($img));
    imagefill($flat, 0, 0, $stem === 'gst-offer' ? imagecolorallocate($flat, 34, 43, 82) : imagecolorallocate($flat, 255, 255, 255));
    imagecopy($flat, $img, 0, 0, 0, 0, imagesx($img), imagesy($img));
    imagejpeg($flat, "$dir/$stem.jpg", 92);
    $credits[] = ['slug' => $stem, 'type' => 'owner', 'title' => basename($path), 'page' => $url, 'artist' => 'Go Swiss Tours',
        'license' => "Owned by Go Swiss Tours (used with the owner's confirmation)", 'license_url' => ''];
    echo "$stem ".imagesx($img).'x'.imagesy($img)."\n";
}
file_put_contents($dir.'/credits.json', json_encode($credits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
