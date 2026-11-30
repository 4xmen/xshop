<?php

namespace App\Console\Commands;

use App\Models\Area;
use App\Services\ComponentRegistry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class makePart extends Command
{
    protected $signature = 'make:part {part} {segment} {--replaces= : Mark this part as the replacement of a legacy part}';

    protected $description = 'Scaffold a theme part that follows the component rules';

    public function handle(): int
    {
        $part = ucfirst($this->argument('part'));
        $segment = strtolower($this->argument('segment'));

        if (!preg_match('/^[A-Z][A-Za-z0-9]+$/', $part)) {
            $this->error(__('Part name must be PascalCase letters and digits'));
            return self::FAILURE;
        }

        if (!in_array($segment, Area::$allSegments)) {
            $this->error(__('Invalid area segment'));
            return self::FAILURE;
        }

        $folderPath = resource_path('views/segments/' . $segment . '/' . $part);
        if (File::exists($folderPath)) {
            $this->warn(__('Command ignored, segment part exists!'));
            return self::FAILURE;
        }

        File::makeDirectory($folderPath . '/assets', 0755, true);

        $detail = [
            'name' => $part,
            'version' => '1.0',
            'author' => 'xStack',
            'email' => 'xshop@xstack.ir',
            'license' => 'GPL-3.0-or-later',
            'url' => 'https://xstack.ir',
            'author_url' => 'https://4xmen.ir',
            'packages' => [],
            'legacy' => false,
            'replacement' => null,
            'variants' => [],
        ];

        $stubs = __DIR__ . '/data';
        $replace = fn(string $file) => str_replace('Handle', $part, file_get_contents("$stubs/$file"));

        file_put_contents("$folderPath/$part.json", json_encode($detail, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL);
        file_put_contents("$folderPath/$part.php", $replace('handle.dat'));
        file_put_contents("$folderPath/$part.blade.php", $replace('part-blade.dat'));
        file_put_contents("$folderPath/$part.scss", $replace('part-scss.dat'));
        file_put_contents("$folderPath/$part.js", '');
        File::copy("$stubs/screen.webp", "$folderPath/screenshot.webp");

        if ($legacy = $this->option('replaces')) {
            $this->markLegacy($legacy, $part);
        }

        (new Process(['composer', 'dump-autoload']))->setWorkingDirectory(base_path())->run();
        ComponentRegistry::flush();

        $this->info('Directory created as: /segments/' . $segment . '/' . $part);
        $this->info(__("Theme part created successfully: [blade, js, json, scss, php, assets, screenshot]"));
        $this->line('Run `php artisan part:check ' . $part . '` while you build it.');

        return self::SUCCESS;
    }

    private function markLegacy(string $legacy, string $replacement): void
    {
        foreach (ComponentRegistry::all() as $segment => $parts) {
            if (!isset($parts[$legacy])) {
                continue;
            }
            $file = ComponentRegistry::root() . "/$segment/$legacy/$legacy.json";
            $json = json_decode(file_get_contents($file), true) ?: [];
            $json['legacy'] = true;
            $json['replacement'] = $replacement;
            file_put_contents($file, json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL);
            $this->info("$legacy marked as legacy, replaced by $replacement");
            return;
        }
        $this->warn("Legacy part $legacy not found");
    }
}
