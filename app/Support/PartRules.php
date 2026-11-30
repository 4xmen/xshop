<?php

namespace App\Support;

use App\Services\ComponentRegistry;

class PartRules
{
    public const REQUIRED_MANIFEST = ['name', 'version', 'author', 'license'];

    public static function check(string $segment, string $part): array
    {
        $dir = ComponentRegistry::root() . '/' . $segment . '/' . $part;
        $problems = [];

        $manifest = json_decode((string)@file_get_contents("$dir/$part.json"), true);
        if (!is_array($manifest)) {
            $problems[] = 'manifest: invalid or missing JSON';
            $manifest = [];
        }
        foreach (self::REQUIRED_MANIFEST as $field) {
            if (empty($manifest[$field])) {
                $problems[] = "manifest: missing `$field`";
            }
        }
        if (($manifest['name'] ?? $part) !== $part) {
            $problems[] = 'manifest: `name` must equal the folder name';
        }
        if (!empty($manifest['legacy']) && !empty($manifest['replacement'])
            && !self::existsAnywhere($manifest['replacement'])) {
            $problems[] = 'manifest: `replacement` points to a missing part';
        }
        if (!empty($manifest['base']) && !self::existsAnywhere($manifest['base'])) {
            $problems[] = 'manifest: `base` points to a missing part';
        }

        foreach (["$part.blade.php", "$part.php", "$part.scss", "$part.js", "screenshot.webp"] as $file) {
            if (!is_file("$dir/$file")) {
                $problems[] = "files: missing $file";
            }
        }

        $handler = (string)@file_get_contents("$dir/$part.php");
        if ($handler !== '') {
            if (!preg_match('/class\s+' . preg_quote($part, '/') . '\b/', $handler)) {
                $problems[] = "handler: class must be named $part";
            }
            foreach (['onAdd', 'onRemove', 'onMount'] as $hook) {
                if (!preg_match('/function\s+' . $hook . '\s*\(\s*\?Part\s+\$part\s*=\s*null/', $handler)) {
                    $problems[] = "handler: $hook must accept `?Part \$part = null`";
                }
            }
            if (self::hasPhpComment($handler)) {
                $problems[] = 'handler: remove code comments';
            }
        }

        $blade = (string)@file_get_contents("$dir/$part.blade.php");
        if ($blade !== '') {
            $problems = array_merge($problems, self::checkBlade($blade, $segment));
        }

        $scss = (string)@file_get_contents("$dir/$part.scss");
        if ($scss !== '') {
            $problems = array_merge($problems, self::checkScss($scss, $part));
        }

        $js = (string)@file_get_contents("$dir/$part.js");
        if ($js !== '') {
            $problems = array_merge($problems, self::checkJs($js));
        }

        return $problems;
    }

    public static function checkBlade(string $blade, string $segment = ''): array
    {
        $problems = [];
        $usesSection = str_contains($blade, '<x-ui.section');
        if (self::isDelegate($blade)) {
            if (preg_match('/\{\{--|<!--/', $blade)) {
                $problems[] = 'blade: remove comments';
            }
            return $problems;
        }
        if ($segment === 'product_grid') {
            if (!str_contains($blade, 'xshop-product-item')) {
                $problems[] = 'blade: product card root must carry xshop-product-item';
            }
        } elseif (!$usesSection && (!str_contains($blade, 'live-setting') || !str_contains($blade, 'data-live'))) {
            $problems[] = 'blade: root must be <x-ui.section> or carry live-setting + data-live';
        }
        if (preg_match('/(?<!@)@php\(.*(?<!@)@endphp/s', $blade)) {
            $problems[] = 'blade: inline @php() before an @php block breaks compiling, move it into the block';
        }
        if (preg_match('/\{\{--/', $blade)) {
            $problems[] = 'blade: remove {{-- --}} comments';
        }
        if (preg_match('/<!--/', $blade)) {
            $problems[] = 'blade: remove <!-- --> comments';
        }
        if (preg_match_all('/<img\b[^>]*>/is', $blade, $images)) {
            foreach ($images[0] as $img) {
                if (!preg_match('/\balt\s*=/', $img)) {
                    $problems[] = 'blade: <img> without alt (use <x-ui.image>)';
                    break;
                }
            }
            foreach ($images[0] as $img) {
                if (!preg_match('/\bloading\s*=/', $img)) {
                    $problems[] = 'blade: <img> without loading attribute (use <x-ui.image>)';
                    break;
                }
            }
        }
        if (preg_match('/style\s*=\s*"[^"]*#[0-9a-fA-F]{3,8}\b/', $blade)) {
            $problems[] = 'blade: hard-coded hex colour in inline style';
        }
        if (preg_match('/\\\\App\\\\Models\\\\Area::where/', $blade)) {
            $problems[] = 'blade: query areas through helpers (productGridBlade())';
        }
        if (preg_match('/<a\b[^>]*>(?:(?!<\/a>).)*<a\b/is', $blade)) {
            $problems[] = 'blade: nested <a> elements';
        }

        return $problems;
    }

    public static function checkScss(string $scss, string $part): array
    {
        $problems = [];
        $code = self::stripScssStrings($scss);
        if (preg_match('/\/\/|\/\*/', $code)) {
            $problems[] = 'scss: remove comments';
        }
        $code = preg_replace('/\/\*.*?\*\/|\/\/[^\n]*/s', '', $code);
        if (preg_match('/#[0-9a-fA-F]{3,8}\b/', $code)) {
            $problems[] = 'scss: hex colour, use --x-* tokens';
        }
        if (preg_match('/\b(rgba?|hsla?)\s*\(\s*\d/', $code)) {
            $problems[] = 'scss: literal rgb/hsl colour, use --x-* tokens';
        }
        if (preg_match('/:\s*(white|black|silver|gray|grey|red|blue|green|yellow|orange|gold|whitesmoke)\b/i', $code)) {
            $problems[] = 'scss: named colour, use --x-* tokens';
        }
        if (preg_match('/(?<![-\w])(color|--(?![\w-]*(bg|background|border|outline|shadow|decoration|fill|stroke))[\w-]*-color):\s*var\(--x-(primary|secondary)\)/', $code)) {
            $problems[] = 'scss: text in --x-primary/--x-secondary, use --x-primary-ink/--x-secondary-ink';
        }
        if (preg_match('/@media\b/', $code)) {
            $problems[] = 'scss: raw @media, use up()/down()/cq-up()/cq-down() or reduced-motion';
        }
        if (preg_match('/\$xshop-/', $code)) {
            $problems[] = 'scss: Sass $xshop-* variables, use --x-* tokens';
        }
        if (trim($code) !== '' && !preg_match('/^\s*[.#]' . preg_quote($part, '/') . '\b/m', $code)) {
            $problems[] = "scss: styles must be scoped under .$part";
        }
        if (preg_match('/@include\s+(up|down|between|cq-up|cq-down|hover|pointer-fine|focus-ring|reduced-motion|dark|line-clamp|visually-hidden|reset-list|cover|overlay|transition)\b/', $code)
            && !str_contains($scss, 'sass/foundation')) {
            $problems[] = 'scss: add @use "../../../../sass/foundation" as *;';
        }
        if (preg_match('/!important/', $code)) {
            $problems[] = 'scss: avoid !important';
        }

        return $problems;
    }

    public static function checkJs(string $js): array
    {
        $problems = [];
        $code = self::stripJsStrings($js);
        if (preg_match('/\/\/|\/\*/', $code)) {
            $problems[] = 'js: remove comments';
        }
        if (preg_match('/console\.(log|debug)\s*\(/', $code)) {
            $problems[] = 'js: remove console.log';
        }
        if (preg_match('/tiny-slider|\btns\s*\(/', $js)) {
            $problems[] = 'js: use <x-ui.slider> instead of a private tiny-slider setup';
        }

        return $problems;
    }

    public static function isDelegate(string $blade): bool
    {
        return (bool)preg_match('/^\s*(@php\b.*?@endphp\s*)?@include\(\s*\'segments\.[\w.]+\'\s*,.*\)\s*$/s', $blade);
    }

    private static function existsAnywhere(string $part): bool
    {
        foreach (ComponentRegistry::all() as $parts) {
            if (isset($parts[$part])) {
                return true;
            }
        }
        return false;
    }

    private static function hasPhpComment(string $php): bool
    {
        foreach (token_get_all($php) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                return true;
            }
        }
        return false;
    }

    private static function stripScssStrings(string $code): string
    {
        $code = preg_replace('/url\((?:[^)(]|\([^)]*\))*\)/i', 'url()', $code);
        return preg_replace('/"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'/', '""', $code);
    }

    private static function stripJsStrings(string $code): string
    {
        return preg_replace('/`(?:\\\\.|[^`\\\\])*`|"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'/', '""', $code);
    }
}
