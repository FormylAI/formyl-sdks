<?php

// composer.json's post-update-cmd: takes each locked package's authors, support and funding out of composer.lock once
// Composer has written it. They name the packages' authors (their names and email addresses), which formyl's
// repositories don't hold; Composer installs from a package's name, version, source and dist alone.

declare(strict_types=1);

$file = __DIR__ . '/../composer.lock';
$lock = json_decode((string) file_get_contents($file), false, 512, JSON_THROW_ON_ERROR);
if (!$lock instanceof stdClass) {
    throw new UnexpectedValueException('composer.lock is not a JSON object');
}
foreach (['packages', 'packages-dev'] as $list) {
    $packages = $lock->{$list} ?? [];
    if (!is_array($packages)) {
        throw new UnexpectedValueException('composer.lock\'s ' . $list . ' is not a list');
    }
    foreach ($packages as $package) {
        if ($package instanceof stdClass) {
            unset($package->authors, $package->support, $package->funding);
        }
    }
}
// As Composer writes it (Composer\Json\JsonFile::encode): four spaces, slashes and Unicode as they are.
file_put_contents($file, json_encode($lock, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n");
