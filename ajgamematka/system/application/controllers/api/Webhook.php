<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webhook extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        date_default_timezone_set('Asia/Kolkata');
    }

    public function upi()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            show_error('Invalid Request', 405);
        }

        $post = $this->input->post();

        log_message('error', 'UPI WEBHOOK => ' . json_encode($post));

        if (empty($post['client_txn_id']) || empty($post['status'])) {
            echo 'INVALID';
            return;
        }

        $request_number = $post['client_txn_id'];
        $payment_status = strtolower($post['status']); // success / failure

        $fund = $this->db
            ->where('request_number', $request_number)
            ->get('tb_add_fund_request')
            ->row();

        if (!$fund) {
            echo 'NOT_FOUND';
            return;
        }

        if ($fund->status == 1) {
            echo 'ALREADY_SUCCESS';
            return;
        }

        if ($payment_status === 'success') {
            $this->processAutoFundByWebhook($fund);
            echo 'OK';
            return;
        }

        // failure case
        $this->db->where('fund_request_id', $fund->fund_request_id);
        $this->db->update('tb_add_fund_request', [
            'status' => 2
        ]);

        echo 'FAILED';
    }

    // 🔒 PRIVATE helper function (class ke andar)
    private function processAutoFundByWebhook($fund)
    {
        $user = $this->db
            ->where('user_id', $fund->user_id)
            ->get('tb_user')
            ->row();

        if (!$user) return false;

        $new_balance = $user->wallet_balance + $fund->request_amount;

        // wallet update
        $this->db->where('user_id', $fund->user_id);
        $this->db->update('tb_user', [
            'wallet_balance' => $new_balance
        ]);

        // fund request update
        $this->db->where('fund_request_id', $fund->fund_request_id);
        $this->db->update('tb_add_fund_request', [
            'status' => 1,
            'request_status' => 'Accepted'
        ]);

        // wallet history
        $this->db->insert('tb_wallet_trans_history', [
            'user_id' => $fund->user_id,
            'amount' => $fund->request_amount,
            'transaction_type' => 1,
            'transaction_note' => 'Auto Fund Request ' . $fund->request_number,
            'amount_status' => 19,
            'tx_request_number' => $fund->request_number,
            'insert_date' => date('Y-m-d H:i:s')
        ]);

        return true;
    }
}
