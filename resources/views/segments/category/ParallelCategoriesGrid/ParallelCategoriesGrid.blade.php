@php($parallels = $category->parallelCategories())
<section class="ParallelCategoriesGrid live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        @if(count($parallels) > 0)
            <h2 class="pcg-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <ul class="pcg-list">
                @foreach($parallels as $subCat)
                    <li>
                        <a class="pcg-item" href="{{$subCat->webUrl()}}">
                            <span class="pcg-thumb">
                                <img src="{{$subCat->imgUrl()}}" alt="" loading="lazy">
                            </span>
                            <span class="pcg-name">{{$subCat->name}}</span>
                            <i class="ri-arrow-right-s-line pcg-go" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
