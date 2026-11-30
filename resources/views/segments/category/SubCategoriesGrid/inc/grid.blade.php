@if($subCats->isNotEmpty())
    <x-ui.heading :title="$subTitle" align="center"/>
    <div class="sub-cat-grid">
        @foreach($subCats as $subCat)
            <x-ui.category-card class="sub-category" :category="$subCat" ratio="4 / 3" :level="3"/>
        @endforeach
    </div>
@endif
