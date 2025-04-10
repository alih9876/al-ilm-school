<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Smslog_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }



    public function getall() {
        $this->db->select('*')->from('sms_logs');

        
        $this->db->order_by('id');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        }
        return false;

      
    }


   

    
public function getsms($date_from="",$date_to="",$status="",$phone="",$message=NULL){

  
    $this->db->select('*')->from('sms_logs');

   

    if((isset($date_from) && !empty($date_from))){
        $first_date = date('Y-m-d', strtotime($date_from));
      
        //$last_date  = date('Y-m-d', strtotime($_POST['date_to']));
        $this->db->where('cast(sms_logs.sent_on as date) >=', $first_date);
        //$this->db->where('student_fees_deposite.created_at <=', $last_date);
    }

    if((isset($date_to) && !empty($date_to))){
        $last_date  = date('Y-m-d', strtotime($date_to));
        //  var_dump($last_date);
        $this->db->where('cast(sms_logs.sent_on as date) <=', $last_date);
    }

    if((isset($status))){
            if($status=='0'){
                // var_dump($status);
                // exit("6");
                $this->db->where('sms_logs.sent', 1);
            }
            else if($status=='1'){
                $this->db->where('sms_logs.hold', 1);
            }
        //  var_dump($last_date);
    }


    if((isset($phone)&& !empty($phone))){
       
            $this->db->where('sms_logs.send_to', $phone);
}


if((isset($message)&& !empty($message))){
  
    $this->db->like('sms_logs.stext', $message);
}




    $this->db->order_by('cast(sms_logs.sent_on as date)','desc');

    $q = $this->db->get();
 
    $result_value = $q->result();
  
    // echo "<pre>";
    // print_r($result_value); exit;
    if ($q->num_rows() > 0) {
        // $result = $q->row();
        // $res    = json_decode($result->amount_detail);
        // $a      = (array) $res;
    //     echo "<pre>";
    // print_r($result); exit;
    // var_dump($q->num_rows()>0);
                return $result_value;
            
    }

    return false;

}
    public function get($id = null) {
        $this->db->select()->from('sms_logs');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result();
        }
    }



    public function gethold() {
        $this->db->select()->from('sms_logs');
      
            $this->db->where('hold', 1);
            $this->db->order_by('id');
     
        $query = $this->db->get();
        return $query->result();
       
    }

   






    public function remove($id) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        // $this->db->where('is_system', 0);
        $this->db->delete('sms_logs');
        $message      = DELETE_RECORD_CONSTANT." On  sms_logs id ".$id;
        $action       = "Delete";
        $record_id    = $id;
        $this->log($message, $record_id, $action);
        //======================Code End==============================
        $this->db->trans_complete(); # Completing transaction
        /*Optional*/
        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
        //return $return_value;
        }
    }

   

}
