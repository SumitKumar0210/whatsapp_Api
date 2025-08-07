<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
// use Twilio\Http\CurlClient;
use App\Services\TwilioCustomCurlClient;

use Illuminate\Support\Facades\Validator;


class WhatsAppController extends Controller
{

    public function sendMessage(Request $request)
    {
        try {
            $sid       = env('TWILIO_SID');
            $token     = env('TWILIO_AUTH_TOKEN');
            $from      = env('TWILIO_WHATSAPP_FROM');
            $to        = 'whatsapp:+91' . $request->input('number');
            $mediaUrl  = $request->input('mediaUrl');

            $customCurlClient = new TwilioCustomCurlClient();

            $twilio = new Client($sid, $token);
            $twilio->setHttpClient($customCurlClient);

            $message = $twilio->messages->create($to, [
                'from' => $from,
                'body' => 'This is user list',
                'mediaUrl' => [$mediaUrl]
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Message sent successfully',
                'sid' => $message->sid
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send message: ' . $e->getMessage()
            ]);
        }
    }

}
