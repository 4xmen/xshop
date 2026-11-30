@php
    $categories = \App\Models\Category::with('children')->whereNull('parent_id')->orderBy('sort')->limit(4)->get();
    $uid = $data->area_name . '-' . $data->id;
@endphp
<x-ui.section :data="$data">
    @if($categories->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @else
        <div class="v-tabs" role="tablist" aria-label="{{ partSetting($data, 'title') ?: __('Categories') }}">
            @foreach($categories as $category)
                <button type="button" class="v-main-category" role="tab" data-id="#v-cat-{{ $category->id }}"
                        id="v-tab-{{ $uid }}-{{ $category->id }}" aria-controls="v-cat-{{ $category->id }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}">
                    <span class="v-icon">
                        <x-ui.image :src="$category->svgUrl()" alt="" width="96" height="96"/>
                    </span>
                    <span class="v-name">{{ $category->name }}</span>
                </button>
            @endforeach
        </div>

        <x-ui.heading :title="partSetting($data, 'title')" align="center"/>

        <div id="v-cats">
            @foreach($categories as $category)
                <div class="v-item" id="v-cat-{{ $category->id }}" role="tabpanel" tabindex="0"
                     aria-labelledby="v-tab-{{ $uid }}-{{ $category->id }}" @unless($loop->first) hidden @endunless>
                    <h3 class="v-title">{{ $category->name }}</h3>
                    @if(filled($category->subtitle))
                        <p class="v-subtitle">{{ $category->subtitle }}</p>
                    @endif
                    @if($category->children->isEmpty())
                        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
                    @else
                        <ul class="v-subs">
                            @foreach($category->children as $subCat)
                                <li>
                                    <a class="v-sub" href="{{ $subCat->webUrl() }}">
                                        <x-ui.image class="v-sub-img" :src="$subCat->imgUrl()" :alt="$subCat->name" width="176" height="176"/>
                                        <span class="v-sub-name">{{ $subCat->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</x-ui.section>
