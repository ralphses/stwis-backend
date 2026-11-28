@php use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Orders List</h2>
                <p class="text-muted">Manage your orders with ease.</p>
            </div>
            <div>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Export</a>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Import</a>
                <a class="btn btn-primary btn-sm rounded" href="#">Add New Order</a>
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
                    <div class="col-8">
                        <input class="form-control" type="text" placeholder="Search..." aria-label="Search"
                               id="searchField">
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
                        <select class="form-select" id="sort-by" onchange="sortOrder()">
                            <option selected>Sort By</option>
                            @foreach($sorters as $key => $sorter)
                                <option value="{{ $key }}">{{ $key }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row align-items-center">

                </div>
            </header>

            <div class="card-body">
                @if($orders->isEmpty())
                    <div class="text-center py-5">
                        <p class="h5">No orders added yet.</p>
                        <a class="btn btn-primary" href="#">Add Order Here</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Source</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->order_no }}</td>
                                    <td>{{ $order->order_source }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>N{{ number_format($order->total_price) }}</td>
                                    <td>
                                        @if (in_array($order->order_status, [Utils::STATUS_COMPLETED, Utils::STATUS_DELIVERED]))
                                            <span
                                                class="badge rounded-pill alert-success">{{ $order->order_status }}</span>
                                        @else
                                            <span
                                                class="badge rounded-pill alert-danger">{{ $order->order_status }}</span>
                                        @endif
                                    </td>
                                    @if($order->payment_status === 'unpaid')
                                        <td>
                                            <span class="badge rounded-pill alert-danger">{{ $order->payment_status }}</span>
                                        </td>
                                    @else
                                        <td>
                                            <span class="badge rounded-pill alert-success">{{ $order->payment_status }}</span>
                                        </td>
                                    @endif
                                    <td>
                                        <a class="btn btn-sm font-sm rounded btn-primary"
                                           href="{{ route('dashboard.orders.show', $order->reference) }}">
                                            View
                                        </a>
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
                <li class="page-item {{ $orders->currentPage() == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $orders->previousPageUrl() }}" aria-label="Previous">Prev</a>
                </li>

                @php
                    $start = max(1, $orders->currentPage() - 3);
                    $end = min($start + 6, $orders->lastPage());
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $orders->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $orders->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $orders->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                @if($end < $orders->lastPage())
                    @if($end < $orders->lastPage() - 1)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link"
                           href="{{ $orders->url($orders->lastPage()) }}">{{ $orders->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $orders->currentPage() == $orders->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $orders->nextPageUrl() }}" aria-label="Next">Next</a>
                </li>
            </ul>
        </div>
    </section>

    <script>
        function sortOrder() {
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
                event.preventDefault();
                const searchValue = document.getElementById("searchField").value;
                window.location.href = "{{ route('dashboard.orders') }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
