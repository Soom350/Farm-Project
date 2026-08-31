<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MediaService
{
    public function allowedExtensions(): array
    {
        return ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    }

    public function listImages(): array
    {
        $items = [];
        $seen = [];
        $roots = [
            public_path('image'),
            public_path('logo_slide_img'),
            public_path('uploads'),
        ];

        foreach ($roots as $dir) {
            if (! is_dir($dir)) {
                continue;
            }
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, $this->allowedExtensions(), true)) {
                    continue;
                }
                $full = $file->getPathname();
                $rel = ltrim(str_replace('\\', '/', substr($full, strlen(public_path()))), '/');
                if (isset($seen[$rel])) {
                    continue;
                }
                $seen[$rel] = true;
                $items[] = [
                    'path' => $rel,
                    'url' => asset($rel),
                    'name' => $file->getFilename(),
                ];
            }
        }

        usort($items, fn ($a, $b) => strcmp($a['path'], $b['path']));

        return $items;
    }

    public function storeUpload(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, $this->allowedExtensions(), true)) {
            throw new \InvalidArgumentException('Type de fichier non autorise.');
        }

        $dir = public_path('uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.bin2hex(random_bytes(3)).'.'.$ext;
        $file->move($dir, $name);

        return 'uploads/'.$name;
    }

    public function isAllowedPath(string $relativePath): bool
    {
        $relativePath = str_replace('\\', '/', trim($relativePath));
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            return false;
        }
        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        if (! in_array($ext, $this->allowedExtensions(), true)) {
            return false;
        }

        $full = public_path($relativePath);

        return is_file($full);
    }
}
