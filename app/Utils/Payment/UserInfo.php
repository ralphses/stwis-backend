<?php

namespace App\Utils\Payment;

class UserInfo
{
    public string $userEmail;
    public string $userMobile;
    public string $userName;

    public function __construct(string $userEmail, string $userMobile, string $userName) {
        $this->userEmail = $userEmail;
        $this->userMobile = $userMobile;
        $this->userName = $userName;
    }
}
