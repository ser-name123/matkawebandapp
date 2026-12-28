<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Adminsettingcontroller extends MY_AdminController {

    public function __construct() {
        parent::__construct();
		if ($this->session->userdata('adminlogin') == 0)
		{
			$allowed = array('login');
			if ( ! in_array($this->router->fetch_method(), $allowed))
			{
				$myurl = base_url() .admin;
				redirect($myurl);
			}
        }  
    }
		
    public function mainSettings()
	{
		if($this->session->userdata('adminlogin') == 1 && $this->session->userdata('admin_type') == 1)
		{
			$this->data['title'] = "Settings";
			$this->data['banner_title'] = "Settings";
			$this->data['active_menu'] = 'admin_setting';
			$this->data['master_menu'] = 'settings';
			$admin_setting = $this->Adminamodel->getData($this->tb2);
			if(count($admin_setting)>0)
			{
				foreach($admin_setting as $rs)
				{
					$this->data['mobile'] = $rs->phone;
				}
			}
			
			$bank_row = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb4)->row();
			if ($bank_row) {
				$this->data['bank_id'] = $bank_row->id;
				$this->data['ac_holder_name'] = $bank_row->ac_holder_name;
				$this->data['account_number'] = $bank_row->account_number;
				$this->data['ifsc_code'] = $bank_row->ifsc_code;
				$this->data['upi_payment_id'] = $bank_row->upi_payment_id;
				$this->data['google_upi_payment_id'] = $bank_row->google_upi_payment_id;
				$this->data['phonepay_upi_payment_id'] = $bank_row->phonepay_upi_payment_id;
			}
			
			$link_row = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb25)->row();
			if ($link_row) {
				$this->data['app_link_id'] = $link_row->id;
				$this->data['app_link'] = $link_row->app_link;
				$this->data['content'] = $link_row->content;
			}
			
			$admin_fix_values = $this->Adminamodel->getData($this->tb15);
			if(count($admin_fix_values)>0)
			{
				foreach($admin_fix_values as $rs)
				{
					$this->data['value_id']=$rs->id;
					$this->data['min_deposite']=$rs->min_deposite;
					$this->data['max_deposite']=$rs->max_deposite;
					$this->data['min_withdrawal']=$rs->min_withdrawal;
					$this->data['max_withdrawal']=$rs->max_withdrawal;
					$this->data['min_transfer']=$rs->min_transfer;
					$this->data['max_transfer']=$rs->max_transfer;
					$this->data['min_bid_amt']=$rs->min_bid_amount;
					$this->data['max_bid_amt']=$rs->max_bid_amount;
					$this->data['welcome_bonus']=$rs->welcome_bonus;
					$this->data['withdraw_open_time']=date('H:i', strtotime($rs->withdraw_open_time));
					$this->data['withdraw_close_time']=date('H:i', strtotime($rs->withdraw_close_time));
					$this->data['withdraw_open_time_evening']=date('H:i', strtotime($rs->withdraw_open_time_evening));
					$this->data['withdraw_close_time_evening']=date('H:i', strtotime($rs->withdraw_close_time_evening));
					$this->data['global_batting_status']=$rs->global_batting_status;
					$this->data['app_maintainence_msg']=$rs->app_maintainence_msg;
					$this->data['maintainence_msg_status']=$rs->maintainence_msg_status;
				}
			}
			
			$this->middle = 'admin/f'; 
			$this->layout();
		}
		else {
			$myurl = base_url() .admin;
			redirect($myurl);
		}
    }
	
	public function addAdminBankDetail()
	{
		header('Content-Type: application/json');
		if (!$this->requireSettingsOtp('Bank Details')) return;
		$id = trim((string)$this->input->post('account_id'));
		$ac_name = trim((string)$this->input->post('ac_name'));
		$ac_number = trim((string)$this->input->post('ac_number'));
		$ifsc_code = trim((string)$this->input->post('ifsc_code'));
		
		$adminData = array(
			'ac_holder_name' => ucwords($ac_name),
			'account_number' => $ac_number,
			'ifsc_code' => $ifsc_code,
			'insert_date' => $this->insert_date
		);
		
		$existing = ($id !== '') ? $this->db->where('id', $id)->get($this->tb4)->row() : null;
		if (!$existing) {
			$existing = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb4)->row();
		}

		if (!$existing) {
			$this->Adminbmodel->insertData($adminData, $this->tb4);
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('Bank Details Successfully Added.');
		} else {
			$this->Admincmodel->update_where($this->tb4, $adminData, array('id' => $existing->id));
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('Bank Details Successfully Updated.');
		}
		echo json_encode($data);
	}
	
	public function addAdminUpiDetail()
	{
		header('Content-Type: application/json');
		if (!$this->requireSettingsOtp('UPI Payment ID')) return;
		$id = trim((string)$this->input->post('account_id'));
		$upi_id = trim((string)$this->input->post('upi_payment_id'));

		$adminData = array(
			'upi_payment_id' => $upi_id,
			'phonepay_upi_payment_id' => $upi_id,
			'google_upi_payment_id' => $upi_id,
			'insert_date' => $this->insert_date
		);

		$existing = ($id !== '') ? $this->db->where('id', $id)->get($this->tb4)->row() : null;
		if (!$existing) {
			$existing = $this->db->order_by('id', 'ASC')->limit(1)->get($this->tb4)->row();
		}

		if (!$existing) {
			$this->Adminbmodel->insertData($adminData, $this->tb4);
		} else {
			$this->Admincmodel->update_where($this->tb4, $adminData, array('id' => $existing->id));
		}

		$this->Adminbmodel->insertData(array(
			'upi_id' => $upi_id,
			'update_date' => $this->insert_date
		), $this->tb47);

		$data['status'] = 'success';
		$data['msg'] = $this->volanlib->success('UPI IDs Successfully Saved!');
		echo json_encode($data);
	}
	
	public function addAdminUpiUpdateOtpCheck()
	{
		// Redirect to direct save (OTP removed)
		$this->addAdminUpiDetail();
	}

	/**
	 * Admin-only audit view for UPI change history from live DB
	 * URL: /admin/upi-update-history
	 */
	public function upiUpdateHistory()
	{
		if ($this->session->userdata('adminlogin') != 1) {
			redirect(base_url() . admin);
			return;
		}
		$current = $this->db->get($this->tb4)->result();
		$history = $this->db->order_by('id', 'DESC')->limit(50)->get($this->tb47)->result();
		$this->output
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode(array(
				'status' => true,
				'current_bank_upi' => $current,
				'upi_change_log' => $history
			), JSON_PRETTY_PRINT));
	}
	
	public function addAppLink()
	{
		header('Content-Type: application/json');
		if (!$this->requireSettingsOtp('App Link & Share Message')) return;
		$id = trim((string)$this->input->post('id'));
		$app_link = trim((string)$this->input->post('app_link'));
		$content = trim((string)$this->input->post('content'));
		
		$adminData = array(
			'app_link' => $app_link,
			'content' => $content
		);

		$existing = ($id !== '') ? $this->db->where('id', $id)->get($this->tb25)->row() : null;
		if (!$existing) {
			$existing = $this->db->limit(1)->get($this->tb25)->row();
		}
		
		if (!$existing) {
			$this->Adminbmodel->insertData($adminData, $this->tb25);
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('App Link Successfully Added.');
		} else {
			$this->Admincmodel->update_where($this->tb25, $adminData, array('id' => $existing->id));
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('App Link Successfully Updated.');
		}
		echo json_encode($data);
	}
	
	public function addAdminFixValues()
	{
		header('Content-Type: application/json');
		if (!$this->requireSettingsOtp('Deposit / Withdrawal / Bid Values')) return;
		$value_id = trim((string)$this->input->post('value_id'));
		$min_deposite = trim((string)$this->input->post('min_deposite'));
		$max_deposite = trim((string)$this->input->post('max_deposite'));
		$min_withdrawal = trim((string)$this->input->post('min_withdrawal'));
		$max_withdrawal = trim((string)$this->input->post('max_withdrawal'));
		$min_transfer = trim((string)$this->input->post('min_transfer'));
		$max_transfer = trim((string)$this->input->post('max_transfer'));
		$min_bid_amt = trim((string)$this->input->post('min_bid_amt'));
		$max_bid_amt = trim((string)$this->input->post('max_bid_amt'));
		$welcome_bonus = trim((string)$this->input->post('welcome_bonus'));
		
		$withdraw_open_time = trim((string)$this->input->post('withdraw_open_time'));
		$withdraw_close_time = trim((string)$this->input->post('withdraw_close_time'));
		$withdraw_open_time_evening = trim((string)$this->input->post('withdraw_open_time_evening'));
		$withdraw_close_time_evening = trim((string)$this->input->post('withdraw_close_time_evening'));
		$global_batting_status = $this->input->post('global_batting_status') ? 1 : 0;
		
		$adminData = array(
			'min_deposite' => $min_deposite,
			'max_deposite' => $max_deposite,
			'min_withdrawal' => $min_withdrawal,
			'max_withdrawal' => $max_withdrawal,
			'min_transfer' => $min_transfer,
			'max_transfer' => $max_transfer,
			'min_bid_amount' => $min_bid_amt,
			'max_bid_amount' => $max_bid_amt,
			'welcome_bonus' => $welcome_bonus,
			'withdraw_open_time' => $withdraw_open_time,
			'withdraw_close_time' => $withdraw_close_time,
			'withdraw_open_time_evening' => $withdraw_open_time_evening,
			'withdraw_close_time_evening' => $withdraw_close_time_evening,
			'global_batting_status' => $global_batting_status,
			'insert_date' => $this->insert_date
		);

		$existing = ($value_id !== '') ? $this->db->where('id', $value_id)->get($this->tb15)->row() : null;
		if (!$existing) {
			$existing = $this->db->limit(1)->get($this->tb15)->row();
		}
		
		if (!$existing) {
			$this->Adminbmodel->insertData($adminData, $this->tb15);
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('Values Successfully Added.');
		} else {
			$this->Admincmodel->update_where($this->tb15, $adminData, array('id' => $existing->id));
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('Values Successfully Updated.');
		}
		echo json_encode($data);
	}
	
	public function addAppMaintainence()
	{
		header('Content-Type: application/json');
		if (!$this->requireSettingsOtp('App Maintenance Settings')) return;
		$value_id = trim((string)$this->input->post('value_id'));
		$app_maintainence_msg = trim((string)$this->input->post('app_maintainence_msg'));
		$maintainence_msg_status = $this->input->post('maintainence_msg_status') ? 1 : 0;
		
		$adminData = array(
			'app_maintainence_msg' => $app_maintainence_msg,
			'maintainence_msg_status' => $maintainence_msg_status,
		);

		$existing = ($value_id !== '') ? $this->db->where('id', $value_id)->get($this->tb15)->row() : null;
		if (!$existing) {
			$existing = $this->db->limit(1)->get($this->tb15)->row();
		}
		
		if (!$existing) {
			$this->Adminbmodel->insertData($adminData, $this->tb15);
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('App Maintenance Msg Successfully Added.');
		} else {
			$this->Admincmodel->update_where($this->tb15, $adminData, array('id' => $existing->id));
			$data['status'] = 'success';
			$data['msg'] = $this->volanlib->success('App Maintenance Msg Successfully Updated.');
		}
		echo json_encode($data);
	}

	/**
	 * Enforce 6-digit Email OTP (sent to kalallalit369@gmail.com) before saving any Main Setting
	 */
	private function requireSettingsOtp($actionLabel)
	{
		$enteredOtp = trim((string)$this->input->post('settings_otp'));
		$otpEmail = 'kalallalit369@gmail.com';

		if ($enteredOtp === '') {
			$otp = (string)random_int(100000, 999999);
			$this->session->set_userdata('settings_otp_code', $otp);
			$this->session->set_userdata('settings_otp_exp', time() + 300);
			$this->session->set_userdata('settings_otp_attempts', 0);

			$this->load->library('phpmailer_lib');
			$ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'Unknown';
			$time = date('d M Y, h:i:s A');
			$msg = '
				<p style="margin:0 0 12px;">Hello <strong>Admin</strong>,</p>
				<p style="margin:0 0 16px;">A request was made to update <strong>' . htmlspecialchars($actionLabel) . '</strong> in <strong>Krishna Admin Main Settings</strong>. Use the OTP below to confirm and save:</p>
				<div style="text-align:center;margin:20px 0;">
					<span style="display:inline-block;background:#081829;color:#F5C542;font-size:30px;font-weight:800;letter-spacing:8px;padding:14px 28px;border-radius:10px;border:2px solid #D4AF37;">' . $otp . '</span>
				</div>
				<p style="margin:0 0 8px;font-size:13px;color:#475569;">This OTP is valid for <strong>5 minutes</strong>. If you did not make this change, ignore this email.</p>
				<p style="margin:0;font-size:12px;color:#64748B;">Time: ' . $time . ' IST | IP: ' . htmlspecialchars($ip) . '</p>
			';

			if ($this->phpmailer_lib->sendMail($otpEmail, 'Settings Change OTP (' . $actionLabel . ') - Krishna Admin', $msg)) {
				echo json_encode(array(
					'status' => 'otp_required',
					'action_label' => $actionLabel,
					'msg' => '6-digit OTP sent to kal***@gmail.com to confirm ' . $actionLabel . '.'
				));
			} else {
				echo json_encode(array(
					'status' => 'error',
					'msg' => $this->volanlib->error('Failed to send verification OTP email. Please try again.')
				));
			}
			return false;
		}

		$savedOtp = (string)$this->session->userdata('settings_otp_code');
		$exp = (int)$this->session->userdata('settings_otp_exp');
		$attempts = (int)$this->session->userdata('settings_otp_attempts');

		if ($savedOtp === '' || time() > $exp) {
			$this->session->unset_userdata('settings_otp_code');
			echo json_encode(array(
				'status' => 'otp_error',
				'msg' => 'OTP expired. Please click Resend OTP.'
			));
			return false;
		}

		if ($attempts >= 5) {
			$this->session->unset_userdata('settings_otp_code');
			echo json_encode(array(
				'status' => 'otp_error',
				'msg' => 'Too many invalid attempts. Please click Resend OTP.'
			));
			return false;
		}

		if (!hash_equals($savedOtp, $enteredOtp)) {
			$this->session->set_userdata('settings_otp_attempts', $attempts + 1);
			echo json_encode(array(
				'status' => 'otp_error',
				'msg' => 'Invalid OTP. Please check your email and try again.'
			));
			return false;
		}

		$this->session->unset_userdata('settings_otp_code');
		$this->session->unset_userdata('settings_otp_exp');
		$this->session->unset_userdata('settings_otp_attempts');
		return true;
	}

}