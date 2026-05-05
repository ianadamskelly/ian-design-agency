<?php

$root = dirname(__DIR__);
$imagesDir = $root.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'images';

if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
    fwrite(STDERR, "The GD WebP extension is not available.\n");
    exit(1);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($imagesDir, FilesystemIterator::SKIP_DOTS)
);

$converted = 0;
$skipped = 0;

foreach ($iterator as $file) {
    if (! $file->isFile()) {
        continue;
    }

    $extension = strtolower($file->getExtension());

    if (! in_array($extension, ['png', 'jpg', 'jpeg'], true)) {
        continue;
    }

    $source = $file->getPathname();
    $target = preg_replace('/\.(png|jpe?g)$/i', '.webp', $source);

    if (is_file($target) && filemtime($target) >= filemtime($source)) {
        $skipped++;
        continue;
    }

    $image = match ($extension) {
        'png' => imagecreatefrompng($source),
        'jpg', 'jpeg' => imagecreatefromjpeg($source),
    };

    if (! $image) {
        fwrite(STDERR, "Could not read {$source}\n");
        continue;
    }

    imagepalettetotruecolor($image);
    imagealphablending($image, true);
    imagesavealpha($image, true);

    if (imagewebp($image, $target, 82)) {
        $converted++;
    }

    imagedestroy($image);
}

echo "Converted {$converted} image(s), skipped {$skipped} current WebP file(s).\n";
