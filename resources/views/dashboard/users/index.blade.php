@php use App\Models\User;use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">{{ ucfirst($role ?? "user") }}s List</h2>
                <p class="text-muted">Manage your users with ease.</p>
            </div>
            @if($role === "partner")
                <div>
                    <a class="btn btn-outline-secondary rounded font-md me-2" href="{{ route("dashboard.partners") }}">View Pending Requests</a>
                </div>
            @endif
        </div>

        <div class="card mb-4 shadow-sm">
            <header class="card-header bg-light">
                <div class="row mb-3">
                    <div class="col-8">
                        <input class="form-control" type="text" placeholder="Search..." aria-label="Search"
                               id="searchField">
                    </div>
                    @can('isSuperAdmin', User::class)
                        <div class="col-md-2 col-6">
                            <select class="form-select" id="role" onchange="filter('role')">
                                <option selected>View By Role</option>
                                <option value="admin">Admins</option>
                                <option value="customer">Customers</option>
                                <option value="partner">Partners</option>
                            </select>
                        </div>
                    @endcan
                    <div class="col-md-2 col-6">
                        <select class="form-select" id="sort-by" onchange="sortUsers()">
                            <option selected>Sort By</option>
                            @foreach($sorters as $key => $sorter)
                                <option value="{{ $key }}">{{ ucfirst($key) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </header>

            <div class="card-body">
                @if(session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if($users->isEmpty())
                    <div class="text-center py-5">
                        <p class="h5">No {{ $role }}s added yet.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                @can('isSuperAdmin', User::class)
                                    <th>Role</th>
                                @endcan
                                <th>Status</th>
                                @can('isSuperAdmin', User::class)
                                    <th>Action</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone }}</td>
                                    @can('isSuperAdmin', User::class)
                                        <td>{{ ucfirst($user->role) }}</td>
                                    @endcan
                                    <td>
                                        @if ($user->status === Utils::USER_STATUS_ACTIVE)
                                            {{-- Updated to use the status attribute --}}
                                            <span class="badge rounded-pill alert-success">Active</span>
                                        @else
                                            <span class="badge rounded-pill alert-danger">Disabled</span>
                                        @endif
                                    </td>
                                    @can('isSuperAdmin', User::class)
                                        <td>
                                            <a class="btn btn-sm font-sm rounded btn-primary"
                                               href="{{ route('dashboard.users.show', ['reference' => $user->reference, 'role' => strtolower($user->role)]) }}">
                                                View
                                            </a>
                                        </td>
                                    @endcan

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
                <li class="page-item {{ $users->currentPage() == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $users->previousPageUrl() }}" aria-label="Previous">Prev</a>
                </li>

                @php
                    $start = max(1, $users->currentPage() - 3);
                    $end = min($start + 6, $users->lastPage());
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $users->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $users->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $users->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                @if($end < $users->lastPage())
                    @if($end < $users->lastPage() - 1)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link" href="{{ $users->url($users->lastPage()) }}">{{ $users->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $users->currentPage() == $users->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $users->nextPageUrl() }}" aria-label="Next">Next</a>
                </li>
            </ul>
        </div>
    </section>

    <script>
        function sortUsers() {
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
                window.location.href = "{{ route('dashboard.users', $role) }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
