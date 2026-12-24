<?php
class Payment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        date_default_timezone_set('Asia/Kolkata');
    }

    public function return()
    {
        header('Content-Type: application/json');

        // 🔹 Order ID from redirect URL
        $order_id = $this->input->get('order_id');

        if(empty($order_id)){
            echo json_encode([
                'status'=>false,
                'msg'=>'Order ID missing'
            ]);
            return;
        }

        // 🔹 Trustope payload
        $payload = [
            'user_token' => '383733e86b783df83b3bb238ea55415c',
            'order_id'   => $order_id
        ];

        // 🔹 Call status API
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://www.trustope.com/api/check-order-status",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/x-www-form-urlencoded"
            ],
        ]);

        $response = curl_exec($curl);

        if(curl_errno($curl)){
            echo json_encode([
                'status'=>false,
                'msg'=>curl_error($curl)
            ]);
            return;
        }

        curl_close($curl);

        $result = json_decode($response, true);

        if(empty($result['status'])){
            echo json_encode([
                'status'=>false,
                'msg'=>'Gateway error',
                'gateway'=>$result
            ]);
            return;
        }

        // 🔹 Get fund request
        $fund = $this->db
            ->where('request_number',$order_id)
            ->get('tb_add_fund_request')
            ->row();

        if(!$fund){
            echo json_encode([
                'status'=>false,
                'msg'=>'Fund request not found'
            ]);
            return;
        }

        // ✅ Stop duplicate credit
        if($fund->status == 1){
            echo json_encode([
                'status'=>true,
                'msg'=>'Already credited'
            ]);
            return;
        }

        // 🔥 SUCCESS CASE
        if(strtolower($result['result']['status']) == "success"){

            $this->creditWallet($fund);

            echo json_encode([
                'status'=>true,
                'msg'=>'Wallet credited',
                'amount'=>$fund->request_amount
            ]);
            return;
        }

        // ❌ FAILED CASE
        $this->db->where('fund_request_id',$fund->fund_request_id);
        $this->db->update('tb_add_fund_request',[
            'status'=>2,
            'request_status'=>'Failed'
        ]);

        echo json_encode([
            'status'=>false,
            'msg'=>'Payment failed'
        ]);
    }

    // ✅ Wallet Credit Function
    private function creditWallet($fund)
    {
        $user = $this->db
            ->where('user_id',$fund->user_id)
            ->get('tb_user')
            ->row();

        if(!$user) return false;

        $new_balance = $user->wallet_balance + $fund->request_amount;

        // Wallet update
        $this->db->where('user_id',$fund->user_id);
        $this->db->update('tb_user',[
            'wallet_balance'=>$new_balance
        ]);

        // Fund update
        $this->db->where('fund_request_id',$fund->fund_request_id);
        $this->db->update('tb_add_fund_request',[
            'status'=>1,
            'request_status'=>'Accepted'
        ]);

        // Wallet history
        $this->db->insert('tb_wallet_trans_history',[
            'user_id'=>$fund->user_id,
            'amount'=>$fund->request_amount,
            'transaction_type'=>1,
            'transaction_note'=>'Fund '.$fund->request_number,
            'amount_status'=>19,
            'tx_request_number'=>$fund->request_number,
            'insert_date'=>date('Y-m-d H:i:s')
        ]);

        return true;
    }
}
