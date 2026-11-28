@php use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header d-flex justify-content-between align-items-center">
            <h2 class="content-title">Partner Requests</h2>
            <!-- Search Form -->
            <form method="GET" action="{{ route('dashboard.partners') }}" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <!-- Session Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Business Name</th>
                            <th>Business Address</th>
                            <th>Categories</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($requests as $key => $request)
                            <tr>
                                <td>{{ $requests->firstItem() + $key }}</td>
                                <td>{{ $request->user->name }}</td>
                                <td>{{ $request->business_name }}</td>
                                <td>{{ $request->business_address }}</td>
                                <td>{{ implode(', ', $request->productCategories->pluck('name')->toArray()) }}</td>
                                <td>
                                        <span
                                            class="badge {{ $request->status === Utils::STATUS_ACTIVE ? 'bg-success' : ($request->status === Utils::STATUS_CANCELED ? 'bg-danger' : 'bg-warning') }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                </td>
                                <td>
                                    @if ($request->status === Utils::STATUS_CREATED)
                                        <form method="POST"
                                              action="{{ route('dashboard.partners.approve', ['reference' => $request->reference]) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                        <form method="POST"
                                              action="{{ route('dashboard.partners.reject', ['reference' => $request->reference]) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>Processed</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Custom Pagination -->
                <div class="d-flex justify-content-center mt-4 mb-3">
                    <ul class="pagination mb-0">
                        <li class="page-item {{ $requests->currentPage() == 1 ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $requests->previousPageUrl() }}"
                               aria-label="Previous">Prev</a>
                        </li>

                        @php
                            $start = max(1, $requests->currentPage() - 3);
                            $end = min($start + 6, $requests->lastPage());
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $requests->url(1) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">...</a>
                                </li>
                            @endif
                        @endif

                        @for ($page = $start; $page <= $end; $page++)
                            <li class="page-item {{ $requests->currentPage() == $page ? 'active' : '' }}">
                                <a class="page-link" href="{{ $requests->url($page) }}">{{ $page }}</a>
                            </li>
                        @endfor

                        @if($end < $requests->lastPage())
                            @if($end < $requests->lastPage() - 1)
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">...</a>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link"
                                   href="{{ $requests->url($requests->lastPage()) }}">{{ $requests->lastPage() }}</a>
                            </li>
                        @endif

                        <li class="page-item {{ $requests->currentPage() == $requests->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $requests->nextPageUrl() }}" aria-label="Next">Next</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>
</x-app-layout>
