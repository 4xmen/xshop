<?php

namespace Tests\Feature;

use App\Http\Controllers\ThemeController;
use App\Models\Setting;
use App\Support\PartRules;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ThemeDesignSystemTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $_SERVER['SERVER_NAME'] = 'localhost';
        Cache::flush();
    }

    public function test_every_part_follows_the_rules(): void
    {
        $this->artisan('part:check')->assertSuccessful();
    }

    public function test_inline_php_before_php_block_is_flagged(): void
    {
        $blade = "<x-ui.section :data=\"\$data\">@php(\$a = 1)<b>{{ \$a }}</b>\n@php\n\$b = 2;\n@endphp</x-ui.section>";

        $this->assertContains('blade: inline @php() before an @php block breaks compiling, move it into the block', PartRules::checkBlade($blade));
    }

    public function test_contrast_helpers_follow_wcag(): void
    {
        $this->assertEqualsWithDelta(21.0, contrastRatio('#000000', '#ffffff'), 0.01);
        $this->assertSame('#000000', getGrayscaleTextColor('#03b2b5'));
        $this->assertSame('#ffffff', getGrayscaleTextColor('#273763'));
        $this->assertNull(getGrayscaleTextColor('not-a-colour'));

        $ink = readableColor('#03b2b5', '#eeeeee');
        $this->assertGreaterThanOrEqual(4.5, contrastRatio($ink, '#eeeeee'));
        $this->assertSame('#0064c2', readableColor('#0064c2', '#eeeeee'));
    }

    public function test_page_heading_is_claimed_once(): void
    {
        $this->assertSame('h1', pageHeading());
        $this->assertSame('h2', pageHeading());
        $this->assertSame('h2', pageHeading());
    }

    public function test_colour_settings_get_a_readable_companion_variable(): void
    {
        $setting = new Setting();
        $setting->key = 'test_design_system_bg';
        $setting->section = 'theme';
        $setting->type = 'COLOR';
        $setting->title = 'Test colour';
        $setting->value = '#273763';
        $setting->raw = '#273763';
        $setting->data = json_encode(['name' => 'test-ds-bg']);
        $setting->save();

        $css = app(ThemeController::class)->cssVariables()->getContent();

        $this->assertStringContainsString('--test-ds-bg:#273763;', $css);
        $this->assertStringContainsString('--test-ds-bg-on:#ffffff;', $css);
    }
}
