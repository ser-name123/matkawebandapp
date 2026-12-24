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
    }

    public function index()
    {
        $this->data['title'] = "Agent Management";
        $this->data['banner_title'] = "Agent Management";
        $this->data['active_menu'] = 'agent_management';

        $agents = $this->db->order_by('agent_id', 'DESC')->get('tb_agents')->result();
        foreach ($agents as &$ag) {
            $ag->player_count = $this->db->where('agent_id', $ag->agent_id)->count_all_results('tb_user');
        }
        unset($ag);

        $this->data['agents'] = $agents;
        $this->data['total_agents'] = count($agents);
        $this->data['active_agents'] = count(array_filter($agents, function ($a) { return (int)$a->status === 1; }));
        $this->data['total_wallet'] = array_sum(array_map(function ($a) { return (float)$a->wallet_balance; }, $agents));
        $this->data['total_agent_players'] = array_sum(array_map(function ($a) { return (int)$a->player_count; }, $agents));

        $this->middle = 'admin/agent_management';
        $this->layout();
    }

    public function createAgent()
    {
        header('Content-Type: application/json');
        $full_name = trim($this->input->post('full_name'));
        $username  = trim($this->input->post('username'));
        $phone     = trim($this->input->post('phone'));
        $email     = trim($this->input->post('email'));
        $password  = trim($this->input->post('password'));
        $commission = (float)$this->input->post('commission_percent');
        $wallet     = (float)$this->input->post('wallet_balance');

        if ($full_name === '' || $username === '' || $password === '') {
            echo json_encode(['status' => 'error', 'msg' => 'Full Name, Username and Password are required.']);
            return;
        }

        $exists = $this->db->where('username', $username)->get('tb_agents')->row();
        if ($exists) {
            echo json_encode(['status' => 'error', 'msg' => 'Username already exists. Please choose another.']);
            return;
        }

        $insert = [
            'full_name'          => $full_name,
            'username'           => $username,
            'phone'              => $phone,
            'email'              => $email,
            'password'           => $this->encType($password),
            'commission_percent' => max(0, min(100, $commission)),
            'wallet_balance'     => max(0, $wallet),
            'can_manage_users'   => $this->input->post('can_manage_users') ? 1 : 0,
            'can_add_fund'       => $this->input->post('can_add_fund') ? 1 : 0,
            'can_view_bids'      => $this->input->post('can_view_bids') ? 1 : 0,
            'can_view_results'   => $this->input->post('can_view_results') ? 1 : 0,
            'status'             => 1,
            'created_by'         => (int)$this->session->userdata('admin_id') ?: 1,
            'insert_date'        => date('Y-m-d H:i:s'),
        ];

        $this->db->insert('tb_agents', $insert);
        echo json_encode(['status' => 'success', 'msg' => 'Agent created successfully!', 'agent_id' => $this->db->insert_id()]);
    }

    public function updateAgent()
    {
        header('Content-Type: application/json');
        $agent_id  = (int)$this->input->post('agent_id');
        $full_name = trim($this->input->post('full_name'));
        $phone     = trim($this->input->post('phone'));
        $email     = trim($this->input->post('email'));
        $password  = trim($this->input->post('password'));
        $commission = (float)$this->input->post('commission_percent');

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
        $action   = $this->input->post('action'); // credit or debit

        $agent = $this->db->where('agent_id', $agent_id)->get('tb_agents')->row();
        if (!$agent || $amount <= 0) {
            echo json_encode(['status' => 'error', 'msg' => 'Invalid agent or amount.']);
            return;
        }

        $new_bal = ($action === 'debit')
            ? max(0, (float)$agent->wallet_balance - $amount)
            : (float)$agent->wallet_balance + $amount;

        $this->db->where('agent_id', $agent_id)->update('tb_agents', ['wallet_balance' => $new_bal]);
        echo json_encode(['status' => 'success', 'msg' => 'Agent wallet updated!', 'new_balance' => $new_bal]);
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
        $this->db->where('agent_id', $agent_id)->delete('tb_agents');
        echo json_encode(['status' => 'success', 'msg' => 'Agent deleted.']);
    }
}
