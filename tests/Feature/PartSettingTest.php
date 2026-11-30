<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Part;
use App\Models\Setting;
use App\Support\PartRules;
use App\Support\PartSetting;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PartSettingTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $_SERVER['SERVER_NAME'] = 'localhost';
        Cache::flush();
        PartSetting::flush();
    }

    private function part(string $name = 'LatestProducts', string $segment = 'products'): Part
    {
        $part = new Part();
        $part->area_id = Area::where('name', 'index')->value('id');
        $part->segment = $segment;
        $part->part = $name;
        $part->sort = 99;

        return $part;
    }

    public function test_add_creates_setting_once_and_keeps_admin_value(): void
    {
        $part = $this->part();
        Setting::where('key', 'LIKE', 'index_LatestProducts_%')->delete();

        $setting = PartSetting::add($part, 'title', 'TEXT', 'Default title');
        $this->assertNotNull($setting);
        $setting->value = 'Admin title';
        $setting->save();

        $this->assertNull(PartSetting::add($part, 'title', 'TEXT', 'Default title'));
        $this->assertSame('Admin title', $setting->fresh()->value);
    }

    public function test_select_stores_options_and_first_value(): void
    {
        $part = $this->part();
        Setting::where('key', 'index_LatestProducts_layout')->delete();

        $setting = PartSetting::select($part, 'layout', ['grid' => 'Grid', 'scroller' => 'Scroll']);

        $this->assertSame('SELECT', $setting->type);
        $this->assertSame('grid', $setting->value);
        $this->assertSame(['grid' => 'Grid', 'scroller' => 'Scroll'], json_decode($setting->data, true)['options']);
    }

    public function test_get_falls_back_only_when_setting_is_missing(): void
    {
        $part = $this->part();
        Setting::where('key', 'LIKE', 'index_LatestProducts_%')->delete();
        PartSetting::flush();

        $this->assertSame('Fallback', partSetting($part, 'subtitle', 'Fallback'));

        PartSetting::add($part, 'subtitle', 'TEXT', '');
        Cache::flush();

        $this->assertSame('', partSetting($part, 'subtitle', 'Fallback'));
        $this->assertSame('Fallback', partSetting(null, 'subtitle', 'Fallback'));
    }

    public function test_remove_all_only_touches_the_part_prefix(): void
    {
        $part = $this->part('SimpleTextLink', 'index');
        PartSetting::add($part, 'title', 'TEXT', 'a');
        PartSetting::add($this->part('SimpleTextLinkPlus', 'index'), 'title', 'TEXT', 'b');

        PartSetting::removeAll($part);

        $this->assertFalse(Setting::where('key', 'index_SimpleTextLink_title')->exists());
        $this->assertTrue(Setting::where('key', 'index_SimpleTextLinkPlus_title')->exists());
    }

    public function test_part_sync_adds_missing_settings_without_overwriting(): void
    {
        $area = Area::where('name', 'index')->first();
        $part = $this->part();
        $part->save();
        Setting::where('key', 'LIKE', 'index_LatestProducts_%')->delete();
        PartSetting::add($part, 'title', 'TEXT', 'Kept');

        $this->artisan('part:sync', ['part' => 'LatestProducts'])->assertSuccessful();

        $this->assertSame('Kept', Setting::where('key', 'index_LatestProducts_title')->first()->value);
        $this->assertTrue(Setting::where('key', 'index_LatestProducts_layout')->exists());
        $this->assertTrue(Setting::where('key', 'index_LatestProducts_limit')->exists());
        $this->assertNotNull($area);
    }

    public function test_rules_flag_common_violations(): void
    {
        $scss = PartRules::checkScss(".Foo {\n    color: #fff;\n    @media (max-width: 10px) { color: red; }\n}\n// note", 'Foo');
        $this->assertContains('scss: hex colour, use --x-* tokens', $scss);
        $this->assertContains('scss: raw @media, use up()/down()/cq-up()/cq-down() or reduced-motion', $scss);
        $this->assertContains('scss: remove comments', $scss);

        $blade = PartRules::checkBlade('<section class="Foo"><a href="#"><img src="x"><a href="#">b</a></a></section>');
        $this->assertContains('blade: root must be <x-ui.section> or carry live-setting + data-live', $blade);
        $this->assertContains('blade: <img> without alt (use <x-ui.image>)', $blade);
        $this->assertContains('blade: nested <a> elements', $blade);

        $js = PartRules::checkJs("console.log(1);\ntns({container: '.a'});");
        $this->assertContains('js: remove console.log', $js);
        $this->assertContains('js: use <x-ui.slider> instead of a private tiny-slider setup', $js);
    }

    public function test_rules_ignore_urls_and_strings(): void
    {
        $this->assertSame([], PartRules::checkScss(".Foo {\n    background: url(\"https://x.test/a.png#frag\");\n    content: \"//\";\n}", 'Foo'));
        $this->assertSame([], PartRules::checkJs("const u = 'https://x.test';"));
    }

    public function test_reference_parts_follow_the_rules(): void
    {
        $this->assertSame([], PartRules::check('products', 'LatestProducts'));
        $this->assertSame([], PartRules::check('product_grid', 'DefaultProductGrid'));
    }
}
