@php($img = 'upload/images/'.$part->area_name . '.' . $part->part.'.webp')
<section class='NataliaCategories live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="nat-layout">

            {{-- Title, subtitle and sub-category chips --}}
            <div class="nat-content">
                <h2 class="nat-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
                <p class="nat-sub">{{getSetting($data->area_name.'_'.$data->part.'_subtitle')}}</p>
                <ul class="nat-list">
                    @foreach(getCategorySubCatsBySetting($data->area_name.'_'.$data->part.'_category') as $category)
                        <li>
                            <a class="nat-chip" href="{{$category->webUrl()}}">
                                <span class="nat-icon"><img src="{{$category->svgUrl()}}" alt="" loading="lazy"></span>
                                <span class="nat-name">{{$category->name}}</span>
                                <i class="ri-arrow-right-s-line" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Side image on a soft disc --}}
            @if(file_exists(public_path($img)))
                <div class="nat-media">
                    <img src="{{asset($img)}}" alt="{{getSetting($data->area_name.'_'.$data->part.'_title')}}" loading="lazy">
                </div>
            @endif
        </div>
    </div>
</section>
