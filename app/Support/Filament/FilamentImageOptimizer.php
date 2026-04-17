<?php

namespace App\Support\Filament;

use Closure;
use DaniHidayatX\ImageOptimizer\ImageProcessor;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use WeakMap;

final class FilamentImageOptimizer
{
    private static ?WeakMap $settings = null;

    private static ?WeakMap $hookedComponents = null;

    public static function registerMacros(): void
    {
        FileUpload::macro('optimize', function (string|Closure|null $format = 'webp', ?int $quality = null) {
            /** @var FileUpload $this */
            FilamentImageOptimizer::setSetting($this, 'format', $format);
            FilamentImageOptimizer::setSetting($this, 'quality', $quality);
            $this->ensureOptimizerHook();

            return $this;
        });

        FileUpload::macro('resize', function (int|Closure|null $percent = 50) {
            /** @var FileUpload $this */
            FilamentImageOptimizer::setSetting($this, 'resize', $percent);
            $this->ensureOptimizerHook();

            return $this;
        });

        FileUpload::macro('maxImageWidth', function (int|Closure|null $width) {
            /** @var FileUpload $this */
            FilamentImageOptimizer::setSetting($this, 'max_width', $width);
            $this->ensureOptimizerHook();

            return $this;
        });

        FileUpload::macro('maxImageHeight', function (int|Closure|null $height) {
            /** @var FileUpload $this */
            FilamentImageOptimizer::setSetting($this, 'max_height', $height);
            $this->ensureOptimizerHook();

            return $this;
        });

        FileUpload::macro('mediaName', function (string|Closure|null $name) {
            /** @var FileUpload $this */
            FilamentImageOptimizer::setSetting($this, 'media_name', $name);

            return $this;
        });

        FileUpload::macro('customHeaders', function (array|Closure|null $headers) {
            /** @var FileUpload $this */
            FilamentImageOptimizer::setSetting($this, 'custom_headers', $headers);

            return $this;
        });

        FileUpload::macro('hdOptimizedWebp', function (?int $quality = 86, ?int $maxWidth = 1400, ?int $maxHeight = 1400) {
            /** @var FileUpload $this */
            return $this
                ->optimize('webp', $quality)
                ->maxImageWidth($maxWidth)
                ->maxImageHeight($maxHeight);
        });

        FileUpload::macro('ensureOptimizerHook', function () {
            /** @var FileUpload $this */
            if (FilamentImageOptimizer::isComponentHooked($this)) {
                return;
            }

            FilamentImageOptimizer::markComponentAsHooked($this);

            $this->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file, ?Model $record = null) {
                if ($component->isSpatieComponent()) {
                    return $component->processAndStoreSpatie($file, $record);
                }

                return $component->processAndStoreImage($file);
            });
        });

        FileUpload::macro('isSpatieComponent', function () {
            $spatieComponent = 'Filament\\Forms\\Components\\SpatieMediaLibraryFileUpload';

            return class_exists($spatieComponent)
                && is_a($this, $spatieComponent);
        });

        FileUpload::macro('processAndStoreImage', function (TemporaryUploadedFile $file) {
            /** @var FileUpload $this */
            $settings = FilamentImageOptimizer::getSettings($this);

            $format = $this->evaluate($settings['format'] ?? null);
            $resize = $this->evaluate($settings['resize'] ?? null);
            $maxWidth = $this->evaluate($settings['max_width'] ?? null);
            $maxHeight = $this->evaluate($settings['max_height'] ?? null);
            $quality = $settings['quality'] ?? null;

            $filename = $this->getUploadedFileNameForStorage($file);

            $mime = $file->getMimeType();
            $isImage = str_contains((string) $mime, 'image');

            if (! $isImage) {
                $extension = strtolower($file->getClientOriginalExtension());
                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'svg'], true);
            }

            if ($isImage && ($format || $resize || $maxWidth || $maxHeight)) {
                $optimizedImage = ImageProcessor::process($file, [
                    'format' => $format,
                    'resize' => $resize,
                    'max_width' => $maxWidth,
                    'max_height' => $maxHeight,
                    'quality' => $quality,
                ]);

                if ($format) {
                    $extensionPosition = strrpos($filename, '.');
                    if ($extensionPosition !== false) {
                        $filename = substr($filename, 0, $extensionPosition + 1).$format;
                    } else {
                        $filename .= '.'.$format;
                    }
                }

                $path = ltrim($this->getDirectory().'/'.$filename, '/');
                Storage::disk($this->getDiskName())->put($path, $optimizedImage);

                return $path;
            }

            return $this->storeUploadedFileToDisk($file);
        });

        FileUpload::macro('processAndStoreSpatie', function (TemporaryUploadedFile $file, ?Model $record) {
            /** @var FileUpload $this */
            if (! $record || ! method_exists($record, 'addMedia')) {
                return null;
            }

            $settings = FilamentImageOptimizer::getSettings($this);

            $format = $this->evaluate($settings['format'] ?? null);
            $resize = $this->evaluate($settings['resize'] ?? null);
            $maxWidth = $this->evaluate($settings['max_width'] ?? null);
            $maxHeight = $this->evaluate($settings['max_height'] ?? null);
            $quality = $settings['quality'] ?? null;

            $filename = $this->getUploadedFileNameForStorage($file);
            $content = $file->get();

            $mime = $file->getMimeType();
            $isImage = str_contains((string) $mime, 'image');

            if (! $isImage) {
                $extension = strtolower($file->getClientOriginalExtension());
                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'svg'], true);
            }

            if ($isImage && ($format || $resize || $maxWidth || $maxHeight)) {
                $content = ImageProcessor::process($content, [
                    'format' => $format,
                    'resize' => $resize,
                    'max_width' => $maxWidth,
                    'max_height' => $maxHeight,
                    'quality' => $quality,
                ]);

                if ($format) {
                    $extensionPosition = strrpos($filename, '.');
                    if ($extensionPosition !== false) {
                        $filename = substr($filename, 0, $extensionPosition + 1).$format;
                    } else {
                        $filename .= '.'.$format;
                    }
                }
            }

            $tempPath = tempnam(sys_get_temp_dir(), 'optimized-image-');

            if (! is_string($tempPath) || $tempPath === '') {
                return null;
            }

            file_put_contents($tempPath, $content);

            $mediaAdder = $record->addMedia($tempPath);

            if ($name = $this->evaluate($settings['media_name'] ?? null)) {
                $mediaAdder->usingName($name);
            } else {
                $mediaAdder->usingName(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            }

            if ($headers = $this->evaluate($settings['custom_headers'] ?? null)) {
                $mediaAdder->addCustomHeaders($headers);
            }

            $mediaAdder->usingFileName($filename);

            if (method_exists($this, 'getCustomProperties')) {
                $mediaAdder->withCustomProperties($this->getCustomProperties($file));
            }

            if (method_exists($this, 'getManipulations')) {
                $mediaAdder->withManipulations($this->getManipulations());
            }

            if (method_exists($this, 'getConversionsDisk') && $disk = $this->getConversionsDisk()) {
                $mediaAdder->storingConversionsOnDisk($disk);
            }

            if (method_exists($this, 'hasResponsiveImages') && $this->hasResponsiveImages()) {
                $mediaAdder->withResponsiveImages();
            }

            try {
                $media = $mediaAdder->toMediaCollection($this->getCollection(), $this->getDiskName());
            } finally {
                if (file_exists($tempPath)) {
                    unlink($tempPath);
                }
            }

            return $media->getAttributeValue('uuid');
        });

        FileUpload::macro('storeUploadedFileToDisk', function (TemporaryUploadedFile $file) {
            /** @var FileUpload $this */
            $storeMethod = $this->getVisibility() === 'public' ? 'storePubliclyAs' : 'storeAs';

            if (
                $this->shouldMoveFiles()
                && method_exists($file, 'getDisk')
                && $this->getDiskName() === $file->getDisk()
            ) {
                $newPath = trim($this->getDirectory().'/'.$this->getUploadedFileNameForStorage($file), '/');
                $this->getDisk()->move($file->path(), $newPath);

                return $newPath;
            }

            return $file->{$storeMethod}(
                $this->getDirectory(),
                $this->getUploadedFileNameForStorage($file),
                $this->getDiskName()
            );
        });
    }

    public static function getSettings(object $component): array
    {
        return self::getSettingsStore()[$component] ?? [];
    }

    public static function setSetting(object $component, string $key, mixed $value): void
    {
        $settings = self::getSettings($component);
        $settings[$key] = $value;

        self::getSettingsStore()[$component] = $settings;
    }

    public static function isComponentHooked(object $component): bool
    {
        return (bool) (self::getHookedComponentsStore()[$component] ?? false);
    }

    public static function markComponentAsHooked(object $component): void
    {
        self::getHookedComponentsStore()[$component] = true;
    }

    private static function getSettingsStore(): WeakMap
    {
        return self::$settings ??= new WeakMap;
    }

    private static function getHookedComponentsStore(): WeakMap
    {
        return self::$hookedComponents ??= new WeakMap;
    }
}
