<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class CommulativeReport extends Admin_Controller {

    function __construct() {
        parent::__construct();
          }

    function unauthorized() {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('unauthorized', $data);
        $this->load->view('layout/footer', $data);
    }
 
  function index($offset=0){
  $this->session->set_userdata('top_menu', 'Reports');
  $this->session->set_userdata('sub_menu', 'admin/CommulativeReport');
  $data['title'] = 'Commulative Report';
  $data['title_list'] = 'Commulative Report';
//   $listaudit = $this->audit_model->get();
 
//     $config['total_rows'] = $this->audit_model->count();
// //echo $this->uri->segment(4);die;

//   $config['base_url'] = base_url()."admin/audit/index";
//   $config['per_page'] = 100;
//   $config['uri_segment'] = '4';
 
//   $config['full_tag_open'] = '<div class="pagination"><ul>';
//   $config['full_tag_close'] = '</ul></div>';
 
//   $config['first_link'] = '« First';
//   $config['first_tag_open'] = '<li class="prev page">';
//   $config['first_tag_close'] = '</li>';
 
//   $config['last_link'] = 'Last »';
//   $config['last_tag_open'] = '<li class="next page">';
//   $config['last_tag_close'] = '</li>';
 
//   $config['next_link'] = 'Next →';
//   $config['next_tag_open'] = '<li class="next page">';
//   $config['next_tag_close'] = '</li>';
 
//   $config['prev_link'] = '← Previous';
//   $config['prev_tag_open'] = '<li class="prev page">';
//   $config['prev_tag_close'] = '</li>';
 
//   $config['cur_tag_open'] = '<li ><a href="" class="active">';
//   $config['cur_tag_close'] = '</a></li>';
 
//   $config['num_tag_open'] = '<li class="page">';
//   $config['num_tag_close'] = '</li>';
 

//   $this->pagination->initialize($config);
  // $feegroup_result = $this->feetype_model->getFeeByInvoice();
  $data['feetypeList'] = $this->feetype_model->getFeeCommulative();
  $data['classlist'] = $this->class_model->get();
  $data['sessionlist'] 	= $this->session_model->get();
  $data['feetypeListoption'] = $this->feetype_model->get();
  $query = $this->audit_model->get(100,$this->uri->segment(4));
 // echo $this->db->last_query();die;
  $data['resultlist'] = $query;
$this->load->view('layout/header');
$this->load->view('admin/commulative/index', $data);
$this->load->view('layout/footer');
  }
    

}

?>