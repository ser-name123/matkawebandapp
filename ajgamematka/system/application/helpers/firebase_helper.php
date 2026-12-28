<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Firebase Cloud Messaging (FCM) HTTP v1 Helper
 * Uses Service Account JSON (pure PHP openssl + curl, no Composer required).
 */

if (!function_exists('fcm_base64url_encode')) {
    function fcm_base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

if (!function_exists('fcm_load_service_account')) {
    function fcm_load_service_account()
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $path = APPPATH . 'config/firebase-service-account.json';
        if (!file_exists($path)) {
            log_message('error', 'FCM: firebase-service-account.json not found at ' . $path);
            return null;
        }
        $json = @file_get_contents($path);
        $data = json_decode($json, true);
        if (!is_array($data) || empty($data['project_id']) || empty($data['private_key']) || empty($data['client_email'])) {
            log_message('error', 'FCM: Invalid firebase-service-account.json');
            return null;
        }
        $cached = $data;
        return $cached;
    }
}

if (!function_exists('fcm_get_access_token')) {
    function fcm_get_access_token()
    {
        $sa = fcm_load_service_account();
        if (!$sa) {
            return null;
        }

        // Check file cache (valid for ~50 minutes)
        $cacheFile = APPPATH . 'cache/fcm_access_token.json';
        if (file_exists($cacheFile)) {
            $cached = json_decode(@file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached['access_token']) && !empty($cached['expires_at']) && $cached['expires_at'] > (time() + 120)) {
                return $cached['access_token'];
            }
        }

        $now = time();
        $header = fcm_base64url_encode(json_encode(array('alg' => 'RS256', 'typ' => 'JWT')));
        $claims = fcm_base64url_encode(json_encode(array(
            'iss'   => $sa['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud'   => 'https://oauth2.googleapis.com/token',
            'iat'   => $now,
            'exp'   => $now + 3600
        )));

        $signingInput = $header . '.' . $claims;
        $signature = '';
        $ok = openssl_sign($signingInput, $signature, $sa['private_key'], OPENSSL_ALGO_SHA256);
        if (!$ok) {
            log_message('error', 'FCM: openssl_sign failed');
            return null;
        }

        $jwt = $signingInput . '.' . fcm_base64url_encode($signature);

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt
        )));
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $respData = json_decode($response, true);
        if ($httpCode !== 200 || empty($respData['access_token'])) {
            log_message('error', 'FCM OAuth2 token error (' . $httpCode . '): ' . $response);
            return null;
        }

        $expiresIn = !empty($respData['expires_in']) ? (int)$respData['expires_in'] : 3500;
        @file_put_contents($cacheFile, json_encode(array(
            'access_token' => $respData['access_token'],
            'expires_at'   => time() + $expiresIn
        )), LOCK_EX);

        return $respData['access_token'];
    }
}

if (!function_exists('fcm_send_v1_message')) {
    function fcm_send_v1_message($messagePayload)
    {
        $sa = fcm_load_service_account();
        if (!$sa) {
            return array('ok' => false, 'error' => 'Firebase service account missing');
        }
        $accessToken = fcm_get_access_token();
        if (!$accessToken) {
            return array('ok' => false, 'error' => 'Failed to obtain Firebase OAuth2 token');
        }

        $url = 'https://fcm.googleapis.com/v1/projects/' . $sa['project_id'] . '/messages:send';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json'
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array('message' => $messagePayload)));
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            log_message('error', 'FCM curl error: ' . $curlErr);
            return array('ok' => false, 'error' => $curlErr);
        }

        $decoded = json_decode($response, true);
        if ($httpCode >= 200 && $httpCode < 300) {
            return array('ok' => true, 'response' => $decoded);
        }

        log_message('error', 'FCM send error (' . $httpCode . '): ' . $response);
        return array('ok' => false, 'http_code' => $httpCode, 'response' => $decoded, 'raw' => $response);
    }
}

if (!function_exists('fcm_stringify_data')) {
    function fcm_stringify_data($data)
    {
        $out = array();
        if (is_array($data)) {
            foreach ($data as $k => $v) {
                $out[(string)$k] = is_scalar($v) ? (string)$v : json_encode($v);
            }
        }
        return $out;
    }
}

/**
 * Send push notification to a single device FCM token
 */
if (!function_exists('send_fcm_to_user')) {
    function send_fcm_to_user($fcm_token, $title, $body, $data = array())
    {
        if (empty($fcm_token)) {
            return array('ok' => false, 'error' => 'Empty FCM token');
        }

        $stringData = fcm_stringify_data(array_merge(array(
            'title' => (string)$title,
            'body'  => (string)$body
        ), is_array($data) ? $data : array()));

        $message = array(
            'token' => trim((string)$fcm_token),
            'notification' => array(
                'title' => (string)$title,
                'body'  => (string)$body
            ),
            'data' => $stringData,
            'android' => array(
                'priority' => 'HIGH',
                'notification' => array(
                    'channel_id' => 'krishna_notifications',
                    'sound'      => 'default'
                )
            )
        );

        return fcm_send_v1_message($message);
    }
}

/**
 * Broadcast push notification to all subscribers of a topic (e.g. "all_users")
 */
if (!function_exists('send_fcm_to_topic')) {
    function send_fcm_to_topic($topic, $title, $body, $data = array())
    {
        if (empty($topic)) {
            return array('ok' => false, 'error' => 'Empty topic');
        }

        $stringData = fcm_stringify_data(array_merge(array(
            'title' => (string)$title,
            'body'  => (string)$body
        ), is_array($data) ? $data : array()));

        $message = array(
            'topic' => trim((string)$topic),
            'notification' => array(
                'title' => (string)$title,
                'body'  => (string)$body
            ),
            'data' => $stringData,
            'android' => array(
                'priority' => 'HIGH',
                'notification' => array(
                    'channel_id' => 'krishna_notifications',
                    'sound'      => 'default'
                )
            )
        );

        return fcm_send_v1_message($message);
    }
}
