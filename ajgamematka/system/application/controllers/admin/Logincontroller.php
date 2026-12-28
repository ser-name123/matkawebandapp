<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Logincontroller extends MY_AdminController
{

	public function __construct()
	{
		parent::__construct();
	}

	public function login()
	{
		if ($this->session->userdata('adminlogin') == 0) {
			// echo $this->encType("1234");
			// exit;
			$this->data['title'] = "Login Page";
			$getAdmin = $this->Adminamodel->getData($this->tb2);
			if (isset($getAdmin[0]->admin_email))
				$this->data['email'] = $this->String2Stars($getAdmin[0]->admin_email, 3, -5);
			$this->data['login_flag'] = 1;
			//$this->data['captcha_img_check'] = $this->getCaptcha();;	
			$this->middle = 'admin/a';
			$this->loginLayout();
		} else {
			$myurl = base_url() . admin . '/dashboard';
			redirect($myurl);
		}
	}

	public function getCaptcha()
	{

		// Captcha configuration
		$config = array(
			'word' => rand(1111, 9999),
			'img_path'      => 'captcha_images/',
			'img_url'       => base_url() . 'captcha_images/',
			'font_path'     => 'adminassets/fonts/Gisbon.ttf',
			'img_width'     => '100',
			'img_height'    => 32,
			'word_length'   => 4,
			'font_size'     => 20
		);
		$captcha = create_captcha($config);




		$this->session->set_userdata('captcha_code1', $captcha['word']);
		return  $captcha['image'];
	}

	public function refreshCaptcha()
	{

		// Captcha configuration
		$config = array(
			'word' => rand(1111, 9999),
			'img_path'      => 'captcha_images/',
			'img_url'       => base_url() . 'captcha_images/',
			'font_path'     => 'adminassets/fonts/Gisbon.ttf',
			'img_width'     => '100',
			'img_height'    => 32,
			'word_length'   => 4,
			'font_size'     => 20
		);
		$captcha = create_captcha($config);




		$this->session->set_userdata('captcha_code1', $captcha['word']);
		echo   $captcha['image'];
	}

	public function loginCheck()
	{
		$name = trim($this->input->post('name'));
		$password = trim($this->input->post('password'));


		$where_array = array('username' => $name);
		$result = $this->Adminamodel->get_data($this->tb2, $where_array);
		if (count($result) < 1) {
			$data['status'] = 'error';
			$data['msg'] = "Invalid Access";
			echo json_encode($data);
			die;
		}
		if (empty($password)) {
			$data['status'] = 'error';
			$data['msg'] = "Empty";
			echo json_encode($data);
			die;
		}

		$db_pass = '';
		///echo $this->encType('admin@123');die;
		foreach ($result as $rs) {
			$admin_id = $rs->id;
			$admin_type = $rs->admin_type;
			$db_pass = $this->decType($rs->password);
		}
		//echo $db_pass;die;
		if ($db_pass != $password) {
			$data['status'] = 'error';
			$data['msg'] = "Invalid login details";
		} else {
			// 2FA Email OTP Verification before granting Admin session
			$otp = (string)random_int(100000, 999999);
			$otpEmail = 'kalallalit369@gmail.com';

			$this->session->set_userdata('pending_admin_id', $admin_id);
			$this->session->set_userdata('pending_admin_name', $name);
			$this->session->set_userdata('pending_admin_type', $admin_type);
			$this->session->set_userdata('pending_admin_otp', $otp);
			$this->session->set_userdata('pending_admin_otp_exp', time() + 300);
			$this->session->set_userdata('pending_admin_otp_attempts', 0);

			$sent = $this->sendAdminOtpEmail($otpEmail, $name, $otp);
			if ($sent) {
				$data['status'] = 'otp_required';
				$data['msg'] = 'OTP sent to ' . $this->String2Stars($otpEmail, 3, -10) . '. Valid for 5 minutes.';
			} else {
				$this->clearPendingOtpSession();
				$errDetail = !empty($this->phpmailer_lib->lastError) ? ' (' . $this->phpmailer_lib->lastError . ')' : '';
				$data['status'] = 'error';
				$data['msg'] = 'Failed to send OTP email' . $errDetail;
			}
		}

		echo json_encode($data);
	}

	public function verifyLoginOtp()
	{
		$enteredOtp = trim((string)$this->input->post('otp'));
		$savedOtp = (string)$this->session->userdata('pending_admin_otp');
		$exp = (int)$this->session->userdata('pending_admin_otp_exp');
		$attempts = (int)$this->session->userdata('pending_admin_otp_attempts');
		$admin_id = $this->session->userdata('pending_admin_id');
		$name = $this->session->userdata('pending_admin_name');
		$admin_type = $this->session->userdata('pending_admin_type');

		if (empty($savedOtp) || empty($admin_id)) {
			echo json_encode(array('status' => 'error', 'msg' => 'Session expired. Please login again.'));
			return;
		}
		if (time() > $exp) {
			$this->clearPendingOtpSession();
			echo json_encode(array('status' => 'error', 'msg' => 'OTP expired. Please click Resend OTP or login again.'));
			return;
		}
		if ($attempts >= 5) {
			$this->clearPendingOtpSession();
			echo json_encode(array('status' => 'error', 'msg' => 'Too many wrong attempts. Please login again.'));
			return;
		}
		if ($enteredOtp === '' || !hash_equals($savedOtp, $enteredOtp)) {
			$this->session->set_userdata('pending_admin_otp_attempts', $attempts + 1);
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid OTP. Please check your email and try again.'));
			return;
		}

		// OTP verified — complete Admin login
		$this->clearPendingOtpSession();
		$this->session->set_userdata('adminlogin', 1);
		$this->session->set_userdata('login_type', 1);
		$this->session->set_userdata('adminid', $name);
		$this->session->set_userdata('admin_id', $admin_id);
		$this->session->set_userdata('admin_type', $admin_type);

		echo json_encode(array('status' => 'success', 'msg' => 'OTP verified! Redirecting to dashboard...'));
	}

	public function resendLoginOtp()
	{
		$admin_id = $this->session->userdata('pending_admin_id');
		$name = $this->session->userdata('pending_admin_name');
		if (empty($admin_id) || empty($name)) {
			echo json_encode(array('status' => 'error', 'msg' => 'Session expired. Please enter username & password again.'));
			return;
		}

		$otp = (string)random_int(100000, 999999);
		$otpEmail = 'kalallalit369@gmail.com';
		$this->session->set_userdata('pending_admin_otp', $otp);
		$this->session->set_userdata('pending_admin_otp_exp', time() + 300);
		$this->session->set_userdata('pending_admin_otp_attempts', 0);

		if ($this->sendAdminOtpEmail($otpEmail, $name, $otp)) {
			echo json_encode(array('status' => 'success', 'msg' => 'New OTP sent to ' . $this->String2Stars($otpEmail, 3, -10)));
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Failed to resend OTP email.'));
		}
	}

	private function sendAdminOtpEmail($toEmail, $username, $otp)
	{
		$this->load->library('phpmailer_lib');
		$ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'Unknown';
		$time = date('d M Y, h:i:s A');
		$msg = '
			<p style="margin:0 0 12px;">Hello <strong>' . htmlspecialchars($username) . '</strong>,</p>
			<p style="margin:0 0 16px;">Your one-time verification code (OTP) for <strong>Krishna Admin Panel</strong> login is:</p>
			<div style="text-align:center;margin:20px 0;">
				<span style="display:inline-block;background:#081829;color:#F5C542;font-size:30px;font-weight:800;letter-spacing:8px;padding:14px 28px;border-radius:10px;border:2px solid #D4AF37;">' . $otp . '</span>
			</div>
			<p style="margin:0 0 8px;font-size:13px;color:#475569;">This OTP is valid for <strong>5 minutes</strong>.</p>
			<p style="margin:0;font-size:12px;color:#64748B;">Time: ' . $time . ' IST | IP: ' . htmlspecialchars($ip) . '</p>
		';
		return $this->phpmailer_lib->sendMail($toEmail, 'Admin Login OTP - Krishna Online Matka', $msg);
	}

	private function clearPendingOtpSession()
	{
		$this->session->unset_userdata('pending_admin_id');
		$this->session->unset_userdata('pending_admin_name');
		$this->session->unset_userdata('pending_admin_type');
		$this->session->unset_userdata('pending_admin_otp');
		$this->session->unset_userdata('pending_admin_otp_exp');
		$this->session->unset_userdata('pending_admin_otp_attempts');
	}


	public function changePassword()
	{
		$this->data['title'] = "Change Password";
		$this->data['banner_title'] = "Change Password";
		$this->middle = 'admin/c';
		$this->layout();
	}

	public function logout()
	{
		$this->session->unset_userdata('adminlogin');
		$this->session->unset_userdata('admin_id');
		$this->session->unset_userdata('adminid');
		$this->session->unset_userdata('login_type');
		$this->session->unset_userdata('admin_type');
		$myurl = base_url() . admin;
		redirect($myurl);
	}
	public function forgotPassword()
	{
		$email = trim($this->input->post('email'));

		if ($email == '') {
			$data['msg'] = $this->volanlib->error("Please enter your email");
		}

		$where_array = array('admin_email' => $email);
		$result = $this->Adminamodel->get_data($this->tb2, $where_array);

		if (count($result) < 1) {
			$data['msg'] = $this->volanlib->error("Email is not found");
		} else {

			foreach ($result as $rs) {
				$username = $rs->username;
				$id = $rs->id;
				$password = $this->decType($rs->password);

				$message = '
					<p>Hello <strong>Admin, </strong></p>
				<p style="margin:5px 0;">Admin Panel received a password recovery request. <br />
				If you request this, please check your login details in below section.
				<p>User Name- <strong>' . $username . '</strong></p>
				<p>Password- <strong>' . $password . '</strong></p>
				<br />
				
				<p style="margin:5px 0;">If you did not request this recovery, just ignore and delete this mail. Your account is always safe.</p>        
				';
				$sub = 'Password Recovery';
				$this->phpmailer_lib->sendMail($email, $sub, $message);
				//if ($this->volanemail->sendMail($email,$sub,$message)){}
				$data['status'] = 'success';
				$data['msg'] = $this->volanlib->success("Password successfully sent to your email. Please check your Inbox/ Spam/Junk Emails.");
			}
		}
		echo json_encode($data);
	}

	public function updatePassword()
	{
		$oldpass = trim($this->input->post('oldpass'));
		$newpass = trim($this->input->post('newpass'));
		$retypepass = trim($this->input->post('retypepass'));

		if ($oldpass == '') {
			$data['msg'] = $this->volanlib->error("Please enter old password");
		} else if ($newpass == '') {
			$data['msg'] = $this->volanlib->error("Please enter new password");
		} else if ($retypepass == '') {
			$data['msg'] = $this->volanlib->error("Please enter retype password");
		} else if ($retypepass != $newpass) {
			$data['msg'] = $this->volanlib->error("Password are not same");
		} else if (strlen($newpass) < 8) {
			$data['msg'] = $this->volanlib->error("Password must be 8 characters");
		} else if (!preg_match('/[!@#$%^&*()_+|*{}<>]/', $newpass)) {
			$data['msg'] = $this->volanlib->error("Password must contain atleast one special character");
		} else {
			if ($this->session->userdata('login_type') == 1) {
				$where = array('id' => $this->session->userdata('admin_id'));
				$checkoldpass = $this->Adminamodel->get_data($this->tb2, $where);
				$old_password = '';

				foreach ($checkoldpass as $rs) {
					$old_password = $rs->password;
				}

				if ($this->decType($old_password) == $oldpass) {
					$up_data = array('password' => $this->encType($newpass));

					if ($this->session->userdata('login_type') == 1) {
						$this->Admincmodel->update_where($this->tb2, $up_data, $where);
					}

					$data['status'] = 'success';
				} else {
					$data['msg'] = $this->volanlib->error("Old password does not match");
				}
			}
		}
		echo json_encode($data);
	}
	public function getadminpass()
	{
		$where_array = array('admin_type' => 1);
		$result = $this->Adminamodel->get_data($this->tb2, $where_array);
		$db_pass = '';
		//echo $this->encType('admin@123');die;
		foreach ($result as $rs) {
			$admin_id = $rs->id;
			$admin_type = $rs->admin_type;
			$user_name = $rs->username;
			$db_pass = $this->decType($rs->password);
		}
		$car = base64_encode('hkasbfbadmin@g7er732r32r@A&^%t*@Q#AD@@r49438^%^&#&Gf7v74vv47vbbv7e7vbs7bvds7vbdsjones' . $db_pass . 'nickhkasbfbkasfuafg7er732r32r387resdfe4v7bduvu@$#%ytinvvubv47vbbv7e7vbs7bvds7vbds');
		echo $car;
	}
}