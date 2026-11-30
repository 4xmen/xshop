@php
    $category = $product->category;
    $media = $product->getMedia();
    $imageSize = imageSizeConvertValidate('product_image');
    $otherCategories = $category
        ? $product->categories()->where('id', '<>', $category->id)->get()
        : $product->categories()->get();
    $hasTable = filled(trim((string) $product->table));
    $sideText = partSetting($data, 'text');
@endphp
<x-ui.section :data="$data" class="product-page" spacing="tight">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb faraz-breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ homeUrl() }}">{{ config('app.name') }}</a>
            </li>
            @if($category)
                <li class="breadcrumb-item">
                    <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
                </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="faraz-layout">
        <div class="faraz-main">
            <div class="faraz-box faraz-detail">
                <div id="preview" class="faraz-media">
                    <a href="{{ $product->imgUrl() }}" class="light-box glightbox" data-gallery="faraz-products"
                       aria-label="{{ __('Zoom image') }}">
                        <x-ui.image :src="$product->imgUrl()" :alt="$product->name" class="faraz-main-image"
                                    :width="$imageSize[0]" :height="$imageSize[1]" :lazy="false"/>
                    </a>
                </div>
                <div class="faraz-summary">
                    @php($hTag = pageHeading())<{{ $hTag }} class="faraz-title">{{ $product->name }}</{{ $hTag }}>
                    <dl class="faraz-list">
                        @if(filled($product->sku))
                            <div class="faraz-list-item">
                                <dt>{{ __('SKU') }}</dt>
                                <dd><b>{{ $product->sku }}</b></dd>
                            </div>
                        @endif
                        @if($category || $otherCategories->isNotEmpty())
                            <div class="faraz-list-item">
                                <dt>{{ __('Categories') }}</dt>
                                <dd>
                                    @foreach($otherCategories as $cat)
                                        <a href="{{ $cat->webUrl() }}">{{ $cat->name }}</a>@if(!$loop->last || $category),@endif
                                    @endforeach
                                    @if($category)
                                        <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
                                    @endif
                                </dd>
                            </div>
                        @endif
                        <div class="faraz-list-item">
                            <dt>{{ __('View') }}</dt>
                            <dd><b>{{ number_format($product->view) }}</b></dd>
                        </div>
                    </dl>
                    <ul class="faraz-float-btn">
                        <li>
                            <button type="button" class="fav-btn x-btn x-btn--outline x-btn--icon"
                                    data-slug="{{ $product->slug }}" data-is-fav="{{ $product->isFav() }}"
                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="custom-tooltip"
                                    data-bs-title="{{ __('Add to / Remove from favorites') }}"
                                    aria-label="{{ __('Add to / Remove from favorites') }}">
                                <i class="ri-heart-line" aria-hidden="true"></i>
                                <i class="ri-heart-fill" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li>
                            <a href="#share-modal" class="share-btn x-btn x-btn--outline x-btn--icon"
                               data-bs-toggle="tooltip" data-bs-placement="top"
                               data-bs-custom-class="custom-tooltip"
                               data-bs-title="{{ __('Share') }}" aria-label="{{ __('Share') }}">
                                <i class="ri-share-line" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <button type="button" class="compare-btn x-btn x-btn--outline x-btn--icon"
                                    data-slug="{{ $product->slug }}"
                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="custom-tooltip"
                                    data-bs-title="{{ __('Add to compare list') }}"
                                    aria-label="{{ __('Add to compare list') }}">
                                <i class="ri-scales-3-line" aria-hidden="true"></i>
                            </button>
                        </li>
                    </ul>
                </div>
                <div id="hidden-images" hidden>
                    @foreach($media as $k => $item)
                        <a href="{{ $item->getUrl() }}" class="light-box glightbox" data-gallery="faraz-products"
                           tabindex="-1">
                            <x-ui.image :src="$item->getUrl('product-image')" id="hidden-img-{{ $k }}"
                                        :alt="$product->name" :width="$imageSize[0]" :height="$imageSize[1]"/>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="faraz-box">
                <h2 class="faraz-heading"><span>{{ __('About') }} {{ $product->name }}</span></h2>
                @if(filled($product->excerpt))
                    <p class="faraz-excerpt">{{ $product->excerpt }}</p>
                @endif
                <button type="button" id="faraz-more" class="x-btn x-btn--ghost x-btn--sm" aria-expanded="false"
                        aria-controls="faraz-read-more">
                    {{ __('Read more') }}
                    <i class="ri-align-justify" aria-hidden="true"></i>
                </button>
                <div class="read-more x-prose" id="faraz-read-more" hidden>
                    {!! fixShortCode($product->description) !!}
                </div>

                <h2 id="faraz-detail" class="faraz-heading"><span>{{ __('Detail') }}</span></h2>
                <div class="faraz-scroll">
                    <table class="table table-striped table-bordered faraz-meta">
                        <tr class="text-center">
                            <th class="w-50">{{ __('Item') }}</th>
                            <th>{{ __('Value') }}</th>
                        </tr>
                        @foreach($product->fullMeta() as $meta)
                            <tr>
                                <td>
                                    <i class="{{ $meta['data']->icon }}" aria-hidden="true"></i>
                                    {{ $meta['data']->label }}
                                </td>
                                <td class="text-center">{!! $meta['human_value'] !!}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>

            <div class="faraz-box">
                @if($hasTable)
                    <h2 id="faraz-table" class="faraz-heading"><span>{{ __('Table') }}</span></h2>
                    <div class="x-prose faraz-scroll">
                        {!! $product->table !!}
                    </div>
                @endif

                <h2 id="faraz-comment" class="faraz-heading"><span>{{ __('Comments & Rate') }}</span></h2>
                <form id="rating-form" method="post" data-url="{{ route('client.rate') }}" class="faraz-rate-form">
                    @csrf
                    <input type="hidden" name="rateable_id" value="{{ $product->id }}">
                    <input type="hidden" name="rateable_type" value="{{ \App\Models\Product::class }}">
                    @foreach($product->evaluations() as $e)
                        <rate-input xtitle="{{ $e->title }}" xname="rate[{{ $e->id }}]"
                                    :xvalue="{{ detectRateCustomer(\App\Models\Product::class, $product->id, $e->id) }}"></rate-input>
                        <hr>
                    @endforeach
                    <button type="submit" class="x-btn x-btn--block" aria-label="{{ __('Send') }}">
                        <i class="ri-send-plane-line" aria-hidden="true"></i>
                    </button>
                </form>

                <div class="faraz-comments">
                    @foreach($data['comments'] ?? [] as $comment)
                        @include('segments.product.ProductFaraz.inc.comment', ['comment' => $comment])
                    @endforeach
                </div>

                <h2 class="faraz-heading"><span>{{ __('Post your comment') }}</span></h2>
                @include('components.err')
                <form id="comment-form" class="safe-form" method="post">
                    <div class="safe-url" data-url="{{route('client.comment.submit')}}"></div>
                    @csrf
                    <input type="hidden" name="commentable_type" value="{{ $data['commentable_type'] ?? \App\Models\Product::class }}">
                    <input type="hidden" name="commentable_id" value="{{ $data['commentable_id'] ?? $product->id }}">
                    <input type="hidden" name="parent_id" id="parent_id">
                    <div class="faraz-fields">
                        @if(auth()->check())
                            <span class="comment-as">{{ auth()->user()->name }}</span>
                        @elseif(auth('customer')->check())
                            <span class="comment-as">{{ auth('customer')->user()->name }}</span>
                        @else
                            <div class="faraz-field">
                                <label for="name" class="form-label">{{ __('Name') }}</label>
                                <input type="text" name="name" class="form-control" placeholder="{{ __('Name') }}"
                                       id="name" autocomplete="name">
                            </div>
                            <div class="faraz-field">
                                <label for="email" class="form-label">{{ __('Email') }}</label>
                                <input type="email" name="email" class="form-control" placeholder="{{ __('Email') }}"
                                       id="email" autocomplete="email">
                            </div>
                        @endif
                        <div class="faraz-field faraz-field--full">
                            <label for="faraz-message" class="form-label">{{ __('Message') }}</label>
                            <textarea name="message" id="faraz-message" placeholder="{{ __('Message...') }}"
                                      class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="faraz-submit">
                        <button type="submit" class="x-btn" aria-label="{{ __('Send') }}">
                            <i class="ri-send-plane-2-line" aria-hidden="true"></i>
                            {{ __('Send') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <aside class="faraz-side">
            <div class="faraz-box faraz-buy">
                <a href="#faraz-comment" class="faraz-rate">
                    <i class="ri-star-fill" aria-hidden="true"></i>
                    @if($product->rating_count)
                        {{ number_format($product->average_rating, 1) }} ({{ $product->rating_count }})
                    @else
                        {{ __('Without any rate') }}
                    @endif
                </a>
                <div class="price x-price">
                    <span id="price">{{ $product->getPrice() }}</span>
                    @if($product->hasDiscount())
                        <del id="price-old" class="x-price__old">{{ $product->oldPrice() }}</del>
                    @endif
                </div>
                @if($product->stock_status == 'IN_STOCK')
                    @if($product->quantities()->count()>0)
                        <quantities-add-to-card
                            :qz='@json($product->quantities)'
                            :props='@json(usableProp($category?->props))'
                            currency="{{config('app.currency.symbol')}}"
                            card-link="{{ route('client.product-card-toggle',$product->slug) }}"
                            :translate='@json(['add-to-card' => __('Add to card')])'
                            @if($product->hasDiscount())
                                :discount='@json($product->activeDiscounts()->first())'
                            @endif
                        ></quantities-add-to-card>
                    @else
                        <a href="{{ route('client.product-card-toggle',$product->slug) }}"
                           class="add-to-card x-btn x-btn--lg x-btn--block">
                            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                            {{ __('Add to card') }}
                        </a>
                    @endif
                @else
                    <span class="x-btn x-btn--lg x-btn--block x-btn--outline" aria-disabled="true">
                        <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                        {{ __('Not available') }}
                    </span>
                @endif
                @if(filled($sideText))
                    <div class="faraz-side-text x-prose">
                        {!! $sideText !!}
                    </div>
                @endif
            </div>
            <nav class="faraz-jump" aria-label="{{ __('Product details') }}">
                @if($hasTable)
                    <a class="faraz-box faraz-jump__link" href="#faraz-table">
                        <i class="ri-table-2" aria-hidden="true"></i>
                        <span>{{ __('Table') }}</span>
                        <i class="ri-arrow-down-line" aria-hidden="true"></i>
                    </a>
                @endif
                <a class="faraz-box faraz-jump__link" href="#faraz-detail">
                    <i class="ri-information-2-line" aria-hidden="true"></i>
                    <span>{{ __('Detail') }}</span>
                    <i class="ri-arrow-down-line" aria-hidden="true"></i>
                </a>
                <a class="faraz-box faraz-jump__link" href="#faraz-comment">
                    <i class="ri-chat-3-line" aria-hidden="true"></i>
                    <span>{{ __('Comments & Rate') }}</span>
                    <i class="ri-arrow-down-line" aria-hidden="true"></i>
                </a>
            </nav>
        </aside>
    </div>
</x-ui.section>
