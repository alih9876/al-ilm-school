<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class CommulativeReport extends Admin_Controller {

  public $total_amount1=0;
  public $total_amount2=0;
  public $c;

  function __construct() {
    parent::__construct();
  
  }


  

  function unauthorized() {
    $data = array();
    $this->load->view('layout/header', $data);
    $this->load->view('unauthorized', $data);
    $this->load->view('layout/footer', $data);
  }



















  
  /////////////////////////////////////////////////////////////////////
  //////////////////////////////////////////////////////////////////////
  function index($offset=0){

    if (!$this->rbac->hasPrivilege('commulative_report', 'can_view')) {
      access_denied();
  }
    $this->session->set_userdata('top_menu', 'Reports');
    $this->session->set_userdata('sub_menu', 'wadmin/CommulativeReport');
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

    if(isset($_POST)){
      $feetypes_id = $_POST['feetype_id'];
      $data['feetypes_id'] = $feetypes_id;
      // var_dump( $data['$feetypes_id']);
      // exit;
      $data['post'] = $_POST;
    }
 // echo $this->db->last_query();die;
    $data['resultlist'] = $query;
    $this->load->view('layout/header');
    $this->load->view('admin/commulative/index', $data);
    $this->load->view('layout/footer');
  }
/////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////




  /////////////////////////////////////////////////////////////////////
  //////////////////////////////////////////////////////////////////////
  function voucherCommulative($offset=0){

    if (!$this->rbac->hasPrivilege('commulative_report', 'can_view')) {
      access_denied();
  }
    $this->session->set_userdata('top_menu', 'Reports');
    $this->session->set_userdata('sub_menu', 'wadmin/CommulativeReport/voucherCommulative');
    $data['title'] = 'Vouchers Commulative Report';
    $data['title_list'] = 'Vouchers Commulative Report';

    $data['classlist'] = $this->class_model->get();
    $data['sessionlist']  = $this->session_model->getAllSession();
    $data['feetypeListoption'] = $this->feetype_model->get();
    $data['sectionListoption'] = $this->section_model->get();
    $query = $this->audit_model->get(100,$this->uri->segment(4));

    if(isset($_POST)){
      $feetypes_id = $_POST['feetype_id'];
      $data['feetypes_id'] = $feetypes_id;
    
      $data['post'] = $_POST;
    }
    $data['resultlist'] = $query;
    $this->load->view('layout/header');
    $this->load->view('admin/commulative/index_voucher', $data);
    $this->load->view('layout/footer');
  }
/////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////













public function ajaxCommulativeDataVoucher()
{

  // print_r("123");
  // exit;
  if (!$this->rbac->hasPrivilege('commulative_report', 'can_view')) {
    access_denied();
}


  $session1_id = $this->setting_model->getCurrentSession();

  // $data['feetypeList1']=  $this->feetype_model->getFeeByInvoice($session1_id);
  // $feetypeList = $this->feetype_model->getFeeCommulative($_GET['sessionid'],$_GET['class_id'],$_GET['feetype_id'],$_GET['section_id'],$_GET['is_active']);
  $feetypeList = $this->feetype_model->getFeeCommulativeVoucher($_GET['sessionid'],$_GET['month'],$_GET['class_id'],$_GET['feetype_id'],$_GET['section_id'],$_GET['is_active']);

  if(!empty($feetypeList))
  {
    foreach ($feetypeList as $feetype )
    {
      $fee_paid = 0;
      $fee_discount = 0;
      $fee_fine = 0;
      $Amount = $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
      $Fee_session_group_id = $feetype['fee_session_group_id'];
      $Student_session_id = $feetype['student_session_id'];
      $Fee_group_fee_type_id = $feetype['fee_groups_feetype_id'];
      $fee_deposits = json_decode($feetype['amount_detail'], true);
      if(!empty($fee_deposits)){
      foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {             
        $fee_paid = $fee_paid + $fee_deposits_value['amount'];
        $fee_discount = $fee_discount + $fee_deposits_value['amount_discount'];
        $fee_fine = $fee_fine + $fee_deposits_value['amount_fine'];
    }
  }

    if ($fee_discount+$fee_paid>$Amount) {
      $Amount=$fee_discount+$fee_paid;
      $amount_check= $feetype['student_amount'] == 0 ? 'Fee-Type-Amount' : 'Student-Master-Amount';
      if($amount_check == 'Student-Master-Amount'){
        $data = [
        'student_session_id' => $Student_session_id,
        'fee_session_group_id' => $Fee_session_group_id,
        'amount' => $Amount,
        ];
        // $this->studentfeemaster_model->update($data);
    }
    else{
        $data = [
            'id' => $Fee_group_fee_type_id,
            'amount' => $Amount,
            ];
        // $this->feegrouptype_model->add($data);
    }
    }
    }
  }
  // $data['feetypeList'] = $this->feetype_model->getFeeCommulative($_GET['sessionid'],$_GET['class_id'],$_GET['feetype_id'],$_GET['section_id'],$_GET['is_active']);
  $data['feetypeList'] = $this->feetype_model->getFeeCommulativeVoucher($_GET['sessionid'],$_GET['month'],$_GET['class_id'],$_GET['feetype_id'],$_GET['section_id'],$_GET['is_active']);
  //$data['feetypeList'] = (array) $data['feetypeList'];

 
  // $Feetype = $this->feetype_model->get($_GET['class_id']);
  if(isset($_GET['receipt_from']) && !empty($_GET['receipt_from']))
  {
   $receipt_from=$_GET['receipt_from']; 
 }


 if(isset($_GET['receipt_to']) && !empty($_GET['receipt_to']))
 {
   $receipt_to=$_GET['receipt_to']; 
 }


 $student_data=array();
 $student = array();

 if(!empty($data['feetypeList']))
 {
  $total_amount = 0;
  $total_amount_balance = 0;
  $std_session_id=0;
  // if(isset($_GET['single_entry']) && $_GET['single_entry']=="true")
  // {
 
    foreach ($data['feetypeList'] as $feetype )
    {
     
        $std_session_id=$feetype['std_session_id'];
      if(isset($student[$feetype['admission_no']][0])){
        // $total_amount_balance += $feetype['student_amount'];
        // $total_amount_balance += $feetype['student_amount'];
        $total_amount_balance += $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
     
      }
      else
      {
        $total_amount_balance = 0;
      }
    
      $a = json_decode($feetype['amount_detail'],true);
        // print_r($total_amount_balance); exit;
        // $total_amount_balance = $total_amount;
      
      if((is_array($a)) &&  (count($a)>0))
      {
      
        foreach($a as $record)
        {
      
        
          if(!isset($student[$feetype['admission_no']][0])){
            // $total_amount_balance = $feetype['student_amount'];
            $total_amount_balance = $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
         

             if($feetype['type']=="Previous Session Balance"){
              //  $total_amount_balance+=$record['student_amount'];
               $total_amount_balance += $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
             }
            // $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'phone_number'=>$feetype['guardian_phone'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$total_amount_balance,'amount_dip'=>($record['amount']),'amount_discount'=>($record['amount_discount']), 'net', $record['amount']-$record['amount_discount'], 'balance'=>(($total_amount_balance-($record['amount']+$record['amount_discount']))),'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
            $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'phone_number'=>$feetype['guardian_phone'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['feetype_type'],'amount'=>$feetype['total_actual_amount'] ? (int)$feetype['total_actual_amount'] : 0,
            'initial_payment'=>$feetype['initial_payment'] ? (int)$feetype['initial_payment'] : 0,'net'=>$feetype['total_after_initial_payment'] ? (int)$feetype['total_after_initial_payment'] : 0,'amount_dip'=>$feetype['total_paid_payment'] ? (int)$feetype['total_paid_payment'] : 0, 'balance'=>$feetype['total_remaining_after_paid'] ? (int)$feetype['total_remaining_after_paid'] : (int)$feetype['total_after_initial_payment'],'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
            
          }else{
         
            if($feetype['type']=="Previous Session Balance"){
              // $total_amount_balance+=$record['student_amount'];
              $total_amount_balance += $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
            }
              // $total_amount_balance += $feetype['amount'];
            $student[$feetype['admission_no']][0]['amount'] = $feetype['total_actual_amount'] ? (int)$feetype['total_actual_amount'] : 0;
            $student[$feetype['admission_no']][0]['initial_payment'] = $feetype['initial_payment'] ? (int)$feetype['initial_payment'] : 0;
            // $student[$feetype['admission_no']][0]['amount_dip'] += $record['amount'];
            $student[$feetype['admission_no']][0]['amount_dip'] = $feetype['total_paid_payment'] ? (int)$feetype['total_paid_payment'] : 0;
            // $student[$feetype['admission_no']][0]['amount_discount'] += $record['amount_discount'];
            // $student[$feetype['admission_no']][0]['net'] =  $student[$feetype['admission_no']][0]['amount']-$student[$feetype['admission_no']][0]['amount_discount'];
            $student[$feetype['admission_no']][0]['net'] =  $feetype['total_after_initial_payment'] ? (int)$feetype['total_after_initial_payment'] : 0;
            $student[$feetype['admission_no']][0]['balance'] = ($student[$feetype['admission_no']][0]['amount']- ($student[$feetype['admission_no']][0]['amount_dip']+$student[$feetype['admission_no']][0]['amount_discount']));
          }
       

        }
      }
      else
      {
      
        //  if($feetype['type']=="Previous Session Balance"){
        //   $total_amount_balance+=$e;
        //  }
   
        if(!isset($student[$feetype['admission_no']][0])){
          // $total_amount_balance = $feetype['student_amount'];
          $total_amount_balance = $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
          // $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'phone_number' => $feetype['guardian_phone'],'amount'=>$total_amount_balance,'amount_dip'=>0,'amount_discount'=>0,'balance'=>(($total_amount_balance-(0))),'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
          $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'phone_number' => $feetype['guardian_phone'],'amount'=>$feetype['total_actual_amount'] ? (int)$feetype['total_actual_amount'] : 0
          ,'initial_payment'=>$feetype['initial_payment'] ? (int)$feetype['initial_payment'] : 0,'net'=>$feetype['total_after_initial_payment'] ? (int)$feetype['total_after_initial_payment'] : 0,'amount_dip'=>$feetype['total_paid_payment'] ? (int)$feetype['total_paid_payment'] : 0,'balance'=>$feetype['total_remaining_after_paid'] ? (int)$feetype['total_remaining_after_paid'] : (int)$feetype['total_after_initial_payment'],'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
      
        }else{
        
            // $total_amount_balance += $feetype['amount'];
          $student[$feetype['admission_no']][0]['amount'] = $feetype['total_actual_amount'] ? (int)$feetype['total_actual_amount'] : 0;
          $student[$feetype['admission_no']][0]['initial_payment'] = $feetype['initial_payment'] ? (int)$feetype['initial_payment'] : 0;
          // $student[$feetype['admission_no']][0]['amount_dip'] += $feetype['total_paid_payment'] ? (int)$feetype['total_paid_payment'] : '';
          // $student[$feetype['admission_no']][0]['amount_dip'] = $feetype['total_paid_payment'] ? (int)$feetype['total_paid_payment'] : '';
          $student[$feetype['admission_no']][0]['amount_dip'] = $feetype['total_paid_payment'] ? (int)$feetype['total_paid_payment'] : 0;

          $student[$feetype['admission_no']][0]['balance'] = ($student[$feetype['admission_no']][0]['amount']- ($student[$feetype['admission_no']][0]['amount_dip']));
        }
      }
    }
      //exit;
  // }
 
}

if(!empty($student)){
  $i=1;
  foreach ($student as $feetype) {
    // print_r($feetype);
    // exit;
        //$a = json_decode($feetype['amount_detail']);
    foreach($feetype as $record){
   
      $i;
      $student_data[] =  array($record['admission_no'], $record['firstname']." ".$record['lastname'], $record['father_name'],$record['session'], $record['phone_number'],$record['mobileno'],$record['class'],$record['section'],$record['admission_date'],$record['amount'],$record['initial_payment'], $record['net'], $record['amount_dip'],$record['balance'],$record['action']);
    
      $i++;
    }
  }
}

$output = array("data" => $student_data);
echo json_encode($output);
}
















  public function ajaxCommulativeData()
  {

    if (!$this->rbac->hasPrivilege('commulative_report', 'can_view')) {
      access_denied();
  }


    $session1_id = $this->setting_model->getCurrentSession();
 
    // $data['feetypeList1']=  $this->feetype_model->getFeeByInvoice($session1_id);
    $feetypeList = $this->feetype_model->getFeeCommulative($_GET['sessionid'],$_GET['month'],$_GET['class_id'],$_GET['feetype_id'],$_GET['section_id'],$_GET['is_active']);
 
    if(!empty($feetypeList))
    {
      foreach ($feetypeList as $feetype )
      {
        $fee_paid = 0;
        $fee_discount = 0;
        $fee_fine = 0;
        $Amount = $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
        $Fee_session_group_id = $feetype['fee_session_group_id'];
        $Student_session_id = $feetype['student_session_id'];
        $Fee_group_fee_type_id = $feetype['fee_groups_feetype_id'];
        $fee_deposits = json_decode($feetype['amount_detail'], true);
        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {             
          $fee_paid = $fee_paid + $fee_deposits_value['amount'];
          $fee_discount = $fee_discount + $fee_deposits_value['amount_discount'];
          $fee_fine = $fee_fine + $fee_deposits_value['amount_fine'];
      }

      if ($fee_discount+$fee_paid>$Amount) {
        $Amount=$fee_discount+$fee_paid;
        $amount_check= $feetype['student_amount'] == 0 ? 'Fee-Type-Amount' : 'Student-Master-Amount';
        if($amount_check == 'Student-Master-Amount'){
          $data = [
          'student_session_id' => $Student_session_id,
          'fee_session_group_id' => $Fee_session_group_id,
          'amount' => $Amount,
          ];
          // $this->studentfeemaster_model->update($data);
      }
      else{
          $data = [
              'id' => $Fee_group_fee_type_id,
              'amount' => $Amount,
              ];
          // $this->feegrouptype_model->add($data);
      }
      }
      }
    }
    $data['feetypeList'] = $this->feetype_model->getFeeCommulative($_GET['sessionid'],$_GET['month'],$_GET['class_id'],$_GET['feetype_id'],$_GET['section_id'],$_GET['is_active']);
    //$data['feetypeList'] = (array) $data['feetypeList'];

   
    // $Feetype = $this->feetype_model->get($_GET['class_id']);
    if(isset($_GET['receipt_from']) && !empty($_GET['receipt_from']))
    {
     $receipt_from=$_GET['receipt_from']; 
   }


   if(isset($_GET['receipt_to']) && !empty($_GET['receipt_to']))
   {
     $receipt_to=$_GET['receipt_to']; 
   }


   $student_data=array();
   $student = array();

   if(!empty($data['feetypeList']))
   {
    $total_amount = 0;
    $total_amount_balance = 0;
    $std_session_id=0;
    if(isset($_GET['single_entry']) && $_GET['single_entry']=="true")
    {
   
      foreach ($data['feetypeList'] as $feetype )
      {
          $std_session_id=$feetype['std_session_id'];
        if(isset($student[$feetype['admission_no']][0])){
          // $total_amount_balance += $feetype['student_amount'];
          // $total_amount_balance += $feetype['student_amount'];
          $total_amount_balance += $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
       
        }
        else
        {
          $total_amount_balance = 0;
        }
    
        $a = json_decode($feetype['amount_detail'],true);
          // print_r($total_amount_balance); exit;
          // $total_amount_balance = $total_amount;

        if((is_array($a)) &&  (count($a)>0))
        {
         
          foreach($a as $record)
          {
            // $e=$record['amount'];

               
            // $total_amount1=$record['total_amount'];
            // $total_amount2=(int)$total_amount1;
            // $c=$total_amount2;

              //$record = (array) $record;
            if(!isset($student[$feetype['admission_no']][0])){
              // $total_amount_balance = $feetype['student_amount'];
              $total_amount_balance = $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
           

               if($feetype['type']=="Previous Session Balance"){
                //  $total_amount_balance+=$record['student_amount'];
                 $total_amount_balance += $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
               }
              // $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'phone_number'=>$feetype['guardian_phone'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'amount'=>$total_amount_balance,'amount_dip'=>($record['amount']),'amount_discount'=>($record['amount_discount']), 'net', $record['amount']-$record['amount_discount'], 'balance'=>(($total_amount_balance-($record['amount']+$record['amount_discount']))),'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
              $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'phone_number'=>$feetype['guardian_phone'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['feetype_type'],'amount'=>$total_amount_balance,'amount_dip'=>($record['amount']),'amount_discount'=>($record['amount_discount']), 'net', $record['amount']-$record['amount_discount'], 'balance'=>(($total_amount_balance-($record['amount']+$record['amount_discount']))),'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
              
            }else{
              if($feetype['type']=="Previous Session Balance"){
                // $total_amount_balance+=$record['student_amount'];
                $total_amount_balance += $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
              }
                // $total_amount_balance += $feetype['amount'];
              $student[$feetype['admission_no']][0]['amount'] = $total_amount_balance;
              $student[$feetype['admission_no']][0]['amount_dip'] += $record['amount'];
              $student[$feetype['admission_no']][0]['amount_discount'] += $record['amount_discount'];
              $student[$feetype['admission_no']][0]['net'] =  $student[$feetype['admission_no']][0]['amount']-$student[$feetype['admission_no']][0]['amount_discount'];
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
          //  if($feetype['type']=="Previous Session Balance"){
          //   $total_amount_balance+=$e;
          //  }

          if(!isset($student[$feetype['admission_no']][0])){
            // $total_amount_balance = $feetype['student_amount'];
            $total_amount_balance = $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
            // $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['type'],'phone_number' => $feetype['guardian_phone'],'amount'=>$total_amount_balance,'amount_dip'=>0,'amount_discount'=>0,'balance'=>(($total_amount_balance-(0))),'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
            $student[$feetype['admission_no']][0] = array('admission_no'=>$feetype['admission_no'],'mobileno'=>$feetype['mobileno'], 'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'type'=>$feetype['feetype_type'],'phone_number' => $feetype['guardian_phone'],'amount'=>$total_amount_balance,'amount_dip'=>0,'amount_discount'=>0,'balance'=>(($total_amount_balance-(0))),'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
            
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
        $std_session_id=$feetype['std_session_id'];
        // $total_amount = $feetype['student_amount'];
        $total_amount = $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
    
        $a = json_decode($feetype['amount_detail'],true);
        if((is_array($a)) &&  (count($a)>0))
        {
          $amount_dip = 0;
          $amount_discount = 0;
          foreach($a as $record)
          {
            if(isset($receipt_from)){
              if($record->receipt_no < $receipt_from)
                continue;
            } 
            if(isset($receipt_to)){
              if($record->receipt_no > $receipt_to)
                continue;
            } 
            $record = (array) $record;
            
            $amount_dip += $record['amount'];
            $amount_discount += $record['amount_discount'];

            //  if((int)$record['amount']==0){
            //    $a=$record['amount'];
            //   $b=(int)$a;
            // }
           
              
             $total_amount1=$record['total_amount'];
             $total_amount2=(int)$total_amount1;
             $c=$total_amount2;
            
          }
          $firstname= $feetype['firstname'];
          $lastname=$feetype['lastname'];
          $father_name = $feetype['father_name'];
          $session=$feetype['session'];
          $class =$feetype['class'];
          $section=$feetype['section'];
          $admission_date=$feetype['admission_date'];
          // $type =  $feetype['type'];
          $type =  $feetype['feetype_type'];
          if ($type=="Previous Session Balance") {
           // var_dump($amount_dip);
              $total_amount=$total_amount2;
          //  var_dump($total_amount2);
            
          }
          // $amount =  $total_amount;

          $student[$feetype['admission_no']][] = array(
            'firstname' => $firstname,
            'lastname' => $lastname,
            'father_name' => $father_name,
            'session' => $session,
            'admission_no' => $feetype['admission_no'], 
            'mobileno' => $feetype['mobileno'], 
            'phone_number' => $feetype['guardian_phone'],
            'class' => $class,
            'section' => $section,
            'type' => $type,
            'amount' => $total_amount,
            'total' => $total_amount,
            'amount_discount' => $amount_discount,
            'admission_date' => $admission_date,
            'net' => ($total_amount - $amount_discount),
            'paid' => $amount_dip,
            'amount_dip' => $amount_dip,
            'balance' => ($total_amount - ($amount_dip+$amount_discount) ),
            'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>",
          );
        }
        else{
        if( $feetype['type']=="Previous Session Balance") {
            // var_dump($amount_dip);
              //  $total_amount=$feetype['total_amount'];
               $total_amount += $feetype['student_amount'] == 0 ? $feetype['amount'] : $feetype['student_amount'];
           
        }
             
             
        
              // $record = (array) $record;
          $student[$feetype['admission_no']][] = array('mobileno'=>$feetype['mobileno'],'firstname'=>$feetype['firstname'],'lastname'=>$feetype['lastname'],'father_name'=>$feetype['father_name'],'session'=>$feetype['session'],'admission_no' => $feetype['admission_no'], 'phone_number' => $feetype['guardian_phone'], 'class'=>$feetype['class'],'section'=>$feetype['section'],'admission_date'=>$feetype['admission_date'],'net'=>$feetype['total_amount'],'type'=>$feetype['feetype_type'],'amount'=>$total_amount,'amount_dip'=>0,'amount_discount'=>0,'balance'=>($total_amount-0),'action'=>"<a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$std_session_id."\" class=\"ml-2 btn btn-default btn-xs\" data-toggle=\"tooltip\" title=\"Fee Details\"> <i class=\"fa fa-file\"></i></a>");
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
        $student_data[] =  array($record['admission_no'], $record['firstname']." ".$record['lastname'], $record['father_name'],$record['session'], $record['phone_number'],$record['mobileno'],$record['class'],$record['section'],$record['admission_date'],$record['type'],$record['amount'],$record['amount_discount'], $record['net'], $record['amount_dip'],$record['balance'],$record['action']);
        $i++;
      }
    }
  }
  //print_r($student_data); exit;
  $output = array("data" => $student_data);
  echo json_encode($output);
}

}
?>
