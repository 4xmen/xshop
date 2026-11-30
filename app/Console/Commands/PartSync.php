<?php

namespace App\Console\Commands;

use App\Models\Part;
use App\Models\Setting;
use App\Services\ComponentRegistry;
use Illuminate\Console\Command;

class PartSync extends Command
{
    protected $signature = 'part:sync {part?}';

    protected $description = 'Create settings that newer part versions added, without touching existing values';

    public function handle(): int
    {
        $before = Setting::where('section', 'theme')->count();
        $done = [];

        Part::query()
            ->when($this->argument('part'), fn($q, $name) => $q->where('part', $name))
            ->orderBy('id')
            ->get()
            ->each(function (Part $part) use (&$done) {
                $key = $part->area_name . '_' . $part->part;
                if (isset($done[$key])) {
                    return;
                }
                $done[$key] = true;
                $handler = ComponentRegistry::handler($part->part);
                if ($handler !== null && method_exists($handler, 'onAdd')) {
                    $handler::onAdd($part);
                }
            });

        $added = Setting::where('section', 'theme')->count() - $before;
        $this->info(count($done) . " parts synced, {$added} settings added.");

        return self::SUCCESS;
    }
}
