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
        if (!in_array($method, ['login', 'loginCheck', 'forgotPassword', 'logout'])) {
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
            echo json_encode(['status' => 'error', 'msg' => 'Please enter username/email/phone and password.']);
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

    public function forgotPassword()
    {
        header('Content-Type: application/json');
        $identifier   = trim($this->input->post('identifier'));
        $phone        = preg_replace('/\D/', '', trim($this->input->post('phone')));
        $new_password = trim($this->input->post('new_password'));

        if ($identifier === '' || strlen($phone) < 10 || strlen($new_password) < 4) {
            echo json_encode(['status' => 'error', 'msg' => 'Username/Email, registered 10-digit Phone, and New Password (min 4 chars) are required.']);
            return;
        }

        $agent = $this->db
            ->group_start()
                ->where('username', $identifier)
                ->or_where('email', $identifier)
            ->group_end()
            ->get('tb_agents')
            ->row();

        if (!$agent) {
            echo json_encode(['status' => 'error', 'msg' => 'Agent account not found.']);
            return;
        }

        $db_phone = preg_replace('/\D/', '', (string)$agent->phone);
        if ($db_phone === '' || $db_phone !== $phone) {
            echo json_encode(['status' => 'error', 'msg' => 'Registered phone number does not match this agent account.']);
            return;
        }

        $this->db->where('agent_id', $agent->agent_id)->update('tb_agents', [
            'password' => $this->encryption->encrypt($new_password),
        ]);

        echo json_encode(['status' => 'success', 'msg' => 'Password reset successfully! You can now log in with your new password.']);
    }

    public function dashboard()
    {
        $aid   = (int)$this->current_agent->agent_id;
        $today = date('Y-m-d');

        $player_count   = $this->db->where('agent_id', $aid)->count_all_results('tb_user');
        $active_players = $this->db->where(['agent_id' => $aid, 'status' => 1])->count_all_results('tb_user');
        $players_wallet = $this->db->select_sum('wallet_balance')->where('agent_id', $aid)->get('tb_user')->row();
        $total_players_bal = (float)($players_wallet->wallet_balance ?? 0);

        $today_bid = $this->db->query(
            "SELECT COUNT(b.bid_id) AS cnt, COALESCE(SUM(b.points), 0) AS total_pts
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ? AND b.bid_date = ?",
            [$aid, $today]
        )->row();

        $all_bid = $this->db->query(
            "SELECT COUNT(b.bid_id) AS cnt, COALESCE(SUM(b.points), 0) AS total_pts
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ?",
            [$aid]
        )->row();

        $comm_pct       = (float)$this->current_agent->commission_percent;
        $today_comm     = ((float)$today_bid->total_pts * $comm_pct) / 100.0;
        $est_commission = ((float)$all_bid->total_pts * $comm_pct) / 100.0;

        // 7-day chart data
        $chart_labels = [];
        $chart_bids   = [];
        $chart_comm   = [];
        for ($d = 6; $d >= 0; $d--) {
            $dt = date('Y-m-d', strtotime("-$d days"));
            $chart_labels[] = date('d M', strtotime($dt));
            $row = $this->db->query(
                "SELECT COALESCE(SUM(b.points), 0) AS pts
                 FROM tb_bid_history b
                 INNER JOIN tb_user u ON u.user_id = b.user_id
                 WHERE u.agent_id = ? AND b.bid_date = ?",
                [$aid, $dt]
            )->row();
            $pts = (float)($row->pts ?? 0);
            $chart_bids[] = $pts;
            $chart_comm[] = round(($pts * $comm_pct) / 100.0, 2);
        }

        // Recent 6 bids
        $recent_bids = $this->db->query(
            "SELECT b.*, u.user_name, u.mobile
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ?
             ORDER BY b.bid_id DESC LIMIT 6",
            [$aid]
        )->result();

        // Recent 6 wallet txns
        $recent_txns = $this->db->query(
            "SELECT t.*, u.user_name
             FROM tb_wallet_trans_history t
             INNER JOIN tb_user u ON u.user_id = t.user_id
             WHERE u.agent_id = ?
             ORDER BY t.transaction_id DESC LIMIT 6",
            [$aid]
        )->result();

        $this->render('dashboard', [
            'page_title'        => 'Agent Dashboard',
            'player_count'      => $player_count,
            'active_players'    => $active_players,
            'total_players_bal' => $total_players_bal,
            'today_bids_cnt'    => (int)$today_bid->cnt,
            'today_bids_pts'    => (float)$today_bid->total_pts,
            'today_comm'        => $today_comm,
            'total_bids_cnt'    => (int)$all_bid->cnt,
            'total_bids_pts'    => (float)$all_bid->total_pts,
            'est_commission'    => $est_commission,
            'chart_labels'      => $chart_labels,
            'chart_bids'        => $chart_bids,
            'chart_comm'        => $chart_comm,
            'recent_bids'       => $recent_bids,
            'recent_txns'       => $recent_txns,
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

    public function toggleUserBetting()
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
        $new_status = ((int)$player->betting_status === 1) ? 0 : 1;
        $this->db->where('user_id', $user_id)->update('tb_user', ['betting_status' => $new_status]);
        echo json_encode(['status' => 'success', 'new_status' => $new_status]);
    }

    public function resetPlayerPassword()
    {
        header('Content-Type: application/json');
        if (!$this->current_agent->can_manage_users) {
            echo json_encode(['status' => 'error', 'msg' => 'Permission denied.']);
            return;
        }
        $user_id  = (int)$this->input->post('user_id');
        $new_pass = trim($this->input->post('new_password'));
        $new_pin  = trim($this->input->post('security_pin'));

        if ($user_id <= 0 || strlen($new_pass) < 4) {
            echo json_encode(['status' => 'error', 'msg' => 'New password (min 4 chars) is required.']);
            return;
        }
        $player = $this->db->where(['user_id' => $user_id, 'agent_id' => $this->current_agent->agent_id])->get('tb_user')->row();
        if (!$player) {
            echo json_encode(['status' => 'error', 'msg' => 'Player not found under your account.']);
            return;
        }
        $upd = ['password' => $this->encryption->encrypt($new_pass)];
        if ($new_pin !== '') {
            $upd['security_pin'] = $new_pin;
        }
        $this->db->where('user_id', $user_id)->update('tb_user', $upd);
        echo json_encode(['status' => 'success', 'msg' => 'Player password updated successfully!']);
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
             ORDER BY t.transaction_id DESC LIMIT 100",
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
        $this->db->insert('tb_agent_ledger', [
            'agent_id'       => (int)$this->current_agent->agent_id,
            'tx_type'        => ($type === 'credit') ? 'PLAYER_CREDIT' : 'PLAYER_DEBIT',
            'amount'         => $amount,
            'before_balance' => $agent_bal,
            'after_balance'  => $new_agent_bal,
            'note'           => (($type === 'credit') ? 'Sent to ' : 'Deducted from ') . $player->user_name . ' (' . $player->mobile . ')',
            'created_by'     => $this->current_agent->username,
            'insert_date'    => date('Y-m-d H:i:s'),
        ]);

        echo json_encode(['status' => 'success', 'msg' => 'Wallet updated successfully!']);
    }

    public function ledger()
    {
        $aid = (int)$this->current_agent->agent_id;
        $ledger = $this->db->where('agent_id', $aid)->order_by('ledger_id', 'DESC')->limit(150)->get('tb_agent_ledger')->result();
        $this->render('ledger', [
            'page_title' => 'Agent Wallet Passbook / Ledger',
            'ledger'     => $ledger,
        ]);
    }

    public function markets()
    {
        if (!$this->current_agent->can_view_results) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $today = date('Y-m-d');
        $day   = date('l');
        $markets = $this->db->query(
            "SELECT g.game_id, g.game_name, w.open_time, w.close_time, g.status,
                    r.open_number, r.close_number
             FROM tb_games g
             LEFT JOIN tb_weekday_games w ON w.game_id = g.game_id AND w.name = ?
             LEFT JOIN tb_game_result_history r ON r.game_id = g.game_id AND r.result_date = ?
             WHERE g.status = '1'
             ORDER BY g.game_id ASC",
            [$day, $today]
        )->result();

        $this->render('markets', [
            'page_title' => 'Live Matka Markets & Timings (' . date('d M Y') . ')',
            'markets'    => $markets,
        ]);
    }

    public function bids()
    {
        if (!$this->current_agent->can_view_bids) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $aid       = (int)$this->current_agent->agent_id;
        $from_date = trim((string)$this->input->get('from_date')) ?: date('Y-m-d', strtotime('-30 days'));
        $to_date   = trim((string)$this->input->get('to_date')) ?: date('Y-m-d');
        $market    = trim((string)$this->input->get('market'));

        $sql = "SELECT b.*, u.user_name, u.mobile
                FROM tb_bid_history b
                INNER JOIN tb_user u ON u.user_id = b.user_id
                WHERE u.agent_id = ? AND b.bid_date >= ? AND b.bid_date <= ?";
        $params = [$aid, $from_date, $to_date];
        if ($market !== '') {
            $sql .= " AND b.game_name = ?";
            $params[] = $market;
        }
        $sql .= " ORDER BY b.bid_id DESC LIMIT 250";
        $bids = $this->db->query($sql, $params)->result();

        $markets = $this->db->select('game_name')->order_by('game_name', 'ASC')->get('tb_games')->result();

        $this->render('bids', [
            'page_title' => 'My Players Bid History',
            'bids'       => $bids,
            'markets'    => $markets,
            'from_date'  => $from_date,
            'to_date'    => $to_date,
            'market'     => $market,
        ]);
    }

    public function exportBidsCsv()
    {
        if (!$this->current_agent->can_view_bids) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $aid       = (int)$this->current_agent->agent_id;
        $from_date = trim((string)$this->input->get('from_date')) ?: date('Y-m-d', strtotime('-30 days'));
        $to_date   = trim((string)$this->input->get('to_date')) ?: date('Y-m-d');

        $bids = $this->db->query(
            "SELECT b.bid_date, u.user_name, u.mobile, b.game_name, b.pana, b.session, b.digits, b.points
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ? AND b.bid_date >= ? AND b.bid_date <= ?
             ORDER BY b.bid_id DESC",
            [$aid, $from_date, $to_date]
        )->result_array();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=krishna_agent_bids_' . $from_date . '_to_' . $to_date . '.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Date', 'Player', 'Mobile', 'Market', 'Game Type', 'Session', 'Digit', 'Points']);
        foreach ($bids as $row) {
            fputcsv($out, $row);
        }
        fclose($out);
        exit;
    }

    public function reports()
    {
        if (!$this->current_agent->can_view_bids) {
            redirect(base_url('agent/dashboard'));
            return;
        }
        $aid       = (int)$this->current_agent->agent_id;
        $from_date = trim((string)$this->input->get('from_date')) ?: date('Y-m-01');
        $to_date   = trim((string)$this->input->get('to_date')) ?: date('Y-m-d');
        $comm_pct  = (float)$this->current_agent->commission_percent;

        $daily = $this->db->query(
            "SELECT b.bid_date, COUNT(b.bid_id) AS bid_count, COALESCE(SUM(b.points), 0) AS total_points
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ? AND b.bid_date >= ? AND b.bid_date <= ?
             GROUP BY b.bid_date
             ORDER BY b.bid_date DESC",
            [$aid, $from_date, $to_date]
        )->result();

        $by_market = $this->db->query(
            "SELECT b.game_name, COUNT(b.bid_id) AS bid_count, COALESCE(SUM(b.points), 0) AS total_points
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ? AND b.bid_date >= ? AND b.bid_date <= ?
             GROUP BY b.game_name
             ORDER BY total_points DESC",
            [$aid, $from_date, $to_date]
        )->result();

        $wallet_sum = $this->db->query(
            "SELECT
                COALESCE(SUM(CASE WHEN t.transaction_type = 1 THEN t.amount ELSE 0 END), 0) AS total_credit,
                COALESCE(SUM(CASE WHEN t.transaction_type = 2 THEN t.amount ELSE 0 END), 0) AS total_debit
             FROM tb_wallet_trans_history t
             INNER JOIN tb_user u ON u.user_id = t.user_id
             WHERE u.agent_id = ? AND DATE(t.insert_date) >= ? AND DATE(t.insert_date) <= ?",
            [$aid, $from_date, $to_date]
        )->row();

        $this->render('reports', [
            'page_title'   => 'Commission & Business Report',
            'daily'        => $daily,
            'by_market'    => $by_market,
            'comm_pct'     => $comm_pct,
            'from_date'    => $from_date,
            'to_date'      => $to_date,
            'total_credit' => (float)($wallet_sum->total_credit ?? 0),
            'total_debit'  => (float)($wallet_sum->total_debit ?? 0),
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
             ORDER BY r.id DESC LIMIT 60"
        )->result();

        $this->render('results', [
            'page_title' => 'Market Results',
            'results'    => $results,
        ]);
    }

    public function profile()
    {
        $this->render('profile', [
            'page_title' => 'Profile & Password Reset',
        ]);
    }

    public function changePassword()
    {
        header('Content-Type: application/json');
        $current_pass = trim($this->input->post('current_password'));
        $new_pass     = trim($this->input->post('new_password'));
        $confirm_pass = trim($this->input->post('confirm_password'));

        if ($current_pass === '' || strlen($new_pass) < 4) {
            echo json_encode(['status' => 'error', 'msg' => 'Current password and new password (min 4 chars) are required.']);
            return;
        }
        if ($new_pass !== $confirm_pass) {
            echo json_encode(['status' => 'error', 'msg' => 'New password and confirm password do not match.']);
            return;
        }

        $db_pass = $this->encryption->decrypt($this->current_agent->password);
        if ($db_pass !== $current_pass) {
            echo json_encode(['status' => 'error', 'msg' => 'Current password is incorrect.']);
            return;
        }

        $this->db->where('agent_id', $this->current_agent->agent_id)->update('tb_agents', [
            'password' => $this->encryption->encrypt($new_pass),
        ]);

        echo json_encode(['status' => 'success', 'msg' => 'Password changed successfully!']);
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
