<?php

namespace App\Filament\Support;

use App\Exceptions\ImageOptimizationException;
use App\Services\ImageOptimizer;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class OptimizedFileUpload
{
    /**
     * Configure a Filament FileUpload component to accept only supported raster images
     * and automatically convert/compress uploads to WebP via ImageOptimizer.
     *
     * @param  array<int, string>|null  $allowedMimesOverride
     */
    public static function configureImage(
        FileUpload $upload,
        string $directory,
        ?string $disk = null,
        ?int $maxWidth = null,
        ?int $quality = null,
        ?int $maxUploadKb = null,
        ?array $allowedMimesOverride = null,
    ): FileUpload {
        $targetDisk = MediaDiskResolver::publicDisk($disk);
        /** @var array<int, string> $allowedMimes */
        $allowedMimes = $allowedMimesOverride ?? config('image.allowed_mimes', [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/bmp',
            'image/x-ms-bmp',
            'image/webp',
        ]);
        $effectiveMaxUploadKb = $maxUploadKb ?? (int) config('image.max_upload_kb', 10240);

        return $upload
            ->disk($targetDisk)
            ->directory($directory)
            ->visibility('public')
            ->acceptedFileTypes($allowedMimes)
            ->maxSize($effectiveMaxUploadKb)
            ->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file) use ($directory, $targetDisk, $maxWidth, $quality, $effectiveMaxUploadKb, $allowedMimesOverride): string {
                try {
                    return app(ImageOptimizer::class)->store(
                        file: $file,
                        directory: $directory,
                        disk: $targetDisk,
                        maxWidth: $maxWidth,
                        quality: $quality,
                        maxUploadKb: $effectiveMaxUploadKb,
                        allowedMimes: $allowedMimesOverride,
                    );
                } catch (ImageOptimizationException $exception) {
                    static::notifyAndFail($component->getStatePath(), $exception->getMessage());
                }
            });
    }

    /**
     * Configure Filament's built-in Cropper.js editor matching Open Graph dimensions (default 1200×630 px).
     *
     * Note: Does not call `->image()` so caller-configured strict MIME restrictions remain intact.
     */
    public static function configureOgImageCropper(
        FileUpload $upload,
        int $width = 1200,
        int $height = 630,
        bool $enforceAspectRatio = true,
    ): FileUpload {
        $ratio = "{$width}:{$height}";

        $upload
            ->imageEditor()
            ->imageEditorMode(1)
            ->imageEditorViewportWidth($width)
            ->imageEditorViewportHeight($height);

        if ($enforceAspectRatio) {
            return $upload
                ->imageAspectRatio($ratio)
                ->automaticallyCropImagesToAspectRatio()
                ->automaticallyOpenImageEditorForAspectRatio()
                ->imageEditorAspectRatioOptions([$ratio])
                ->automaticallyResizeImagesMode('cover')
                ->automaticallyResizeImagesToWidth((string) $width)
                ->automaticallyResizeImagesToHeight((string) $height)
                ->automaticallyUpscaleImagesWhenResizing(false);
        }

        return $upload
            ->imageEditorAspectRatioOptions([$ratio, '4:3', '16:9', '1:1', null]);
    }

    /**
     * Configure a Filament FileUpload component for Open Graph WebP article thumbnails (1200×630 px).
     *
     * @param  array<int, string>  $allowedMimes
     */
    public static function configureThumbnail(
        FileUpload $upload,
        string $directory,
        int $width = 1200,
        int $height = 630,
        int $maxUploadKb = 2048,
        array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'],
        ?string $disk = null,
        ?int $quality = null,
    ): FileUpload {
        $targetDisk = MediaDiskResolver::publicDisk($disk);

        return $upload
            ->disk($targetDisk)
            ->directory($directory)
            ->visibility('public')
            ->acceptedFileTypes($allowedMimes)
            ->maxSize($maxUploadKb)
            ->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file) use ($directory, $targetDisk, $width, $height, $quality, $maxUploadKb, $allowedMimes): string {
                try {
                    return app(ImageOptimizer::class)->storeThumbnailFromUpload(
                        file: $file,
                        directory: $directory,
                        disk: $targetDisk,
                        width: $width,
                        height: $height,
                        quality: $quality,
                        maxUploadKb: $maxUploadKb,
                        allowedMimes: $allowedMimes,
                    );
                } catch (ImageOptimizationException $exception) {
                    static::notifyAndFail($component->getStatePath(), $exception->getMessage());
                }
            });
    }

    /**
     * Configure a Filament FileUpload component that accepts both PDF documents
     * and images. Images are converted to WebP; PDFs are stored safely with a unique name.
     *
     * @param  array<int, string>  $documentMimes
     */
    public static function configureDocumentOrImage(
        FileUpload $upload,
        string $directory,
        array $documentMimes = ['application/pdf'],
        ?string $disk = null,
        ?int $maxWidth = null,
        ?int $quality = null,
    ): FileUpload {
        $targetDisk = MediaDiskResolver::publicDisk($disk);
        /** @var array<int, string> $imageMimes */
        $imageMimes = config('image.allowed_mimes', []);
        $maxUploadKb = (int) config('image.max_upload_kb', 10240);

        return $upload
            ->disk($targetDisk)
            ->directory($directory)
            ->visibility('public')
            ->acceptedFileTypes(array_values(array_unique([...$documentMimes, ...$imageMimes])))
            ->maxSize($maxUploadKb)
            ->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file) use ($directory, $documentMimes, $targetDisk, $maxWidth, $quality): string {
                $optimizer = app(ImageOptimizer::class);

                if ($optimizer->isAllowedImage($file)) {
                    try {
                        return $optimizer->store(
                            file: $file,
                            directory: $directory,
                            disk: $targetDisk,
                            maxWidth: $maxWidth,
                            quality: $quality,
                        );
                    } catch (ImageOptimizationException $exception) {
                        static::notifyAndFail($component->getStatePath(), $exception->getMessage());
                    }
                }

                $realPath = $file->getRealPath();
                $detectedMime = $realPath !== '' && is_file($realPath) ? $optimizer->detectMimeType($realPath) : '';

                if (! in_array($detectedMime, $documentMimes, true)) {
                    static::notifyAndFail(
                        $component->getStatePath(),
                        'Format file tidak didukung. Unggah dokumen PDF atau gambar (JPG, PNG, GIF statis, BMP, WebP).'
                    );
                }

                $extension = $detectedMime === 'application/pdf' ? 'pdf' : 'bin';
                $filename = sprintf('%s-%d.%s', Str::uuid()->toString(), now()->timestamp, $extension);
                $trimmedDirectory = trim($directory, '/');
                $path = $trimmedDirectory !== '' ? $trimmedDirectory.'/'.$filename : $filename;

                $contents = $realPath !== '' && is_file($realPath) ? file_get_contents($realPath) : false;

                if (
                    $contents === false
                    || ! app(MediaStorageService::class)->storeBytes($contents, $path, $targetDisk, $detectedMime, 'public')
                ) {
                    static::notifyAndFail(
                        $component->getStatePath(),
                        'Gagal menyimpan dokumen yang diunggah.'
                    );
                }

                return $path;
            });
    }

    /**
     * Configure a Filament RichEditor component so uploaded image attachments
     * are automatically converted and compressed to WebP via ImageOptimizer.
     *
     * @param  array<int, string>|null  $allowedMimesOverride
     */
    public static function configureRichEditor(
        RichEditor $editor,
        string $directory,
        ?string $disk = null,
        ?int $maxWidth = null,
        ?int $quality = null,
        ?int $maxUploadKb = null,
        ?array $allowedMimesOverride = null,
    ): RichEditor {
        $targetDisk = MediaDiskResolver::publicDisk($disk);
        /** @var array<int, string> $allowedMimes */
        $allowedMimes = $allowedMimesOverride ?? config('image.allowed_mimes', []);
        $effectiveMaxUploadKb = $maxUploadKb ?? (int) config('image.max_upload_kb', 10240);

        return $editor
            ->fileAttachments(true)
            ->fileAttachmentsDisk($targetDisk)
            ->fileAttachmentsDirectory($directory)
            ->fileAttachmentsVisibility('public')
            ->fileAttachmentsAcceptedFileTypes($allowedMimes)
            ->fileAttachmentsMaxSize($effectiveMaxUploadKb)
            ->saveUploadedFileAttachmentUsing(function (RichEditor $component, TemporaryUploadedFile $file) use ($directory, $targetDisk, $maxWidth, $quality, $effectiveMaxUploadKb, $allowedMimesOverride): string {
                try {
                    return app(ImageOptimizer::class)->store(
                        file: $file,
                        directory: $directory,
                        disk: $targetDisk,
                        maxWidth: $maxWidth,
                        quality: $quality,
                        maxUploadKb: $effectiveMaxUploadKb,
                        allowedMimes: $allowedMimesOverride,
                    );
                } catch (ImageOptimizationException $exception) {
                    static::notifyAndFail($component->getStatePath(), $exception->getMessage());
                }
            });
    }

    /**
     * Send an error toast notification and throw a field-level validation exception.
     *
     * @throws ValidationException
     */
    protected static function notifyAndFail(string $statePath, string $message): never
    {
        Notification::make()
            ->danger()
            ->title('Upload gambar gagal')
            ->body($message)
            ->send();

        throw ValidationException::withMessages([
            $statePath => $message,
        ]);
    }
}
