<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function send_fcm_to_user($fcm_token, $title, $body, $data = [])
{
    if (empty($fcm_token)) {
        return false;
    }

    $CI =& get_instance();
    $CI->load->config('firebase');

    $payload = [
        "to" => $fcm_token,
        "priority" => "high",
        "notification" => [
            "title" => $title,
            "body"  => $body
        ],
        "data" => $data
    ];

    $headers = [
        'Authorization: key=' . $CI->config->item('fcm_server_key'),
        'Content-Type: application/json'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $CI->config->item('fcm_url'));
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $result = curl_exec($ch);
    curl_close($ch);

    return $result;
}
