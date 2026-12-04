<?php

namespace App\Http\Controllers;

use App\Services\BusinessPartnerRequestService;
use App\Services\UserService;
use App\Utils\Utils;
use Hamcrest\Util;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BusinessPartnerRequestController extends Controller
{
    protected BusinessPartnerRequestService $service;
    protected UserService $userService;

    public function __construct(BusinessPartnerRequestService $service, UserService $userService)
    {
        $this->service = $service;
        $this->userService = $userService;
    }

    public function create(Request $request): Response|RedirectResponse
    {
        $existingRequest = $this->service->getRequestByUserId($request->user()->id);
        if ($existingRequest) {
            return back()->with('success', 'Request already exists. You will be notified when a new request is accepted.');
        }
        return response()->view("dashboard.users.partners.create");
    }

    // Store a new request
    public function store(Request $request): RedirectResponse
    {
        if (!$request->user() || $request->user()->role !== Utils::USER_ROLE_CUSTOMER) {
            abort($request->user() ? 403 : 401, 'Only customer accounts may apply to become partners.');
        }

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'business_address' => 'required|string|max:500',
            'product_categories' => 'required|array',
            'product_categories.*' => 'exists:product_categories,reference'
        ]);

        $this->service->createRequest($validated);

        return redirect(route('dashboard'))->with('success', 'Your application has been submitted successfully.');
    }

    // Fetch all requests with pagination and search
    public function index(Request $request)
    {
        $search = $request->query('search');
        $requests = $this->service->getAllRequests($search);
        return view('dashboard.users.partners.index', compact('requests'));
    }

    // View a single request
    public function show($id)
    {
        $request = $this->service->getRequestById($id);
        return view('dashboard.partner_requests.show', compact('request'));
    }

    // Approve a request
    public function approve(Request $request)
    {
        $processedRequest = $this->service->updateRequestStatus($request->reference, Utils::STATUS_ACTIVE);
        $this->userService->createPartnerUser($processedRequest);
        return redirect()->back()->with('success', 'Request has been approved.');
    }

    // Reject a request
    public function reject(Request $request)
    {
        $this->service->updateRequestStatus($request->reference, Utils::STATUS_CANCELED);
        return redirect()->back()->with('error', 'Request has been rejected.');
    }

    // Delete a request
    public function destroy(Request $request)
    {
        $this->service->deleteRequest($request->reference);
        return redirect()->back()->with('success', 'Request has been deleted.');
    }
}
