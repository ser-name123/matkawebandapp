<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Agentcontroller extends MY_AdminController
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('adminlogin') == 0 || $this->session->userdata('admin_type') != 1) {
            redirect(base_url() . admin);
        }
        $this->load->database();
        date_default_timezone_set('Asia/Kolkata');
    }

    public function index()
    {
        $this->data['title'] = "Agent Management";
        $this->data['banner_title'] = "Agent Management";
        $this->data['active_menu'] = 'agent_management';

        $agents = $this->db->order_by('agent_id', 'DESC')->get('tb_agents')->result();
        $total_bid_volume = 0;
        $total_comm = 0;

        foreach ($agents as &$ag) {
            $ag->player_count = $this->db->where('agent_id', $ag->agent_id)->count_all_results('tb_user');
            $bid_row = $this->db->query(
                "SELECT COALESCE(SUM(b.points), 0) AS total_pts
                 FROM tb_bid_history b
                 INNER JOIN tb_user u ON u.user_id = b.user_id
                 WHERE u.agent_id = ?",
                [(int)$ag->agent_id]
            )->row();
            $ag->bid_volume = (float)($bid_row->total_pts ?? 0);
            $ag->est_commission = ($ag->bid_volume * (float)$ag->commission_percent) / 100.0;
            $total_bid_volume += $ag->bid_volume;
            $total_comm += $ag->est_commission;
        }
        unset($ag);

        $this->data['agents'] = $agents;
        $this->data['total_agents'] = count($agents);
        $this->data['active_agents'] = count(array_filter($agents, function ($a) { return (int)$a->status === 1; }));
        $this->data['total_wallet'] = array_sum(array_map(function ($a) { return (float)$a->wallet_balance; }, $agents));
        $this->data['total_agent_players'] = array_sum(array_map(function ($a) { return (int)$a->player_count; }, $agents));
        $this->data['total_bid_volume'] = $total_bid_volume;
        $this->data['total_comm'] = $total_comm;

        $this->middle = 'admin/agent_management';
        $this->layout();
    }

    public function detail($agent_id)
    {
        $agent_id = (int)$agent_id;
        $agent = $this->db->where('agent_id', $agent_id)->get('tb_agents')->row();
        if (!$agent) {
            redirect(base_url() . admin . '/agent-management');
            return;
        }

        $players = $this->db->where('agent_id', $agent_id)->order_by('user_id', 'DESC')->get('tb_user')->result();
        $unassigned_players = $this->db->where('agent_id', 0)->order_by('user_name', 'ASC')->get('tb_user')->result();
        $ledger = $this->db->where('agent_id', $agent_id)->order_by('ledger_id', 'DESC')->limit(100)->get('tb_agent_ledger')->result();

        $bid_row = $this->db->query(
            "SELECT COUNT(b.bid_id) AS cnt, COALESCE(SUM(b.points), 0) AS total_pts
             FROM tb_bid_history b
             INNER JOIN tb_user u ON u.user_id = b.user_id
             WHERE u.agent_id = ?",
            [$agent_id]
        )->row();

        $settled_row = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) AS paid FROM tb_agent_ledger WHERE agent_id = ? AND tx_type = 'COMMISSION_SETTLED'",
            [$agent_id]
        )->row();

        $total_bid_pts = (float)($bid_row->total_pts ?? 0);
        $est_comm = ($total_bid_pts * (float)$agent->commission_percent) / 100.0;

        $this->data['title'] = "Agent Details - " . $agent->full_name;
        $this->data['agent'] = $agent;
        $this->data['players'] = $players;
        $this->data['unassigned_players'] = $unassigned_players;
        $this->data['ledger'] = $ledger;
        $this->data['total_bid_cnt'] = (int)($bid_row->cnt ?? 0);
        $this->data['total_bid_pts'] = $total_bid_pts;
        $this->data['est_comm'] = $est_comm;
        $this->data['paid_comm'] = (float)($settled_row->paid ?? 0);

        $this->middle = 'admin/agent_detail';
        $this->layout();
    }

    public function createAgent()
    {
        header('Content-Type: application/json');
        $full_name  = trim($this->input->post('full_name'));
        $username   = trim($this->input->post('username'));
        $phone      = trim($this->input->post('phone'));
        $email      = trim($this->input->post('email'));
        $password   = trim($this->input->post('password'));
        $commission = (float)$this->input->post('commission_percent');
        $wallet     = (float)$this->input->post('wallet_balance');
        $credit_lim = (float)$this->input->post('credit_limit');
        if ($credit_lim <= 0) $credit_lim = 50000;

        if ($full_name === '' || $username === '' || $password === '') {
            echo json_encode(['status' => 'error', 'msg' => 'Full Name, Username and Password are required.']);
            return;
        }

        $exists = $this->db->where('username', $username)->get('tb_agents')->row();
        if ($exists) {
            echo json_encode(['status' => 'error', 'msg' => 'Username already exists. Please choose another.']);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $insert = [
            'full_name'          => $full_name,
            'username'           => $username,
            'phone'              => $phone,
            'email'              => $email,
            'password'           => $this->encType($password),
            'commission_percent' => max(0, min(100, $commission)),
            'wallet_balance'     => max(0, $wallet),
            'credit_limit'       => $credit_lim,
            'can_manage_users'   => $this->input->post('can_manage_users') ? 1 : 0,
            'can_add_fund'       => $this->input->post('can_add_fund') ? 1 : 0,
            'can_view_bids'      => $this->input->post('can_view_bids') ? 1 : 0,
            'can_view_results'   => $this->input->post('can_view_results') ? 1 : 0,
            'status'             => 1,
            'created_by'         => (int)$this->session->userdata('admin_id') ?: 1,
            'insert_date'        => $now,
        ];

        $this->db->insert('tb_agents', $insert);
        $new_id = $this->db->insert_id();
        $ref_code = 'KRS' . (1000 + $new_id);
        $this->db->where('agent_id', $new_id)->update('tb_agents', ['referral_code' => $ref_code]);

        if ($wallet > 0) {
            $this->logLedger($new_id, 'ADMIN_CREDIT', $wallet, 0, $wallet, 'Initial opening balance by Admin', 'admin');
        }

        echo json_encode(['status' => 'success', 'msg' => 'Agent created successfully! Referral Code: ' . $ref_code, 'agent_id' => $new_id]);
    }

    public function updateAgent()
    {
        header('Content-Type: application/json');
        $agent_id   = (int)$this->input->post('agent_id');
        $full_name  = trim($this->input->post('full_name'));
        $phone      = trim($this->input->post('phone'));
        $email      = trim($this->input->post('email'));
        $password   = trim($this->input->post('password'));
        $commission = (float)$this->input->post('commission_percent');
        $credit_lim = (float)$this->input->post('credit_limit');

        $agent = $this->db->where('agent_id', $agent_id)->get('tb_agents')->row();
        if (!$agent) {
            echo json_encode(['status' => 'error', 'msg' => 'Agent not found.']);
            return;
        }

        $update = [
            'full_name'          => $full_name !== '' ? $full_name : $agent->full_name,
            'phone'              => $phone,
            'email'              => $email,
            'commission_percent' => max(0, min(100, $commission)),
            'credit_limit'       => $credit_lim > 0 ? $credit_lim : (float)$agent->credit_limit,
            'can_manage_users'   => $this->input->post('can_manage_users') ? 1 : 0,
            'can_add_fund'       => $this->input->post('can_add_fund') ? 1 : 0,
            'can_view_bids'      => $this->input->post('can_view_bids') ? 1 : 0,
            'can_view_results'   => $this->input->post('can_view_results') ? 1 : 0,
        ];
        if ($password !== '') {
            $update['password'] = $this->encType($password);
        }

        $this->db->where('agent_id', $agent_id)->update('tb_agents', $update);
        echo json_encode(['status' => 'success', 'msg' => 'Agent updated successfully!']);
    }

    public function updateAgentWallet()
    {
        header('Content-Type: application/json');
        $agent_id = (int)$this->input->post('agent_id');
        $amount   = (float)$this->input->post('amount');
        $action   = $this->input->post('action');
        $note     = trim((string)$this->input->post('note'));

        $agent = $this->db->where('agent_id', $agent_id)->get('tb_agents')->row();
        if (!$agent || $amount <= 0) {
            echo json_encode(['status' => 'error', 'msg' => 'Invalid agent or amount.']);
            return;
        }

        $before = (float)$agent->wallet_balance;
        if ($action === 'debit') {
            $after = max(0, $before - $amount);
            $tx_type = 'ADMIN_DEBIT';
            $default_note = 'Points deducted by Admin';
        } else {
            $after = $before + $amount;
            $tx_type = 'ADMIN_CREDIT';
            $default_note = 'Points credited by Admin';
        }

        $this->db->where('agent_id', $agent_id)->update('tb_agents', ['wallet_balance' => $after]);
        $this->logLedger($agent_id, $tx_type, $amount, $before, $after, $note !== '' ? $note : $default_note, 'admin');

        echo json_encode(['status' => 'success', 'msg' => 'Agent wallet updated!', 'new_balance' => $after]);
    }

    public function settleCommission()
    {
        header('Content-Type: application/json');
        $agent_id = (int)$this->input->post('agent_id');
        $amount   = (float)$this->input->post('amount');
        $note     = trim((string)$this->input->post('note')) ?: 'Commission Settlement by Admin';

        $agent = $this->db->where('agent_id', $agent_id)->get('tb_agents')->row();
        if (!$agent || $amount <= 0) {
            echo json_encode(['status' => 'error', 'msg' => 'Enter a valid commission settlement amount.']);
            return;
        }

        $before = (float)$agent->wallet_balance;
        $after  = $before + $amount;
        $this->db->where('agent_id', $agent_id)->update('tb_agents', ['wallet_balance' => $after]);
        $this->logLedger($agent_id, 'COMMISSION_SETTLED', $amount, $before, $after, $note, 'admin');

        echo json_encode(['status' => 'success', 'msg' => 'Commission ₹' . number_format($amount, 2) . ' settled to Agent wallet!']);
    }

    public function assignPlayer()
    {
        header('Content-Type: application/json');
        $agent_id = (int)$this->input->post('agent_id');
        $user_id  = (int)$this->input->post('user_id');

        if ($user_id <= 0) {
            echo json_encode(['status' => 'error', 'msg' => 'Select a valid player.']);
            return;
        }
        $this->db->where('user_id', $user_id)->update('tb_user', ['agent_id' => $agent_id]);
        $msg = ($agent_id > 0) ? 'Player assigned to agent!' : 'Player unassigned from agent!';
        echo json_encode(['status' => 'success', 'msg' => $msg]);
    }

    public function toggleStatus()
    {
        header('Content-Type: application/json');
        $agent_id = (int)$this->input->post('agent_id');
        $agent = $this->db->where('agent_id', $agent_id)->get('tb_agents')->row();
        if (!$agent) {
            echo json_encode(['status' => 'error', 'msg' => 'Agent not found.']);
            return;
        }
        $new_status = ((int)$agent->status === 1) ? 0 : 1;
        $this->db->where('agent_id', $agent_id)->update('tb_agents', ['status' => $new_status]);
        echo json_encode(['status' => 'success', 'new_status' => $new_status]);
    }

    public function deleteAgent()
    {
        header('Content-Type: application/json');
        $agent_id = (int)$this->input->post('agent_id');
        $this->db->where('agent_id', $agent_id)->update('tb_user', ['agent_id' => 0]);
        $this->db->where('agent_id', $agent_id)->delete('tb_agents');
        echo json_encode(['status' => 'success', 'msg' => 'Agent deleted and players unassigned.']);
    }

    public function exportCsv()
    {
        $agents = $this->db->order_by('agent_id', 'DESC')->get('tb_agents')->result();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=krishna_agents_' . date('Y-m-d') . '.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Name', 'Username', 'Referral Code', 'Phone', 'Email', 'Commission %', 'Wallet Balance', 'Status', 'Created Date']);
        foreach ($agents as $ag) {
            fputcsv($out, [
                $ag->agent_id, $ag->full_name, $ag->username, $ag->referral_code,
                $ag->phone, $ag->email, $ag->commission_percent, $ag->wallet_balance,
                $ag->status ? 'Active' : 'Inactive', $ag->insert_date
            ]);
        }
        fclose($out);
        exit;
    }

    private function logLedger($agent_id, $tx_type, $amount, $before, $after, $note, $created_by)
    {
        $this->db->insert('tb_agent_ledger', [
            'agent_id'       => (int)$agent_id,
            'tx_type'        => $tx_type,
            'amount'         => (float)$amount,
            'before_balance' => (float)$before,
            'after_balance'  => (float)$after,
            'note'           => $note,
            'created_by'     => $created_by,
            'insert_date'    => date('Y-m-d H:i:s'),
        ]);
    }
}
