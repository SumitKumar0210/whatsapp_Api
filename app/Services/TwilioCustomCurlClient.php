<?php

namespace App\Services;

use Twilio\Http\CurlClient;

class TwilioCustomCurlClient extends CurlClient
{
    protected function applyCurlOptions($ch, array $options)
    {
        parent::applyCurlOptions($ch, $options);

        // Bypass SSL verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    }
}
