<?php

use App\Support\SafeFilesystem;

test('safe filesystem replaces files without racing or rewriting identical content', function () {
    $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'puj-safe-fs-'.bin2hex(random_bytes(6));
    $path = $directory.DIRECTORY_SEPARATOR.'compiled.php';

    mkdir($directory);

    try {
        $files = new SafeFilesystem;

        $files->replace($path, 'first content');
        expect(file_get_contents($path))->toBe('first content');

        touch($path, time() - 60);
        clearstatcache(true, $path);
        $oldModifiedTime = filemtime($path);

        $files->replace($path, 'first content');
        clearstatcache(true, $path);
        expect(filemtime($path))->toBe($oldModifiedTime);

        $files->replace($path, 'second content');
        expect(file_get_contents($path))->toBe('second content');

        $entries = array_values(array_diff(scandir($directory), ['.', '..', 'compiled.php', '.replace.lock']));
        expect($entries)->toBe([]);
    } finally {
        foreach (glob($directory.DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
            @unlink($file);
        }

        @unlink($directory.DIRECTORY_SEPARATOR.'.replace.lock');
        @rmdir($directory);
    }
});
