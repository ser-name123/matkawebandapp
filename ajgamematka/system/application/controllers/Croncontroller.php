<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Croncontroller extends CI_Controller
{
    public function daily_offer()
    {
        
        
        $ch = curl_init('https://fcm.googleapis.com/fcm/send');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

$result = curl_exec($ch);

if ($result === false) {
    echo curl_error($ch);
} else {
    echo "RESPONSE:\n";
    echo $result;
}

//         $payload = [
//             "to" => "/topics/result",
//             "notification" => [
//                 "title" => "Daily Deal 🔥",
//                 "body"  => "Today only special price"
//             ]
//         ];
    
//         $response = send_firebase_notification($payload);
//     var_dump($response);
// die;
//         $this->output
//             ->set_content_type('application/json')
//             ->set_output(json_encode([
//                 'status' => true,
//                 'message' => 'Push Sent',
//                 'fcm_response' => json_decode($response)
//             ]));
    }

}
