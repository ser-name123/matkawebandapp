<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agentpanel extends CI_Controller
{
    private $current_agent = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'encryption']);
        $this->load->helper('url');
        date_default_timezone_set('Asia/Kolkata');

        $method = $this->router->fetch_method();
        if (!in_array($method, ['login', 'loginCheck', 'logout'])) {
            $agent_id = (int)$this->session->userdata('agent_id');
            if (!$agent_id) {
                redirect(base_url('agent'));
                exit;
            }
            $agent = $this->db->where('agent_id', $agent_id)->get('tb_agents')->row();
            if (!$agent || (int)$agent->status !== 1) {
                $this->session->unset_userdata(['agent_login', 'agent_id', 'agent_username', 'agent_name']);
                redirect(base_url('agent'));
                exit;
            }
            $this->current_agent = $agent;
        }
    }

    public function login()
    {
        if ($this->session->userdata('agent_login') == 1) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $this->load->view('agent/login');
    }

    public function loginCheck()
    {
        header('Content-Type: application/json');
        $username = trim($this->input->post('username'));
        $password = trim($this->input->post('password'));

        if ($username === '' || $password === '') {
            echo json_encode(['status' => 'error', 'msg' => 'Please enter username and password.']);
            return;
        }

        $agent = $this->db
            ->group_start()
                ->where('username', $username)
                ->or_where('email', $username)
                ->or_where('phone', $username)
            ->group_end()
            ->get('tb_agents')
            ->row();
        if (!$agent) {
            echo json_encode(['status' => 'error', 'msg' => 'Invalid agent credentials.']);
            return;
        }

        if ((int)$agent->status !== 1) {
            echo json_encode(['status' => 'error', 'msg' => 'Your agent account is inactive. Contact Admin.']);
            return;
        }

        $db_pass = $this->encryption->decrypt($agent->password);
        if ($db_pass !== $password) {
            echo json_encode(['status' => 'error', 'msg' => 'Invalid agent credentials.']);
            return;
        }

        $this->session->set_userdata([
            'agent_login'    => 1,
            'agent_id'       => $agent->agent_id,
            'agent_username' => $agent->username,
            'agent_name'     => $agent->full_name,
        ]);

        echo json_encode(['status' => 'success', 'msg' => 'Login successful! Redirecting...']);
    }

    public function dashboard()
    {
        $aid = (int)$this->current_agent->agent_id;
        $today = date('Y-m-d');

        $player_count = $this->db->where('agent_id', $aid)->count_all_results('tb_user');
        $active_players = $this->db->where(['agent_id' => $aid, 'status' => 1])->count_all_results('tb_user');

        $bid_row = $this->db->query(
            "SELECT COUNT(b.bid_id) AS cnt, COALESCE(SUM(b.points), 0) AS total_pts
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ? AND b.bid_date = ?",
            [$aid, $today]
        )->row();

        $all_bid_row = $this->db->query(
            "SELECT COALESCE(SUM(b.points), 0) AS total_pts
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ?",
            [$aid]
        )->row();

        $est_commission = ((float)$all_bid_row->total_pts * (float)$this->current_agent->commission_percent) / 100.0;

        $this->render('dashboard', [
            'page_title'     => 'Agent Dashboard',
            'player_count'   => $player_count,
            'active_players' => $active_players,
            'today_bids_cnt' => (int)$bid_row->cnt,
            'today_bids_pts' => (float)$bid_row->total_pts,
            'total_bids_pts' => (float)$all_bid_row->total_pts,
            'est_commission' => $est_commission,
        ]);
    }

    public function users()
    {
        if (!$this->current_agent->can_manage_users) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $aid = (int)$this->current_agent->agent_id;
        $players = $this->db->where('agent_id', $aid)->order_by('user_id', 'DESC')->get('tb_user')->result();

        $this->render('users', [
            'page_title' => 'My Players',
            'players'    => $players,
        ]);
    }

    public function createUser()
    {
        header('Content-Type: application/json');
        if (!$this->current_agent->can_manage_users) {
            echo json_encode(['status' => 'error', 'msg' => 'Permission denied by Admin.']);
            return;
        }

        $name     = trim($this->input->post('user_name'));
        $mobile   = preg_replace('/\D/', '', trim($this->input->post('mobile')));
        $password = trim($this->input->post('password'));
        $pin      = trim($this->input->post('security_pin')) ?: '1234';
        $email    = trim($this->input->post('email'));

        if ($name === '' || strlen($mobile) < 10 || $password === '') {
            echo json_encode(['status' => 'error', 'msg' => 'Name, 10-digit Mobile, and Password are required.']);
            return;
        }

        $exists = $this->db->where('mobile', $mobile)->get('tb_user')->row();
        if ($exists) {
            echo json_encode(['status' => 'error', 'msg' => 'This mobile number is already registered.']);
            return;
        }

        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $token = '';
        for ($i = 0; $i < 30; $i++) {
            $token .= $chars[random_int(0, strlen($chars) - 1)];
        }
        $now = date('Y-m-d H:i:s');

        $this->db->insert('tb_user', [
            'agent_id'              => (int)$this->current_agent->agent_id,
            'unique_token'          => $token,
            'user_name'             => ucwords($name),
            'email'                 => $email,
            'mobile'                => $mobile,
            'password'              => $this->encryption->encrypt($password),
            'security_pin'          => $pin,
            'wallet_balance'        => 0,
            'hold_amount'           => 0,
            'last_update'           => $now,
            'insert_date'           => $now,
            'status'                => 1,
            'betting_status'        => 1,
            'notification_status'   => 1,
            'transfer_point_status' => 1,
            'device_id'             => '',
            'fcm_token'             => NULL,
            'logout_status'         => 0,
        ]);

        echo json_encode(['status' => 'success', 'msg' => 'Player created successfully!']);
    }

    public function toggleUser()
    {
        header('Content-Type: application/json');
        if (!$this->current_agent->can_manage_users) {
            echo json_encode(['status' => 'error', 'msg' => 'Permission denied.']);
            return;
        }
        $user_id = (int)$this->input->post('user_id');
        $player = $this->db->where(['user_id' => $user_id, 'agent_id' => $this->current_agent->agent_id])->get('tb_user')->row();
        if (!$player) {
            echo json_encode(['status' => 'error', 'msg' => 'Player not found.']);
            return;
        }
        $new_status = ((int)$player->status === 1) ? 0 : 1;
        $this->db->where('user_id', $user_id)->update('tb_user', ['status' => $new_status]);
        echo json_encode(['status' => 'success', 'new_status' => $new_status]);
    }

    public function wallet()
    {
        if (!$this->current_agent->can_add_fund) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $aid = (int)$this->current_agent->agent_id;
        $players = $this->db->where('agent_id', $aid)->order_by('user_name', 'ASC')->get('tb_user')->result();

        $txns = $this->db->query(
            "SELECT t.*, u.user_name, u.mobile
             FROM tb_wallet_trans_history t
             INNER JOIN tb_user u ON u.user_id = t.user_id
             WHERE u.agent_id = ?
             ORDER BY t.transaction_id DESC LIMIT 50",
            [$aid]
        )->result();

        $this->render('wallet', [
            'page_title' => 'Player Wallet Transfer',
            'players'    => $players,
            'txns'       => $txns,
        ]);
    }

    public function transferPoints()
    {
        header('Content-Type: application/json');
        if (!$this->current_agent->can_add_fund) {
            echo json_encode(['status' => 'error', 'msg' => 'Permission denied by Admin.']);
            return;
        }

        $user_id = (int)$this->input->post('user_id');
        $amount  = (float)$this->input->post('amount');
        $type    = $this->input->post('type'); // credit or debit

        if ($user_id <= 0 || $amount <= 0) {
            echo json_encode(['status' => 'error', 'msg' => 'Select a player and enter a valid amount.']);
            return;
        }

        $player = $this->db->where(['user_id' => $user_id, 'agent_id' => $this->current_agent->agent_id])->get('tb_user')->row();
        if (!$player) {
            echo json_encode(['status' => 'error', 'msg' => 'Player does not belong to your account.']);
            return;
        }

        $agent_bal  = (float)$this->current_agent->wallet_balance;
        $player_bal = (float)$player->wallet_balance;

        if ($type === 'credit') {
            if ($agent_bal < $amount) {
                echo json_encode(['status' => 'error', 'msg' => 'Insufficient Agent wallet balance!']);
                return;
            }
            $new_agent_bal  = $agent_bal - $amount;
            $new_player_bal = $player_bal + $amount;
            $tx_type = 1;
            $note = 'Points Added by Agent (' . $this->current_agent->username . ')';
        } else {
            if ($player_bal < $amount) {
                echo json_encode(['status' => 'error', 'msg' => 'Player does not have enough balance to deduct!']);
                return;
            }
            $new_agent_bal  = $agent_bal + $amount;
            $new_player_bal = $player_bal - $amount;
            $tx_type = 2;
            $note = 'Points Deducted by Agent (' . $this->current_agent->username . ')';
        }

        $this->db->where('agent_id', $this->current_agent->agent_id)->update('tb_agents', ['wallet_balance' => $new_agent_bal]);
        $this->db->where('user_id', $user_id)->update('tb_user', ['wallet_balance' => $new_player_bal]);
        $this->db->insert('tb_wallet_trans_history', [
            'user_id'           => $user_id,
            'amount'            => $amount,
            'transaction_type'  => $tx_type,
            'transaction_note'  => $note,
            'amount_status'     => 19,
            'tx_request_number' => 'AG' . time(),
            'insert_date'       => date('Y-m-d H:i:s'),
        ]);

        echo json_encode(['status' => 'success', 'msg' => 'Wallet updated successfully!']);
    }

    public function bids()
    {
        if (!$this->current_agent->can_view_bids) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $aid = (int)$this->current_agent->agent_id;
        $bids = $this->db->query(
            "SELECT b.*, u.user_name, u.mobile
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ?
             ORDER BY b.bid_id DESC LIMIT 100",
            [$aid]
        )->result();

        $this->render('bids', [
            'page_title' => 'My Players Bid History',
            'bids'       => $bids,
        ]);
    }

    public function results()
    {
        if (!$this->current_agent->can_view_results) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $results = $this->db->query(
            "SELECT r.*, g.game_name
             FROM tb_game_result_history r
             LEFT JOIN tb_games g ON g.game_id = r.game_id
             ORDER BY r.id DESC LIMIT 50"
        )->result();

        $this->render('results', [
            'page_title' => 'Market Results',
            'results'    => $results,
        ]);
    }

    public function logout()
    {
        $this->session->unset_userdata(['agent_login', 'agent_id', 'agent_username', 'agent_name']);
        redirect(base_url('agent'));
    }

    private function render($section, $extra = [])
    {
        $data = array_merge($extra, [
            'section' => $section,
            'agent'   => $this->current_agent,
        ]);
        $this->load->view('agent/layout', $data);
    }
}
