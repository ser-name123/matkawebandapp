<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class QRimagecontroller extends MY_AdminController
{

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('adminlogin') == 0) {
            $allowed = array('login');
            if (!in_array($this->router->fetch_method(), $allowed)) {
                $myurl = base_url() . admin;
                redirect($myurl);
            }
        }
    }

    public function sliderImagesManagement()
    {
        if ($this->session->userdata('adminlogin') == 1 && $this->session->userdata('admin_type') == 1) {
            $this->data['title'] = "QRCODE Image Managment";
            $this->data['banner_title'] = "QR Image Management";
            $this->data['banner_title2'] = "QR Image Management";
            $this->data['active_menu'] = 'qrcode_images_management';
            $this->data['QRcodeListTableFlag'] = 1;
            $this->middle = 'admin/qr';
            $this->layout();
        } else {
            $myurl = base_url() . admin;
            redirect($myurl);
        }
    }

    public function addSliderImage()
    {
        // $display_order = trim($this->input->post('display_order'));
        $file = '';
        $path = 'uploads/qrcode/';
        $allowed = array('jpeg', 'png', 'jpg');
        $filename = $_FILES['file']['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        $ext = strtolower($ext);
        if (!in_array($ext, $allowed)) {
            $data['status'] = 'error';
            $data['msg'] = $this->volanlib->error('Allow Only.jpeg,.jpg,.png');
        } else {
            $file = $this->volanimage->upload_image($path, $_FILES['file']);
            $sliderdata = array(
                'qrcode_image' => $file,
                // 'display_order' => $display_order,
                'insert_date' => $this->insert_date
            );


            $this->Adminbmodel->insertData($sliderdata, $this->tb54);
            $data['status'] = 'success';
            $data['msg'] = $this->volanlib->success('QRcode Image successfully added');
        }

        echo json_encode($data);
    }

    public function sliderImagesListGridData()
    {
        $columns = array(
            0 => 'image_id',
            1 => 'qrcode_image',
            2 => 'insert_date',
            3 => 'status',
            4 => 'image_id'
        );

        $limit = $this->input->post('length');
        $start = $this->input->post('start');
        $order = $columns[$this->input->post('order')[0]['column']];
        $dir = $this->input->post('order')[0]['dir'];

        $sql = "SELECT image_id,qrcode_image,status,date_format(insert_date,'%d %b %Y %r') as insert_date";
        $sql .= " FROM " . $this->tb54 . " WHERE 1=1";

        $totalData = $this->Adminamodel->data_search_count($sql);
        $totalFiltered = $totalData;

        if (!empty($this->input->post('search')['value'])) {
            $search = $this->input->post('search')['value'];
            // $sql .= " AND (display_order LIKE '" . $search . "%' ";
            $sql .= " OR insert_date LIKE '" . $search . "%' )";

            $tb_data =  $this->Adminamodel->data_search($sql);
            $totalFiltered = $this->Adminamodel->data_search_count($sql);
        } else {
            $sql .= " ORDER BY " . $order . "   " . $dir . "  LIMIT " . $start . " ," . $limit . "   ";
            $tb_data =  $this->Adminamodel->data_search($sql);
        }

        $i = $start + 1;
        $data = array();
        if (!empty($tb_data)) {
            foreach ($tb_data as $rs) {
                $nestedData = array();

                $nestedData['#'] = $i;
                $qrcode_image = 'N/A';
                if ($rs->qrcode_image != "") {
                    $qrcode_image = '<a class="item" target="_BLANK" href="' . base_url() . 'uploads/qrcode/' . $rs->qrcode_image . '" data-original-title="" title=""><img  width="200" class="icons" src="' . base_url() . 'uploads/qrcode/' . $rs->qrcode_image . '"></a>';
                }

                $nestedData['qrcode_image'] = $qrcode_image;
                // $nestedData['display_order'] = $rs->display_order;
                $nestedData['insert_date'] = $rs->insert_date;
                $nestedData['status'] = $rs->status;
                $nestedData['image_id'] = $rs->image_id;
                if ($rs->status == 1) {
                    $nestedData['display_status'] = '<div id="status_show' . $rs->image_id . '"><badge class="badge badge-success">Active</badge></div>';
                } else {
                    $nestedData['display_status'] = '<div id="status_show' . $rs->image_id . '"><badge class="badge badge-danger">Inactive</badge></div>';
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

    public function deleteImage()
    {
        $image_id = $this->input->post('id');
        $where = array('image_id' => $image_id);
        $result = $this->Adminamodel->get_data($this->tb54, $where);
        $qrcode_image = $result[0]->qrcode_image;
        if ($qrcode_image) {
            unlink("uploads/qrcode/" . $qrcode_image);
        }
        $this->Admindmodel->delete($this->tb54, $where);
        $data['status'] = "success";
        $data['msg'] = $this->volanlib->success('QRcode Successfully Deleted');
        echo json_encode($data);
    }
}