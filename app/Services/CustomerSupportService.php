<?php

namespace App\Services;

use App\Models\CustomerSupport;
use App\Models\SupportMessage;
use App\Utils\Utils;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CustomerSupportService
{

    protected MediaService $mediaService;

    public function __construct(MediaService $mediaService) {
        $this->mediaService = $mediaService;
    }

    private function generateTicketNo(): string
    {
        return "TIC" . Str::upper(Str::replace('-', '', Str::uuid()->toString()));
    }

    public function getAll(?string $search, ?string $sort, ?string $department): LengthAwarePaginator
    {
        $query = CustomerSupport::query();

        if ($search && strlen($search) > 0) {
            $query->where(function ($query) use ($search) {
                $query->where('ticket_no', 'LIKE', "%$search%")
                    ->orWhere('subject', 'LIKE', "%$search%")
                    ->orWhere('status', $search)
                    ->orWhere('priority', $search)
                    ->orWhere('department', 'LIKE', "%$search%");
            });
        }

        if ($sort) {
            $query->orderBy($sort);
        }
        if ($department) {
            $query->where('department', $department);
        }

        return $query->paginate(10)->withQueryString();
    }

    /**
     * @param array $validatedData
     * @param $image
     * @return bool|Model
     */
    public function createCustomerSupport(array $validatedData, $image): bool | Model
    {
        $ticketNo = $this->generateTicketNo();

        $imageUrl = $image ? $this->mediaService->saveImage(base64_encode(file_get_contents($image)), "tickets/$ticketNo") : '';
        $validatedData['image'] = $imageUrl;

        DB::beginTransaction();
        $support = $this->createNewSupport($ticketNo, $validatedData);
        $supportMessage = $this->createNewSupportMessage($validatedData['message'], $support->user, $support);
        DB::commit();
        return $supportMessage;
    }

    /**
     * @param string $ticketNo
     * @param array $validatedData
     * @return CustomerSupport
     */
    public function createNewSupport(string $ticketNo, array $validatedData): CustomerSupport
    {
        return CustomerSupport::query()->create([
            'user_id' => auth()->user()->id,
            'ticket_no' => $ticketNo,
            'reference' => Str::uuid()->toString(),
            'subject' => $validatedData['subject'],
            'image' => $validatedData['image'],
            'priority' => $validatedData['priority'],
            'department' => $validatedData['department'],
        ]);
    }

    /**
     * @param $message
     * @param $sender
     * @param CustomerSupport $support
     * @param null $messageImage
     * @return bool|SupportMessage
     */
    public function createNewSupportMessage($message, $sender, CustomerSupport $support, $messageImage = null): bool|SupportMessage
    {
        return SupportMessage::query()->create([
            'message' => $message,
            'image' => $messageImage,
            'reference' => Str::uuid()->toString(),
            'sender_id' => $sender->id,
            'ticket_id' => $support->id,
        ]);
    }

    public function getCustomerSupport(string $reference)
    {
        try {
            return CustomerSupport::query()->where('reference', $reference)->firstOrFail();
        } catch (ModelNotFoundException $e) {
            Log::error("Error fetching customer support");
            return false;
        }
    }

    public function addMessage(string $reference, string $message, $image)
    {
        $customerSupport = $this->getCustomerSupport($reference);
        $imageUrl = $this->mediaService->saveImage(base64_encode(file_get_contents($image)), "tickets/$customerSupport->ticket_no");

        if ($customerSupport->status === Utils::STATUS_COMPLETED) {
            return false;
        }

        $user = auth()->user();

        if ($customerSupport) {
           DB::beginTransaction();
            $this->createNewSupportMessage($message, $user, $customerSupport, $imageUrl);

            if ($user->role === Utils::USER_ROLE_ADMIN) {
                $customerSupport->update(['status' => Utils::STATUS_ACTIVE]);
            }
            DB::commit();
            return $customerSupport;
        }

        return false;

    }

    public function closeSupport(string $reference): bool
    {
        $customerSupport = $this->getCustomerSupport($reference);
        if ($customerSupport) {
            $customerSupport->update(['status' => Utils::STATUS_COMPLETED]);
            return true;
        }
        return false;
    }

}
