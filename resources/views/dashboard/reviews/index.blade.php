@php use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Reviews List</h2>
                <p class="text-muted">Manage your reviews with ease.</p>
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
                        <input class="form-control" type="text" placeholder="Search by Reference or Email..." aria-label="Search"
                               id="searchField">
                    </div>
                </div>
            </header>

            <div class="card-body">
                @if($reviews->isEmpty())
                    <div class="text-center py-5">
                        <p class="h5">No reviews added yet.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Comment</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($reviews as $review)
                                <tr>
                                    <td>{{ ++$loop->index }}</td>
                                    <td>{{ $review->comment }}</td>
                                    <td>{{ $review->name }}</td>
                                    <td>{{ $review->email }}</td>
                                    <td>
                                        <form action="{{ route('dashboard.reviews.destroy', $review->reference) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm font-sm rounded btn-danger">Delete</button>
                                        </form>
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
                <li class="page-item {{ $reviews->currentPage() == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $reviews->previousPageUrl() }}" aria-label="Previous">Prev</a>
                </li>

                @php
                    $start = max(1, $reviews->currentPage() - 3);
                    $end = min($start + 6, $reviews->lastPage());
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $reviews->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $reviews->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $reviews->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                @if($end < $reviews->lastPage())
                    @if($end < $reviews->lastPage() - 1)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link" href="{{ $reviews->url($reviews->lastPage()) }}">{{ $reviews->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $reviews->currentPage() == $reviews->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $reviews->nextPageUrl() }}" aria-label="Next">Next</a>
                </li>
            </ul>
        </div>
    </section>

    <script>
        document.getElementById("searchField").addEventListener("keypress", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                const searchValue = document.getElementById("searchField").value;
                window.location.href = "{{ route('dashboard.reviews') }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
