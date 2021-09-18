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
  // $feegroup_result = $this->feetype_model->getFeeByInvoice();
  //$data['feetypeList'] = $this->feetype_model->getFeeCommulative();
  //$data['feetypeList'] = (array) $data['feetypeList'];
  //print_r($data['feetypeList']); exit;
  // $student = array();
  // if(isset($_POST['single_entry']))
  // {
  //   foreach ($data['feetypeList'] as $feetype)
  //   {
  //     //print_r($feetype); exit;
  //     $a = json_decode($feetype['amount_detail']);
      
  //     foreach($a as $record)
  //     {
  //       $record = (array) $record;
  //       if(!isset($student[$feetype['admission_no']][0])){
  //         $student[$feetype['admission_no']][0] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$record['amount'],'amount_fine'=>$record['amount_fine'],'amount_discount'=>$record['amount_discount']);
  //       }else{
  //         $student[$feetype['admission_no']][0]['amount'] += $record['amount'];
  //         $student[$feetype['admission_no']][0]['amount_fine'] += $record['amount_fine'];
  //         $student[$feetype['admission_no']][0]['amount_discount'] += $record['amount_discount'];
  //       }
  //     }
  //   }
  // }else{
  //   foreach ($data['feetypeList'] as $feetype) 
  //   {
  //     $a = json_decode($feetype['amount_detail']);
      
  //     foreach($a as $record)
  //     {
  //       $record = (array) $record;
  //       $student[$feetype['admission_no']][] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$record['amount'],'amount_fine'=>$record['amount_fine'],'amount_discount'=>$record['amount_discount']);
  //       }
  //   }
  // }
  
  //$single_student = array_keys($single_student);
  //print_r($student); exit; 
 // $data['feetypeList'] = $student;
  $data['classlist'] = $this->class_model->get();
  $data['sessionlist']  = $this->session_model->getAllSession();
  $data['feetypeListoption'] = $this->feetype_model->get();
  $data['sectionListoption'] = $this->section_model->get();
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
    $data['feetypeList'] = $this->feetype_model->getFeeCommulative($_GET['session_id'],$_GET['class_id'],$_GET['feetype_id'],$_GET['section_id']);
    //$data['feetypeList'] = (array) $data['feetypeList'];
    // print_r($data['feetypeList']);
    //  exit;
    $student_data=array();
    $student = array();
    if(!empty($data['feetypeList']))
    {
      $total_amount = 0;
      $total_amount_balance = 0;
      if(isset($_GET['single_entry']) && $_GET['single_entry']=="true")
      {
        foreach ($data['feetypeList'] as $feetype)
        {
          //print_r($feetype); exit;
          // if()
          if(isset($student[$feetype['admission_no']][0])){
            $total_amount_balance += $feetype['amount'];
          }
          else
          {
            $total_amount_balance = 0;
          }
           //print_r($total_amount_balance); exit;
          // $total_amount += $feetype['amount'];
          $a = json_decode($feetype['amount_detail'], true);
          //print_r($total_amount_balance); exit;
          // $total_amount_balance = $total_amount;
         
          if((is_array($a)) &&  (count($a)>0))
          {
            //print_r($a); 
            foreach($a as $record)
            {
              
              //$record = (array) $record;
              if(!isset($student[$feetype['admission_no']][0])){
                $total_amount_balance = $feetype['amount'];;
                $student[$feetype['admission_no']][0] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$total_amount_balance,'amount_dip'=>($record['amount']),'amount_discount'=>($record['amount_discount']),'balance'=>(($total_amount_balance-($record['amount']+$record['amount_discount']))));
                
              }else{
                // $total_amount_balance += $feetype['amount'];
                $student[$feetype['admission_no']][0]['amount'] = $total_amount_balance;
                $student[$feetype['admission_no']][0]['amount_dip'] += $record['amount'];
                $student[$feetype['admission_no']][0]['amount_discount'] += $record['amount_discount'];
                $student[$feetype['admission_no']][0]['balance'] = ($student[$feetype['admission_no']][0]['amount']- ($student[$feetype['admission_no']][0]['amount_dip']+$student[$feetype['admission_no']][0]['amount_discount']));
              }
              // $total_amount_balance = $total_amount_balance-1;
              // $total_amount -= ($record['amount_discount']);
              // echo "<pre>";
              // print_r($total_amount_balance); 
              // echo "</pre>";

            }
          }
          else
          {
            if(!isset($student[$feetype['admission_no']][0])){
              $total_amount_balance = $feetype['amount'];;
              $student[$feetype['admission_no']][0] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$total_amount_balance,'amount_dip'=>0,'amount_discount'=>0,'balance'=>(($total_amount_balance-(0))));
              
            }else{
              // $total_amount_balance += $feetype['amount'];
              $student[$feetype['admission_no']][0]['amount'] = $total_amount_balance;
              $student[$feetype['admission_no']][0]['amount_dip'] += 0;
              $student[$feetype['admission_no']][0]['amount_discount'] += 0;
              $student[$feetype['admission_no']][0]['balance'] = ($student[$feetype['admission_no']][0]['amount']- ($student[$feetype['admission_no']][0]['amount_dip']+$student[$feetype['admission_no']][0]['amount_discount']));
            }
          }
        }
        //exit;
      }else{
        //print_r($data['feetypeList']); exit;
        foreach ($data['feetypeList'] as $feetype) 
        {
          //print_r($feetype); exit;
          $total_amount += $feetype['amount'];
          $a = json_decode($feetype['amount_detail'],true);
          if((is_array($a)) &&  (count($a)>0))
          {
            foreach($a as $record)
            {
              $record = (array) $record;
              $student[$feetype['admission_no']][] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$record['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$total_amount,'amount_dip'=>($record['amount']),'amount_discount'=>($record['amount_discount']),'balance'=>($total_amount-($record['amount']+$record['amount_discount'])));
              $total_amount -= ($record['amount']+$record['amount_discount']);
            }
          }
          else{
              // $record = (array) $record;
              $student[$feetype['admission_no']][] = array('firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'fee_finalize'=>$feetype['fee_finalize'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$total_amount,'amount_dip'=>0,'amount_discount'=>0,'balance'=>($total_amount-0));
              $total_amount -= 0;
          }
          // $tttt = 
        }
        // print_r($total_amount); exit;
      }
    }
    // print_r($student); exit;
    if(!empty($student)){
      $i=1;
      foreach ($student as $feetype) {
          //$a = json_decode($feetype['amount_detail']);
          foreach($feetype as $record){
            $i;
            $student_data[] =  array($i,$record['firstname']." ".$record['lastname'], $record['father_name'],$record['session'],$record['class'],"N/A",$record['section'],$record['admission_date'],$record['type'],($record['fee_finalize']==0?"<span class=\"label label-danger\">Not Finalized</span>":"<span class=\"label label-success\">Finalized</span>"),$record['amount'],$record['amount_discount'],$record['amount_dip'],$record['balance']);
            $i++;
          }
      }
    }
  //print_r($student_data); exit;
  $output = array("data" => $student_data);
  echo json_encode($output);exit();
  }
 
}
?>
