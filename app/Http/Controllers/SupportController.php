<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerSupportMessage;
use App\Http\Requests\CustomerSupportRequest;
use App\Services\CustomerSupportService;
use App\Services\MediaService;
use App\Utils\Utils;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SupportController extends Controller
{

    protected MediaService $mediaService;
    protected CustomerSupportService $customerSupportService;

    public function __construct(MediaService $mediaService, CustomerSupportService $customerSupportService)
    {
        $this->mediaService = $mediaService;
        $this->customerSupportService = $customerSupportService;
    }

    public function index(Request $request): Response
    {
        $sort = $request->sort;
        $department = $request->department;
        $departments = Utils::ALL_SUPPORT_DEPARTMENTS;
        $sorters = Utils::CUSTOMER_SUPPORT_SORT;
        $supports = $this->customerSupportService->getAll($request->search, $sort, $department);
        return response()->view('dashboard.support.index', ['tickets' => $supports, 'departments' => $departments, 'sorters' => $sorters]);
    }

    public function create(): Response
    {
        $priorities = Utils::ALL_PRIORITIES;
        $departments = Utils::ALL_SUPPORT_DEPARTMENTS;
        return response()->view('dashboard.support.create', compact('priorities', 'departments'));
    }

    public function store(CustomerSupportRequest $request): RedirectResponse
    {

        $validatedData = $request->validated();
        $image = ($request->hasFile('attachment')) ? $request->file('attachment') : false;

        $created = $this->customerSupportService->createCustomerSupport($validatedData, $image);

        return $created ?
            back()->with('success', "Message has been sent") :
            back()->with('error', "Message could not be sent. Try again");
    }

    public function show(Request $request): Response|RedirectResponse
    {
        $reference = $request->reference;
        $support = $this->customerSupportService->getCustomerSupport($reference);

        if ($support) {
            return response()->view('dashboard.support.show', ['ticket' => $support]);
        }
        return back()->with('error', "Invalid request");
    }

    public function addMessage(CustomerSupportMessage $request): RedirectResponse
    {
        $request->validated();

        $reference = $request->reference;
        $message = $request->message;

        $image = ($request->hasFile('attachment')) ? $request->file('attachment') : false;

        $customerSupport = $this->customerSupportService->addMessage($reference, $message, $image);
        if ($customerSupport) {
            session()->flash('success', "Message has been sent");
            return response()->redirectTo(route("dashboard.support.show", ['reference' => $reference]));
        }
        return back()->with('error', "Invalid request");
    }

    public function close (Request $request): RedirectResponse
    {
        $reference = $request->reference;
        $closed = $this->customerSupportService->closeSupport($reference);

        return $closed ?
            back()->with('success', "Support ticket has been closed") :
            back()->with('error', "Invalid request");
    }
}
