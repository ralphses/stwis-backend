<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Products List</h2>
                <p class="text-muted">Manage your products with ease.</p>
            </div>
            <div>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Export</a>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Import</a>
                <a class="btn btn-primary btn-sm rounded" href="{{ route('dashboard.products.create') }}">Add New
                    Product</a>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <header class="card-header bg-light">
                <div class="row mb-3">
                    <div class="col-12">
                        <input class="form-control" type="text" placeholder="Search..." aria-label="Search" id="searchField">
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col col-check flex-grow-0">
                        <div class="form-check ms-2">
                            <input class="form-check-input" type="checkbox" value="">
                        </div>
                    </div>
                    <div class="col-md-3 col-12 me-auto mb-md-0 mb-3">
                        <select class="form-select" id="category" onchange="filter('category')">
                            <option selected>All categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category['reference'] }}">{{ ucfirst($category['name']) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <select class="form-select" id="status" onchange="filter('status')">
                            <option selected>Status</option>
                            <option value="1">Active</option>
                            <option value="0">Disabled</option>
                            <option>Show all</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <select class="form-select" id="sort-by" onchange="sortProduct()">
                            <option selected>Sort By</option>
                            @foreach($sorters as $key => $sorter)
                                <option value="{{ $sorter }}">{{ $key }}</option>
                            @endforeach

                        </select>
                    </div>
                </div>
            </header>


            <div class="card-body">
                @if($products->isEmpty())
                    <div class="text-center py-5">
                        <p class="h5">No products added yet.</p>
                        <a class="btn btn-primary" href="{{ route('dashboard.products.create') }}">Add Product Here</a>
                    </div>
                @else
                    @foreach($products as $product)

                        <article class="itemlist">

                            <div class="row align-items-center">
                                <div class="col col-check flex-grow-0">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-8 flex-grow-1 col-name">
                                    <a class="itemside"
                                       href="{{ route('dashboard.products.show', $product->reference) }}">
                                        <div class="left">
                                            <img class="img-sm img-thumbnail" src="{{ $product->main_image_url }}"
                                                 alt="Item">
                                        </div>
                                        <div class="info">
                                            <h6 class="mb-0">{{ $product->title }}</h6>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-2 col-sm-2 col-4 col-price">
                                    <span class="fw-bold">N{{ number_format($product->price) }}</span>
                                </div>

                                <div class="col-lg-2 col-sm-2 col-4 col-status">
                                    @if ($product->active)
                                        <span class="badge rounded-pill alert-success">Active</span>
                                    @else
                                        <span class="badge rounded-pill alert-danger">Deactivated</span>
                                    @endif
                                </div>

                                <div class="col-lg-1 col-sm-2 col-4 col-rating text-center">
                                    <span class="badge rounded-pill bg-secondary">{{ $product->current_rating }}</span>
                                </div>

                                @can('isSuperAdmin', User::class)
                                    <div class="col-lg-2 col-sm-2 col-4 col-action text-end">
                                        <a class="btn btn-sm font-sm rounded btn-brand"
                                           href="{{ route('dashboard.products.edit', ['reference' => $product->reference]) }}">
                                            <i class="material-icons md-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('dashboard.products.status', ['reference' => $product->reference]) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            @if ($product->active)
                                                <input type="text" name="status" hidden value="0">
                                                <button type="submit" class="btn btn-sm btn-light rounded">
                                                    <i class="material-icons md-block"></i> Deactivate
                                                </button>
                                            @else
                                                <input type="text" name="status" hidden value="1">
                                                <button type="submit" class="btn btn-sm btn-success rounded">
                                                    <i class="material-icons md-check"></i> Activate
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                @endcan

                            </div>
                        </article>
                    @endforeach

                @endif

            </div>
        </div>

        <div class="d-flex justify-content-center mt-4 mb-3">
            <ul class="pagination mb-0">
                <li class="page-item {{ $products->currentPage() == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $products->previousPageUrl() }}" aria-label="Previous">Prev</a>
                </li>

                @php
                    $start = max(1, $products->currentPage() - 3);
                    $end = min($start + 6, $products->lastPage());
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $products->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $products->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                @if($end < $products->lastPage())
                    @if($end < $products->lastPage() - 1)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->url($products->lastPage()) }}">{{ $products->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $products->currentPage() == $products->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $products->nextPageUrl() }}" aria-label="Next">Next</a>
                </li>
            </ul>
        </div>

    </section>

    <script>
        function sortProduct() {
            let value = document.getElementById('sort-by').value;
            let url = new URL(window.location.href);
            url.searchParams.set('sort', value);
            window.location.href = url.toString();
        }

        function filter(field) {
            let value = document.getElementById(field).value;
            let url = new URL(window.location.href);
            url.searchParams.set(field, value);
            window.location.href = url.toString();
        }
    </script>

    <script>
        document.getElementById("searchField").addEventListener("keypress", function (event) {
            if (event.key === "Enter") {
                event.preventDefault(); // Prevent default form submission
                const searchValue = document.getElementById("searchField").value;
                window.location.href = "{{ route('dashboard.products') }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
