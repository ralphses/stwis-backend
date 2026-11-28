<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Product Categories</h2>
                <p class="text-muted">Manage your product categories with ease.</p>
            </div>
            <div>
                <a class="btn btn-primary btn-sm rounded" href="{{ route('dashboard.products.category.create') }}">Create New Category</a>
            </div>
        </div>

        <!-- Display session messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{ session('warning') }}
            </div>
        @endif

        <div class="card mb-4 shadow-sm">
            <header class="card-header bg-light">
                <div class="row mb-3">
                    <div class="col-12">
                        <input class="form-control" type="text" placeholder="Search by Name or Description..." aria-label="Search" id="searchField">
                    </div>
                </div>
            </header>

            <div class="card-body">
                @if($categories->isEmpty())
                    <div class="text-center py-5">
                        <p class="h5">No categories added yet.</p>
                        <a class="btn btn-primary" href="#">Create Category Here</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $category)
                                <tr>

                                    <td>
                                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="img-thumbnail" width="100" height="100">
                                    </td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->description }}</td>
                                    <td>
                                        <a href="{{ route('dashboard.products.category.show', $category->reference) }}" class="btn btn-sm font-sm rounded btn-primary mb-1">View</a>
                                        <a href="{{ route('dashboard.products', ['category' => $category->reference]) }}" class="btn btn-sm font-sm rounded btn-info">View Products</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4 mb-3">
            <ul class="pagination mb-0">
                <li class="page-item {{ $categories->currentPage() == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $categories->previousPageUrl() }}" aria-label="Previous">Prev</a>
                </li>

                @php
                    $start = max(1, $categories->currentPage() - 3);
                    $end = min($start + 6, $categories->lastPage());
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $categories->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $categories->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $categories->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                @if($end < $categories->lastPage())
                    @if($end < $categories->lastPage() - 1)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link" href="{{ $categories->url($categories->lastPage()) }}">{{ $categories->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $categories->currentPage() == $categories->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $categories->nextPageUrl() }}" aria-label="Next">Next</a>
                </li>
            </ul>
        </div>
    </section>

    <script>
        document.getElementById("searchField").addEventListener("keypress", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                const searchValue = document.getElementById("searchField").value;
                window.location.href = "{{ route('dashboard.products.category') }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
