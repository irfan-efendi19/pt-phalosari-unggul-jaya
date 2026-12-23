<?php

namespace App\Support;

use ErrorException;
use Illuminate\Filesystem\Filesystem;
use RuntimeException;

/**
 * Filesystem that makes replace() safe under concurrent requests on Windows.
 *
 * Laravel's default replace() writes a temporary file and immediately renames
 * it over the target. On Windows, two requests compiling the same Blade view
 * at the same time can race and the losing rename() fails with "Access is
 * denied". This override serializes replacements per directory and skips
 * writes when the target already contains identical contents.
 */
class SafeFilesystem extends Filesystem
{
    public function replace($path, $content, $mode = null)
    {
        clearstatcache(true, $path);

        $path = realpath($path) ?: $path;
        $directory = dirname($path);
        $lock = @fopen($directory.DIRECTORY_SEPARATOR.'.replace.lock', 'c');

        if ($lock === false) {
            parent::replace($path, $content, $mode);

            return;
        }

        try {
            if (! flock($lock, LOCK_EX)) {
                parent::replace($path, $content, $mode);

                return;
            }

            clearstatcache(true, $path);

            if (is_file($path) && @file_get_contents($path) === $content) {
                return;
            }

            $tempPath = tempnam($directory, basename($path));

            if ($tempPath === false) {
                throw new RuntimeException("Unable to create a temporary file in [{$directory}].");
            }

            if (! is_null($mode)) {
                @chmod($tempPath, $mode);
            } else {
                @chmod($tempPath, 0777 - umask());
            }

            if (@file_put_contents($tempPath, $content) === false) {
                @unlink($tempPath);

                throw new RuntimeException("Unable to write temporary file [{$tempPath}].");
            }

            for ($attempt = 1; $attempt <= 40; $attempt++) {
                error_clear_last();

                if (@rename($tempPath, $path)) {
                    return;
                }

                $error = error_get_last();

                // Another process may have written the same content while we
                // were waiting for the target file to become replaceable.
                clearstatcache(true, $path);

                if (is_file($path) && @file_get_contents($path) === $content) {
                    @unlink($tempPath);

                    return;
                }

                if ($attempt < 40) {
                    usleep(25_000);

                    continue;
                }

                @unlink($tempPath);

                throw new ErrorException(
                    $error['message'] ?? "Unable to replace file [{$path}].",
                    0,
                    E_WARNING,
                    __FILE__,
                    __LINE__,
                );
            }
        } finally {
            if (is_resource($lock)) {
                @flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
    }
}
