<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Part;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\ComponentRegistry;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AreaDesignTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Artisan::shouldReceive('call')->andReturn(0);
    }

    private function admin(): User
    {
        return User::where('role', 'DEVELOPER')->firstOrFail();
    }

    private function save(Area $area, array $parts, array $removed = [], ?string $url = null)
    {
        return $this->actingAs($this->admin())->post($url ?? route('admin.area.update', $area->name), [
            'parts' => array_map(fn($p) => json_encode($p), $parts),
            'removed' => json_encode($removed),
            'use_default' => $area->use_default ? 1 : null,
        ]);
    }

    private function current(Area $area): array
    {
        return $area->parts()->orderBy('sort')->get()
            ->map(fn(Part $p) => ['id' => $p->id, 'segment' => $p->segment, 'part' => $p->part])
            ->all();
    }

    private function sandboxArea(): Area
    {
        $area = Area::where('name', 'index')->firstOrFail();
        foreach ($area->parts as $part) {
            $part->delete();
        }
        return $area->refresh();
    }

    public function test_registry_lists_every_component_folder(): void
    {
        $count = collect(ComponentRegistry::all())->flatten(1)->count();
        $folders = count(glob(resource_path('views/segments/*/*/*.json')));
        $this->assertSame($folders, $count);
    }

    public function test_design_page_is_not_cached_publicly(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.area.design', 'index'));
        $response->assertOk();
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_same_component_twice_in_one_area_saves(): void
    {
        $area = $this->sandboxArea();
        $part = ['id' => null, 'segment' => 'products', 'part' => 'ProductsSlider'];

        $this->save($area, [$part, $part])->assertSessionHasNoErrors();

        $this->assertSame(2, $area->parts()->where('part', 'ProductsSlider')->count());
        $this->assertSame(1, Setting::where('key', 'index_ProductsSlider_title')->count());
    }

    public function test_removing_one_duplicate_keeps_shared_settings(): void
    {
        $area = $this->sandboxArea();
        $part = ['id' => null, 'segment' => 'products', 'part' => 'ProductsSlider'];
        $this->save($area, [$part, $part]);
        [$first, $second] = $this->current($area);

        $this->save($area, [$second], [$first['id']])->assertSessionHasNoErrors();

        $this->assertTrue(Setting::where('key', 'index_ProductsSlider_title')->exists());
    }

    public function test_remove_then_add_again_does_not_fail(): void
    {
        $area = $this->sandboxArea();
        $slider = ['id' => null, 'segment' => 'products', 'part' => 'ProductsSlider'];
        $this->save($area, [$slider]);
        [$saved] = $this->current($area);

        $this->save($area, [], [$saved['id']])->assertSessionHasNoErrors();
        $this->assertFalse(Setting::where('key', 'LIKE', 'index_ProductsSlider_%')->exists());

        $this->save($area, [$slider])->assertSessionHasNoErrors();
        $this->assertSame(1, $area->parts()->count());
    }

    public function test_removed_list_with_unsaved_part_is_ignored(): void
    {
        $area = $this->sandboxArea();
        $part = ['id' => null, 'segment' => 'index', 'part' => 'CounterGrid'];

        $this->save($area, [$part], [null])->assertSessionHasNoErrors();

        $this->assertSame(1, $area->parts()->count());
    }

    public function test_max_parts_is_enforced_on_server(): void
    {
        $area = Area::where('name', 'invoice')->firstOrFail();
        $before = $area->parts()->count();
        $extra = array_fill(0, (int)$area->max + 1, ['id' => null, 'segment' => 'other', 'part' => 'SvgList']);

        $this->save($area, $extra)->assertSessionHasErrors('parts');

        $this->assertSame($before, $area->parts()->count());
    }

    public function test_part_outside_valid_segments_is_rejected(): void
    {
        $area = Area::where('name', 'invoice')->firstOrFail();
        $before = $area->parts()->count();

        $this->save($area, [['id' => null, 'segment' => 'slider', 'part' => 'SliderSimple']])
            ->assertSessionHasErrors('parts');

        $this->assertSame($before, $area->parts()->count());
    }

    public function test_unknown_component_is_rejected(): void
    {
        $area = $this->sandboxArea();

        $this->save($area, [['id' => null, 'segment' => 'index', 'part' => 'DoesNotExist']])
            ->assertSessionHasErrors('parts');

        $this->assertSame(0, $area->parts()->count());
    }

    public function test_existing_area_layouts_still_validate(): void
    {
        foreach (Area::with('parts')->get() as $area) {
            foreach ($area->parts as $part) {
                $this->assertTrue(ComponentRegistry::exists($part->segment, $part->part), $area->name . ' ' . $part->part);
                $this->assertContains($part->segment, $area->segment, $area->name . ' ' . $part->segment);
            }
        }
    }

    public function test_product_custom_design_is_used_on_product_page(): void
    {
        if (Product::count() == 0) {
            Product::factory(1)->create();
        }
        $product = Product::first();
        $url = route('admin.area.update.model', ['Product', $product->id]);

        $this->save(Area::where('name', 'product')->firstOrFail(),
            [['id' => null, 'segment' => 'other', 'part' => 'SvgList']], [], $url)
            ->assertSessionHasNoErrors();

        $parts = getParts('product', 'product' . $product->id);
        $this->assertSame(['SvgList'], $parts->pluck('part')->all());
    }

    public function test_product_grid_blade_falls_back_when_area_is_empty(): void
    {
        $area = Area::where('name', 'product-grid')->firstOrFail();
        foreach ($area->parts as $part) {
            $part->delete();
        }

        $this->assertSame('segments.product_grid.DefaultProductGrid.DefaultProductGrid', $area->defPart());
    }
}
