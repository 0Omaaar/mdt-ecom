<div class="store-search-category" data-store-category-picker>
    <label class="sr-only" for="categorySelect" data-category-label>Catégorie</label>
    <select id="categorySelect" onchange="applyFilterByCategory()">
        <option value="">Catégories</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <details class="store-category-picker" data-category-details hidden>
        <summary aria-label="Choisir un rayon">
            <i class="far fa-th-large" aria-hidden="true"></i>
            <span data-category-current>Catégories</span>
            <i class="far fa-chevron-down" aria-hidden="true"></i>
        </summary>
        <div class="store-category-options">
            <p>Choisir un rayon</p>
            <a class="store-category-option store-category-option-all" href="{{ route('products', request()->only('name')) }}">
                <span class="store-category-thumb" aria-hidden="true"><i class="far fa-th-large"></i></span>
                Tout le catalogue
            </a>
            @foreach ($categories as $category)
                <button type="button" class="store-category-option" data-category-value="{{ $category->id }}" aria-pressed="{{ (string) request('category') === (string) $category->id ? 'true' : 'false' }}">
                    @include('user.layouts.category-image')
                    <span>{{ $category->name }}</span>
                    <i class="far fa-check" aria-hidden="true"></i>
                </button>
            @endforeach
        </div>
    </details>
</div>
