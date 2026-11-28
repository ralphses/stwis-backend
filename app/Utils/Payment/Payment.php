<?php

namespace App\Utils\Payment;

use Illuminate\Support\Str;

class Payment
{
    public string $country;
    public string $reference;
    public Amount $amount;
    public string $returnUrl;
    public string $callbackUrl;
    public string $cancelUrl;
    public string $displayName;
    public string $sn;
    public UserInfo $userInfo;
    public Product $product;

    public function __construct(
        Amount $amount,
        UserInfo $userInfo,
        Product $product,
    ) {
        $this->country = "NG";
        $this->reference = Str::uuid()->toString();
        $this->amount = $amount;
        $this->returnUrl = route("payment.success");
        $this->callbackUrl = route("payment.success");
        $this->cancelUrl = route("checkout");
        $this->displayName = "";
        $this->userInfo = $userInfo;
        $this->product = $product;
    }
}
