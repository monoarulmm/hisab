<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsService2
{
    private static function getCredentials()
    {
        return [
            "api_key"  => env('BULKSMSBD_API_KEY') ?? 'hHcLbvnc4eDHzT6onaC5',
            "senderid" => env('BULKSMSBD_SENDER_ID') ?? '8809648907648'
        ];
    }

    public static function sendBulkSms($numbers, $message)
    {
        $url = "https://bulksmsbd.net/api/smsapi";
        $creds = self::getCredentials();

        // আপনার সার্ভারের পাবলিক আইপি বের করা (হোয়াইটলিস্ট চেক করার জন্য)
        $serverIp = file_get_contents('https://api.ipify.org') ?: 'Unknown';

        if (is_array($numbers)) {
            $formattedNumbers = array_map(function ($n) {
                $n = trim($n);
                return str_starts_with($n, '880') ? $n : '880' . ltrim($n, '0');
            }, $numbers);
            $numberString = implode(',', $formattedNumbers);
        } else {
            $numberString = $numbers;
        }

        // SmsService2.php এর ভেতর $data অ্যারেটি আপডেট করুন
        $data = [
            "api_key"  => trim($creds['api_key']),
            "senderid" => trim($creds['senderid']),
            "number"   => $numberString,
            "message"  => $message,
            "type"     => "unicode" // এটি ছাড়া বাংলা বা ইমোজি ঠিকমতো যাবে না
        ];

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);

            $response = curl_exec($ch);
            $err = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($err) {
                Log::error("SmsService2 Error: " . $err);
                return [
                    'success' => false,
                    'message' => "Connection Error (IP: $serverIp). Error: $err"
                ];
            }

            $result = json_decode($response, true);
            Log::info("BulkSMSBD Response: ", (array)$result);

            if (isset($result['response_code']) && $result['response_code'] == 200) {
                return ['success' => true, 'data' => $result];
            }

            // API থেকে আসা এরর মেসেজ অথবা হোয়াইটলিস্ট জনিত সমস্যা
            $apiMsg = $result['msg'] ?? $result['error'] ?? 'Unknown API Error';
            return [
                'success' => false,
                'message' => "$apiMsg (Server IP: $serverIp, HTTP Code: $httpCode)"
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => "Exception: " . $e->getMessage() . " (Server IP: $serverIp)"
            ];
        }
    }
}
