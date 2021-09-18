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
  //$data['feetypeList'] = (array) $data['feetypeList'];
  //print_r($data['feetypeList']); exit;
  $student = array();
  if(isset($_POST['single_entry']))
  {
    foreach ($data['feetypeList'] as $feetype)
    {
      //print_r($feetype); exit;
      $a = json_decode($feetype['amount_detail']);
      
      foreach($a as $record)
      {
        $record = (array) $record;
        if(!isset($student[$feetype['admission_no']][0])){
          $student[$feetype['admission_no']][0] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$record['amount'],'amount_fine'=>$record['amount_fine'],'amount_discount'=>$record['amount_discount']);
        }else{
          $student[$feetype['admission_no']][0]['amount'] += $record['amount'];
          $student[$feetype['admission_no']][0]['amount_fine'] += $record['amount_fine'];
          $student[$feetype['admission_no']][0]['amount_discount'] += $record['amount_discount'];
        }
      }
    }
  }else{
    foreach ($data['feetypeList'] as $feetype) 
    {
      $a = json_decode($feetype['amount_detail']);
      
      foreach($a as $record)
      {
        $record = (array) $record;
        $student[$feetype['admission_no']][] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$record['amount'],'amount_fine'=>$record['amount_fine'],'amount_discount'=>$record['amount_discount']);
        }
    }
  }
  
  //$single_student = array_keys($single_student);
  //print_r($student); exit; 
  $data['feetypeList'] = $student;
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

  public function ajaxCommulativeData()
  {
    //print_r($_GET); exit;
    $data['feetypeList'] = $this->feetype_model->getFeeCommulative();
    //$data['feetypeList'] = (array) $data['feetypeList'];
    //print_r($data['feetypeList']); exit;
    $student = array();
    if(isset($_GET['single_entry']) && $_GET['single_entry']=="true")
    {
      foreach ($data['feetypeList'] as $feetype)
      {
        //print_r($feetype); exit;
        $a = json_decode($feetype['amount_detail']);
        
        foreach($a as $record)
        {
          $record = (array) $record;
          if(!isset($student[$feetype['admission_no']][0])){
            $student[$feetype['admission_no']][0] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$record['amount'],'amount_fine'=>$record['amount_fine'],'amount_discount'=>$record['amount_discount']);
          }else{
            $student[$feetype['admission_no']][0]['amount'] += $record['amount'];
            $student[$feetype['admission_no']][0]['amount_fine'] += $record['amount_fine'];
            $student[$feetype['admission_no']][0]['amount_discount'] += $record['amount_discount'];
          }
        }
      }
    }else{
      foreach ($data['feetypeList'] as $feetype) 
      {
        $a = json_decode($feetype['amount_detail']);
        
        foreach($a as $record)
        {
          $record = (array) $record;
          $student[$feetype['admission_no']][] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$record['amount'],'amount_fine'=>$record['amount_fine'],'amount_discount'=>$record['amount_discount']);
          }
      }
    }
    $student_data=array();
    if($student){
      $i=1;
      foreach ($student as $feetype) {
          //$a = json_decode($feetype['amount_detail']);
          foreach($feetype as $record){
            $i;
            $student_data[] =  array($i,$record['firstname']." " .$record['lastname'], $record['father_name'],$record['session'],$record['class'],"N/A",$record['section'],$record['admission_date'],$record['type'],$record['fee_finalize'],$record['amount_discount'],$record['amount_fine'],$record['amount']);
            $i++;
          }
      }
    }
  $output = array("data" => $student_data);
  echo json_encode($output);exit();
  }
 
}
?>