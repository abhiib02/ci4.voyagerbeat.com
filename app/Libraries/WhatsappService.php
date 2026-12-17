<?php

namespace App\Libraries;

use App\Models\User;

class WhatsappService
{
    public function sendOTPtoWhatsapp(string $mobile, string $otp)
    {
        print_r($mobile);
        print_r('||||||||');
        print_r($otp);
        return true;
    }
}
