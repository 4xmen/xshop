<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class ComponentRegistry
{
    private static ?array $memo = null;

    public static function root(): string
    {
        return resource_path('views/segments');
    }

    public static function all(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        $signature = self::signature();

        return self::$memo = Cache::rememberForever('component-registry:' . $signature, fn() => self::scan());
    }

    public static function forSegments(array $segments): array
    {
        $result = [];
        foreach (array_unique($segments) as $segment) {
            foreach (self::all()[$segment] ?? [] as $component) {
                $result[] = $component;
            }
        }

        usort($result, fn($a, $b) => [(int)$a['legacy'], $a['segment']] <=> [(int)$b['legacy'], $b['segment']]);

        return $result;
    }

    public static function exists(?string $segment, ?string $part): bool
    {
        if (!$segment || !$part) {
            return false;
        }

        return isset(self::all()[$segment][$part]);
    }

    public static function find(?string $segment, ?string $part): ?array
    {
        if (!self::exists($segment, $part)) {
            return null;
        }

        return self::all()[$segment][$part];
    }

    public static function handler(?string $part): ?string
    {
        if (!$part) {
            return null;
        }

        $class = '\\Resources\\Views\\Segments\\' . ucfirst($part);

        return class_exists($class) ? $class : null;
    }

    public static function flush(): void
    {
        self::$memo = null;
    }

    private static function signature(): string
    {
        $root = self::root();
        if (!File::isDirectory($root)) {
            return 'empty';
        }

        $stamps = [];
        foreach (File::directories($root) as $dir) {
            $stamps[] = basename($dir) . ':' . filemtime($dir);
            foreach (File::directories($dir) as $partDir) {
                $manifest = $partDir . DIRECTORY_SEPARATOR . basename($partDir) . '.json';
                $stamps[] = is_file($manifest) ? filemtime($manifest) : 0;
            }
        }

        return md5(implode('|', $stamps));
    }

    private static function scan(): array
    {
        $registry = [];
        $root = self::root();
        if (!File::isDirectory($root)) {
            return $registry;
        }

        foreach (File::directories($root) as $segmentDir) {
            $segment = basename($segmentDir);
            foreach (File::directories($segmentDir) as $partDir) {
                $part = basename($partDir);
                $manifestPath = $partDir . DIRECTORY_SEPARATOR . $part . '.json';
                $bladePath = $partDir . DIRECTORY_SEPARATOR . $part . '.blade.php';
                if (!is_file($manifestPath) || !is_file($bladePath)) {
                    continue;
                }

                $data = json_decode(file_get_contents($manifestPath), true) ?: [];
                $data['name'] = $data['name'] ?? $part;
                $data['version'] = $data['version'] ?? '1.0';

                $registry[$segment][$part] = [
                    'segment' => $segment,
                    'part' => $part,
                    'legacy' => (bool)($data['legacy'] ?? false),
                    'replacement' => $data['replacement'] ?? null,
                    'base' => $data['base'] ?? null,
                    'variants' => $data['variants'] ?? [],
                    'has_screenshot' => is_file($partDir . DIRECTORY_SEPARATOR . 'screenshot.webp'),
                    'data' => $data,
                ];
            }
        }

        return $registry;
    }
}
