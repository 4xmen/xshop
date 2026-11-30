@php
    $preset = $preset ?? [];
    $opt = fn (string $key, $default = null) => array_key_exists($key, $preset) ? $preset[$key] : partSetting($data, $key, $default);
    $variant = (string) $opt('variant', 'overlay');
    $variant = in_array($variant, ['overlay', 'split', 'caption', 'mosaic', 'minimal'], true) ? $variant : 'overlay';
    $ratio = (string) $opt('ratio', '16x9') === '21x9' ? '21x9' : '16x9';
    $autoplay = (bool) $opt('autoplay', true);
    $prefix = $data->area_name . '_' . $data->part . '_';
    $plain = fn ($html) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES | ENT_HTML5)));
    $slides = \App\Models\Slider::where('status', 1)->get()->map(function ($slider) use ($prefix, $plain) {
        $body = (string) $slider->body;
        $title = '';
        if (preg_match('/<h[1-6]\b[^>]*>(.*?)<\/h[1-6]>/is', $body, $match)) {
            $title = $plain($match[1]);
            $body = str_replace($match[0], ' ', $body);
        }
        $text = $plain($body);
        if ($title === '' && mb_strlen($text) <= 90) {
            $title = $text;
            $text = '';
        }
        $extra = $slider->dataz;
        $text = trim($text . ' ' . $plain($extra[$prefix . 'subtitle'] ?? ''));
        $link = trim((string) ($extra[$prefix . 'link'] ?? ''));
        $button = trim((string) ($extra[$prefix . 'btn'] ?? ''));

        return (object) [
            'image' => $slider->imgUrl(),
            'eyebrow' => $plain($extra[$prefix . 'eyebrow'] ?? ''),
            'title' => $title,
            'text' => $text,
            'link' => $link !== '' ? fixUrlLang($link) : null,
            'button' => $button !== '' ? __($button) : __('Read more'),
            'alt' => $title !== '' ? $title : \Illuminate\Support\Str::limit($text, 120),
        ];
    });
    $tiles = collect();
    $main = $slides;
    if ($variant === 'mosaic' && $slides->count() > 1) {
        $tiles = $slides->slice(1, 2)->values();
        $main = $slides->take(1)->concat($slides->slice(3))->values();
    }
    $layout = $variant === 'mosaic' ? 'overlay' : $variant;
    $headingIndex = $main->search(fn ($slide) => $slide->title !== '');
    $headingTag = $headingIndex !== false ? pageHeading() : 'h2';
@endphp
<x-ui.section :data="$data" spacing="tight" class="HeroSlider HeroSlider--{{ $variant }} HeroSlider--ratio-{{ $ratio }}">
    @if($slides->isEmpty())
        <x-ui.empty icon="ri-slideshow-3-line" :message="__('No slides yet')"/>
    @else
        <div @class(['HeroSlider__stage', 'HeroSlider__stage--tiles' => $tiles->isNotEmpty(), 'HeroSlider__stage--pair' => $tiles->count() === 2])>
            <div class="HeroSlider__main">
                <x-ui.slider class="HeroSlider__slider" :items="['xs' => 1]" :autoplay="$autoplay" :interval="5000"
                             :controls="$main->count() > 1" :gutter="0" :label="__('Slider')">
                    @foreach($main as $slide)
                        <div class="HeroSlider__slide">
                            @if($layout === 'split')
                                <div class="HeroSlider__split">
                                    <div class="HeroSlider__media">
                                        <x-ui.image :src="$slide->image" :alt="$slide->alt" width="1600" height="1200" :lazy="!$loop->first"/>
                                    </div>
                                    <div class="HeroSlider__content">
                                        @if($slide->eyebrow !== '')
                                            <p class="x-eyebrow HeroSlider__eyebrow">{{ $slide->eyebrow }}</p>
                                        @endif
                                        @if($slide->title !== '')
                                            <{{ $loop->index === $headingIndex ? $headingTag : 'h2' }} class="HeroSlider__title">{{ $slide->title }}</{{ $loop->index === $headingIndex ? $headingTag : 'h2' }}>
                                        @endif
                                        @if($slide->text !== '')
                                            <p class="HeroSlider__text">{{ $slide->text }}</p>
                                        @endif
                                        @if($slide->link)
                                            <x-ui.button :href="$slide->link" size="lg" class="HeroSlider__cta">{{ $slide->button }}</x-ui.button>
                                        @endif
                                    </div>
                                </div>
                            @elseif($layout === 'minimal')
                                <div class="HeroSlider__minimal">
                                    <div class="HeroSlider__content">
                                        @if($slide->eyebrow !== '')
                                            <p class="x-eyebrow HeroSlider__eyebrow">{{ $slide->eyebrow }}</p>
                                        @endif
                                        @if($slide->title !== '')
                                            <{{ $loop->index === $headingIndex ? $headingTag : 'h2' }} class="HeroSlider__title">{{ $slide->title }}</{{ $loop->index === $headingIndex ? $headingTag : 'h2' }}>
                                        @endif
                                        @if($slide->text !== '')
                                            <p class="HeroSlider__text">{{ $slide->text }}</p>
                                        @endif
                                        @if($slide->link)
                                            <x-ui.button :href="$slide->link" size="lg" class="HeroSlider__cta">{{ $slide->button }}</x-ui.button>
                                        @endif
                                    </div>
                                    <div class="HeroSlider__media">
                                        <x-ui.image :src="$slide->image" :alt="$slide->alt" width="1920" height="1080" :lazy="!$loop->first"/>
                                    </div>
                                </div>
                            @elseif($layout === 'caption')
                                <figure class="HeroSlider__figure">
                                    <div class="HeroSlider__media">
                                        @if($slide->link)
                                            <a href="{{ $slide->link }}" class="HeroSlider__media-link" @if($slide->alt === '') aria-label="{{ $slide->button }}" @endif>
                                                <x-ui.image :src="$slide->image" :alt="$slide->alt" width="1920" height="1080" :lazy="!$loop->first"/>
                                            </a>
                                        @else
                                            <x-ui.image :src="$slide->image" :alt="$slide->alt" width="1920" height="1080" :lazy="!$loop->first"/>
                                        @endif
                                    </div>
                                    @if($slide->title !== '' || $slide->text !== '')
                                        <figcaption class="HeroSlider__caption">{{ $slide->title !== '' ? $slide->title : $slide->text }}</figcaption>
                                    @endif
                                </figure>
                            @else
                                <div class="HeroSlider__frame">
                                    <div class="HeroSlider__media">
                                        <x-ui.image :src="$slide->image" :alt="$slide->alt" width="1920" height="1080" :lazy="!$loop->first"/>
                                    </div>
                                    @if($slide->eyebrow !== '' || $slide->title !== '' || $slide->text !== '' || $slide->link)
                                        <div class="HeroSlider__overlay">
                                            <div class="HeroSlider__content">
                                                @if($slide->eyebrow !== '')
                                                    <p class="HeroSlider__eyebrow">{{ $slide->eyebrow }}</p>
                                                @endif
                                                @if($slide->title !== '')
                                                    <{{ $loop->index === $headingIndex ? $headingTag : 'h2' }} class="HeroSlider__title">{{ $slide->title }}</{{ $loop->index === $headingIndex ? $headingTag : 'h2' }}>
                                                @endif
                                                @if($slide->text !== '')
                                                    <p class="HeroSlider__text">{{ $slide->text }}</p>
                                                @endif
                                                @if($slide->link)
                                                    <x-ui.button :href="$slide->link" variant="inverse" class="HeroSlider__cta">{{ $slide->button }}</x-ui.button>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </x-ui.slider>
            </div>
            @if($tiles->isNotEmpty())
                <ul class="HeroSlider__tiles">
                    @foreach($tiles as $tile)
                        <li class="HeroSlider__tile-item">
                            <{{ $tile->link ? 'a' : 'div' }} @if($tile->link) href="{{ $tile->link }}" @endif class="HeroSlider__tile">
                                <x-ui.image :src="$tile->image" :alt="$tile->alt" width="960" height="960" class="HeroSlider__tile-img"/>
                                @if($tile->title !== '' || $tile->text !== '' || $tile->link)
                                    <span class="HeroSlider__tile-body">
                                        @if($tile->eyebrow !== '')
                                            <span class="HeroSlider__tile-eyebrow">{{ $tile->eyebrow }}</span>
                                        @endif
                                        @if($tile->title !== '' || $tile->text !== '')
                                            <span class="HeroSlider__tile-title">{{ $tile->title !== '' ? $tile->title : $tile->text }}</span>
                                        @endif
                                        @if($tile->link)
                                            <span class="HeroSlider__tile-more">
                                                {{ $tile->button }}
                                                <i class="ri-arrow-left-line x-flip-ltr" aria-hidden="true"></i>
                                            </span>
                                        @endif
                                    </span>
                                @endif
                            </{{ $tile->link ? 'a' : 'div' }}>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif
</x-ui.section>
