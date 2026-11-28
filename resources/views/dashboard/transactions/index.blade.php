<x-app-layout>
    <div class="container-fluid">
        <div class="layout-specing">
            <!-- Transaction Table Section -->
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="card border-0">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-4 shadow rounded-top">
                            <h6 class="fw-bold mb-3 mb-md-0">Transaction Table</h6>

                            <div class="col-12 col-md-4 mb-3">
                                <!-- Search Form with reduced width -->
                                <form action="{{ route('dashboard.transactions') }}" class="d-flex justify-content-center" id="searchForm">
                                    <input type="text" class="form-control" id="searchTransaction" style="max-width: 500px; width: 100%;" placeholder="Enter Reference or Description and press ENTER key">
                                </form>
                            </div>

                            <div class="mb-3 mb-md-0">
                                <!-- Filter Button -->
                                <button type="button" class="btn btn-primary w-100 w-md-auto" data-bs-toggle="modal" data-bs-target="#filterModal">
                                    Filter Transactions
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive shadow rounded-bottom" data-simplebar>
                            <table class="table table-center bg-white mb-0 table-responsive">
                                <thead>
                                <tr>
                                    <th class="border-bottom p-3">Type</th>
                                    <th class="border-bottom p-3">Amount</th>
                                    <th class="border-bottom p-3">Description</th>
                                    <th class="border-bottom p-3">Status</th>
                                    <th class="border-bottom p-3">Payment Method</th>
                                    <th class="border-bottom p-3">User</th>
                                    <th class="border-bottom p-3">Timestamp</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- Transactions Loop -->
                                @forelse ($transactions as $transaction)
                                    <tr>
                                        <td class="p-3">{{ $transaction->type }}</td>
                                        <td class="p-3">{{ $transaction->amount }}</td>
                                        <td class="p-3">{{ strlen($transaction->description) > 15 ? substr($transaction->description, 0, 15) . '...' : $transaction->description }}</td>
                                        <td class="p-3">
                                           {{ $transaction->status }}
                                        </td>
                                        <td class="p-3">{{ $transaction->payment_method }}</td>
                                        <td class="p-3">{{ $transaction->user->name }}</td>
                                        <td class="p-3">{{ $transaction->created_at->format('d/m/Y h:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No Transactions found</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4 mb-3">
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $transactions->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $transactions->previousPageUrl() }}" aria-label="Previous">Prev</a>
                                </li>

                                @php
                                    $start = max(1, $transactions->currentPage() - 3);
                                    $end = min($start + 6, $transactions->lastPage());
                                @endphp

                                @if($start > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $transactions->url(1) }}">1</a>
                                    </li>
                                    @if($start > 2)
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    @endif
                                @endif

                                @for ($page = $start; $page <= $end; $page++)
                                    <li class="page-item {{ $transactions->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $transactions->url($page) }}">{{ $page }}</a>
                                    </li>
                                @endfor

                                @if($end < $transactions->lastPage())
                                    @if($end < $transactions->lastPage() - 1)
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    @endif
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $transactions->url($transactions->lastPage()) }}">{{ $transactions->lastPage() }}</a>
                                    </li>
                                @endif

                                <li class="page-item {{ $transactions->currentPage() == $transactions->lastPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $transactions->nextPageUrl() }}" aria-label="Next">Next</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel">Filter Transactions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-xl-12 mt-4">
                            <div class="card border-0">
                                <div class="p-4 shadow rounded-bottom">
                                    <form action="{{ route('dashboard.transactions') }}" method="GET">
                                        <div class="row">
                                            <!-- Transaction Status -->
                                            <div class="col-md-3 mb-3">
                                                <h6 class="fw-bold">Transaction Status:</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="status[]" value="PENDING">
                                                    <label class="form-check-label">Pending</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="status[]" value="COMPLETED">
                                                    <label class="form-check-label">Completed</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="status[]" value="CREATED">
                                                    <label class="form-check-label">Created</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="status[]" value="CANCELED">
                                                    <label class="form-check-label">Canceled</label>
                                                </div>
                                            </div>
                                            <!-- Payment Method -->
                                            <div class="col-md-3 mb-3">
                                                <h6 class="fw-bold">Payment Method:</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="payment_method[]" value="Online">
                                                    <label class="form-check-label">Online</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="payment_method[]" value="Transfer">
                                                    <label class="form-check-label">Transfer</label>
                                                </div>
                                            </div>
                                            <!-- Date Range -->
                                            <div class="col-md-3 mb-3">
                                                <h6 class="fw-bold">Date:</h6>
                                                <input type="date" class="form-control" name="date_from" placeholder="From">
                                                <input type="date" class="form-control mt-2" name="date_to" placeholder="To">
                                            </div>
                                            <!-- Transaction Type -->
                                            <div class="col-md-3 mb-3">
                                                <h6 class="fw-bold">Type:</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="type[]" value="Purchase">
                                                    <label class="form-check-label">Purchase</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="type[]" value="Deposit">
                                                    <label class="form-check-label">Deposit</label>
                                                </div>
                                            </div>
                                            <!-- Amount Range -->
                                            <div class="col-md-3 mb-3">
                                                <h6 class="fw-bold">Amount:</h6>
                                                <input type="number" class="form-control" name="amount_from" placeholder="From">
                                                <input type="number" class="form-control mt-2" name="amount_to" placeholder="To">
                                            </div>
                                            <!-- Apply Filter Button -->
                                            <div class="col-md-12 mt-4">
                                                <button type="submit" class="btn btn-primary">Apply Filters</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!-- JavaScript -->
    <script>
        document.getElementById("searchTransaction").addEventListener("keypress", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                var searchValue = document.getElementById("searchTransaction").value;
                window.location.href = "{{ route('dashboard.transactions') }}" + "?search=" + searchValue;
            }
        });
    </script>
</x-app-layout>
