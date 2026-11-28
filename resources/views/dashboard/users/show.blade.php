@php use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">{{ ucfirst($user->role ?? "user") }} Details</h2>
                <p class="text-muted">View details of the selected user.</p>
            </div>
            <div>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Export</a>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Import</a>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <header class="card-header bg-light">
                <div class="row mb-3">
                    <div class="col-12">
                        <h5>User Information</h5>
                    </div>
                </div>
            </header>

            <div class="card-body">
                @if(session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning">
                        {{ session('warning') }}
                    </div>
                @endif

                <div class="user-details">
                    <p><strong>Name:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Phone:</strong> {{ $user->phone }}</p>
                    <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
                    <p><strong>Status:</strong>
                        @if ($user->status === Utils::USER_STATUS_ACTIVE)
                            <span class="badge rounded-pill alert-success">Active</span>
                        @else
                            <span class="badge rounded-pill alert-danger">Disabled</span>
                        @endif
                    </p>
                </div>

                @if($user->role === Utils::USER_ROLE_PARTNER)
                    <div class="mt-3">
                        <a class="btn btn-primary mt-1"
                           href="{{ route('dashboard.products', ['partner' => $user->reference]) }}">View User Products</a>
                        <a class="btn btn-secondary mt-1"
                           href="{{ route('dashboard.orders', ['partner' => $user->reference]) }}">View User Orders</a>
                    </div>
                @endif

                <div class="mt-4 d-flex flex-column flex-sm-row">
                    @if ($user->status === Utils::USER_STATUS_ACTIVE)
                        <form action="{{ route('dashboard.users.status', $user->reference) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-warning me-2 mt-2">Suspend User</button>
                        </form>
                    @else
                        <form action="{{ route('dashboard.users.status', $user->reference) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success me-2 mt-2">Activate User</button>
                        </form>
                    @endif

                    <form action="{{ route('dashboard.users.destroy', $user->reference) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger mt-2">Delete User</button>
                    </form>
                </div>

                <div class="mt-4">
                    <a class="btn btn-outline-secondary" href="javascript:history.back();">Back to Users List</a>
                </div>

            </div>
        </div>
    </section>
</x-app-layout>
