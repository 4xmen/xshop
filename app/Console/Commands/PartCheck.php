<?php

namespace App\Console\Commands;

use App\Services\ComponentRegistry;
use App\Support\PartRules;
use Illuminate\Console\Command;

class PartCheck extends Command
{
    protected $signature = 'part:check {part?} {--segment=} {--json}';

    protected $description = 'Check theme parts against the component rules';

    public function handle(): int
    {
        $targets = [];
        foreach (ComponentRegistry::all() as $segment => $parts) {
            if ($this->option('segment') && $this->option('segment') !== $segment) {
                continue;
            }
            foreach ($parts as $part => $component) {
                if ($this->argument('part') && strcasecmp($this->argument('part'), $part) !== 0) {
                    continue;
                }
                $targets[] = [$segment, $part];
            }
        }

        $report = [];
        $errors = 0;
        foreach ($targets as [$segment, $part]) {
            $problems = PartRules::check($segment, $part);
            if ($problems !== []) {
                $report[$segment . '/' . $part] = $problems;
                $errors += count($problems);
            }
        }

        if ($this->option('json')) {
            $this->line(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            return $errors === 0 ? self::SUCCESS : self::FAILURE;
        }

        foreach ($report as $name => $problems) {
            $this->warn($name);
            foreach ($problems as $problem) {
                $this->line('  - ' . $problem);
            }
        }

        $this->newLine();
        $checked = count($targets);
        if ($errors === 0) {
            $this->info("{$checked} parts checked, all follow the rules.");
            return self::SUCCESS;
        }

        $this->error("{$checked} parts checked, " . count($report) . " with {$errors} problems.");
        return self::FAILURE;
    }
}
