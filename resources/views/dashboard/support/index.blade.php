@php use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Customer Support Tickets</h2>
                <p class="text-muted">Manage support tickets with ease.</p>
            </div>
            <div>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Export</a>
                <a class="btn btn-outline-secondary rounded font-md me-2" href="#">Import</a>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <header class="card-header bg-light">
                <div class="row mb-3">
                    <div class="col-8">
                        <input class="form-control" type="text" placeholder="Search tickets..." aria-label="Search"
                               id="searchField">
                    </div>
                    <div class="col-md-2 col-6">
                        <select class="form-select" id="department" onchange="filter('department')">
                            <option selected>View By Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department }}">{{ $department }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <select class="form-select" id="sort-by" onchange="sortTickets()">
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

                @if($tickets->isEmpty())
                    <div class="text-center py-5">
                        <p class="h5">No support tickets available.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Ticket No</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Department</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->ticket_no }}</td>
                                    <td>{{ $ticket->subject }}</td>
                                    <td>
                                        @if ($ticket->status === Utils::STATUS_ACTIVE)
                                            <span class="badge rounded-pill alert-success">Open</span>
                                        @elseif ($ticket->status === Utils::STATUS_CREATED)
                                            <span class="badge rounded-pill alert-primary">Created</span>
                                        @else
                                            <span class="badge rounded-pill alert-secondary">Closed</span>
                                        @endif
                                    </td>
                                    <td>{{ ucfirst($ticket->priority) }}</td>
                                    <td>{{ ucfirst($ticket->department) }}</td>
                                    <td>
                                        <a class="btn btn-sm font-sm rounded btn-primary"
                                           href="{{ route('dashboard.support.show', ['reference' => $ticket->reference]) }}">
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
                <li class="page-item {{ $tickets->currentPage() == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $tickets->previousPageUrl() }}" aria-label="Previous">Prev</a>
                </li>

                @php
                    $start = max(1, $tickets->currentPage() - 3);
                    $end = min($start + 6, $tickets->lastPage());
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $tickets->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $tickets->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $tickets->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                @if($end < $tickets->lastPage())
                    @if($end < $tickets->lastPage() - 1)
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link"
                           href="{{ $tickets->url($tickets->lastPage()) }}">{{ $tickets->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $tickets->currentPage() == $tickets->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $tickets->nextPageUrl() }}" aria-label="Next">Next</a>
                </li>
            </ul>
        </div>
    </section>

    <script>
        function sortTickets() {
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
                window.location.href = "{{ route('dashboard.support') }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
