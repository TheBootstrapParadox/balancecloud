<?php

namespace App\Services;

use App\Exceptions\BadEmailAddressException;
use App\Exceptions\MissingApiKeyException;
use Illuminate\Support\Facades\Http;

class MailboxLayerService
{

    private $verificationData;

    public function __construct()
    {
        if (!env('MAILBOX_LAYER_KEY')) {
            // throw new MissingApiKeyException();
        }
    }
    private function apiCheck(string $email_address)
    {
        $key = env('MAILBOX_LAYER_KEY');
        $response = Http::get("http://apilayer.net/api/check?access_key={$key}&email={$email_address}&format=1&smtp=1");
        $this->verificationData = $response->json();
    }

    public function isEmailVerified(string $email_address): bool
    {
        if (!$this->verificationData) {
            $this->apiCheck($email_address);
        }

        extract($this->verificationData);
        if ($smtp_check === false || $mx_found === false) {
            return false;
        }

        return true;
    }

    public function getEmailVerificationInfo(string $email_address): array
    {
        if (!$this->verificationData) {
            $this->apiCheck($email_address);
        }

        // TODO: This functionality doesn't seem to work for my own domain, so I want to look at other
        //   metadata before I consider reinstating or deleting this. -JV(12/5/2021)
        // extract($this->verificationData);
        // if ($smtp_check === false || $mx_found === false) {
        //     throw new BadEmailAddressException($email_address, 'The domain or mailbox could not be verified.');
        // }

        return $this->verificationData;
    }
}
