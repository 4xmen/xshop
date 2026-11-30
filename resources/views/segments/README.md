# xShop Theme Parts — Component Rules

Every theme part (a folder under `resources/views/segments/{segment}/{Part}`) follows the same rules,
so any combination an admin picks in the area designer looks like one site.
New parts are welcome. They just have to follow this page, and `php artisan part:check` enforces most of it.

```bash
php artisan make:part MyPart products            # scaffold that already follows the rules
php artisan make:part MyPart products --replaces=OldPart   # also marks OldPart as legacy
php artisan part:check MyPart                    # lint one part
php artisan part:check --segment=products        # lint a segment
php artisan part:sync                            # create settings that new part versions added
```

After adding or changing a part: `php artisan client && npm run build`.

## 1. Anatomy

| File | Role |
| --- | --- |
| `{Part}.json` | Manifest: `name` (= folder), `version`, `author`, `license`, `legacy`, `replacement`, `variants` |
| `{Part}.php` | Handler `Resources\Views\Segments\{Part}` with `onAdd`, `onRemove`, `onMount`, all `(?Part $part = null)` |
| `{Part}.blade.php` | Markup, receives `$data` (the `Part` model) |
| `{Part}.scss` | Styles, scoped under `.{Part}` |
| `{Part}.js` | Behaviour, empty when not needed |
| `screenshot.webp` | Picker preview |

No code comments in any of these files.

## 2. Markup

Root is always the section primitive. It adds `x-section`, the `{Part}` class, `live-setting` and `data-live`
(live edit depends on the last two), the container and the size-container for container queries.

```blade
<x-ui.section :data="$data" :variant="$variant">
    <x-ui.heading :title="$title" :subtitle="$subtitle" :action-url="$url"/>
    <div class="x-grid x-grid--4">
        @forelse($items as $item)
            <x-ui.product-card :product="$item"/>
        @empty
            <x-ui.empty/>
        @endforelse
    </div>
</x-ui.section>
```

Primitives (`resources/views/components/ui`):

| Component | Use for |
| --- | --- |
| `x-ui.section` | Root. `variant`: `default` `surface` `primary` `secondary`. `spacing`: `flush` `tight`. `:container="false"` for full-bleed |
| `x-ui.heading` | Section title block: `eyebrow`, `title`, `subtitle`, `action-url` / `action` slot, `level`, `size`, `align` |
| `x-ui.button` | Every button and call-to-action link. `variant`: `primary` `secondary` `outline` `ghost` `light`. `size`: `sm` `lg` |
| `x-ui.image` | Every `<img>`: always `alt`, `width`, `height`, lazy by default (`:lazy="false"` only for the first visible hero image) |
| `x-ui.slider` | Every carousel. `:items="['xs'=>1,'md'=>2,'lg'=>4]"`, `autoplay`, `nav`, `controls`, `loop`. Children are the slides |
| `x-ui.product-card` | Product tiles. Renders the product-grid part the admin chose, never a private card |
| `x-ui.post-card`, `x-ui.category-card` | Post and category tiles |
| `x-ui.empty` | Empty state. A part never renders a blank box or crashes when its query is empty |

Utility classes (`resources/sass/client-custom/_ui.scss`): `x-grid` (`--2` `--3` `--4` `--6` `--split` `--auto`),
`x-scroller`, `x-stack`, `x-card` (`__media` `__body` `__title` `__text` `__meta`), `x-badge`, `x-price`,
`x-chips`, `x-icon`, `x-media`, `x-prose`, `x-link`, `x-overlay`, `x-sr-only`, `x-flip-ltr`.

Markup rules:

- One `<h1>` per page. Whoever renders the page title first claims it through `pageHeading()` (returns `h1` once, then `h2`):
  the default header when it is shown, otherwise the page part. `<x-ui.heading :level="1">` does this for you;
  for custom markup use `@php($hTag = pageHeading())<{{ $hTag }}>…</{{ $hTag }}>`. Section titles are `<h2>`, card titles `<h3>`.
  If the file also has an `@php … @endphp` block below that line, set `$hTag` inside the block instead: Blade would swallow
  everything between an inline `@php(` and the next `@endphp`.
- No nested `<a>`. A whole-card link is `x-card--link` with the link on `x-card__title`.
- Icon-only buttons and links have `aria-label`. Decorative icons have `aria-hidden="true"`.
- Directional icons (arrows, chevrons) get `x-flip-ltr`, so they point the right way in LTR.
- Query models through helpers (`productGridBlade()`, `getParts()`), not `Area::where(...)` in Blade.

## 3. Colour

Components use `--x-*` tokens only (`resources/sass/client-custom/_tokens.scss`).
No hex, `rgb()`, `hsl()` or named colours in a part; `part:check` rejects them.

| Token | Meaning |
| --- | --- |
| `--x-primary`, `--x-on-primary` | Brand colour from GFX (fills) and the text that sits on it (black or white, chosen by WCAG contrast) |
| `--x-primary-ink` | Brand colour for text, links and icons on the page background; darkened server-side until it reaches 4.5:1 |
| `--x-secondary`, `--x-on-secondary`, `--x-secondary-ink` | Same set for the accent colour |
| `--x-bg`, `--x-text` | Page background and body text from GFX |
| `--x-surface`, `--x-surface-2` | Cards, panels, inputs |
| `--x-muted`, `--x-subtle` | Secondary and tertiary text |
| `--x-border`, `--x-border-strong` | Hairlines and input borders |
| `--x-primary-soft`, `--x-primary-strong`, `--x-secondary-soft` | Tinted fills, hover and pressed states |
| `--x-overlay`, `--x-on-overlay` | Image overlays and the text on them |
| `--x-success`, `--x-danger`, `--x-warning`, `--x-info` | Status only, never decoration |
| `--x-focus` | Focus ring |

Never use `--x-primary` as a text colour: fills use `--x-primary`, text uses `--x-primary-ink`.
Text on a coloured fill always uses the matching `--x-on-*` token. Tints are made with `color-mix()` on tokens.

A colour the admin picks per part is a `COLOR` setting with `data.name`; it is exposed as a CSS variable
and always used with a token fallback: `background: var(--my-part-bg, var(--x-surface));`.
Every `COLOR` setting also gets a readable companion `--{name}-on` (black or white, whichever contrasts more), so text on an
admin colour is `color: var(--my-part-bg-on, var(--x-on-primary));`. A default text colour for a new setting is
`getGrayscaleTextColor($background)`, never a fixed `#ffffff`.

## 4. Spacing, type, shape

- Spacing: `--x-space-1` … `--x-space-8` (4, 8, 12, 16, 24, 32, 48, 64 px). Section rhythm `--x-section-y`, grid gap `--x-gap`.
- Type: `--x-fs-xs` 12 · `sm` 14 · `base` 16 · `lg` 18 · `xl` 20–24 · `2xl` 24–32 · `3xl` 30–44 · `display` 36–64 (the larger steps are fluid `clamp()`), weights `--x-fw-light|regular|medium|bold|black`, line heights `--x-lh-tight` 1.25 for headings and `--x-lh-base` 1.7 for Persian/Latin body text. Nothing below `--x-fs-xs` (12px), and 12px only for meta text.
- Contrast: body text 4.5:1, large text (24px, or 18.66px bold) and UI borders/icons 3:1.
- Radius: `--x-radius` (from GFX), `-sm`, `-lg`, `-pill`. Shadow: `--x-shadow` (from GFX), `-sm`, `-md`, `-lg`.
- Motion: `@include transition(transform, opacity)`; it already respects reduced motion.
- Controls: `--x-control-h-sm` 40px, `--x-control-h` 44px, `--x-control-h-lg` 52px (Material 3 / Apple HIG). Every tap target is at least 24×24px (WCAG 2.2 AA), primary and fixed controls `--x-tap` 44px.
- Button text is never below `--x-fs-sm` (14px); body text is `--x-fs-base` (16px); form inputs use 16px so iOS does not zoom.
- Bootstrap `.btn`, `.form-control`, `.form-select`, pagination and tooltips are mapped to these tokens in `client-custom/_bootstrap-bridge.scss`, so legacy Bootstrap markup matches `x-btn`; new markup still prefers `x-ui.button`.
- No `!important`.

## 5. Responsive

Mobile first. One scale for the whole site, the same as Bootstrap and `xSlider.js`:

| Name | Min width |
| --- | --- |
| `xs` | 0 |
| `sm` | 576px |
| `md` | 768px |
| `lg` | 992px |
| `xl` | 1200px |

No raw `@media` in a part. Use the mixins from `resources/sass/foundation`:

```scss
@use "../../../../sass/foundation" as *;

.MyPart {
    .x-grid {
        @include cq-up(md) { --x-cols: 3; }
    }
    .menu-panel {
        @include down(lg) { position: fixed; }
    }
}
```

| Mixin | Use it in |
| --- | --- |
| `cq-up($bp)`, `cq-down($bp)` | Content parts. Reacts to the width of the section, so a part works in a sidebar too. Applies to the section's descendants, not to the `.{Part}` root itself |
| `up($bp)`, `down($bp)`, `between($a, $b)` | Viewport-bound parts: menu, header, top, footer, floats, preloader, anything `position: fixed` |
| `hover`, `pointer-fine`, `focus-ring`, `reduced-motion`, `dark` | Interaction and preference states (`hover` wraps `&:hover`, `pointer-fine` wraps any block for mouse users) |
| `line-clamp($n)`, `visually-hidden`, `reset-list`, `cover`, `overlay($a)` | Common patterns |

Viewport-bound parts don't use `x-ui.section`'s container query for their fixed children:
a size container becomes the containing block of `position: fixed` descendants.
They render their own root with `live-setting` and `data-live`.

## 6. Settings

Settings are created in `onAdd` through `App\Support\PartSetting`, never with raw `Setting` models:

```php
PartSetting::add($part, 'title', 'TEXT', __('Latest products'), __('Title'), 6);
PartSetting::add($part, 'limit', 'NUMBER', 8, __('Items'), 3);
PartSetting::select($part, 'variant', ['grid' => __('Grid'), 'slider' => __('Slider')], 'grid', __('Layout'));
PartSetting::add($part, 'bg', 'COLOR', null, __('Background'), 3, ['name' => 'my-part-bg']);
PartSetting::add($part, 'image', 'FILE', null, __('Image'), 6);
```

- Keys are `{area}_{Part}_{name}`. `PartSetting::add` skips keys that already exist and the observer removes them on `onRemove`.
- Every setting has a sensible default, and the Blade works when the setting is missing or empty:
  sites upgraded from an older version only get new settings after `part:sync`.
- Choices are a `SELECT` with `variant`, `layout` or `style` as the name, instead of a new part per look.
- Read with `getSetting($data->area_name.'_'.$data->part.'_name')` in Blade or `PartSetting::get($part, 'name', $default)` in PHP.

## 7. JavaScript

- No `console.log`, no globals except what the part needs to expose.
- Carousels use `x-ui.slider`; no private `tns()` setup.
- Query inside the part root (`document.querySelectorAll('.MyPart')`) and guard missing nodes (`?.`).
- Respect `prefers-reduced-motion` for anything that moves on its own.

## 8. Variants and legacy

Fewer, better parts. A family of look-alike parts becomes one canonical part with a `variant` setting.
The others stay so existing sites keep rendering, but their manifest says:

```json
"legacy": true,
"replacement": "LatestProducts"
```

Legacy parts are hidden in the designer unless "Show legacy components" is on, sort after canonical parts,
and still have to pass `part:check`. Never delete a part that an installation might use.

## 9. Done checklist

- [ ] `php artisan part:check {Part}` passes
- [ ] Looks right at 360px, 768px and 1280px; no horizontal scroll at 360px
- [ ] Works in RTL and LTR
- [ ] Empty state shown when there is no data
- [ ] Every image has `alt`, `width`, `height`, and `loading="lazy"` unless it is above the fold
- [ ] Keyboard: every control is reachable and shows the focus ring
- [ ] Text contrast at least 4.5:1 on light and dark GFX colours
- [ ] Settings have defaults, the part renders on a site that never ran its `onAdd`
- [ ] `screenshot.webp` updated
