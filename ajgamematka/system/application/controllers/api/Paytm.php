<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paytm extends CI_Controller {

    private $paytm;

    public function __construct() {
        parent::__construct();
        $this->load->config('paytm');
        $this->load->helper('paytm');
        $this->load->model('Payment_model');
        $this->paytm = $this->config->item('paytm');
        header('Content-Type: application/json');
    }

    /* ===============================
       1️⃣ CREATE ORDER (Android Call)
       =============================== */
    public function create_order()
{
    $input = json_decode($this->input->raw_input_stream, true);

    $amount = $input['amount'] ?? null;
    $userId = $input['user_id'] ?? null;

    if (!$amount || !$userId) {
        echo json_encode([
            'status' => false,
            'msg' => 'Invalid request',
            'debug' => $input
        ]);
        return;
    }

    $orderId = 'ORD'.time();

    $this->Payment_model->create([
        'order_id' => $orderId,
        'user_id'  => $userId,
        'amount'   => $amount
    ]);

    $body = [
        "requestType" => "Payment",
        "mid" => $this->paytm['MID'],
        "websiteName" => $this->paytm['WEBSITE'],
        "orderId" => $orderId,
        "callbackUrl" => $this->paytm['CALLBACK_URL'],
        "txnAmount" => [
            "value" => $amount,
            "currency" => "INR"
        ],
        "userInfo" => [
            "custId" => "CUST_".$userId
        ]
    ];

    $checksum = generateSignature(json_encode($body), $this->paytm['MERCHANT_KEY']);

    $response = $this->curlPost(
        $this->paytm['INIT_URL']."?mid=".$this->paytm['MID']."&orderId=".$orderId,
        [
            "body" => $body,
            "head" => ["signature" => $checksum]
        ]
    );
    print_r($response);
    exit;

    echo json_encode([
        'status' => true,
        'orderId' => $orderId,
        'txnToken' => $response['body']['txnToken'] ?? null,
        'amount' => $amount
    ]);
}


    /* ===============================
       2️⃣ PAYMENT STATUS CHECK API
       =============================== */
    public function check_status($orderId)
    {
        $body = [
            "mid" => $this->paytm['MID'],
            "orderId" => $orderId
        ];

        $checksum = generateSignature(json_encode($body), $this->paytm['MERCHANT_KEY']);

        $response = $this->curlPost(
            $this->paytm['STATUS_URL'],
            [
                "body" => $body,
                "head" => ["signature" => $checksum]
            ]
        );

        if ($response['body']['resultInfo']['resultStatus'] == 'TXN_SUCCESS') {
            $this->Payment_model->updateByOrder($orderId, [
                'status' => 'SUCCESS',
                'txn_id' => $response['body']['txnId'],
                'response' => json_encode($response)
            ]);
        }

        echo json_encode($response['body']);
    }

    /* ===============================
       3️⃣ PAYTM CALLBACK / WEBHOOK
       =============================== */
    public function callback()
    {
        $data = $this->input->post();
        $checksum = $data['CHECKSUMHASH'];
        unset($data['CHECKSUMHASH']);

        if (!verifySignature(json_encode($data), $this->paytm['MERCHANT_KEY'], $checksum)) {
            echo json_encode(['status'=>'INVALID']); return;
        }

        $status = ($data['STATUS'] == 'TXN_SUCCESS') ? 'SUCCESS' : 'FAILED';

        $this->Payment_model->updateByOrder($data['ORDERID'], [
            'txn_id' => $data['TXNID'],
            'status' => $status,
            'response' => json_encode($data)
        ]);

        echo json_encode(['status'=>'OK']);
    }

    /* ===============================
       CURL FUNCTION
       =============================== */
    private function curlPost($url, $payload)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res, true);
    }
}
