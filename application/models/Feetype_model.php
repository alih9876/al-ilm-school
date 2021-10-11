<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feetype_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get($id = null) {
        $this->db->select()->from('feetype');
        $this->db->where('is_system', 0);
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        $this->db->where('is_system', 0);
        $this->db->delete('feetype');
        $message      = DELETE_RECORD_CONSTANT." On  fee type id ".$id;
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

    /**
     * This function will take the post data passed from the controller
     * If id is present, then it will do an update
     * else an insert. One function doing both add and edit.
     * @param $data
     */
    public function add($data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('feetype', $data);
            $message      = UPDATE_RECORD_CONSTANT." On  fee type id ".$data['id'];
            $action       = "Update";
            $record_id    = $data['id'];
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
        } else {
            $this->db->insert('feetype', $data);
            $id=$this->db->insert_id();
            $message      = INSERT_RECORD_CONSTANT." On  fee type id ".$id;
            $action       = "Insert";
            $record_id    = $id;
            $this->log($message, $record_id, $action);
            //echo $this->db->last_query();die;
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
            return $id;;
        }
    }

    public function check_exists($str) {
        $name = $this->security->xss_clean($str);
        $id = $this->input->post('id');
        if (!isset($id)) {
            $id = 0;
        }

        if ($this->check_data_exists($name, $id)) {
            $this->form_validation->set_message('check_exists', 'Record already exists');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    function check_data_exists($name, $id) {
        $this->db->where('type', $name);
        $this->db->where('id !=', $id);

        $query = $this->db->get('feetype');
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function checkFeetypeByName($name) {
        $this->db->where('type', $name);


        $query = $this->db->get('feetype');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }
    public function getFeeCollectionReport($start_date=null, $end_date=null,$received_by=null,$group=null)
    {

        $this->db->select('`student_fees_deposite`.*,students.firstname,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        //$this->db->where('student_fees_deposite.id !=',65);
        $this->db->order_by('student_fees_deposite.id');
       
        //iwashere 
        $query        = $this->db->get();
        $result_value = $query->result();
//   echo $this->db->last_query();die;
        // echo "<pre>";
        // print_r(count($result_value)); exit;
        $return_array = array();
        if (!empty($result_value)) {
             $st_date = strtotime($start_date);
            $ed_date  = strtotime($end_date);
            foreach ($result_value as $key => $value) {
               if($received_by!=null){

                $return = $this->findObjectByCollectId($value, $st_date, $ed_date,$received_by);
               }else{

                $return = $this->findObjectById($value, $st_date, $ed_date);

               }
          
                if (!empty($return)) {

                    foreach ($return as $r_key => $r_value) {
                      
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;
                        $a['received_by']            = $r_value->received_by;
                        if(isset($r_value->received_by)){

                        $a['received_by']            = $r_value->received_by;
                        $a['received_byname']        = $this->staff_model->get_StaffNameById($r_value->received_by);

                        }else{

                       $a['received_by']            = '';
                        $a['received_byname']        = array('name'=>'','employee_id'=>'','id'=>'');
                       }
                       
                        $return_array[]              = $a;
                      
                    }
                }
                
            }
          
        }

        return $return_array;
    }
    public function getFeeByInvoice($date_from="",$date_to="")
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.lastname,students.admission_no,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');

        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');

        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        if((isset($date_from) && !empty($date_from))){
            $first_date = date('Y-m-d', strtotime($date_from));
            //$last_date  = date('Y-m-d', strtotime($_POST['date_to']));
            $this->db->where('student_fees_deposite.created_at >=', $first_date);
            //$this->db->where('student_fees_deposite.created_at <=', $last_date);
        }
        if((isset($date_to) && !empty($date_to))){
            $last_date  = date('Y-m-d', strtotime($date_to));
            $this->db->where('student_fees_deposite.created_at <=', $last_date);
        }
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
                    return $result_value;
                
        }

        return false;
    }

    public function update_fee_status($invoice_id,$receipt_no) {
        $this->db->select('*')->from('student_fees_deposite');
        $this->db->where('student_fees_deposite.id', $invoice_id);
        $q = $this->db->get();
        $result_values = $q->result();
        foreach($result_values as $result_value){
            //print_r(); exit;
            $new_amount_detail = new stdClass;
            foreach(json_decode($result_value->amount_detail) as $key => $amount_detail){
                //$amount_detail->receipt_no = "";
                if($amount_detail->receipt_no==$receipt_no){
                    $amount_detail->fee_finalize = 1;
                }
                $new_amount_detail->$key =  $amount_detail;
            }
            $this->db->set('amount_detail', json_encode($new_amount_detail));
            $this->db->where('id', $result_value->id);
            $this->db->update('student_fees_deposite');
            }
    }

    public function update_fee_status_selected($invoice_id,$receipt_no) {
        $this->db->select('*')->from('student_fees_deposite');
        $this->db->where('student_fees_deposite.id', $invoice_id);
        $q = $this->db->get();
        $result_values = $q->result();
        foreach($result_values as $result_value){
            //print_r(); exit;
            $new_amount_detail = new stdClass;
            foreach(json_decode($result_value->amount_detail) as $key => $amount_detail){
                //$amount_detail->receipt_no = "";
                if($amount_detail->receipt_no==$receipt_no){
                    $amount_detail->fee_finalize = 1;
                }
                $new_amount_detail->$key =  $amount_detail;
            }
            $this->db->set('amount_detail', json_encode($new_amount_detail));
            $this->db->where('id', $result_value->id);
            $this->db->update('student_fees_deposite');
            }
    }

    public function getFeeCommulative($session_id="",$class_id="",$feetype_id="",$section_id="")
    {
        // $this->db->select('`student_fees_deposite`.*,sessions.session,students.firstname,fee_groups_feetype.amount,students.lastname,students.father_name,students.admission_no,students.admission_date,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        // $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');

        // $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        // $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        // $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        // $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        // $this->db->join('fee_session_groups', 'student_fees_master.fee_session_group_id=fee_session_groups.id');
        // $this->db->join('classes', 'classes.id= student_session.class_id');
        // $this->db->join('sessions', 'sessions.id= student_session.session_id');
        // $this->db->join('sections', 'sections.id= student_session.section_id');
        // $this->db->join('students', 'students.id=student_session.student_id');
        // // $this->db->where('student_fees_deposite.fee_finalize', 0);
        $where = "";
        // if($session_id!="" || $class_id!="" || $section_id!=""){

        // }
        //     $this->db->where('sessions.id',$session_id);
        // }
        if($session_id!=""){
            $where .= " AND `sessions`.id = " . $session_id . "";
        }
        if($class_id!=""){
            $where .= " AND `classes`.id = " . $class_id . "";
        }
        if($feetype_id!=""){
            $where .= " AND `feetype`.id = " . $feetype_id . "";
        }
        if($section_id!=""){
            $where .= " AND `sections`.id = " . $section_id . "";
        }
        
        // // $this->db->where('student_fees_deposite.receipt_no', 368);
        // $q = $this->db->get();
        // $result_value = $q->result_array();
        // // echo "<pre>";
        // // print_r($result_value); exit;
        // if ($q->num_rows() > 0) {
        //     // $result = $q->row();
        //     // $res    = json_decode($result->amount_detail);
        //     // $a      = (array) $res;
        // //     echo "<pre>";
        // //print_r($result_value); exit;
        // return $result_value;
                
        // }
        // $sql= "SELECT `student_fees_master`.*,fee_groups.name,students.firstname,students.father_name
        // FROM `student_fees_master` 
        // INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id 
        // INNER JOIN students on student_fees_master.student_session_id=students.id
        // INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id
        // INNER JOIN student_session on student_session.id=student_fees_master.student_session_id
        // INNER JOIN sessions on sessions.id= student_session.session_id
        // INNER JOIN sections on sections.id= student_session.section_id
        // INNER JOIN classes on classes.id= student_session.section_id
        // -- INNER JOIN students on students.id=student_session.student_id
        // WHERE 1 = 1 
        // AND  `sessions`.id = " . $session_id . "
        // ORDER BY `student_fees_master`.`id`";
        // $query  = $this->db->query($sql);
        // $result = $query->result();
        // // print_r($result); exit;  AND `feetype`.id = " . $feetype_id . "
        // if (!empty($result)) {
        //     foreach ($result as $result_key => $result_value) {
               
        //         $fee_session_group_id   = $result_value->fee_session_group_id;
        //         $student_fees_master_id = $result_value->id;
        //         $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

        //         if ($result_value->is_system != 0) {
        //             $result_value->fees[0]->amount = $result_value->amount;
        //         }
        //     }
        // }
     
        //  print_r($result); exit;
        //////
        $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fee_groups_id,fee_groups.name,
        fee_groups_feetype.feetype_id,feetype.code,feetype.type,sessions.session,classes.class,sections.section,students.*, student_fees_deposite.fee_finalize, 
         IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.receipt_no,0) as `receipt_no`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` 
        INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id 
        INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  
        INNER JOIN student_session on student_session.id= student_fees_master.student_session_id
        INNER JOIN sessions on sessions.id= student_session.session_id
        INNER JOIN classes on classes.id= student_session.class_id
        INNER JOIN sections on sections.id= student_session.section_id
        INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id 
        INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id 
        INNER JOIN students on students.id=student_fees_master.student_session_id
        LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id 
        WHERE 1=1 ".  $where ."
        order by  students.admission_no ASC,fee_groups_feetype.due_date ASC";
        

        $query = $this->db->query($sql);
        $result = $query->result_array();
        if (count($result) > 0) {
 
                    return $result;
                
        }
        return false;
    }

    public function getDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id)
    {
        $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type,
         IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.receipt_no,0) as `receipt_no`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` 
        INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id 
        INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  
        INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id 
        LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id 
        WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . 
        " and student_fees_master.id=" . $student_fees_master_id . " 
        order by fee_groups_feetype.due_date ASC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function update_all_json()
    {
        $this->db->select('*')->from('student_fees_deposite');
        //$this->db->where('student_fees_deposite.id', 3005);
        $q = $this->db->get();
        $result_values = $q->result();
        foreach($result_values as $result_value){
            //print_r(); exit;
            $new_amount_detail = new stdClass;
            foreach(json_decode($result_value->amount_detail) as $key => $amount_detail){
                $amount_detail->receipt_no = "";
                $amount_detail->fee_finalize = 0;
                $new_amount_detail->$key =  $amount_detail;
            }
            $this->db->set('amount_detail', json_encode($new_amount_detail));
            $this->db->where('id', $result_value->id);
            $this->db->update('student_fees_deposite');
            }
    }

}
