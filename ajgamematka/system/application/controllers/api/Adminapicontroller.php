<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dedicated REST API Controller for Native Krishna Admin Android App (com.krishnagames.admin)
 * Stateless Bearer Token Authentication + 6-Digit Email OTP (via Phpmailer_lib)
 */
class Adminapicontroller extends MY_AdminController
{
    private const OTP_EMAIL = 'kalallalit369@gmail.com';
    private const OTP_TTL_SECONDS = 300; // 5 minutes
    private const TOKEN_TTL_DAYS = 30;

    private $authAdmin = null;
    private $rawInput = null;

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        header('Content-Type: application/json; charset=utf-8');
    }

    private function ensureTables()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS tb_admin_api_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id INT NOT NULL,
            token VARCHAR(128) NOT NULL UNIQUE,
            device_info VARCHAR(255) DEFAULT '',
            created_at DATETIME NOT NULL,
            expires_at DATETIME NOT NULL,
            INDEX idx_token (token)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $this->db->query("CREATE TABLE IF NOT EXISTS tb_admin_api_otps (
            id INT AUTO_INCREMENT PRIMARY KEY,
            purpose VARCHAR(64) NOT NULL,
            ref_key VARCHAR(128) NOT NULL,
            otp_code VARCHAR(10) NOT NULL,
            expires_at DATETIME NOT NULL,
            used TINYINT(1) DEFAULT 0,
            created_at DATETIME NOT NULL,
            INDEX idx_lookup (purpose, ref_key)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function inputData()
    {
        if ($this->rawInput === null) {
            $raw = file_get_contents('php://input');
            $json = json_decode($raw, true);
            if (is_array($json)) {
                $this->rawInput = array_merge($_POST, $json);
            } else {
                $this->rawInput = $_POST;
            }
        }
        return $this->rawInput;
    }

    private function param($key, $default = '')
    {
        $data = $this->inputData();
        if (isset($data[$key])) {
            return is_string($data[$key]) ? trim($data[$key]) : $data[$key];
        }
        $get = $this->input->get($key);
        return ($get !== null) ? trim((string)$get) : $default;
    }

    private function respond($ok, $message = '', $extra = array(), $httpCode = 200)
    {
        http_response_code($httpCode);
        $out = array_merge(array(
            'status' => (bool)$ok,
            'message' => $message
        ), $extra);
        echo json_encode($out);
        exit;
    }

    private function getBearerToken()
    {
        $headers = array();
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
        }
        $auth = '';
        foreach ($headers as $k => $v) {
            if (strtolower($k) === 'authorization') {
                $auth = $v;
                break;
            }
        }
        if ($auth === '' && !empty($_SERVER['HTTP_AUTHORIZATION'])) {
            $auth = $_SERVER['HTTP_AUTHORIZATION'];
        }
        if ($auth === '' && !empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $auth = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }
        if (preg_match('/Bearer\s+(\S+)/i', $auth, $m)) {
            return $m[1];
        }
        return $this->param('token', '');
    }

    private function requireAuth()
    {
        $token = $this->getBearerToken();
        if ($token === '') {
            $this->respond(false, 'Authentication required', array('auth_expired' => true), 401);
        }
        $now = date('Y-m-d H:i:s');
        $row = $this->db->where('token', $token)->where('expires_at >=', $now)->get('tb_admin_api_tokens')->row();
        if (!$row) {
            $this->respond(false, 'Session expired. Please login again.', array('auth_expired' => true), 401);
        }
        $admin = $this->db->where('id', $row->admin_id)->get($this->tb2)->row();
        if (!$admin) {
            $this->respond(false, 'Admin account not found.', array('auth_expired' => true), 401);
        }
        $this->authAdmin = $admin;
        return $admin;
    }

    private function sendOtpEmail($purpose, $refKey, $actionLabel)
    {
        $this->ensureTables();
        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', time() + self::OTP_TTL_SECONDS);

        // Invalidate previous unused OTPs for same purpose+ref
        $this->db->where('purpose', $purpose)->where('ref_key', $refKey)->update('tb_admin_api_otps', array('used' => 1));

        $this->db->insert('tb_admin_api_otps', array(
            'purpose' => $purpose,
            'ref_key' => $refKey,
            'otp_code' => $otp,
            'expires_at' => $expires,
            'used' => 0,
            'created_at' => $now
        ));

        $subject = "Krishna Admin App OTP - {$actionLabel}";
        $body = "<div style='font-family:Arial,sans-serif;max-width:480px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;'>"
            . "<h2 style='color:#0F2942;margin-top:0;'>Krishna Admin Verification</h2>"
            . "<p style='color:#334155;'>Action: <strong>" . htmlspecialchars($actionLabel) . "</strong></p>"
            . "<div style='background:#0F2942;color:#D4AF37;font-size:30px;font-weight:700;letter-spacing:8px;text-align:center;padding:16px;border-radius:10px;margin:18px 0;'>{$otp}</div>"
            . "<p style='color:#64748B;font-size:13px;'>This OTP is valid for 5 minutes. If you did not request this, ignore this email.</p>"
            . "</div>";

        $sent = $this->phpmailer_lib->sendMail(self::OTP_EMAIL, $subject, $body);
        if (!$sent) {
            return array('ok' => false, 'error' => 'Failed to send OTP email. Please try again.');
        }

        $masked = $this->String2Stars(self::OTP_EMAIL, 3, -10);
        return array('ok' => true, 'masked_email' => $masked);
    }

    private function verifyOtpCode($purpose, $refKey, $otpCode)
    {
        $otpCode = trim((string)$otpCode);
        if ($otpCode === '' || strlen($otpCode) !== 6) {
            return array('ok' => false, 'error' => 'Please enter a valid 6-digit OTP.');
        }
        $now = date('Y-m-d H:i:s');
        $row = $this->db->where('purpose', $purpose)
            ->where('ref_key', $refKey)
            ->where('used', 0)
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('tb_admin_api_otps')
            ->row();

        if (!$row) {
            return array('ok' => false, 'error' => 'No active OTP found. Please request a new OTP.');
        }
        if ($row->expires_at < $now) {
            $this->db->where('id', $row->id)->update('tb_admin_api_otps', array('used' => 1));
            return array('ok' => false, 'error' => 'OTP expired. Please request a new OTP.');
        }
        if (!hash_equals($row->otp_code, $otpCode)) {
            return array('ok' => false, 'error' => 'Invalid OTP. Please check and try again.');
        }

        $this->db->where('id', $row->id)->update('tb_admin_api_otps', array('used' => 1));
        return array('ok' => true);
    }

    // ==================== 1. AUTH ====================

    public function loginSendOtp()
    {
        $username = $this->param('username');
        $password = $this->param('password');

        if ($username === '' || $password === '') {
            $this->respond(false, 'Username and password are required.');
        }

        $admin = $this->db->where('username', $username)->get($this->tb2)->row();
        if (!$admin) {
            $this->respond(false, 'Invalid username or password.');
        }

        $dbPass = $this->decType($admin->password);
        if ($dbPass !== $password) {
            $this->respond(false, 'Invalid username or password.');
        }

        $res = $this->sendOtpEmail('login', (string)$admin->id, 'Admin App Login (' . $admin->username . ')');
        if (!$res['ok']) {
            $this->respond(false, $res['error']);
        }

        $this->respond(true, 'OTP sent to ' . $res['masked_email'], array(
            'masked_email' => $res['masked_email']
        ));
    }

    public function loginVerifyOtp()
    {
        $username = $this->param('username');
        $password = $this->param('password');
        $otp = $this->param('otp');
        $deviceInfo = $this->param('device_info', 'Android');

        if ($username === '' || $password === '' || $otp === '') {
            $this->respond(false, 'Username, password, and OTP are required.');
        }

        $admin = $this->db->where('username', $username)->get($this->tb2)->row();
        if (!$admin || $this->decType($admin->password) !== $password) {
            $this->respond(false, 'Invalid credentials.');
        }

        $check = $this->verifyOtpCode('login', (string)$admin->id, $otp);
        if (!$check['ok']) {
            $this->respond(false, $check['error']);
        }

        $token = bin2hex(random_bytes(32));
        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', strtotime('+' . self::TOKEN_TTL_DAYS . ' days'));

        $this->db->insert('tb_admin_api_tokens', array(
            'admin_id' => $admin->id,
            'token' => $token,
            'device_info' => substr($deviceInfo, 0, 250),
            'created_at' => $now,
            'expires_at' => $expires
        ));

        $this->respond(true, 'Login successful', array(
            'token' => $token,
            'admin' => array(
                'id' => (int)$admin->id,
                'name' => $admin->full_name ?? $admin->username,
                'username' => $admin->username,
                'email' => $admin->admin_email ?? self::OTP_EMAIL,
                'admin_type' => (int)($admin->admin_type ?? 1)
            )
        ));
    }

    public function logout()
    {
        $token = $this->getBearerToken();
        if ($token !== '') {
            $this->db->where('token', $token)->delete('tb_admin_api_tokens');
        }
        $this->respond(true, 'Logged out successfully.');
    }

    // ==================== 2. DASHBOARD ====================

    public function dashboard()
    {
        $admin = $this->requireAuth();
        $today = date('Y-m-d');

        $totalUsers = (int)$this->db->count_all($this->tb3);
        $approvedUsers = (int)$this->db->where('betting_status !=', 0)->count_all_results($this->tb3);
        $unapprovedUsers = (int)$this->db->where('betting_status', 0)->count_all_results($this->tb3);
        $totalGames = (int)$this->db->where('status', 1)->count_all_results($this->tb16);

        $bidRow = $this->db->select('COUNT(*) as cnt, COALESCE(SUM(points), 0) as total_amt')
            ->where('bid_date', $today)
            ->get($this->tb18)
            ->row();

        $depRow = $this->db->select('COALESCE(SUM(request_amount), 0) as total_dep')
            ->where('DATE(insert_date)', $today)
            ->where('request_status', 2)
            ->get($this->tb5)
            ->row();

        $pendingFunds = (int)$this->db->where('request_status', 0)->count_all_results($this->tb5);
        $pendingWithdraws = (int)$this->db->where('request_status', 0)->count_all_results($this->tb11);

        $todayResultsCount = (int)$this->db->where('result_date', $today)->count_all_results($this->tb21);

        // Today's latest 6 results preview
        $recentResults = $this->db->select('g.game_id, g.game_name, g.open_time, g.close_time, r.open_number, r.close_number, r.open_decleare_status, r.close_decleare_status')
            ->from($this->tb16 . ' g')
            ->join($this->tb21 . ' r', 'r.game_id = g.game_id AND r.result_date = ' . $this->db->escape($today), 'left')
            ->where('g.status', 1)
            ->order_by('g.open_time_sort', 'ASC')
            ->get()
            ->result();

        $resultsPreview = array();
        foreach ($recentResults as $r) {
            $openNum = !empty($r->open_number) ? $r->open_number : '***';
            $closeNum = !empty($r->close_number) ? $r->close_number : '***';
            $resultsPreview[] = array(
                'game_id' => (int)$r->game_id,
                'game_name' => $r->game_name,
                'open_time' => $r->open_time,
                'close_time' => $r->close_time,
                'open_number' => $openNum,
                'close_number' => $closeNum,
                'open_declared' => ((int)($r->open_decleare_status ?? 0) === 1),
                'close_declared' => ((int)($r->close_decleare_status ?? 0) === 1)
            );
        }

        $this->respond(true, 'Dashboard loaded', array(
            'admin_name' => $admin->full_name ?? $admin->username,
            'date' => date('d M Y'),
            'stats' => array(
                'total_users' => $totalUsers,
                'approved_users' => $approvedUsers,
                'unapproved_users' => $unapprovedUsers,
                'total_games' => $totalGames,
                'today_bids_count' => (int)($bidRow->cnt ?? 0),
                'today_bid_amount' => (float)($bidRow->total_amt ?? 0),
                'today_deposits' => (float)($depRow->total_dep ?? 0),
                'pending_fund_count' => $pendingFunds,
                'pending_withdraw_count' => $pendingWithdraws,
                'today_results_count' => $todayResultsCount
            ),
            'today_markets' => $resultsPreview
        ));
    }

    // ==================== 3. USERS ====================

    public function users()
    {
        $this->requireAuth();
        $search = $this->param('search', '');
        $limit = min(100, max(10, (int)$this->param('limit', 50)));
        $offset = max(0, (int)$this->param('offset', 0));

        $this->db->select("user_id, user_name, mobile, email, wallet_balance, status, betting_status, transfer_point_status, DATE_FORMAT(insert_date, '%d %b %Y') as created_at");
        $this->db->from($this->tb3);
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('user_name', $search);
            $this->db->or_like('mobile', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        $total = $this->db->count_all_results('', false);
        $this->db->order_by('user_id', 'DESC')->limit($limit, $offset);
        $rows = $this->db->get()->result();

        $list = array();
        foreach ($rows as $u) {
            $list[] = array(
                'user_id' => (int)$u->user_id,
                'user_name' => (string)$u->user_name,
                'mobile' => (string)$u->mobile,
                'email' => !empty($u->email) ? (string)$u->email : 'N/A',
                'wallet_balance' => (float)$u->wallet_balance,
                'status' => (int)$u->status,
                'betting_status' => (int)$u->betting_status,
                'transfer_point_status' => (int)$u->transfer_point_status,
                'created_at' => (string)$u->created_at
            );
        }

        $this->respond(true, 'Users fetched', array(
            'total' => (int)$total,
            'users' => $list
        ));
    }

    public function userDetail($userId = 0)
    {
        $this->requireAuth();
        $userId = (int)$userId;
        if ($userId <= 0) {
            $this->respond(false, 'Invalid user ID');
        }

        $u = $this->db->select("u.*, b.bank_name, b.branch_address, b.ac_holder_name, b.ac_number, b.ifsc_code, b.paytm_number, b.google_pay_number, b.phone_pay_number")
            ->from($this->tb3 . ' u')
            ->join($this->tb9 . ' b', 'b.user_id = u.user_id', 'left')
            ->where('u.user_id', $userId)
            ->get()
            ->row();

        if (!$u) {
            $this->respond(false, 'User not found');
        }

        $bids = $this->db->select("b.bid_id, g.game_name, b.pana, b.session, b.digits, b.closedigits, b.points, DATE_FORMAT(b.insert_date, '%d %b %Y %h:%i %p') as bid_time")
            ->from($this->tb18 . ' b')
            ->join($this->tb16 . ' g', 'g.game_id = b.game_id', 'left')
            ->where('b.user_id', $userId)
            ->order_by('b.bid_id', 'DESC')
            ->limit(25)
            ->get()
            ->result();

        $txns = $this->db->select("transaction_id, amount, transaction_type, transaction_note, tx_request_number, DATE_FORMAT(insert_date, '%d %b %Y %h:%i %p') as tx_time")
            ->from($this->tb14)
            ->where('user_id', $userId)
            ->order_by('transaction_id', 'DESC')
            ->limit(25)
            ->get()
            ->result();

        $this->respond(true, 'User detail loaded', array(
            'user' => array(
                'user_id' => (int)$u->user_id,
                'user_name' => (string)$u->user_name,
                'mobile' => (string)$u->mobile,
                'email' => !empty($u->email) ? (string)$u->email : 'N/A',
                'wallet_balance' => (float)$u->wallet_balance,
                'status' => (int)$u->status,
                'betting_status' => (int)$u->betting_status,
                'transfer_point_status' => (int)$u->transfer_point_status,
                'created_at' => !empty($u->insert_date) ? date('d M Y h:i A', strtotime($u->insert_date)) : '',
                'bank_name' => (string)($u->bank_name ?? 'N/A'),
                'ac_holder_name' => (string)($u->ac_holder_name ?? 'N/A'),
                'ac_number' => (string)($u->ac_number ?? 'N/A'),
                'ifsc_code' => (string)($u->ifsc_code ?? 'N/A'),
                'paytm_number' => (string)($u->paytm_number ?? 'N/A'),
                'google_pay_number' => (string)($u->google_pay_number ?? 'N/A'),
                'phone_pay_number' => (string)($u->phone_pay_number ?? 'N/A')
            ),
            'recent_bids' => $bids,
            'recent_transactions' => $txns
        ));
    }

    public function userToggle()
    {
        $this->requireAuth();
        $userId = (int)$this->param('user_id');
        $field = $this->param('field'); // status | betting_status | transfer_point_status
        $value = (int)$this->param('value');

        if ($userId <= 0 || !in_array($field, array('status', 'betting_status', 'transfer_point_status'), true)) {
            $this->respond(false, 'Invalid parameters');
        }

        $this->db->where('user_id', $userId)->update($this->tb3, array($field => $value ? 1 : 0));
        $this->respond(true, 'User status updated', array('field' => $field, 'value' => $value ? 1 : 0));
    }

    public function userWalletSendOtp()
    {
        $this->requireAuth();
        $userId = (int)$this->param('user_id');
        $type = $this->param('type'); // add | withdraw
        $amount = (float)$this->param('amount');

        if ($userId <= 0 || $amount <= 0 || !in_array($type, array('add', 'withdraw'), true)) {
            $this->respond(false, 'Valid user, type (add/withdraw), and amount required.');
        }

        $label = ($type === 'add' ? 'Add Wallet Fund' : 'Withdraw Wallet Fund') . " (User #{$userId}, Rs.{$amount})";
        $refKey = $userId . '_' . $type . '_' . $amount;
        $res = $this->sendOtpEmail('user_wallet', $refKey, $label);
        if (!$res['ok']) {
            $this->respond(false, $res['error']);
        }
        $this->respond(true, 'OTP sent to ' . $res['masked_email'], array('masked_email' => $res['masked_email']));
    }

    public function userWalletAction()
    {
        $this->requireAuth();
        $userId = (int)$this->param('user_id');
        $type = $this->param('type'); // add | withdraw
        $amount = (float)$this->param('amount');
        $otp = $this->param('otp');

        if ($userId <= 0 || $amount <= 0 || !in_array($type, array('add', 'withdraw'), true)) {
            $this->respond(false, 'Invalid wallet request.');
        }

        $refKey = $userId . '_' . $type . '_' . $amount;
        $check = $this->verifyOtpCode('user_wallet', $refKey, $otp);
        if (!$check['ok']) {
            $this->respond(false, $check['error']);
        }

        $user = $this->db->where('user_id', $userId)->get($this->tb3)->row();
        if (!$user) {
            $this->respond(false, 'User not found.');
        }

        $newBalance = ($type === 'add') ? ($user->wallet_balance + $amount) : ($user->wallet_balance - $amount);
        if ($newBalance < 0) {
            $this->respond(false, 'User wallet balance cannot go negative.');
        }

        $this->db->where('user_id', $userId)->update($this->tb3, array('wallet_balance' => $newBalance));
        $reqNo = (string)random_int(1000000, 9999999);
        $this->db->insert($this->tb14, array(
            'user_id' => $userId,
            'amount' => $amount,
            'transaction_type' => ($type === 'add') ? 1 : 2,
            'transaction_note' => ($type === 'add') ? 'Amount Added By Admin' : 'Amount Withdraw By Admin',
            'amount_status' => ($type === 'add') ? 1 : 2,
            'tx_request_number' => $reqNo,
            'insert_date' => $this->insert_date
        ));

        $this->respond(true, ($type === 'add' ? 'Amount added to wallet.' : 'Amount deducted from wallet.'), array(
            'wallet_balance' => (float)$newBalance
        ));
    }

    // ==================== 4. FUND REQUESTS (DEPOSITS) ====================

    public function fundRequests()
    {
        $this->requireAuth();
        $statusFilter = $this->param('status', 'all'); // pending | all

        $this->db->select("a.fund_request_id, a.user_id, b.user_name, b.mobile, a.request_amount, a.request_number, a.client_txn_id, a.request_status, a.fund_payment_receipt, DATE_FORMAT(a.insert_date, '%d %b %Y %h:%i %p') as created_at");
        $this->db->from($this->tb5 . ' a');
        $this->db->join($this->tb3 . ' b', 'b.user_id = a.user_id', 'left');
        if ($statusFilter === 'pending') {
            $this->db->where('a.request_status', 0);
        }
        $this->db->order_by('a.fund_request_id', 'DESC')->limit(80);
        $rows = $this->db->get()->result();

        $list = array();
        foreach ($rows as $r) {
            $statusText = ($r->request_status == 0) ? 'Pending' : (($r->request_status == 1) ? 'Rejected' : 'Accepted');
            $list[] = array(
                'fund_request_id' => (int)$r->fund_request_id,
                'user_id' => (int)$r->user_id,
                'user_name' => (string)($r->user_name ?? 'Unknown'),
                'mobile' => (string)($r->mobile ?? ''),
                'request_amount' => (float)$r->request_amount,
                'request_number' => (string)$r->request_number,
                'utr' => (string)($r->client_txn_id ?? ''),
                'request_status' => (int)$r->request_status,
                'status_text' => $statusText,
                'receipt_url' => !empty($r->fund_payment_receipt) ? (base_url() . 'uploads/file/' . $r->fund_payment_receipt) : '',
                'created_at' => (string)$r->created_at
            );
        }

        $this->respond(true, 'Fund requests loaded', array('requests' => $list));
    }

    public function fundRequestSendOtp()
    {
        $this->requireAuth();
        $id = (int)$this->param('fund_request_id');
        $action = $this->param('action'); // accept | reject
        if ($id <= 0 || !in_array($action, array('accept', 'reject'), true)) {
            $this->respond(false, 'Invalid fund request parameters.');
        }

        $req = $this->db->where('fund_request_id', $id)->get($this->tb5)->row();
        if (!$req) {
            $this->respond(false, 'Fund request not found.');
        }
        if ((int)$req->request_status !== 0) {
            $this->respond(false, 'This fund request is already processed.');
        }

        $label = ucfirst($action) . " Fund Request #{$req->request_number} (Rs.{$req->request_amount})";
        $res = $this->sendOtpEmail('fund_request', $id . '_' . $action, $label);
        if (!$res['ok']) {
            $this->respond(false, $res['error']);
        }
        $this->respond(true, 'OTP sent to ' . $res['masked_email'], array('masked_email' => $res['masked_email']));
    }

    public function fundRequestAction()
    {
        $this->requireAuth();
        $id = (int)$this->param('fund_request_id');
        $action = $this->param('action'); // accept | reject
        $otp = $this->param('otp');

        if ($id <= 0 || !in_array($action, array('accept', 'reject'), true)) {
            $this->respond(false, 'Invalid fund request parameters.');
        }

        $check = $this->verifyOtpCode('fund_request', $id . '_' . $action, $otp);
        if (!$check['ok']) {
            $this->respond(false, $check['error']);
        }

        $req = $this->db->where('fund_request_id', $id)->get($this->tb5)->row();
        if (!$req || (int)$req->request_status !== 0) {
            $this->respond(false, 'Fund request not found or already processed.');
        }

        $userId = (int)$req->user_id;
        $amount = (float)$req->request_amount;

        if ($action === 'accept') {
            $user = $this->db->where('user_id', $userId)->get($this->tb3)->row();
            $newBal = ($user ? (float)$user->wallet_balance : 0) + $amount;
            $this->db->where('user_id', $userId)->update($this->tb3, array('wallet_balance' => $newBal));
            $this->db->where('fund_request_id', $id)->update($this->tb5, array('request_status' => 2));

            $this->db->insert($this->tb14, array(
                'user_id' => $userId,
                'amount' => $amount,
                'transaction_type' => 1,
                'transaction_note' => 'Request No.' . $req->request_number . ' Processed',
                'amount_status' => 1,
                'tx_request_number' => $req->request_number,
                'insert_date' => $this->insert_date
            ));
            $this->db->insert($this->tb22, array(
                'user_id' => $userId,
                'msg' => "Congratulations, your fund request of amount {$amount} is accepted.",
                'insert_date' => $this->insert_date
            ));
            $this->respond(true, 'Fund request accepted and wallet credited.');
        } else {
            $this->db->where('fund_request_id', $id)->update($this->tb5, array('request_status' => 1));
            $this->db->insert($this->tb22, array(
                'user_id' => $userId,
                'msg' => "Sorry, your fund request of amount {$amount} is rejected.",
                'insert_date' => $this->insert_date
            ));
            $this->respond(true, 'Fund request rejected.');
        }
    }

    // ==================== 5. WITHDRAW REQUESTS ====================

    public function withdrawRequests()
    {
        $this->requireAuth();
        $statusFilter = $this->param('status', 'all');

        $this->db->select("a.withdraw_request_id, a.user_id, b.user_name, b.mobile, a.request_amount, a.request_number, a.request_status, a.remark, a.payment_receipt, a.payment_method, DATE_FORMAT(a.insert_date, '%d %b %Y %h:%i %p') as created_at, bk.bank_name, bk.ac_holder_name, bk.ac_number, bk.ifsc_code, bk.paytm_number, bk.google_pay_number, bk.phone_pay_number");
        $this->db->from($this->tb11 . ' a');
        $this->db->join($this->tb3 . ' b', 'b.user_id = a.user_id', 'left');
        $this->db->join($this->tb9 . ' bk', 'bk.user_id = a.user_id', 'left');
        if ($statusFilter === 'pending') {
            $this->db->where('a.request_status', 0);
        }
        $this->db->order_by('a.withdraw_request_id', 'DESC')->limit(80);
        $rows = $this->db->get()->result();

        $list = array();
        foreach ($rows as $r) {
            $statusText = ($r->request_status == 0) ? 'Pending' : (($r->request_status == 1) ? 'Rejected' : 'Accepted');
            $list[] = array(
                'withdraw_request_id' => (int)$r->withdraw_request_id,
                'user_id' => (int)$r->user_id,
                'user_name' => (string)($r->user_name ?? 'Unknown'),
                'mobile' => (string)($r->mobile ?? ''),
                'request_amount' => (float)$r->request_amount,
                'request_number' => (string)$r->request_number,
                'request_status' => (int)$r->request_status,
                'status_text' => $statusText,
                'remark' => (string)($r->remark ?? ''),
                'payment_method' => (string)($r->payment_method ?? ''),
                'bank_name' => (string)($r->bank_name ?? ''),
                'ac_holder_name' => (string)($r->ac_holder_name ?? ''),
                'ac_number' => (string)($r->ac_number ?? ''),
                'ifsc_code' => (string)($r->ifsc_code ?? ''),
                'paytm_number' => (string)($r->paytm_number ?? ''),
                'google_pay_number' => (string)($r->google_pay_number ?? ''),
                'phone_pay_number' => (string)($r->phone_pay_number ?? ''),
                'created_at' => (string)$r->created_at
            );
        }

        $this->respond(true, 'Withdraw requests loaded', array('requests' => $list));
    }

    public function withdrawRequestSendOtp()
    {
        $this->requireAuth();
        $id = (int)$this->param('withdraw_request_id');
        $action = $this->param('action'); // approve | reject
        if ($id <= 0 || !in_array($action, array('approve', 'reject'), true)) {
            $this->respond(false, 'Invalid withdraw request parameters.');
        }

        $req = $this->db->where('withdraw_request_id', $id)->get($this->tb11)->row();
        if (!$req) {
            $this->respond(false, 'Withdraw request not found.');
        }
        if ((int)$req->request_status !== 0) {
            $this->respond(false, 'This withdraw request is already processed.');
        }

        $label = ucfirst($action) . " Withdraw Request #{$req->request_number} (Rs.{$req->request_amount})";
        $res = $this->sendOtpEmail('withdraw_request', $id . '_' . $action, $label);
        if (!$res['ok']) {
            $this->respond(false, $res['error']);
        }
        $this->respond(true, 'OTP sent to ' . $res['masked_email'], array('masked_email' => $res['masked_email']));
    }

    public function withdrawRequestAction()
    {
        $this->requireAuth();
        $id = (int)$this->param('withdraw_request_id');
        $action = $this->param('action'); // approve | reject
        $remark = $this->param('remark', '');
        $otp = $this->param('otp');

        if ($id <= 0 || !in_array($action, array('approve', 'reject'), true)) {
            $this->respond(false, 'Invalid withdraw request parameters.');
        }

        $check = $this->verifyOtpCode('withdraw_request', $id . '_' . $action, $otp);
        if (!$check['ok']) {
            $this->respond(false, $check['error']);
        }

        $req = $this->db->where('withdraw_request_id', $id)->get($this->tb11)->row();
        if (!$req || (int)$req->request_status !== 0) {
            $this->respond(false, 'Withdraw request not found or already processed.');
        }

        $userId = (int)$req->user_id;
        $amount = (float)$req->request_amount;

        if ($action === 'approve') {
            $this->db->where('withdraw_request_id', $id)->update($this->tb11, array(
                'request_status' => 2,
                'remark' => $remark
            ));
            $this->db->where('user_id', $userId)->update($this->tb3, array('hold_amount' => 0));
            $this->db->insert($this->tb14, array(
                'user_id' => $userId,
                'amount' => $amount,
                'transaction_type' => 2,
                'transaction_note' => 'Amount Withdraw',
                'amount_status' => 2,
                'tx_request_number' => $req->request_number,
                'insert_date' => $this->insert_date
            ));
            $this->db->insert($this->tb22, array(
                'user_id' => $userId,
                'msg' => "Congratulations, your withdraw request of amount {$amount} is accepted.",
                'insert_date' => $this->insert_date
            ));
            $this->respond(true, 'Withdraw request approved successfully.');
        } else {
            $user = $this->db->where('user_id', $userId)->get($this->tb3)->row();
            if ($user) {
                $refund = (float)$user->hold_amount > 0 ? (float)$user->hold_amount : $amount;
                $this->db->where('user_id', $userId)->update($this->tb3, array(
                    'wallet_balance' => (float)$user->wallet_balance + $refund,
                    'hold_amount' => 0
                ));
            }
            $this->db->where('withdraw_request_id', $id)->update($this->tb11, array(
                'request_status' => 1,
                'remark' => $remark
            ));
            $this->db->insert($this->tb22, array(
                'user_id' => $userId,
                'msg' => "Sorry, your withdraw request of amount {$amount} is rejected.",
                'insert_date' => $this->insert_date
            ));
            $this->respond(true, 'Withdraw request rejected and refunded.');
        }
    }

    // ==================== 6. RESULTS ====================

    public function results()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));

        $rows = $this->db->select("g.game_id, g.game_name, g.open_time, g.close_time, r.id as result_id, r.open_number, r.close_number, r.open_decleare_status, r.close_decleare_status, r.open_decleare_date, r.close_decleare_date")
            ->from($this->tb16 . ' g')
            ->join($this->tb21 . ' r', 'r.game_id = g.game_id AND r.result_date = ' . $this->db->escape($date), 'left')
            ->where('g.status', 1)
            ->order_by('g.open_time_sort', 'ASC')
            ->get()
            ->result();

        $list = array();
        foreach ($rows as $r) {
            $openNum = !empty($r->open_number) ? (string)$r->open_number : '***';
            $closeNum = !empty($r->close_number) ? (string)$r->close_number : '***';
            $openDigit = ($openNum !== '***' && strlen($openNum) === 3) ? (string)(array_sum(str_split($openNum)) % 10) : '*';
            $closeDigit = ($closeNum !== '***' && strlen($closeNum) === 3) ? (string)(array_sum(str_split($closeNum)) % 10) : '*';
            $list[] = array(
                'game_id' => (int)$r->game_id,
                'game_name' => (string)$r->game_name,
                'open_time' => (string)$r->open_time,
                'close_time' => (string)$r->close_time,
                'open_number' => $openNum,
                'close_number' => $closeNum,
                'jodi' => $openDigit . $closeDigit,
                'open_declared' => ((int)($r->open_decleare_status ?? 0) === 1),
                'close_declared' => ((int)($r->close_decleare_status ?? 0) === 1),
                'open_declare_date' => !empty($r->open_decleare_date) ? date('d M h:i A', strtotime($r->open_decleare_date)) : '',
                'close_declare_date' => !empty($r->close_decleare_date) ? date('d M h:i A', strtotime($r->close_decleare_date)) : ''
            );
        }

        $this->respond(true, 'Results loaded', array(
            'date' => $date,
            'results' => $list
        ));
    }

    // ==================== 7. BID HISTORY ====================

    public function bids()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $gameId = (int)$this->param('game_id', 0);
        $search = $this->param('search', '');

        $this->db->select("b.bid_id, b.user_id, u.user_name, u.mobile, g.game_name, b.pana, b.session, b.digits, b.closedigits, b.points, DATE_FORMAT(b.insert_date, '%d %b %Y %h:%i %p') as bid_time");
        $this->db->from($this->tb18 . ' b');
        $this->db->join($this->tb3 . ' u', 'u.user_id = b.user_id', 'left');
        $this->db->join($this->tb16 . ' g', 'g.game_id = b.game_id', 'left');
        if ($date !== '') {
            $this->db->where('b.bid_date', $date);
        }
        if ($gameId > 0) {
            $this->db->where('b.game_id', $gameId);
        }
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('u.user_name', $search);
            $this->db->or_like('u.mobile', $search);
            $this->db->or_like('g.game_name', $search);
            $this->db->or_like('b.digits', $search);
            $this->db->group_end();
        }
        $this->db->order_by('b.bid_id', 'DESC')->limit(100);
        $rows = $this->db->get()->result();

        $totalPoints = 0;
        $list = array();
        foreach ($rows as $b) {
            $pts = (float)$b->points;
            $totalPoints += $pts;
            $list[] = array(
                'bid_id' => (int)$b->bid_id,
                'user_id' => (int)$b->user_id,
                'user_name' => (string)($b->user_name ?? 'Unknown'),
                'mobile' => (string)($b->mobile ?? ''),
                'game_name' => (string)($b->game_name ?? ''),
                'pana' => (string)$b->pana,
                'session' => (string)$b->session,
                'digits' => (string)$b->digits,
                'closedigits' => (string)($b->closedigits ?? ''),
                'points' => $pts,
                'bid_time' => (string)$b->bid_time
            );
        }

        $this->respond(true, 'Bids loaded', array(
            'date' => $date,
            'total_points' => $totalPoints,
            'count' => count($list),
            'bids' => $list
        ));
    }

    // ==================== 8. GAMES MANAGEMENT ====================

    public function games()
    {
        $this->requireAuth();
        $rows = $this->db->order_by('open_time_sort', 'ASC')->get($this->tb16)->result();
        $list = array();
        foreach ($rows as $g) {
            $list[] = array(
                'game_id' => (int)$g->game_id,
                'game_name' => (string)$g->game_name,
                'open_time' => (string)$g->open_time,
                'close_time' => (string)$g->close_time,
                'status' => (int)$g->status,
                'market_status' => (int)($g->market_status ?? 1)
            );
        }
        $this->respond(true, 'Games loaded', array('games' => $list));
    }

    public function gameToggle()
    {
        $this->requireAuth();
        $gameId = (int)$this->param('game_id');
        $status = (int)$this->param('status');
        if ($gameId <= 0) {
            $this->respond(false, 'Invalid game ID');
        }
        $this->db->where('game_id', $gameId)->update($this->tb16, array('status' => $status ? 1 : 0));
        $this->respond(true, 'Game status updated');
    }

    // ==================== 9. NOTICES & PUSH NOTIFICATIONS ====================

    public function notices()
    {
        $this->requireAuth();
        $rows = $this->db->select("notice_id, notice_title, notice_msg, DATE_FORMAT(notice_date, '%d %b %Y') as notice_date, status")
            ->order_by('notice_id', 'DESC')
            ->limit(50)
            ->get($this->tb12)
            ->result();
        $this->respond(true, 'Notices loaded', array('notices' => $rows));
    }

    public function noticeSend()
    {
        $this->requireAuth();
        $title = $this->param('title');
        $message = $this->param('message');

        if ($title === '' || $message === '') {
            $this->respond(false, 'Title and message are required.');
        }

        $formattedTitle = ucwords($title);
        $this->db->insert($this->tb12, array(
            'notice_title' => $formattedTitle,
            'notice_msg' => $message,
            'notice_date' => date('Y-m-d'),
            'status' => 1,
            'insert_date' => $this->insert_date
        ));

        $this->load->helper('firebase');
        $fcmRes = send_fcm_to_topic('all_users', $formattedTitle, $message, array('type' => 'notice'));

        $now = date('Y-m-d H:i:s');
        $fullMsg = $formattedTitle . ' - ' . $message;
        $users = $this->db->select('user_id')->where('status', 1)->get($this->tb3)->result();
        if (!empty($users)) {
            $batch = array();
            foreach ($users as $u) {
                $batch[] = array(
                    'user_id' => (int)$u->user_id,
                    'bid_tx_id' => '',
                    'msg' => $fullMsg,
                    'insert_date' => $now,
                    'open_result_token' => '',
                    'close_result_token' => ''
                );
            }
            $this->db->insert_batch($this->tb22, $batch);
        }

        $msg = !empty($fcmRes['ok'])
            ? 'Notice added & Push Notification sent to all users!'
            : 'Notice added (Push skipped: Firebase not configured).';

        $this->respond(true, $msg);
    }

    // ==================== 10. MAIN SETTINGS (WITH OTP) ====================

    public function settings()
    {
        $this->requireAuth();
        $bank = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb4)->row();
        $fix = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb15)->row();
        $link = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb25)->row();
        $contact = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb19)->row();

        $this->respond(true, 'Settings loaded', array(
            'settings' => array(
                'upi_payment_id' => (string)($bank->upi_payment_id ?? ''),
                'ac_holder_name' => (string)($bank->ac_holder_name ?? ''),
                'account_number' => (string)($bank->account_number ?? ''),
                'ifsc_code' => (string)($bank->ifsc_code ?? ''),
                'min_deposite' => (string)($fix->min_deposite ?? '100'),
                'max_deposite' => (string)($fix->max_deposite ?? '50000'),
                'min_withdrawal' => (string)($fix->min_withdrawal ?? '500'),
                'max_withdrawal' => (string)($fix->max_withdrawal ?? '50000'),
                'min_bid_amount' => (string)($fix->min_bid_amount ?? '10'),
                'max_bid_amount' => (string)($fix->max_bid_amount ?? '10000'),
                'welcome_bonus' => (string)($fix->welcome_bonus ?? '0'),
                'app_link' => (string)($link->app_link ?? ''),
                'whatsapp_no' => (string)($contact->whatsapp_no ?? ''),
                'mobile_1' => (string)($contact->mobile_1 ?? '')
            )
        ));
    }

    public function settingsSendOtp()
    {
        $this->requireAuth();
        $res = $this->sendOtpEmail('settings', 'main_settings', 'Update Main Settings');
        if (!$res['ok']) {
            $this->respond(false, $res['error']);
        }
        $this->respond(true, 'OTP sent to ' . $res['masked_email'], array('masked_email' => $res['masked_email']));
    }

    public function settingsSave()
    {
        $this->requireAuth();
        $otp = $this->param('otp');
        $check = $this->verifyOtpCode('settings', 'main_settings', $otp);
        if (!$check['ok']) {
            $this->respond(false, $check['error']);
        }

        $upi = $this->param('upi_payment_id');
        $acHolder = $this->param('ac_holder_name');
        $acNum = $this->param('account_number');
        $ifsc = $this->param('ifsc_code');

        $bankRow = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb4)->row();
        $bankData = array(
            'upi_payment_id' => $upi,
            'phonepay_upi_payment_id' => $upi,
            'google_upi_payment_id' => $upi,
            'ac_holder_name' => $acHolder,
            'account_number' => $acNum,
            'ifsc_code' => $ifsc,
            'insert_date' => $this->insert_date
        );
        if ($bankRow) {
            $this->db->where('id', $bankRow->id)->update($this->tb4, $bankData);
        } else {
            $this->db->insert($this->tb4, $bankData);
        }
        if ($upi !== '') {
            $this->db->insert($this->tb47, array('upi_id' => $upi, 'update_date' => $this->insert_date));
        }

        $fixRow = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb15)->row();
        if ($fixRow) {
            $this->db->where('id', $fixRow->id)->update($this->tb15, array(
                'min_deposite' => $this->param('min_deposite', $fixRow->min_deposite),
                'max_deposite' => $this->param('max_deposite', $fixRow->max_deposite),
                'min_withdrawal' => $this->param('min_withdrawal', $fixRow->min_withdrawal),
                'max_withdrawal' => $this->param('max_withdrawal', $fixRow->max_withdrawal),
                'min_bid_amount' => $this->param('min_bid_amount', $fixRow->min_bid_amount),
                'max_bid_amount' => $this->param('max_bid_amount', $fixRow->max_bid_amount),
                'welcome_bonus' => $this->param('welcome_bonus', $fixRow->welcome_bonus)
            ));
        }

        $contactRow = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb19)->row();
        if ($contactRow) {
            $this->db->where('id', $contactRow->id)->update($this->tb19, array(
                'whatsapp_no' => $this->param('whatsapp_no', $contactRow->whatsapp_no),
                'mobile_1' => $this->param('mobile_1', $contactRow->mobile_1)
            ));
        }

        $this->respond(true, 'Settings updated successfully!');
    }

    // ==================== 11. DECLARE RESULT & WINNING PREDICTION ====================

    private function calcPanaDigit($pana)
    {
        $pana = trim((string)$pana);
        if (strlen($pana) !== 3 || !ctype_digit($pana)) return '';
        return (string)((intval($pana[0]) + intval($pana[1]) + intval($pana[2])) % 10);
    }

    private function computeWinners($gameId, $session, $date, $overridePana = '')
    {
        $resRow = $this->db->where('game_id', $gameId)->where('result_date', $date)->get($this->tb21)->row();
        $openPana = ($session === 'Open' && $overridePana !== '') ? $overridePana : ($resRow->open_number ?? '');
        $closePana = ($session === 'Close' && $overridePana !== '') ? $overridePana : ($resRow->close_number ?? '');

        $targetPana = ($session === 'Open') ? $openPana : $closePana;
        if ($targetPana === '' || strlen($targetPana) !== 3 || !ctype_digit($targetPana)) {
            return array('ok' => false, 'error' => "Valid 3-digit {$session} Panna not found for this game/date.");
        }

        $openDigit = $this->calcPanaDigit($openPana);
        $closeDigit = $this->calcPanaDigit($closePana);
        $targetDigit = $this->calcPanaDigit($targetPana);
        $jodi = ($openDigit !== '' && $closeDigit !== '') ? ($openDigit . $closeDigit) : '';

        $rates = $this->db->limit(1)->get($this->tb10)->row();
        $rSingle = (float)($rates->single_digit_val_2 ?? 95);
        $rJodi = (float)($rates->jodi_digit_val_2 ?? 950);
        $rSinglePana = (float)($rates->single_pana_val_2 ?? 1500);
        $rDoublePana = (float)($rates->double_pana_val_2 ?? 3000);
        $rTriplePana = (float)($rates->tripple_pana_val_2 ?? 7000);
        $rHalfSangam = (float)($rates->half_sangam_val_2 ?? 10000);
        $rFullSangam = (float)($rates->full_sangam_val_2 ?? 100000);

        $this->db->select("b.*, u.user_name, u.mobile, g.game_name");
        $this->db->from($this->tb18 . ' b');
        $this->db->join($this->tb3 . ' u', 'u.user_id = b.user_id', 'left');
        $this->db->join($this->tb16 . ' g', 'g.game_id = b.game_id', 'left');
        $this->db->where('b.game_id', $gameId);
        $this->db->where('b.bid_date', $date);
        $this->db->where('b.pay_status', 0);
        if ($session === 'Open') {
            $this->db->where('b.session', 'Open');
        }
        $bids = $this->db->get()->result();

        $winners = array();
        $totalBidPts = 0.0;
        $totalWinAmt = 0.0;

        foreach ($bids as $b) {
            $pts = (float)$b->points;
            $totalBidPts += $pts;
            $winAmt = 0.0;
            $panaType = trim((string)$b->pana);
            $dig = trim((string)$b->digits);
            $cdig = trim((string)$b->closedigits);

            if ($session === 'Open') {
                if ($panaType === 'Single Digit' && $dig === $openDigit) {
                    $winAmt = ($rSingle / 10.0) * $pts;
                } elseif ($panaType === 'Single Pana' && $dig === $openPana) {
                    $winAmt = ($rSinglePana / 10.0) * $pts;
                } elseif ($panaType === 'Double Pana' && $dig === $openPana) {
                    $winAmt = ($rDoublePana / 10.0) * $pts;
                } elseif (($panaType === 'Tripple Pana' || $panaType === 'Triple Pana') && $dig === $openPana) {
                    $winAmt = ($rTriplePana / 10.0) * $pts;
                }
            } else {
                // Close session checks Close bets + Jodi + Sangam
                if ($b->session === 'Close') {
                    if ($panaType === 'Single Digit' && $dig === $closeDigit) {
                        $winAmt = ($rSingle / 10.0) * $pts;
                    } elseif ($panaType === 'Single Pana' && $dig === $closePana) {
                        $winAmt = ($rSinglePana / 10.0) * $pts;
                    } elseif ($panaType === 'Double Pana' && $dig === $closePana) {
                        $winAmt = ($rDoublePana / 10.0) * $pts;
                    } elseif (($panaType === 'Tripple Pana' || $panaType === 'Triple Pana') && $dig === $closePana) {
                        $winAmt = ($rTriplePana / 10.0) * $pts;
                    }
                }
                if ($panaType === 'Jodi Digit' && $jodi !== '' && $dig === $jodi) {
                    $winAmt = ($rJodi / 10.0) * $pts;
                } elseif ($panaType === 'Half Sangam') {
                    if (($dig === $openDigit && $cdig === $closePana) || ($dig === $openPana && $cdig === $closeDigit)) {
                        $winAmt = ($rHalfSangam / 10.0) * $pts;
                    }
                } elseif ($panaType === 'Full Sangam') {
                    if ($dig === $openPana && $cdig === $closePana) {
                        $winAmt = ($rFullSangam / 10.0) * $pts;
                    }
                }
            }

            if ($winAmt > 0) {
                $totalWinAmt += $winAmt;
                $winners[] = array(
                    'bid_id' => (int)$b->bid_id,
                    'user_id' => (int)$b->user_id,
                    'user_name' => (string)($b->user_name ?? 'Unknown'),
                    'mobile' => (string)($b->mobile ?? ''),
                    'game_name' => (string)($b->game_name ?? ''),
                    'pana' => $panaType,
                    'digits' => $dig . ($cdig !== '' ? ('-' . $cdig) : ''),
                    'points' => $pts,
                    'win_amount' => round($winAmt, 2),
                    'bid_tx_id' => (string)($b->bid_tx_id ?? '')
                );
            }
        }

        return array(
            'ok' => true,
            'panna' => $targetPana,
            'digit' => $targetDigit,
            'total_bid_points' => round($totalBidPts, 2),
            'total_win_amount' => round($totalWinAmt, 2),
            'profit_loss' => round($totalBidPts - $totalWinAmt, 2),
            'winners_count' => count($winners),
            'winners' => $winners,
            'result_row' => $resRow
        );
    }

    public function resultWinners()
    {
        $this->requireAuth();
        $gameId = (int)$this->param('game_id');
        $session = $this->param('session', 'Open');
        $date = $this->param('date', date('Y-m-d'));
        $panna = $this->param('panna', '');

        if ($gameId <= 0 || !in_array($session, array('Open', 'Close'), true)) {
            $this->respond(false, 'Valid game_id and session (Open/Close) required.');
        }

        $calc = $this->computeWinners($gameId, $session, $date, $panna);
        if (!$calc['ok']) {
            $this->respond(false, $calc['error']);
        }
        unset($calc['result_row'], $calc['ok']);
        $this->respond(true, 'Winners calculated', $calc);
    }

    public function resultDeclare()
    {
        $this->requireAuth();
        $gameId = (int)$this->param('game_id');
        $session = $this->param('session', 'Open');
        $date = $this->param('date', date('Y-m-d'));

        if ($gameId <= 0 || !in_array($session, array('Open', 'Close'), true)) {
            $this->respond(false, 'Valid game_id and session required.');
        }

        $calc = $this->computeWinners($gameId, $session, $date);
        if (!$calc['ok']) {
            $this->respond(false, $calc['error']);
        }
        $resRow = $calc['result_row'];
        if (!$resRow) {
            $this->respond(false, 'Result not yet auto-saved for this market/date.');
        }
        if ($session === 'Open' && (int)$resRow->open_decleare_status === 1) {
            $this->respond(false, 'Open result already declared.');
        }
        if ($session === 'Close' && (int)$resRow->close_decleare_status === 1) {
            $this->respond(false, 'Close result already declared.');
        }

        $token = bin2hex(random_bytes(8));
        $now = date('Y-m-d H:i:s');

        foreach ($calc['winners'] as $w) {
            $u = $this->db->where('user_id', $w['user_id'])->get($this->tb3)->row();
            if ($u) {
                $this->db->where('user_id', $w['user_id'])->update($this->tb3, array(
                    'wallet_balance' => (float)$u->wallet_balance + (float)$w['win_amount']
                ));
            }
            $this->db->where('bid_id', $w['bid_id'])->update($this->tb18, array('pay_status' => 1));
            $this->db->insert($this->tb14, array(
                'user_id' => $w['user_id'],
                'amount' => $w['win_amount'],
                'transaction_type' => 1,
                'transaction_note' => "Winning {$w['game_name']} ({$w['pana']} {$session})",
                'amount_status' => 8,
                'tx_request_number' => (string)random_int(1000000, 9999999),
                'insert_date' => $now
            ));
            $this->db->insert($this->tb22, array(
                'user_id' => $w['user_id'],
                'bid_tx_id' => $w['bid_tx_id'],
                'msg' => "Congratulations! You won Rs.{$w['win_amount']} in {$w['game_name']} ({$session}).",
                'insert_date' => $now,
                'open_result_token' => ($session === 'Open') ? $token : '',
                'close_result_token' => ($session === 'Close') ? $token : ''
            ));
        }

        if ($session === 'Open') {
            $this->db->where('id', $resRow->id)->update($this->tb21, array(
                'open_decleare_status' => 1,
                'open_decleare_date' => $now,
                'open_result_token' => $token
            ));
        } else {
            $this->db->where('id', $resRow->id)->update($this->tb21, array(
                'close_decleare_status' => 1,
                'close_decleare_date' => $now,
                'close_result_token' => $token
            ));
        }

        $this->respond(true, "{$session} result declared! {$calc['winners_count']} winners paid Rs.{$calc['total_win_amount']}.", array(
            'winners_count' => $calc['winners_count'],
            'total_win_amount' => $calc['total_win_amount']
        ));
    }

    // ==================== 12. GAME RATES ====================

    public function gameRates()
    {
        $this->requireAuth();
        $r = $this->db->limit(1)->get($this->tb10)->row();
        $this->respond(true, 'Game rates loaded', array('rates' => $r));
    }

    public function gameRatesSave()
    {
        $this->requireAuth();
        $r = $this->db->limit(1)->get($this->tb10)->row();
        if (!$r) {
            $this->respond(false, 'Game rates row not found.');
        }
        $data = array(
            'single_digit_val_1' => $this->param('single_digit_val_1', $r->single_digit_val_1),
            'single_digit_val_2' => $this->param('single_digit_val_2', $r->single_digit_val_2),
            'jodi_digit_val_1' => $this->param('jodi_digit_val_1', $r->jodi_digit_val_1),
            'jodi_digit_val_2' => $this->param('jodi_digit_val_2', $r->jodi_digit_val_2),
            'single_pana_val_1' => $this->param('single_pana_val_1', $r->single_pana_val_1),
            'single_pana_val_2' => $this->param('single_pana_val_2', $r->single_pana_val_2),
            'double_pana_val_1' => $this->param('double_pana_val_1', $r->double_pana_val_1),
            'double_pana_val_2' => $this->param('double_pana_val_2', $r->double_pana_val_2),
            'tripple_pana_val_1' => $this->param('tripple_pana_val_1', $r->tripple_pana_val_1),
            'tripple_pana_val_2' => $this->param('tripple_pana_val_2', $r->tripple_pana_val_2),
            'half_sangam_val_1' => $this->param('half_sangam_val_1', $r->half_sangam_val_1),
            'half_sangam_val_2' => $this->param('half_sangam_val_2', $r->half_sangam_val_2),
            'full_sangam_val_1' => $this->param('full_sangam_val_1', $r->full_sangam_val_1),
            'full_sangam_val_2' => $this->param('full_sangam_val_2', $r->full_sangam_val_2)
        );
        $this->db->where('game_rate_id', $r->game_rate_id)->update($this->tb10, $data);
        $this->respond(true, 'Game rates updated successfully!');
    }

    // ==================== 13. STARLINE MANAGEMENT ====================

    public function starlineGames()
    {
        $this->requireAuth();
        $rows = $this->db->order_by('game_id', 'ASC')->get($this->tb35)->result();
        $this->respond(true, 'Starline games loaded', array('games' => $rows));
    }

    public function starlineGameToggle()
    {
        $this->requireAuth();
        $gameId = (int)$this->param('game_id');
        $status = (int)$this->param('status');
        $this->db->where('game_id', $gameId)->update($this->tb35, array('status' => $status ? 1 : 0));
        $this->respond(true, 'Starline game updated');
    }

    public function starlineBids()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("b.bid_id, u.user_name, u.mobile, g.game_name, b.pana, b.digits, b.points, DATE_FORMAT(b.insert_date, '%d %b %Y %h:%i %p') as bid_time")
            ->from($this->tb37 . ' b')
            ->join($this->tb3 . ' u', 'u.user_id = b.user_id', 'left')
            ->join($this->tb35 . ' g', 'g.game_id = b.game_id', 'left')
            ->where('b.bid_date', $date)
            ->order_by('b.bid_id', 'DESC')
            ->limit(100)
            ->get()
            ->result();
        $this->respond(true, 'Starline bids loaded', array('date' => $date, 'bids' => $rows));
    }

    public function starlineResults()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("g.game_id, g.game_name, g.open_time, r.open_number, r.open_decleare_status")
            ->from($this->tb35 . ' g')
            ->join($this->tb36 . ' r', 'r.game_id = g.game_id AND r.result_date = ' . $this->db->escape($date), 'left')
            ->where('g.status', 1)
            ->order_by('g.game_id', 'ASC')
            ->get()
            ->result();
        $this->respond(true, 'Starline results loaded', array('date' => $date, 'results' => $rows));
    }

    // ==================== 14. REPORTS (SELL, WINNING, TRANSFER, BID-WIN, WITHDRAW, AUTO DEPOSIT) ====================

    public function reportSell()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $gameId = (int)$this->param('game_id', 0);
        $session = $this->param('session', '');

        $this->db->select("pana, digits, COUNT(*) as bid_count, SUM(points) as total_points");
        $this->db->from($this->tb18);
        $this->db->where('bid_date', $date);
        if ($gameId > 0) $this->db->where('game_id', $gameId);
        if ($session !== '') $this->db->where('session', $session);
        $this->db->group_by(array('pana', 'digits'));
        $this->db->order_by('total_points', 'DESC');
        $rows = $this->db->limit(150)->get()->result();

        $total = 0;
        foreach ($rows as $r) $total += (float)$r->total_points;
        $this->respond(true, 'Sell report loaded', array('date' => $date, 'total_points' => $total, 'items' => $rows));
    }

    public function reportWinning()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("t.transaction_id, u.user_name, u.mobile, t.amount, t.transaction_note, DATE_FORMAT(t.insert_date, '%d %b %Y %h:%i %p') as tx_time")
            ->from($this->tb14 . ' t')
            ->join($this->tb3 . ' u', 'u.user_id = t.user_id', 'left')
            ->where('t.amount_status', 8)
            ->where('DATE(t.insert_date)', $date)
            ->order_by('t.transaction_id', 'DESC')
            ->limit(100)
            ->get()
            ->result();
        $total = 0;
        foreach ($rows as $r) $total += (float)$r->amount;
        $this->respond(true, 'Winning report loaded', array('date' => $date, 'total_amount' => $total, 'items' => $rows));
    }

    public function reportTransfer()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("t.transaction_id, u.user_name, u.mobile, t.amount, t.transaction_note, t.tx_request_number, DATE_FORMAT(t.insert_date, '%d %b %Y %h:%i %p') as tx_time")
            ->from($this->tb14 . ' t')
            ->join($this->tb3 . ' u', 'u.user_id = t.user_id', 'left')
            ->where('t.amount_status', 3)
            ->where('DATE(t.insert_date)', $date)
            ->order_by('t.transaction_id', 'DESC')
            ->limit(100)
            ->get()
            ->result();
        $total = 0;
        foreach ($rows as $r) $total += (float)$r->amount;
        $this->respond(true, 'Transfer report loaded', array('date' => $date, 'total_amount' => $total, 'items' => $rows));
    }

    public function reportBidWin()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $bidRow = $this->db->select('COUNT(*) as cnt, COALESCE(SUM(points), 0) as total_bid')->where('bid_date', $date)->get($this->tb18)->row();
        $winRow = $this->db->select('COUNT(*) as cnt, COALESCE(SUM(amount), 0) as total_win')->where('amount_status', 8)->where('DATE(insert_date)', $date)->get($this->tb14)->row();
        $depRow = $this->db->select('COALESCE(SUM(request_amount), 0) as total_dep')->where('request_status', 2)->where('DATE(insert_date)', $date)->get($this->tb5)->row();
        $wdRow = $this->db->select('COALESCE(SUM(request_amount), 0) as total_wd')->where('request_status', 2)->where('DATE(insert_date)', $date)->get($this->tb11)->row();

        $totalBid = (float)($bidRow->total_bid ?? 0);
        $totalWin = (float)($winRow->total_win ?? 0);

        $this->respond(true, 'Bid Win P&L report loaded', array(
            'date' => $date,
            'total_bids_count' => (int)($bidRow->cnt ?? 0),
            'total_bid_amount' => $totalBid,
            'total_wins_count' => (int)($winRow->cnt ?? 0),
            'total_win_amount' => $totalWin,
            'profit_loss' => round($totalBid - $totalWin, 2),
            'total_deposits' => (float)($depRow->total_dep ?? 0),
            'total_withdraws' => (float)($wdRow->total_wd ?? 0)
        ));
    }

    public function reportWithdraw()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("w.withdraw_request_id, u.user_name, u.mobile, w.request_amount, w.request_number, w.request_status, DATE_FORMAT(w.insert_date, '%d %b %Y %h:%i %p') as created_at")
            ->from($this->tb11 . ' w')
            ->join($this->tb3 . ' u', 'u.user_id = w.user_id', 'left')
            ->where('DATE(w.insert_date)', $date)
            ->order_by('w.withdraw_request_id', 'DESC')
            ->limit(100)
            ->get()
            ->result();
        $total = 0;
        foreach ($rows as $r) if ((int)$r->request_status === 2) $total += (float)$r->request_amount;
        $this->respond(true, 'Withdraw report loaded', array('date' => $date, 'total_approved' => $total, 'items' => $rows));
    }

    public function reportAutoDeposit()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("a.fund_request_id, u.user_name, u.mobile, a.request_amount, a.request_number, a.client_txn_id, a.request_status, DATE_FORMAT(a.insert_date, '%d %b %Y %h:%i %p') as created_at")
            ->from($this->tb5 . ' a')
            ->join($this->tb3 . ' u', 'u.user_id = a.user_id', 'left')
            ->where('DATE(a.insert_date)', $date)
            ->order_by('a.fund_request_id', 'DESC')
            ->limit(100)
            ->get()
            ->result();
        $total = 0;
        foreach ($rows as $r) if ((int)$r->request_status === 2) $total += (float)$r->request_amount;
        $this->respond(true, 'Deposit history loaded', array('date' => $date, 'total_accepted' => $total, 'items' => $rows));
    }

    // ==================== 15. BID REVERT ====================

    public function bidRevertPreview()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $gameId = (int)$this->param('game_id', 0);
        if ($gameId <= 0) $this->respond(false, 'Select a game.');

        $rows = $this->db->select("b.bid_id, u.user_name, u.mobile, b.pana, b.session, b.digits, b.points")
            ->from($this->tb18 . ' b')
            ->join($this->tb3 . ' u', 'u.user_id = b.user_id', 'left')
            ->where('b.bid_date', $date)
            ->where('b.game_id', $gameId)
            ->order_by('b.bid_id', 'DESC')
            ->get()
            ->result();
        $total = 0;
        foreach ($rows as $r) $total += (float)$r->points;
        $this->respond(true, 'Bids fetched', array('count' => count($rows), 'total_refund' => $total, 'bids' => $rows));
    }

    public function bidRevertExecute()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $gameId = (int)$this->param('game_id', 0);
        if ($gameId <= 0) $this->respond(false, 'Select a game.');

        $rows = $this->db->where('bid_date', $date)->where('game_id', $gameId)->get($this->tb18)->result();
        if (empty($rows)) {
            $this->respond(false, 'No bids found to revert.');
        }

        $totalRefund = 0;
        foreach ($rows as $b) {
            $u = $this->db->where('user_id', $b->user_id)->get($this->tb3)->row();
            if ($u) {
                $this->db->where('user_id', $b->user_id)->update($this->tb3, array(
                    'wallet_balance' => (float)$u->wallet_balance + (float)$b->points
                ));
            }
            $this->db->insert($this->tb14, array(
                'user_id' => $b->user_id,
                'amount' => $b->points,
                'transaction_type' => 1,
                'transaction_note' => 'Bid Reverted By Admin',
                'amount_status' => 1,
                'tx_request_number' => (string)random_int(1000000, 9999999),
                'insert_date' => $this->insert_date
            ));
            $this->db->where('bid_id', $b->bid_id)->delete($this->tb18);
            $totalRefund += (float)$b->points;
        }
        $this->respond(true, count($rows) . " bids reverted & Rs.{$totalRefund} refunded to users!");
    }

    // ==================== 16. GAME & NUMBERS ====================

    public function gameNumbers()
    {
        $this->requireAuth();
        $type = $this->param('type', 'single_digit');
        $map = array(
            'single_digit' => array($this->tb26, 'single_digit'),
            'jodi' => array($this->tb27, 'jodi_digit'),
            'single_pana' => array($this->tb28, 'numbers'),
            'double_pana' => array($this->tb31, 'numbers'),
            'triple_pana' => array($this->tb29, 'numbers'),
            'half_sangam' => array($this->tb30, 'numbers'),
            'full_sangam' => array($this->tb32, 'numbers')
        );
        if (!isset($map[$type])) $this->respond(false, 'Invalid type');

        $table = $map[$type][0];
        $rows = $this->db->limit(250)->get($table)->result_array();
        $nums = array();
        foreach ($rows as $row) {
            foreach (array('single_digit', 'jodi_digit', 'numbers', 'open_digit', 'close_pana') as $col) {
                if (isset($row[$col]) && $row[$col] !== '') {
                    $nums[] = (string)$row[$col];
                    break;
                }
            }
        }
        $this->respond(true, 'Numbers loaded', array('type' => $type, 'numbers' => $nums));
    }

    // ==================== 17. AGENTS & USER QUERIES ====================

    public function agents()
    {
        $this->requireAuth();
        if (!$this->db->table_exists('tb_agents')) {
            $this->respond(true, 'No agents table', array('agents' => array()));
        }
        $rows = $this->db->order_by('agent_id', 'DESC')->get('tb_agents')->result();
        $list = array();
        $totalWallet = 0.0;
        $totalPlayers = 0;
        $totalBidVol = 0.0;
        $totalEstComm = 0.0;
        $activeCount = 0;

        foreach ($rows as $a) {
            $pCount = (int)$this->db->where('agent_id', $a->agent_id)->count_all_results($this->tb3);
            $bidRow = $this->db->query(
                "SELECT COALESCE(SUM(b.points), 0) AS total_pts FROM tb_bid_history b INNER JOIN tb_user u ON u.user_id = b.user_id WHERE u.agent_id = ?",
                array((int)$a->agent_id)
            )->row();
            $bidVol = (float)($bidRow->total_pts ?? 0);
            $commPct = (float)($a->commission_percent ?? 0);
            $estComm = ($bidVol * $commPct) / 100.0;
            $wBal = (float)($a->wallet_balance ?? 0);
            $st = (int)($a->status ?? 1);

            if ($st === 1) $activeCount++;
            $totalWallet += $wBal;
            $totalPlayers += $pCount;
            $totalBidVol += $bidVol;
            $totalEstComm += $estComm;

            $list[] = array(
                'agent_id' => (int)$a->agent_id,
                'full_name' => (string)($a->full_name ?? ''),
                'username' => (string)($a->username ?? ''),
                'mobile' => (string)($a->phone ?? ''),
                'email' => (string)($a->email ?? ''),
                'referral_code' => (string)($a->referral_code ?? ''),
                'wallet_balance' => $wBal,
                'commission_percent' => $commPct,
                'player_count' => $pCount,
                'bid_volume' => round($bidVol, 2),
                'est_commission' => round($estComm, 2),
                'status' => $st
            );
        }
        $this->respond(true, 'Agents loaded', array(
            'summary' => array(
                'total_agents' => count($list),
                'active_agents' => $activeCount,
                'total_wallet' => round($totalWallet, 2),
                'total_players' => $totalPlayers,
                'total_bid_volume' => round($totalBidVol, 2),
                'total_est_commission' => round($totalEstComm, 2)
            ),
            'agents' => $list
        ));
    }

    public function agentCreate()
    {
        $admin = $this->requireAuth();
        $fullName = $this->param('full_name');
        $username = $this->param('username');
        $phone = $this->param('phone');
        $password = $this->param('password');
        $comm = (float)$this->param('commission_percent', 0);
        $wallet = (float)$this->param('wallet_balance', 0);

        if ($fullName === '' || $username === '' || $password === '') {
            $this->respond(false, 'Full Name, Username, and Password are required.');
        }
        if ($this->db->where('username', $username)->get('tb_agents')->row()) {
            $this->respond(false, 'Username already exists.');
        }

        $now = date('Y-m-d H:i:s');
        $this->db->insert('tb_agents', array(
            'full_name' => $fullName,
            'username' => $username,
            'phone' => $phone,
            'email' => '',
            'password' => $this->encType($password),
            'commission_percent' => max(0, min(100, $comm)),
            'wallet_balance' => max(0, $wallet),
            'credit_limit' => 50000,
            'can_manage_users' => 1,
            'can_add_fund' => 1,
            'can_view_bids' => 1,
            'can_view_results' => 1,
            'status' => 1,
            'created_by' => (int)$admin->id,
            'insert_date' => $now
        ));
        $newId = $this->db->insert_id();
        $ref = 'KRS' . (1000 + $newId);
        $this->db->where('agent_id', $newId)->update('tb_agents', array('referral_code' => $ref));
        $this->respond(true, "Agent created! Referral Code: {$ref}");
    }

    public function agentWallet()
    {
        $this->requireAuth();
        $agentId = (int)$this->param('agent_id');
        $action = $this->param('action'); // credit | debit
        $amount = (float)$this->param('amount');
        $note = $this->param('note', 'Admin App Wallet Update');

        if ($agentId <= 0 || $amount <= 0 || !in_array($action, array('credit', 'debit'), true)) {
            $this->respond(false, 'Valid agent, action, and amount required.');
        }
        $ag = $this->db->where('agent_id', $agentId)->get('tb_agents')->row();
        if (!$ag) $this->respond(false, 'Agent not found.');

        $before = (float)$ag->wallet_balance;
        $after = ($action === 'credit') ? ($before + $amount) : ($before - $amount);
        if ($after < 0) $this->respond(false, 'Insufficient agent wallet balance.');

        $this->db->where('agent_id', $agentId)->update('tb_agents', array('wallet_balance' => $after));
        if ($this->db->table_exists('tb_agent_ledger')) {
            $this->db->insert('tb_agent_ledger', array(
                'agent_id' => $agentId,
                'tx_type' => ($action === 'credit') ? 'ADMIN_CREDIT' : 'ADMIN_DEBIT',
                'amount' => $amount,
                'before_balance' => $before,
                'after_balance' => $after,
                'note' => $note,
                'created_by' => 'admin',
                'insert_date' => date('Y-m-d H:i:s')
            ));
        }
        $this->respond(true, ($action === 'credit' ? 'Wallet credited' : 'Wallet deducted') . " (New Balance: Rs.{$after})");
    }

    public function agentDetail($agentId = 0)
    {
        $this->requireAuth();
        $agentId = (int)$agentId;
        $ag = $this->db->where('agent_id', $agentId)->get('tb_agents')->row();
        if (!$ag) $this->respond(false, 'Agent not found.');

        $players = $this->db->select("user_id, user_name, mobile, wallet_balance, status, betting_status")
            ->where('agent_id', $agentId)
            ->order_by('user_id', 'DESC')
            ->get($this->tb3)
            ->result();

        $unassigned = $this->db->select("user_id, user_name, mobile")
            ->where('agent_id', 0)
            ->order_by('user_name', 'ASC')
            ->limit(100)
            ->get($this->tb3)
            ->result();

        $ledger = array();
        if ($this->db->table_exists('tb_agent_ledger')) {
            $ledger = $this->db->select("ledger_id, tx_type, amount, before_balance as balance_before, after_balance as balance_after, note, DATE_FORMAT(insert_date, '%d %b %Y %h:%i %p') as tx_time")
                ->where('agent_id', $agentId)
                ->order_by('ledger_id', 'DESC')
                ->limit(100)
                ->get('tb_agent_ledger')
                ->result();
        }

        $bidRow = $this->db->query(
            "SELECT COUNT(b.bid_id) AS cnt, COALESCE(SUM(b.points), 0) AS total_pts FROM tb_bid_history b INNER JOIN tb_user u ON u.user_id = b.user_id WHERE u.agent_id = ?",
            array($agentId)
        )->row();
        $settledRow = $this->db->table_exists('tb_agent_ledger')
            ? $this->db->query("SELECT COALESCE(SUM(amount), 0) AS paid FROM tb_agent_ledger WHERE agent_id = ? AND tx_type = 'COMMISSION_SETTLED'", array($agentId))->row()
            : null;

        $totalBidPts = (float)($bidRow->total_pts ?? 0);
        $estComm = ($totalBidPts * (float)$ag->commission_percent) / 100.0;

        $this->respond(true, 'Agent detail loaded', array(
            'agent' => array(
                'agent_id' => (int)$ag->agent_id,
                'full_name' => (string)($ag->full_name ?? ''),
                'username' => (string)($ag->username ?? ''),
                'mobile' => (string)($ag->phone ?? ''),
                'email' => (string)($ag->email ?? ''),
                'referral_code' => (string)($ag->referral_code ?? ''),
                'wallet_balance' => (float)($ag->wallet_balance ?? 0),
                'credit_limit' => (float)($ag->credit_limit ?? 50000),
                'commission_percent' => (float)($ag->commission_percent ?? 0),
                'can_manage_users' => (int)($ag->can_manage_users ?? 1),
                'can_add_fund' => (int)($ag->can_add_fund ?? 1),
                'can_view_bids' => (int)($ag->can_view_bids ?? 1),
                'can_view_results' => (int)($ag->can_view_results ?? 1),
                'status' => (int)($ag->status ?? 1),
                'created_at' => !empty($ag->insert_date) ? date('d M Y h:i A', strtotime($ag->insert_date)) : ''
            ),
            'stats' => array(
                'total_bid_cnt' => (int)($bidRow->cnt ?? 0),
                'total_bid_pts' => round($totalBidPts, 2),
                'est_comm' => round($estComm, 2),
                'settled_comm' => round((float)($settledRow->paid ?? 0), 2),
                'player_count' => count($players)
            ),
            'players' => $players,
            'unassigned_players' => $unassigned,
            'ledger' => $ledger
        ));
    }

    public function agentUpdate()
    {
        $this->requireAuth();
        $agentId = (int)$this->param('agent_id');
        $ag = $this->db->where('agent_id', $agentId)->get('tb_agents')->row();
        if (!$ag) $this->respond(false, 'Agent not found.');

        $update = array(
            'full_name' => $this->param('full_name', $ag->full_name),
            'phone' => $this->param('phone', $ag->phone),
            'email' => $this->param('email', $ag->email),
            'commission_percent' => max(0, min(100, (float)$this->param('commission_percent', $ag->commission_percent))),
            'credit_limit' => (float)$this->param('credit_limit', $ag->credit_limit),
            'can_manage_users' => (int)$this->param('can_manage_users', $ag->can_manage_users),
            'can_add_fund' => (int)$this->param('can_add_fund', $ag->can_add_fund),
            'can_view_bids' => (int)$this->param('can_view_bids', $ag->can_view_bids),
            'can_view_results' => (int)$this->param('can_view_results', $ag->can_view_results)
        );
        $newPass = $this->param('password', '');
        if ($newPass !== '') {
            $update['password'] = $this->encType($newPass);
        }
        $this->db->where('agent_id', $agentId)->update('tb_agents', $update);
        $this->respond(true, 'Agent updated successfully!');
    }

    public function agentSettleCommission()
    {
        $this->requireAuth();
        $agentId = (int)$this->param('agent_id');
        $amount = (float)$this->param('amount');
        $note = $this->param('note', 'Commission Settled by Admin');
        if ($agentId <= 0 || $amount <= 0) $this->respond(false, 'Valid agent and amount required.');

        $ag = $this->db->where('agent_id', $agentId)->get('tb_agents')->row();
        if (!$ag) $this->respond(false, 'Agent not found.');

        $before = (float)$ag->wallet_balance;
        $after = $before + $amount;
        $this->db->where('agent_id', $agentId)->update('tb_agents', array('wallet_balance' => $after));
        if ($this->db->table_exists('tb_agent_ledger')) {
            $this->db->insert('tb_agent_ledger', array(
                'agent_id' => $agentId,
                'tx_type' => 'COMMISSION_SETTLED',
                'amount' => $amount,
                'before_balance' => $before,
                'after_balance' => $after,
                'note' => $note,
                'created_by' => 'admin',
                'insert_date' => date('Y-m-d H:i:s')
            ));
        }
        $this->respond(true, "Commission Rs.{$amount} settled to agent wallet!");
    }

    public function agentAssignPlayer()
    {
        $this->requireAuth();
        $agentId = (int)$this->param('agent_id');
        $userId = (int)$this->param('user_id');
        if ($userId <= 0) $this->respond(false, 'Valid user required.');

        $this->db->where('user_id', $userId)->update($this->tb3, array('agent_id' => max(0, $agentId)));
        $this->respond(true, $agentId > 0 ? 'Player assigned to agent!' : 'Player unassigned from agent.');
    }

    public function agentToggle()
    {
        $this->requireAuth();
        $agentId = (int)$this->param('agent_id');
        $status = (int)$this->param('status');
        $this->db->where('agent_id', $agentId)->update('tb_agents', array('status' => $status ? 1 : 0));
        $this->respond(true, 'Agent status updated');
    }

    public function userQueries()
    {
        $this->requireAuth();
        $rows = $this->db->select("id, user_name, mobile, email, enquiry, DATE_FORMAT(insert_date, '%d %b %Y %h:%i %p') as created_at")
            ->order_by('id', 'DESC')
            ->limit(80)
            ->get($this->tb20)
            ->result();
        $this->respond(true, 'Queries loaded', array('queries' => $rows));
    }

    // ==================== 18. HOW TO PLAY, SLIDERS, CHANGE PASSWORD ====================

    public function howToPlay()
    {
        $this->requireAuth();
        $row = $this->db->limit(1)->get($this->tb13)->row();
        $this->respond(true, 'How to play loaded', array(
            'content' => (string)($row->how_to_play_content ?? ''),
            'video_link' => (string)($row->video_link ?? '')
        ));
    }

    public function howToPlaySave()
    {
        $this->requireAuth();
        $content = $this->param('content');
        $videoLink = $this->param('video_link');
        $row = $this->db->limit(1)->get($this->tb13)->row();
        if ($row) {
            $this->db->where('id', $row->id)->update($this->tb13, array(
                'how_to_play_content' => $content,
                'video_link' => $videoLink
            ));
        } else {
            $this->db->insert($this->tb13, array(
                'how_to_play_content' => $content,
                'video_link' => $videoLink
            ));
        }
        $this->respond(true, 'How To Play updated!');
    }

    public function sliders()
    {
        $this->requireAuth();
        $rows = $this->db->order_by('image_id', 'DESC')->get($this->tb17)->result();
        $list = array();
        foreach ($rows as $s) {
            $list[] = array(
                'image_id' => (int)$s->image_id,
                'title' => (string)($s->image_title ?? ''),
                'image_url' => !empty($s->slider_image) ? (base_url() . 'uploads/images/' . $s->slider_image) : '',
                'status' => (int)($s->status ?? 1)
            );
        }
        $this->respond(true, 'Sliders loaded', array('sliders' => $list));
    }

    public function changePasswordSendOtp()
    {
        $admin = $this->requireAuth();
        $res = $this->sendOtpEmail('change_password', (string)$admin->id, 'Change Admin Password');
        if (!$res['ok']) $this->respond(false, $res['error']);
        $this->respond(true, 'OTP sent to ' . $res['masked_email'], array('masked_email' => $res['masked_email']));
    }

    public function changePassword()
    {
        $admin = $this->requireAuth();
        $oldPass = $this->param('old_password');
        $newPass = $this->param('new_password');
        $otp = $this->param('otp');

        if ($oldPass === '' || strlen($newPass) < 4) {
            $this->respond(false, 'Enter valid current password and new password (min 4 chars).');
        }
        if ($this->decType($admin->password) !== $oldPass) {
            $this->respond(false, 'Current password is incorrect.');
        }
        $check = $this->verifyOtpCode('change_password', (string)$admin->id, $otp);
        if (!$check['ok']) $this->respond(false, $check['error']);

        $this->db->where('id', $admin->id)->update($this->tb2, array('password' => $this->encType($newPass)));
        $this->respond(true, 'Admin password changed successfully!');
    }

    // ==================== 19. STARLINE EXTRAS (RATES, DECLARE, PREDICTION, SELL/WINNING REPORTS) ====================

    public function starlineRates()
    {
        $this->requireAuth();
        $r = $this->db->limit(1)->get($this->tb34)->row();
        $this->respond(true, 'Starline rates loaded', array('rates' => $r));
    }

    public function starlineRatesSave()
    {
        $this->requireAuth();
        $r = $this->db->limit(1)->get($this->tb34)->row();
        if (!$r) $this->respond(false, 'Starline rates row not found.');
        $data = array(
            'single_digit_val_1' => $this->param('single_digit_val_1', $r->single_digit_val_1),
            'single_digit_val_2' => $this->param('single_digit_val_2', $r->single_digit_val_2),
            'single_pana_val_1' => $this->param('single_pana_val_1', $r->single_pana_val_1),
            'single_pana_val_2' => $this->param('single_pana_val_2', $r->single_pana_val_2),
            'double_pana_val_1' => $this->param('double_pana_val_1', $r->double_pana_val_1),
            'double_pana_val_2' => $this->param('double_pana_val_2', $r->double_pana_val_2),
            'tripple_pana_val_1' => $this->param('tripple_pana_val_1', $r->tripple_pana_val_1),
            'tripple_pana_val_2' => $this->param('tripple_pana_val_2', $r->tripple_pana_val_2)
        );
        $this->db->where('game_rate_id', $r->game_rate_id)->update($this->tb34, $data);
        $this->respond(true, 'Starline game rates updated!');
    }

    private function computeStarlineWinners($gameId, $date, $panna)
    {
        $digit = $this->calcPanaDigit($panna);
        if ($digit === '') return array('ok' => false, 'error' => 'Valid 3-digit Panna required.');

        $rates = $this->db->limit(1)->get($this->tb34)->row();
        $rSingle = (float)($rates->single_digit_val_2 ?? 95);
        $rSP = (float)($rates->single_pana_val_2 ?? 1500);
        $rDP = (float)($rates->double_pana_val_2 ?? 3000);
        $rTP = (float)($rates->tripple_pana_val_2 ?? 7000);

        $bids = $this->db->select("b.*, u.user_name, u.mobile, g.game_name")
            ->from($this->tb37 . ' b')
            ->join($this->tb3 . ' u', 'u.user_id = b.user_id', 'left')
            ->join($this->tb35 . ' g', 'g.game_id = b.game_id', 'left')
            ->where('b.game_id', $gameId)
            ->where('b.bid_date', $date)
            ->where('b.pay_status', 0)
            ->get()
            ->result();

        $winners = array();
        $totalBid = 0.0;
        $totalWin = 0.0;
        foreach ($bids as $b) {
            $pts = (float)$b->points;
            $totalBid += $pts;
            $win = 0.0;
            $pt = trim((string)$b->pana);
            $dg = trim((string)$b->digits);
            if ($pt === 'Single Digit' && $dg === $digit) $win = ($rSingle / 10.0) * $pts;
            elseif ($pt === 'Single Pana' && $dg === $panna) $win = ($rSP / 10.0) * $pts;
            elseif ($pt === 'Double Pana' && $dg === $panna) $win = ($rDP / 10.0) * $pts;
            elseif (($pt === 'Tripple Pana' || $pt === 'Triple Pana') && $dg === $panna) $win = ($rTP / 10.0) * $pts;

            if ($win > 0) {
                $totalWin += $win;
                $winners[] = array(
                    'bid_id' => (int)$b->bid_id,
                    'user_id' => (int)$b->user_id,
                    'user_name' => (string)($b->user_name ?? 'Unknown'),
                    'mobile' => (string)($b->mobile ?? ''),
                    'game_name' => (string)($b->game_name ?? ''),
                    'pana' => $pt,
                    'digits' => $dg,
                    'points' => $pts,
                    'win_amount' => round($win, 2)
                );
            }
        }
        return array(
            'ok' => true,
            'panna' => $panna,
            'digit' => $digit,
            'total_bid_points' => round($totalBid, 2),
            'total_win_amount' => round($totalWin, 2),
            'profit_loss' => round($totalBid - $totalWin, 2),
            'winners_count' => count($winners),
            'winners' => $winners
        );
    }

    public function starlineResultWinners()
    {
        $this->requireAuth();
        $gameId = (int)$this->param('game_id');
        $date = $this->param('date', date('Y-m-d'));
        $panna = $this->param('panna');
        $calc = $this->computeStarlineWinners($gameId, $date, $panna);
        if (!$calc['ok']) $this->respond(false, $calc['error']);
        unset($calc['ok']);
        $this->respond(true, 'Starline winners calculated', $calc);
    }

    public function starlineResultDeclare()
    {
        $this->requireAuth();
        $gameId = (int)$this->param('game_id');
        $date = $this->param('date', date('Y-m-d'));
        $panna = $this->param('panna');
        $calc = $this->computeStarlineWinners($gameId, $date, $panna);
        if (!$calc['ok']) $this->respond(false, $calc['error']);

        $existing = $this->db->where('game_id', $gameId)->where('result_date', $date)->get($this->tb36)->row();
        if ($existing && (int)$existing->open_decleare_status === 1) {
            $this->respond(false, 'Starline result already declared for this game/date.');
        }

        $now = date('Y-m-d H:i:s');
        $token = bin2hex(random_bytes(8));
        foreach ($calc['winners'] as $w) {
            $u = $this->db->where('user_id', $w['user_id'])->get($this->tb3)->row();
            if ($u) {
                $this->db->where('user_id', $w['user_id'])->update($this->tb3, array(
                    'wallet_balance' => (float)$u->wallet_balance + (float)$w['win_amount']
                ));
            }
            $this->db->where('bid_id', $w['bid_id'])->update($this->tb37, array('pay_status' => 1));
            $this->db->insert($this->tb14, array(
                'user_id' => $w['user_id'],
                'amount' => $w['win_amount'],
                'transaction_type' => 1,
                'transaction_note' => "Starline Winning {$w['game_name']} ({$w['pana']})",
                'amount_status' => 8,
                'tx_request_number' => (string)random_int(1000000, 9999999),
                'insert_date' => $now
            ));
        }

        if ($existing) {
            $this->db->where('id', $existing->id)->update($this->tb36, array(
                'open_number' => $panna,
                'open_decleare_status' => 1,
                'open_decleare_date' => $now,
                'open_result_token' => $token
            ));
        } else {
            $this->db->insert($this->tb36, array(
                'game_id' => $gameId,
                'result_date' => $date,
                'open_number' => $panna,
                'open_decleare_status' => 1,
                'open_decleare_date' => $now,
                'open_result_token' => $token
            ));
        }
        $this->respond(true, "Starline result declared! {$calc['winners_count']} winners paid Rs.{$calc['total_win_amount']}.");
    }

    public function starlineReportSell()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("pana, digits, COUNT(*) as bid_count, SUM(points) as total_points")
            ->from($this->tb37)
            ->where('bid_date', $date)
            ->group_by(array('pana', 'digits'))
            ->order_by('total_points', 'DESC')
            ->limit(100)
            ->get()
            ->result();
        $total = 0;
        foreach ($rows as $r) $total += (float)$r->total_points;
        $this->respond(true, 'Starline sell report loaded', array('date' => $date, 'total_points' => $total, 'items' => $rows));
    }

    public function starlineReportWinning()
    {
        $this->requireAuth();
        $date = $this->param('date', date('Y-m-d'));
        $rows = $this->db->select("t.transaction_id, u.user_name, u.mobile, t.amount, t.transaction_note, DATE_FORMAT(t.insert_date, '%d %b %Y %h:%i %p') as tx_time")
            ->from($this->tb14 . ' t')
            ->join($this->tb3 . ' u', 'u.user_id = t.user_id', 'left')
            ->where('t.amount_status', 8)
            ->like('t.transaction_note', 'Starline')
            ->where('DATE(t.insert_date)', $date)
            ->order_by('t.transaction_id', 'DESC')
            ->limit(100)
            ->get()
            ->result();
        $total = 0;
        foreach ($rows as $r) $total += (float)$r->amount;
        $this->respond(true, 'Starline winning report loaded', array('date' => $date, 'total_amount' => $total, 'items' => $rows));
    }

    // ==================== 20. CLEAR DATA (OTP PROTECTED) ====================

    public function clearDataSendOtp()
    {
        $this->requireAuth();
        $date = $this->param('date');
        if ($date === '') $this->respond(false, 'Cutoff date is required.');
        $res = $this->sendOtpEmail('clear_data', $date, "Clear Database Records Before {$date}");
        if (!$res['ok']) $this->respond(false, $res['error']);
        $this->respond(true, 'OTP sent to ' . $res['masked_email'], array('masked_email' => $res['masked_email']));
    }

    public function clearDataExecute()
    {
        $this->requireAuth();
        $date = $this->param('date');
        $otp = $this->param('otp');
        if ($date === '') $this->respond(false, 'Cutoff date is required.');
        $check = $this->verifyOtpCode('clear_data', $date, $otp);
        if (!$check['ok']) $this->respond(false, $check['error']);

        $this->db->where('bid_date <', $date)->delete($this->tb18);
        $bidsDeleted = $this->db->affected_rows();
        $this->db->where('DATE(insert_date) <', $date)->delete($this->tb14);
        $txDeleted = $this->db->affected_rows();

        $this->respond(true, "Data cleaned before {$date} ({$bidsDeleted} bids & {$txDeleted} wallet records removed).");
    }
}
