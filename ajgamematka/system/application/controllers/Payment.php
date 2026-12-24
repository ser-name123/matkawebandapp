<?php
class Payment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        date_default_timezone_set('Asia/Kolkata');
    }

    public function qrPay($order_id = '')
    {
        $order_id = trim((string)$order_id);
        $fund = $this->db->where('request_number', $order_id)->get('tb_add_fund_request')->row();
        if (!$fund) {
            show_error('Invalid or expired payment order.', 404);
            return;
        }

        $qr_row = $this->db->where('status', 1)->order_by('image_id', 'DESC')->limit(1)->get('tb_qrcode_images')->row();
        $bank   = $this->db->order_by('id', 'ASC')->limit(1)->get('tb_admin_bank_detail')->row();

        $qr_image_url = '';
        if ($qr_row && !empty($qr_row->qrcode_image)) {
            $qr_image_url = base_url('uploads/qrcode/' . $qr_row->qrcode_image);
        }

        $upi_id = '';
        $holder_name = 'Krishna Online Matka';
        if ($bank) {
            if (!empty($bank->google_upi_payment_id)) $upi_id = $bank->google_upi_payment_id;
            elseif (!empty($bank->phonepay_upi_payment_id)) $upi_id = $bank->phonepay_upi_payment_id;
            elseif (!empty($bank->upi_payment_id)) $upi_id = $bank->upi_payment_id;
            if (!empty($bank->ac_holder_name)) $holder_name = $bank->ac_holder_name;
        }

        $this->load->view('payment/manual_qr', [
            'fund'         => $fund,
            'qr_image_url' => $qr_image_url,
            'upi_id'       => $upi_id,
            'holder_name'  => $holder_name,
        ]);
    }

    public function submitManualUtr()
    {
        header('Content-Type: application/json');
        $order_id   = trim((string)$this->input->post('order_id'));
        $utr_number = trim((string)$this->input->post('utr_number'));

        if ($order_id === '' || strlen($utr_number) < 6) {
            echo json_encode(['status' => false, 'msg' => 'Please enter a valid UTR / Transaction ID (min 6 characters).']);
            return;
        }

        $fund = $this->db->where('request_number', $order_id)->get('tb_add_fund_request')->row();
        if (!$fund) {
            echo json_encode(['status' => false, 'msg' => 'Order not found.']);
            return;
        }

        if ((int)$fund->request_status === 2) {
            echo json_encode(['status' => true, 'msg' => 'This payment is already approved and credited to your wallet!']);
            return;
        }

        $receipt_file = $fund->fund_payment_receipt;
        if (!empty($_FILES['receipt']['name']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $dir = FCPATH . 'uploads/file/';
                if (!is_dir($dir)) @mkdir($dir, 0775, true);
                $newName = 'receipt_' . $fund->fund_request_id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['receipt']['tmp_name'], $dir . $newName)) {
                    $receipt_file = $newName;
                }
            }
        }

        $this->db->where('fund_request_id', $fund->fund_request_id)->update('tb_add_fund_request', [
            'client_txn_id'        => $utr_number,
            'fund_payment_receipt' => $receipt_file,
            'request_status'       => 0,
            'status'               => 1,
        ]);

        echo json_encode([
            'status' => true,
            'msg'    => 'Payment details submitted successfully! Admin will verify your UTR (' . $utr_number . ') and credit ₹' . $fund->request_amount . ' to your wallet shortly.'
        ]);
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
