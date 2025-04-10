<?php

// use Omnipay\Common\Issuer;

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feefinalize extends Admin_Controller {

    public $ie=0;
    public $if=0;
    public $ig=0;

    public $a=0;
    public $b=0;

    function __construct() {
        parent::__construct();
      
    }



    function unauthorized() {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('unauthorized', $data);
        $this->load->view('layout/footer', $data);
      }
    

























    function index($offset=0) {
        // if (!$this->rbac->hasPrivilege('fees_type', 'can_view')) {
        //     access_denied();
        // }

        if (!$this->rbac->hasPrivilege('fee_finalize', 'can_view')) {
            access_denied();
         
        }
      
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feefinalize');
        $data['title'] = 'Finalized Report';
        $data['title_list'] = 'Finalized Report';

        // $data=array();
        // $feegroup_result = $this->feetype_model->getFeeByInvoice();
        // $data['feetypeList'] = $feegroup_result;
        // print("<pre>".print_r($data,true)."<pre>"); exit;
        // echo "<pre>";
        //print_r($_POST); exit;

        $data['classlist'] = $this->class_model->get();
        $data['sessionlist']  = $this->session_model->getAllSession();
        $data['feetypeListoption'] = $this->feetype_model->get();
        $data['sectionListoption'] = $this->section_model->get();
        $query = $this->audit_model->get(100,$this->uri->segment(4));

        if(isset($_POST)){
            $data['post'] = $_POST;
        }
      
        $data['resultlist'] = $query;
  
        // print_r(!$this->rbac->hasPrivilege('fee_finalize', 'can_view'));
        // exit;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/feefinalize/feefinalizeList', $data);
        $this->load->view('layout/footer', $data);
    }









































    function delete($id) {
        if (!$this->rbac->hasPrivilege('fees_finalize', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        $this->feetype_model->remove($id);
        redirect('wadmin/feetype/index');
    }

    function edit($id) {
        // if (!$this->rbac->hasPrivilege('fees_type', 'can_edit')) {
        //     access_denied();
        // }

        if (!$this->rbac->hasPrivilege('fees_finalize', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feetype/index');
        $data['id'] = $id;
        $feetype = $this->feetype_model->get($id);
        $data['feetype'] = $feetype;
        $feegroup_result = $this->feetype_model->get();
        $data['feetypeList'] = $feegroup_result;
        $this->form_validation->set_rules(
            'name', $this->lang->line('name'), array(
                'required',
                array('check_exists', array($this->feetype_model, 'check_exists'))
            )
        );
        $this->form_validation->set_rules('code', $this->lang->line('code'), 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feetype/feetypeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'type' => $this->input->post('name'),
                'code' => $this->input->post('code'),
                'description' => $this->input->post('description'),
            );
            $this->feetype_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$this->lang->line('update_message').'</div>');
            redirect('wadmin/feetype/index');
        }
    }
///////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////
    function update_fee_status() {
        // if (!$this->rbac->hasPrivilege('fees_type', 'can_edit')) {
        //     access_denied();
        // }
        if (!$this->rbac->hasPrivilege('fee_finalize', 'can_edit')) {
            access_denied();
        }
        //print_r($_POST); exit;
        $receipt = explode(".", $_POST['id']);
        $invoice_id        = $receipt[0];
        $receipt_no        = $receipt[1];
        if(empty($receipt_no)){
            return "No";
        }
        $feegroup_result = $this->feetype_model->update_fee_status($invoice_id,$receipt_no);
    }

    ///////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////
    function update_fee_status_selected() {
        // if (!$this->rbac->hasPrivilege('fees_type', 'can_edit')) {
        //     access_denied();
        // }
      
        if (!$this->rbac->hasPrivilege('fee_finalize', 'can_edit')) {
            access_denied();
        }
     
        foreach ($_POST["id_array"] as $receipt ){
            $receipt = explode(".", $receipt);
            $invoice_id        = $receipt[0];
            $receipt_no        = $receipt[1];        
            $feegroup_result = $this->feetype_model->update_fee_status($invoice_id,$receipt_no);
        }
    }
























































//     //////////////////////////////////////////////////////////////////////
//     ///////////////////////////////////////////////////////////////////////
//     // function update_all_json(){
//     //     $feegroup_result = $this->feetype_model->update_all_json();
//     // }
    public function ajaxFeeFinaliz(){
        if (!$this->rbac->hasPrivilege('fee_finalize', 'can_view')) {
            access_denied();
        }
       
        $session_id = $this->setting_model->getCurrentSession();

        // print_r($_GET['date_from'].'---------'.$_GET['date_to']);
        // exit;
        $feegroup_result = $this->feetype_model->getFeeByInvoice1($_GET['session_id'],$_GET['feetype_id'],$_GET['section_id'],$_GET['class_id'],$_GET['date_from'],$_GET['date_to']);
    
        $data['feetypeList'] = $feegroup_result;

        $fee_data = array();
        
        if($data['feetypeList']){
            if(isset($_GET['finalize_status']) && $_GET['finalize_status']==1)
            { 
                $fee_finalize=1; 
            }
            else if(isset($_GET['finalize_status']) && $_GET['finalize_status'] == '0')
            {
             $fee_finalize=0; 
         }


         if(isset($_GET['receipt_from']) && !empty($_GET['receipt_from']))
         {
             $receipt_from=$_GET['receipt_from']; 
         }
         if(isset($_GET['receipt_to']) && !empty($_GET['receipt_to']))
         {
             $receipt_to=$_GET['receipt_to']; 
         }
         
         
         foreach ($data['feetypeList'] as $feetype)
         {

            $ie=0;
            $if=0;
            // $ig=0;
             $a=0;
             $b=0;
           
                //$amount_details = json_decode($feetype->amount_detail);
                // print_r($amount_detail); exit;
            foreach(json_decode($feetype->amount_detail) as $key=>$amount_detail)
            {
               
              
                // var_dump($amount_detail->receipt_no);


                // if($amount_detail->receipt_no==Null ||$amount_detail->receipt_no=="" || $amount_detail->receipt_no=="0" ){
                //     if($amount_detail->receipt_no==Null ||$amount_detail->receipt_no=="" || $amount_detail->receipt_no=="0" ){
                //         $receipt_no = $feetype->id."."."1";
                //     }
                //     else{
                //     $receipt_no = $feetype->id.".".$feetype->receipt_no;
                //     }
                // }

                // $fee_finalize=0;
                $receipt_no = $feetype->id.".".$amount_detail->receipt_no;

                if(isset($fee_finalize)){

                    // echo $fee_finalize.'==';exit;
                    if($amount_detail->fee_finalize != $fee_finalize)
                            continue;
                }
                /*if($amount_detail->receipt_no == 55843)
                    print_r($amount_detail);*/

                // if( $amount_detail->fee_finalize == $fee_finalize  )
                // { 
                    if(isset($receipt_from) && !empty($receipt_from)){
                        if($amount_detail->receipt_no < $receipt_from){
                            continue;
                        }
                    } 
                    if(isset($receipt_to) && !empty($receipt_to)){
                        if($amount_detail->receipt_no > $receipt_to)
                            continue;
                    }




                    if($amount_detail->receipt_no == NULL || $amount_detail->receipt_no == "" || $amount_detail->receipt_no == "0" ){
                        if($feetype->receipt_no==Null ||$feetype->receipt_no==""){
                            if($feetype->voucher_id != null && $feetype->adjustment_id == null){
                                $TYPE = 'N/A';
                            }
                            else if($feetype->voucher_id == null && $feetype->adjustment_id != null){
                                $TYPE =  "Adjustment Fee";  
                            }
                            else{
                                $TYPE =  $feetype->type;  
                            }
                            $fee_data[]= array(    
                                ($amount_detail->fee_finalize==0?"<input type=\"checkbox\" class=\"finalize-selected\" name=\"finalize\" value=\"$receipt_no\">":"<input type=\"checkbox\" class=\"finalize-selected disabled\" disabled=\"disabled\" checked=\"checked\" \">"),
                                $feetype->id."/".++$ie,
                                $feetype->firstname." " .$feetype->lastname,
                                $feetype->father_name,
                                $feetype->class,
                                $feetype->section,
                                $feetype->voucher_id,
                                $feetype->adjustment_id ? $feetype->adjustment_id : 'N/A',
                                $TYPE,
                                (empty($amount_detail->receipt_no)?'N/A': $amount_detail->receipt_no),
                                date("d-m-Y H:i:s", strtotime($feetype->created_at)),
                                substr($amount_detail->description, strpos($amount_detail->description, ":") + 1),
                                $amount_detail->amount_fine,
                                $amount_detail->amount_discount,
                                $amount_detail->amount,
                                ($amount_detail->fee_finalize==0?"<span class=\"label label-danger\">Not Finalized</span>":"<span class=\"label label-success\">Finalized</span>"),
                                
                                ($amount_detail->fee_finalize==0?"<a data-placement=\"left\" href=\"#\" onclick=\"change_fee_status('$receipt_no');\" class=\"btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Finalize Fee\"><i class=\"fa fa-check\"></i></a>
                                <a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$feetype->std_session_id."\" class=\"ml-2 btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Details\"><i class=\"fa fa-file\"></i></a>":"<a data-placement=\"left\" href=\"#\" class=\"btn btn-default brn-success btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Filnalized\"><i style=\"color: #66aa18 !important;\" class=\"fa fa-check\"></i></a>")
                            );
                        }
                        else{
                            if($feetype->voucher_id != null && $feetype->adjustment_id == null){
                                $TYPE = 'N/A';
                            }
                            else if($feetype->voucher_id == null && $feetype->adjustment_id != null){
                                $TYPE =  "Adjustment Fee";  
                            }
                            else{
                                $TYPE =  $feetype->type;  
                            }
                            $fee_data[$feetype->inv_no] = array(    
                                ($amount_detail->fee_finalize==0?"<input type=\"checkbox\" class=\"finalize-selected\" name=\"finalize\" value=\"$receipt_no\">":"<input type=\"checkbox\" class=\"finalize-selected disabled\" disabled=\"disabled\" checked=\"checked\" \">"),
                                $feetype->id."/".$feetype->receipt_no,
                                $feetype->firstname." " .$feetype->lastname,
                                $feetype->father_name,
                                $feetype->class,
                                $feetype->section,
                                $feetype->voucher_id,
                                $feetype->adjustment_id ? $feetype->adjustment_id : 'N/A',
                                $TYPE,
                                (empty($amount_detail->receipt_no)?'N/A': $amount_detail->receipt_no),
                                date("d-m-Y H:i:s", strtotime($feetype->created_at)),
                                substr($amount_detail->description, strpos($amount_detail->description, ":") + 1),
                                $amount_detail->amount_fine,
                                $amount_detail->amount_discount,
                                $amount_detail->amount,
                                ($amount_detail->fee_finalize==0?"<span class=\"label label-danger\">Not Finalized</span>":"<span class=\"label label-success\">Finalized</span>"),
                                
                                ($amount_detail->fee_finalize==0?"<a data-placement=\"left\" href=\"#\" onclick=\"change_fee_status('$receipt_no');\" class=\"btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Finalize Fee\"><i class=\"fa fa-check\"></i></a>
                                <a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$feetype->std_session_id."\" class=\"ml-2 btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Details\"><i class=\"fa fa-file\"></i></a>":"<a data-placement=\"left\" href=\"#\" class=\"btn btn-default brn-success btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Filnalized\"><i style=\"color: #66aa18 !important;\" class=\"fa fa-check\"></i></a>")
                            );
                        }
                       
                    }
                    else{
                        if($feetype->voucher_id != null && $feetype->adjustment_id == null){
                            $TYPE = 'N/A';
                        }
                        else if($feetype->voucher_id == null && $feetype->adjustment_id != null){
                            $TYPE =  "Adjustment Fee";  
                        }
                        else{
                            $TYPE =  $feetype->type;  
                        }
                        // print_r($amount_detail);
                        $fee_data[] = array(    
                            ($amount_detail->fee_finalize==0?"<input type=\"checkbox\" class=\"finalize-selected\" name=\"finalize\" value=\"$receipt_no\">":"<input type=\"checkbox\" class=\"finalize-selected disabled\" disabled=\"disabled\" checked=\"checked\" \">"),
                            $feetype->id."/".$amount_detail->receipt_no,
                            $feetype->firstname." " .$feetype->lastname,
                            $feetype->father_name,
                            $feetype->class,
                            $feetype->section,
                            $feetype->voucher_id,
                            $feetype->adjustment_id ? $feetype->adjustment_id : 'N/A',
                            $TYPE,
                            (empty($amount_detail->receipt_no)?'N/A': $amount_detail->receipt_no),
                            date("d-m-Y H:i:s", strtotime($feetype->created_at)),
                            substr($amount_detail->description, strpos($amount_detail->description, ":") + 1),
                            $amount_detail->amount_fine,
                            $amount_detail->amount_discount,
                            $amount_detail->amount,
                            ($amount_detail->fee_finalize==0?"<span class=\"label label-danger\">Not Finalized</span>":"<span class=\"label label-success\">Finalized</span>"),
                            
                            ($amount_detail->fee_finalize==0?"<a data-placement=\"left\" href=\"#\" onclick=\"change_fee_status('$receipt_no');\" class=\"btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Finalize Fee\"><i class=\"fa fa-check\"></i></a>
                            <a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$feetype->std_session_id."\" class=\"ml-2 btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Details\"><i class=\"fa fa-file\"></i></a>":"<a data-placement=\"left\" href=\"#\" class=\"btn btn-default brn-success btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Filnalized\"><i style=\"color: #66aa18 !important;\" class=\"fa fa-check\"></i></a>")
                        );
                    }

                    
                     
                  
                // }
            }
        }
    }
    ksort($fee_data);
    $fee_data = array_values($fee_data);

    $output = array("data" => $fee_data);
    echo json_encode($output);

}








































































//  //////////////////////////////////////////////////////////////////////
//     ///////////////////////////////////////////////////////////////////////
//     // function update_all_json(){
//     //     $feegroup_result = $this->feetype_model->update_all_json();
//     // }
//     function ajaxFeeFinalize12(){
//         if (!$this->rbac->hasPrivilege('fees_finalize', 'can_view')) {
//             access_denied();
//         }
//         $session_id = $this->setting_model->getCurrentSession();
//         $feegroup_result = $this->feetype_model->getFeeByInvoice($_GET['date_from'],$_GET['date_to'], $session_id);
//         $data['feetypeList'] = $feegroup_result;

//         $fee_data = array();
        
//         if($data['feetypeList']){
//             if(isset($_GET['finalize_status']) && $_GET['finalize_status']==1)
//             { 
//                 $fee_finalize=1; 
//             }
//             else if(isset($_GET['finalize_status']) && $_GET['finalize_status'] == '0')
//             {
//              $fee_finalize=0; 
//          }

//          if(isset($_GET['receipt_from']) && !empty($_GET['receipt_from']))
//          {
//              $receipt_from=$_GET['receipt_from']; 
//          }
//          if(isset($_GET['receipt_to']) && !empty($_GET['receipt_to']))
//          {
//              $receipt_to=$_GET['receipt_to']; 
//          }
//          foreach ($data['feetypeList'] as $feetype)
//          {
//                 //$amount_details = json_decode($feetype->amount_detail);
//                 // print_r($amount_detail); exit;
//             foreach(json_decode($feetype->amount_detail) as $amount_detail)
//             {
                
//                 // $fee_finalize=0;
//                 $receipt_no = $feetype->id.".".$amount_detail->receipt_no;

//                 if(isset($fee_finalize)){
//                     // echo $fee_finalize.'==';exit;
//                     if($amount_detail->fee_finalize != $fee_finalize)
//                             continue;
//                 }

//                 // if( $amount_detail->fee_finalize == $fee_finalize  )
//                 // { 
//                     if(isset($receipt_from)){
//                         if($amount_detail->receipt_no < $receipt_from)
//                             continue;
//                     } 
//                     if(isset($receipt_to)){
//                         if($amount_detail->receipt_no > $receipt_to)
//                             continue;
//                     } 
//                     $fee_data[$amount_detail->receipt_no] = array(    
//                         ($amount_detail->fee_finalize==0?"<input type=\"checkbox\" class=\"finalize-selected\" name=\"finalize\" value=\"$receipt_no\">":"<input type=\"checkbox\" class=\"finalize-selected disabled\" disabled=\"disabled\" checked=\"checked\" \">"),
//                         $feetype->id."/".$amount_detail->receipt_no,
//                         $feetype->firstname." " .$feetype->lastname,
//                         $feetype->father_name,
//                         $feetype->class,
//                         $feetype->section,
//                         $feetype->type,
//                         (empty($amount_detail->receipt_no)?'N/A': $amount_detail->receipt_no),
//                         date("d-m-Y H:i:s", strtotime($feetype->created_at)),
//                         substr($amount_detail->description, strpos($amount_detail->description, ":") + 1),
//                         $amount_detail->amount_fine,
//                         $amount_detail->amount_discount,
//                         $amount_detail->amount,
//                         ($amount_detail->fee_finalize==0?"<span class=\"label label-danger\">Not Finalized</span>":"<span class=\"label label-success\">Finalized</span>"),
                        
//                         ($amount_detail->fee_finalize==0?"<a data-placement=\"left\" href=\"#\" onclick=\"change_fee_status('$receipt_no');\" class=\"btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Finalize Fee\"><i class=\"fa fa-check\"></i></a>
//                         <a target=\"_blank\" data-placement=\"left\" href=\"".base_url()."/studentfee/addfee/".$feetype->std_session_id."\" class=\"ml-2 btn btn-default btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Details\"><i class=\"fa fa-file\"></i></a>":"<a data-placement=\"left\" href=\"#\" class=\"btn btn-default brn-success btn-xs\"  data-toggle=\"tooltip\" title=\"Fee Filnalized\"><i style=\"color: #66aa18 !important;\" class=\"fa fa-check\"></i></a>")
//                     );
//                 // }
//             }
//         }
//     }
//     ksort($fee_data);
//     $fee_data = array_values($fee_data);

//     $output = array("data" => $fee_data);
//     echo json_encode($output);exit();

// }
}

?>
