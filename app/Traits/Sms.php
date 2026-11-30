<?php
namespace App\Traits;
use GuzzleHttp;
trait Sms
{
    public function sendSms($phone, $message)
    {
        $client = new GuzzleHttp\Client();
        $headers = [
            'content-type' => 'application/json',
            'authkey' => env('API_SMS')
        ];
        $body = [
            "sender" => "GRILLI",
            "route" => "4",
            "country" => "0",
            "sms" => [
                [
                    "message" => $message,
                    "to" => [$phone]
                ]
            ]
        ];
        $request = new GuzzleHttp\Psr7\Request(
            'POST', 
            'https://api.msg91.com/api/v2/sendsms?country=0',
            $headers, 
            json_encode($body)
        );
        $response = $client->send($request);
        $result = $response->getBody();
        return $result;
    }
}
