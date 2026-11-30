<?php

namespace App\Observers;

use App\Models\Part;
use App\Support\PartSetting;
use App\Services\ComponentRegistry;

class PartObsever
{
    public function created(Part $part): void
    {
        if ($this->hasSibling($part, $part->part)) {
            return;
        }
        $this->call($part->part, 'onAdd', $part);
    }

    public function updated(Part $part): void
    {
        if (!$part->wasChanged('part')) {
            return;
        }

        $oldName = $part->getOriginal('part');
        if (!$this->hasSibling($part, $oldName)) {
            $old = clone $part;
            $old->part = $oldName;
            $this->call($oldName, 'onRemove', $old);
        }

        if (!$this->hasSibling($part, $part->part)) {
            $this->call($part->part, 'onAdd', $part);
        }
    }

    public function deleted(Part $part): void
    {
        if ($this->hasSibling($part, $part->part)) {
            return;
        }
        $this->call($part->part, 'onRemove', $part);
    }

    private function call(?string $name, string $method, Part $part): void
    {
        $handler = ComponentRegistry::handler($name);
        if ($handler !== null && method_exists($handler, $method)) {
            $handler::$method($part);
        }

        if ($method === 'onRemove' && $name) {
            PartSetting::removeAll($part);
        }
    }

    private function hasSibling(Part $part, ?string $name): bool
    {
        $query = Part::where('part', $name)->where('id', '!=', $part->id);
        if ($part->area_id) {
            $query->where('area_id', $part->area_id);
        } else {
            $query->whereNull('area_id')->where('custom', $part->custom);
        }

        return $query->exists();
    }
}
