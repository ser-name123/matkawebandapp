<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Noticecontroller extends MY_AdminController {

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
	
	//dashboard for admin
    public function noticeManagement()
	{
		if($this->session->userdata('adminlogin') == 1)
		{
			$this->load->helper('firebase');
			$this->data['title'] = "Notice Managment";
			$this->data['banner_title'] = "Notice Managment";
			$this->data['banner_title2'] = "Notice Managment";
			$this->data['active_menu'] = 'notice_management';
			$this->data['noticeListTableFlag'] = 1;
			$this->data['fcm_configured'] = (fcm_load_service_account() !== null);
			$this->middle = 'admin/l'; 
			$this->layout();
		}
		else {
			$myurl = base_url() .admin;
			redirect($myurl);
		}
    }
	
	public function addNotice()
	{
		$notice_id = trim($this->input->post('notice_id'));
		$notice_title = trim($this->input->post('notice_title'));
		$description = trim($this->input->post('description'));
		$notice_date = trim($this->input->post('notice_date'));
		
		$formatted_title = ucwords($notice_title);
		$noticedata = array(
			'notice_title' => $formatted_title,
			'notice_msg' => $description,
			'notice_date' => date("Y-m-d",strtotime($notice_date)),
			'insert_date'=>$this->insert_date
			);
		
		if($notice_id == '')
		{		
			$this->Adminbmodel->insertData($noticedata,$this->tb12);

			// Automatically broadcast Push Notification to all Android app users + in-app bell list
			$this->load->helper('firebase');
			$fcmRes = send_fcm_to_topic('all_users', $formatted_title, $description, array(
				'type' => 'notice'
			));

			$now = date('Y-m-d H:i:s');
			$fullMsg = $formatted_title . ' - ' . $description;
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
				$this->db->insert_batch('tb_user_notification', $batch);
			}

			$data['status'] = 'success';
			if (!empty($fcmRes['ok'])) {
				$data['msg'] = $this->volanlib->success('Notice added & Push Notification sent to all users!');
			} else {
				$data['msg'] = $this->volanlib->success('Notice added (push skipped: Firebase key not configured).');
			}
		}else {
			$where = array('notice_id'=>$notice_id);
			$this->Admincmodel->update_where($this->tb12,$noticedata,$where);
			$data['status'] = 'update';
			$data['msg'] = $this->volanlib->success('Notice updated successfully.');
		}
		echo json_encode($data);
	}
	
	public function editNotice()
	{
		if($this->session->userdata('adminlogin') != 0)
		{
			$notice_id = $this->uri->segment(3);
			$where = array ('notice_id' => $notice_id);
			$result = $this->Adminamodel->get_data($this->tb12,$where);
			foreach($result as $rs)
			{
				$this->data['notice_id'] = $rs->notice_id;
				$this->data['notice_title'] = $rs->notice_title;
				$this->data['notice_msg'] = $rs->notice_msg;
				$this->data['notice_date'] = $rs->notice_date;
			}
			$this->load->view('admin/m',$this->data);
		}
		else {
			$myurl = base_url() .admin.'/dashboard';
			redirect($myurl);
		}
	}
	
	public function noticeListGridData()
	{
		$columns = array( 
			0 => 'notice_id',
			1 => 'notice_title',
			2 => 'notice_msg',
			3 => 'notice_date',
			4 => 'status',
			5 => 'notice_id'
		);
		
		$limit = $this->input->post('length');
		$start = $this->input->post('start');
		$order = $columns[$this->input->post('order')[0]['column']];
		$dir = $this->input->post('order')[0]['dir'];
		
		$sql = "SELECT notice_title,notice_msg,status,date_format(notice_date,'%d %b %Y') as notice_date,notice_id";
		$sql.=" FROM ".$this->tb12." WHERE 1=1";
		
		$totalData = $this->Adminamodel->data_search_count($sql);	
		$totalFiltered = $totalData;
		
		if(!empty($this->input->post('search')['value'])){
			$search = $this->input->post('search')['value'];
			$sql.= " AND (notice_title LIKE '".$search."%' ";
			$sql.=" OR notice_date LIKE '".$search."%' )";
				
			$tb_data =  $this->Adminamodel->data_search($sql);
			$totalFiltered = $this->Adminamodel->data_search_count($sql);
		}else{
			$sql.=" ORDER BY ". $order."   ".$dir."  LIMIT ".$start." ,".$limit."   ";
			$tb_data =  $this->Adminamodel->data_search($sql);
		}
		
		$i=$start+1;
		$data = array();
		if(!empty($tb_data))
		{
			foreach($tb_data as $rs )
			{
				$nestedData = array();
				
				$nestedData['#'] = $i;
				$nestedData['notice_title'] = $rs->notice_title;
				$nestedData['content'] = $rs->notice_msg;
				$nestedData['notice_date'] = $rs->notice_date;
				$nestedData['status'] = $rs->status;
				$nestedData['notice_id'] = $rs->notice_id;
				if($rs->status==1)
				{
					$nestedData['display_status'] = '<div id="status_show'.$rs->notice_id.'"><badge class="badge badge-success">Active</badge></div>';
				}
				else
				{
					$nestedData['display_status'] = '<div id="status_show'.$rs->notice_id.'"><badge class="badge badge-danger">Inactive</badge></div>';
				}
				$data[] = $nestedData;
				$i++;
			}
		}
		$json_data = array(
					"draw"            => intval($this->input->post('draw')),  
					"recordsTotal"    => intval($totalData),  
					"recordsFiltered" => intval($totalFiltered), 
					"data"            => $data   
					);
			
		echo json_encode($json_data); 
	}			
	public function sendNotification()	
	{		
		if($this->session->userdata('adminlogin') == 1)		
		{			
			$this->data['title'] = "Send Notification";	
			$this->data['banner_title'] = "Send Notification";
			$this->data['banner_title2'] = "Send Notification";		
			$this->data['active_menu'] = 'notice_management';		
			$where = array ('notification_status' => 1);			
			$by='user_name';		
			$result = $this->Adminamodel->get_data_latest_where_asc($this->tb3,$by,$where);	
			$this->load->helper('firebase');
			$this->data['user_result'] = $result;		
			$this->data['fcm_configured'] = (fcm_load_service_account() !== null);
			$this->middle = 'admin/n1'; 		
			$this->layout();		
		}
		else 
		{			
			$myurl = base_url() .admin;			
			redirect($myurl);		
		}    
	}
	
	
// 	public function userSendNotification()
//     {
//         if ($this->session->userdata('adminlogin') == 0) {
//             echo json_encode([
//                 'status' => 'error',
//                 'msg' => 'Unauthorized'
//             ]);
//             return;
//         }
    
//         $user_id = $this->input->post('user_id');
//         $notice_title = $this->input->post('notice_title');
//         $notification_content = $this->input->post('notification_content');
    
//         if ($user_id == 'all') {
//             $where = ['notification_status' => 1];
//         } else {
//             $where = [
//                 'user_id' => $user_id,
//                 'notification_status' => 1
//             ];
//         }
    
//         $users = $this->Adminamodel->get_data($this->tb3, $where);
    
//         if (count($users) < 1) {
//             echo json_encode([
//                 'status' => 'error',
//                 'msg' => 'No user found'
//             ]);
//             return;
//         }
    
//         $sent = 0;
//         $failed = 0;
    
//         foreach ($users as $u) {
    
//             // 🔑 FCM token from tb_user
//             if (empty($u->fcm_token)) {
//                 $failed++;
//                 continue;
//             }
    
//             send_fcm_to_token(
//                 $u->fcm_token,
//                 $notice_title,
//                 $notification_content,
//                 [
//                     'type' => 'notice',
//                     'user_id' => $u->user_id
//                 ]
//             );
    
//             $sent++;
//         }
    
//         echo json_encode([
//             'status' => 'success',
//             'msg' => "Notification sent to {$sent} users, failed {$failed}"
//         ]);
//     }
    

	
	public function userSendNotification()	
	{		
		if($this->session->userdata('adminlogin') != 0)		
		{			
			$this->load->helper('firebase');
			$user_id = trim((string)$this->input->post('user_id'));			
			$notice_title = trim((string)$this->input->post('notice_title'));			
			$notification_content = trim((string)$this->input->post('notification_content'));						

			if ($notice_title === '' || $notification_content === '') {
				echo json_encode(array(
					'status' => 'error',
					'msg' => $this->volanlib->error('Please enter both title and message.')
				));
				return;
			}

			$now = date('Y-m-d H:i:s');
			$fullMsg = $notice_title . ' - ' . $notification_content;

			if ($user_id === 'all' || $user_id === '') {
				// 1. Broadcast via FCM HTTP v1 topic "all_users" (instant delivery to all Android devices)
				$fcmRes = send_fcm_to_topic('all_users', $notice_title, $notification_content, array(
					'type' => 'broadcast'
				));

				// 2. Also save into in-app notification list for active users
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
					$this->db->insert_batch('tb_user_notification', $batch);
				}

				if (!empty($fcmRes['ok'])) {
					$data['status'] = 'success';
					$data['msg'] = $this->volanlib->success('Broadcast notification sent successfully to all users.');
				} else {
					$err = isset($fcmRes['error']) ? $fcmRes['error'] : 'FCM send failed';
					$data['status'] = 'error';
					$data['msg'] = $this->volanlib->error('Notification error: ' . $err);
				}
			} else {
				// Send to single user via FCM token + save to in-app notifications
				$user = $this->db->select('user_id, user_name, fcm_token')->where('user_id', $user_id)->get($this->tb3)->row();
				if (!$user) {
					$data['status'] = 'error';
					$data['msg'] = $this->volanlib->error('User not found.');
				} else {
					$this->db->insert('tb_user_notification', array(
						'user_id' => (int)$user->user_id,
						'bid_tx_id' => '',
						'msg' => $fullMsg,
						'insert_date' => $now,
						'open_result_token' => '',
						'close_result_token' => ''
					));

					if (!empty($user->fcm_token)) {
						$fcmRes = send_fcm_to_user($user->fcm_token, $notice_title, $notification_content, array(
							'type' => 'direct',
							'user_id' => (string)$user->user_id
						));
						if (!empty($fcmRes['ok'])) {
							$data['status'] = 'success';
							$data['msg'] = $this->volanlib->success('Notification sent successfully to ' . $user->user_name . '.');
						} else {
							$data['status'] = 'error';
							$data['msg'] = $this->volanlib->error('Saved in app, but push failed for ' . $user->user_name . '.');
						}
					} else {
						$data['status'] = 'success';
						$data['msg'] = $this->volanlib->success('Saved in-app notification for ' . $user->user_name . ' (user has not opened new app yet for push token).');
					}
				}
			}

			echo json_encode($data);		
		}	
	}			

	public function uploadFirebaseKey()
	{
		if ($this->session->userdata('adminlogin') != 1) {
			redirect(base_url() . admin);
			return;
		}

		$backUrl = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : (base_url() . admin . '/notice-management');

		if (empty($_FILES['firebase_json']['tmp_name'])) {
			$this->session->set_flashdata('fcm_upload_error', 'Please select the firebase-service-account.json file.');
			redirect($backUrl);
			return;
		}

		$raw = @file_get_contents($_FILES['firebase_json']['tmp_name']);
		$decoded = json_decode($raw, true);
		if (!is_array($decoded) || empty($decoded['project_id']) || empty($decoded['private_key']) || empty($decoded['client_email'])) {
			$this->session->set_flashdata('fcm_upload_error', 'Invalid Firebase Service Account JSON file.');
			redirect($backUrl);
			return;
		}

		$this->load->helper('firebase');
		if (!fcm_save_service_account($raw)) {
			$this->session->set_flashdata('fcm_upload_error', 'Could not save Firebase key to database.');
			redirect($backUrl);
			return;
		}

		$this->session->set_flashdata('fcm_upload_success', 'Firebase Push Key saved and connected (' . htmlspecialchars($decoded['project_id']) . ')!');
		redirect($backUrl);
	}
}