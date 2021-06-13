<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Fee_finalize_model extends MY_Model
{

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
    //echo $this->db->last_query();die;
    //print_r($result_value); exit;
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
}