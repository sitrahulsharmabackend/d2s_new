<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class SendOtpMail extends Mailable
{
    public $otp;
    public $schoolName;

    public function __construct($otp,$name)
    {
        $this->otp = $otp;
        $this->schoolName = $name;
    }

    public function build()
    {
        return $this->subject('OTP Verification')
                    ->view('emails.otp');
    }
}