<?php

namespace App\Support;

use App\Models\Part;
use App\Models\Setting;

class PartSetting
{
    public static function key(Part $part, string $name): string
    {
        return $part->area_name . '_' . $part->part . '_' . $name;
    }

    public static function add(
        Part    $part,
        string  $name,
        string  $type,
        mixed   $value = null,
        ?string $label = null,
        int     $size = 12,
        ?array  $data = null,
    ): ?Setting
    {
        $key = self::key($part, $name);
        if (Setting::where('key', $key)->exists()) {
            return null;
        }

        $setting = new Setting();
        $setting->section = 'theme';
        $setting->key = $key;
        $setting->type = $type;
        $setting->size = $size;
        $setting->title = $part->area_name . ' › ' . $part->part . ' › ' . ($label ?? str_replace('_', ' ', $name));
        if ($data !== null) {
            $setting->data = json_encode($data);
        }
        if ($value !== null) {
            $setting->value = is_array($value) ? json_encode($value) : $value;
            $setting->raw = $setting->value;
        }
        $setting->save();
        self::flush();

        return $setting;
    }

    public static function select(Part $part, string $name, array $options, ?string $value = null, ?string $label = null, int $size = 6): ?Setting
    {
        $setting = self::add($part, $name, 'SELECT', $value ?? array_key_first($options), $label, $size, ['options' => $options]);
        if ($setting !== null) {
            return $setting;
        }
        $data = json_encode(['options' => $options]);
        $existing = Setting::where('key', self::key($part, $name))->first();
        if ($existing !== null && $existing->data !== $data) {
            $existing->data = $data;
            $existing->save();
        }

        return null;
    }

    public static function removeAll(Part $part): void
    {
        $prefix = $part->area_name . '_' . $part->part . '_';
        Setting::where('section', 'theme')
            ->where('key', 'LIKE', $prefix . '%')
            ->get()
            ->filter(fn(Setting $setting) => str_starts_with($setting->key, $prefix))
            ->each->delete();
        self::flush();
    }

    private static ?array $keys = null;

    public static function get(Part $part, string $name, mixed $default = null): mixed
    {
        $key = self::key($part, $name);
        $value = getSetting($key);
        if ($value !== null && $value !== '' && $value !== false) {
            return $value;
        }

        return self::exists($key) ? $value : $default;
    }

    public static function exists(string $key): bool
    {
        self::$keys ??= Setting::where('section', 'theme')->pluck('key')->flip()->all();

        return isset(self::$keys[$key]);
    }

    public static function flush(): void
    {
        self::$keys = null;
    }
}
