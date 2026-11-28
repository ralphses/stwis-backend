<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Coupons List</h2>
                <p class="text-muted">Manage your coupons with ease.</p>
            </div>
            <div>
                <a class="btn btn-primary btn-sm rounded" href="{{ route("dashboard.coupons.create") }}">Create New Coupon</a>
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
                        <input class="form-control" type="text" placeholder="Search by Code or Status..." aria-label="Search"
                               id="searchField">
                    </div>
                </div>
            </header>

            <div class="card-body">
                @if($coupons->isEmpty())
                    <div class="text-center py-5">
                        <p class="h5">No coupons added yet.</p>
                        <a class="btn btn-primary" href="#">Create Coupon Here</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Coupon Code</th>
                                <th>Rate (%)</th>
                                <th>Slots Left</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($coupons as $coupon)
                                <tr>
                                    <td>{{ $coupon->code }}</td>
                                    <td>{{ $coupon->rate }}</td>
                                    <td>{{ $coupon->available_slots }}</td>
                                    <td>
                                        @if ($coupon->status == 'ACTIVE')
                                            <span class="badge rounded-pill alert-success">Active</span>
                                        @else
                                            <span class="badge rounded-pill alert-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('dashboard.coupons.status', $coupon->reference) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            @if ($coupon->status == 'ACTIVE')
                                                <input name="status" value="0" hidden>
                                                <button type="submit" class="btn btn-sm font-sm rounded btn-warning">Deactivate</button>
                                            @else
                                                <input name="status" value="1" hidden>
                                                <button type="submit" class="btn btn-sm font-sm rounded btn-success">Activate</button>
                                            @endif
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
                <li class="page-item {{ $coupons->currentPage() == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $coupons->previousPageUrl() }}" aria-label="Previous">Prev</a>
                </li>

                @php
                    $start = max(1, $coupons->currentPage() - 3);
                    $end = min($start + 6, $coupons->lastPage());
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $coupons->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $coupons->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $coupons->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                @if($end < $coupons->lastPage())
                    @if($end < $coupons->lastPage() - 1)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link"
                           href="{{ $coupons->url($coupons->lastPage()) }}">{{ $coupons->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $coupons->currentPage() == $coupons->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $coupons->nextPageUrl() }}" aria-label="Next">Next</a>
                </li>
            </ul>
        </div>
    </section>

    <script>
        document.getElementById("searchField").addEventListener("keypress", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                const searchValue = document.getElementById("searchField").value;
                window.location.href = "{{ route('dashboard.coupons') }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
