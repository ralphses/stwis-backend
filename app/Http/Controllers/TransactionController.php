<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\CouponCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TransactionController extends Controller
{
    protected CouponCodeService $transactionService;

    public function __construct(CouponCodeService $transactionService){
        $this->transactionService = $transactionService;
    }

    public function index(Request $request): Response
    {

        // Get search term from request
        $search = $request->input('search');

        // Initialize query
        $query = Transaction::query();

        if ($request->user()->cannot('viewAny', Transaction::class)) {
            $query->where('user_id', $request->user()->id);
        }

        // Apply search filter
        if ($search && strlen($search) > 0) {
            $query->where('reference', 'LIKE', "%$search%")
                ->orWhere('description', 'LIKE', "%$search%");
        }

        if ($request->filled('status')) {
            $query->whereIn('status', $request->input('status'));
        }

        // Filter by payment status
        if ($request->filled('payment_method')) {
            $query->whereIn('payment_method', $request->input('payment_method'));
        }

        // Filter by order source
        if ($request->filled('type')) {
            $query->whereIn('type', $request->input('type'));
        }

        // Filter by delivery date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        // Filter by total amount range
        if ($request->filled('amount_from')) {
            $query->where('amount', '>=', $request->input('amount_from'));
        }

        if ($request->filled('amount_to')) {
            $query->where('amount', '<=', $request->input('amount_to'));
        }


        // Paginate the results
        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();


        // Return view with transactionDtos and sorters
        return response()->view("dashboard.transactions.index", compact('transactions'));
    }
}
