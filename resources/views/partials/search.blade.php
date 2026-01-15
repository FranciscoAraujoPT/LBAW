<section class="mb-4">
    <form action="{{ route('campaigns.search') }}" method="GET" class="search-form text-center d-flex flex-column">

        <div class="d-flex justify-content-center mb-3">
            <input type="text" name="q" value="{{ trim($q ?? '') }}"  placeholder="Search for campaigns">
            <button class="btn-primary">Search</button>
        </div>
        
        <div class="d-flex justify-content-center">

            <select name="category" onchange="this.form.submit()" class="category-select">
                <option value="">All Categories</option>

                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>
</section>