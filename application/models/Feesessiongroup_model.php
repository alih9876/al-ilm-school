<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feesessiongroup_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }


    public function getByFeeGroupID($feeGroup_id) {
        $this->db->select()->from('fee_session_groups');
        $this->db->where('fee_groups_id', $feeGroup_id);
        $this->db->where('session_id', $this->current_session);
        $this->db->order_by('id');
        $query = $this->db->get();
        return $query->row_array();
    }

    

    public function getArrearFeeSessionGroupID($feeGroup_id) {
        $this->db->select()->from('fee_session_groups');
        $this->db->where('fee_groups_id', $feeGroup_id);
        $this->db->where('session_id', $this->current_session);
        $this->db->order_by('id');
        $query = $this->db->get();
        return $query->row_array();
    }



    public function addGroup($data) {
		$this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('fee_session_groups', $data);
			$message      = UPDATE_RECORD_CONSTANT." On  fee session groups id ".$data['id'];
			$action       = "Update";
			$record_id    = $id = $data['id'];
			$this->log($message, $record_id, $action);
			
        } else {
            $this->db->insert('fee_session_groups', $data);
            $id= $this->db->insert_id();
			$message      = INSERT_RECORD_CONSTANT." On  fee session groups id ".$id;
			$action       = "Insert";
			$record_id    = $id;
			$this->log($message, $record_id, $action);
			
			//return $id;
        }
		//echo $this->db->last_query();die;
			//======================Code End==============================

			$this->db->trans_complete(); # Completing transaction
			/*Optional*/

			if ($this->db->trans_status() === false) {
				# Something went wrong.
				$this->db->trans_rollback();
				return false;

			} else {
				return $record_id;
			}
    }


    public function add($data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $parentid = $this->group_exists($data['fee_groups_id']);
        $data['fee_session_group_id'] = $parentid;
        $this->db->insert('fee_groups_feetype', $data);
		$id=$this->db->insert_id();
        $message      = INSERT_RECORD_CONSTANT." On  fee groups feetype id ".$id;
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
    }









































    /////////////////////////////////////////////////////////////////////
    public function getFeesByGroup($id = null, $is_system = 1,$type = null,$student_session_id = null,$type_check = 'No') {

        $this->db->select('fee_session_groups.*,fee_groups.name as `group_name`,fee_groups_feetype.id as `fee_groups_feetype_id`');
      
        // $this->db->select('fee_session_groups.*,fee_groups.name as `group_name`,student_fees_master.amount as `student_amount`');
        $this->db->from('fee_session_groups');
        $this->db->join('fee_groups', 'fee_groups.id = fee_session_groups.fee_groups_id');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id');

        // $this->db->join('student_fees_master', 'student_fees_master.fee_session_group_id = fee_session_groups.id','left');

        $this->db->where('fee_session_groups.session_id', $this->current_session);

        // if($student_session_id != null){
         
        // $this->db->where('student_fees_master.student_session_id', $student_session_id);
        // }
        if($type != null){
            $this->db->where('fee_groups.type', $type);
            if($type_check == 'Yes'){ 
            $this->db->or_where('fee_groups.type', Null); 
            }
        }
      
        if($is_system == 1)
            $this->db->where('fee_groups.is_system', 0);
        if ($id != null) {
            $this->db->where('fee_session_groups.id', $id);
        }
        $query = $this->db->get();
// 
        $result = $query->result();
        foreach ($result as $key => $value) {
            $value->feetypes = $this->getfeeTypeByGroup($value->fee_groups_id, $value->id);
            if($student_session_id != null){
            $value->student_amount = $this->getStudentFeesFromMaster($value->id,$student_session_id);
            }
        }
        // print_r($result); exit;
        // print_r(count($result)); exit;
        return $result;
    }







public function getStudentFeesFromMaster($fee_session_group_id,$student_session_id){

    $this->db->where('student_session_id', $student_session_id);
        $this->db->where('fee_session_group_id', $fee_session_group_id);
        $q = $this->db->get('student_fees_master');

        if ($q->num_rows() > 0) {
        $row = $q->row();
        // $this->db->where('id', $row->id);
            return $row;
        } else {
          
            return false;
        }
}









































    
    //////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////

    public function getfeeTypeByGroup($id = null, $fee_session_group_id) {
        $this->db->select('fee_groups_feetype.*,fee_groups_feetype.amount as `fee_type_amount`,feetype.type,feetype.code');
        $this->db->from('fee_groups_feetype');
        $this->db->join('feetype', 'feetype.id=fee_groups_feetype.feetype_id');
        $this->db->where('fee_groups_feetype.fee_groups_id', $id);
        $this->db->where('fee_groups_feetype.fee_session_group_id', $fee_session_group_id);
        $this->db->order_by('fee_groups_feetype.id', 'asc');
        $query = $this->db->get();
        return $query->result();
    }

    ///////////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////////

    function group_exists($fee_groups_id) {
        $this->db->where('fee_groups_id', $fee_groups_id);
        $this->db->where('session_id', $this->current_session);
        $query = $this->db->get('fee_session_groups');
        if ($query->num_rows() > 0) {
            return $query->row()->id;
        } else {
            $data = array('fee_groups_id' => $fee_groups_id, 'session_id' => $this->current_session);
            $this->db->insert('fee_session_groups', $data);
            return $this->db->insert_id();
        }
    }

    public function remove($id) {
		$this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $sql = "delete fee_groups_feetype.* FROM fee_groups_feetype JOIN fee_session_groups ON fee_session_groups.id = fee_groups_feetype.fee_session_group_id WHERE fee_session_groups.id = ?";
        $this->db->query($sql, array($id));
        $this->db->where('id', $id);
        $this->db->delete('fee_session_groups');

        $message      = DELETE_RECORD_CONSTANT." On fee session groups id ".$id;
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

    function checkExists($data) {
        $this->db->where('fee_session_group_id', $data['fee_session_group_id']);
        $this->db->where('fee_groups_id', $data['fee_groups_id']);
        $this->db->where('feetype_id', $data['feetype_id']);
        $this->db->where('session_id', $this->current_session);
        $q = $this->db->get('fee_groups_feetype');

        if ($q->num_rows() > 0) {
            return $q->row()->id;
        } else {
            return false;
        }
    }

    public function valid_check_exists($str) {
        $fee_groups_id = $this->input->post('fee_groups_id');
        $feetype_id = $this->input->post('feetype_id');
        $id = $this->input->post('id');

        if (!isset($id)) {
            $id = 0;
        }

        if ($this->check_data_exists($fee_groups_id, $feetype_id, $id)) {
            $this->form_validation->set_message('check_exists', 'FeeGroup combination already exists');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    function check_data_exists($fee_groups_id, $feetype_id, $id) {
        $this->db->where('fee_groups_id', $fee_groups_id);
        $this->db->where('session_id', $this->current_session);
        $query = $this->db->get('fee_session_groups');

        if ($query->num_rows() > 0) {
            $fee_session_group_id = $query->row()->id;
            $this->db->where('fee_session_group_id', $fee_session_group_id);
            $this->db->where('fee_groups_id', $fee_groups_id);
            $this->db->where('feetype_id', $feetype_id);
            $this->db->where('id !=', $id);
            $query = $this->db->get('fee_groups_feetype');
            if ($query->num_rows() > 0) {
                return TRUE;
            } else {
                return FALSE;
            }
        } else {
            return FALSE;
        }
    }



    public function getFeeSessionGroupID($id = null,$session_id = null) {
        $this->db->select('fee_session_groups.*');
        $this->db->from('fee_session_groups');
        $this->db->where('fee_session_groups.session_id', $session_id);
        if ($id != null) {
            $this->db->where('fee_session_groups.fee_groups_id', $id);
        }
        $query = $this->db->get();

        $result = $query->row_array();
        // foreach ($result as $key => $value) {
        //     $value->feetypes = $this->getfeeTypeByGroup($value->fee_groups_id, $value->id);
        // }
        return $result;
    }



        /////////////////////////////////////////////////////////////////////
        public function getFeesByGroup2($id = null, $is_system = 1,$type = null,$student_session_id = null,$type_check = 'No') {

            $this->db->select('fee_session_groups.*,fee_groups.name as `group_name`,fee_groups_feetype.id as `fee_groups_feetype_id`');
          
            // $this->db->select('fee_session_groups.*,fee_groups.name as `group_name`,student_fees_master.amount as `student_amount`');
            $this->db->from('fee_session_groups');
            $this->db->join('fee_groups', 'fee_groups.id = fee_session_groups.fee_groups_id');
            $this->db->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id');
    
            // $this->db->join('student_fees_master', 'student_fees_master.fee_session_group_id = fee_session_groups.id','left');
    
            $this->db->where('fee_session_groups.session_id', $this->current_session);
    
            // if($student_session_id != null){
             
            // $this->db->where('student_fees_master.student_session_id', $student_session_id);
            // }
            if($type != null){
                $this->db->where('fee_groups.type', $type);
                if($type_check == 'Yes'){ 
                $this->db->or_where('fee_groups.type', Null); 
                }
            }
          
            if($is_system == 1)
                $this->db->where('fee_groups.is_system', 0);
            if ($id != null) {
                $this->db->where('fee_session_groups.id', $id);
            }
            $query = $this->db->get();
    // 
            $result = $query->result();
            foreach ($result as $key => $value) {
                $value->feetypes = $this->getfeeTypeByGroup($value->fee_groups_id, $value->id);
                if($student_session_id != null){
                // $value->student_amount = $this->getStudentFeesFromMaster($value->id,$student_session_id);
                $value->student_amount = $this->getStudentFeesFromMaster2($value->id,$student_session_id);
                }
            }
            // print_r($result); exit;
            // print_r(count($result)); exit;
            return $result;
        }

        public function getStudentFeesFromMaster2($fee_session_group_id,$student_session_id){

            $this->db->where('student_session_id', $student_session_id);
                $this->db->where('fee_session_group_id', $fee_session_group_id);
                $this->db->where('voucher_id !=', null);
                $q = $this->db->get('student_fees_master');
        
                if ($q->num_rows() > 0) {
                $row = $q->row();
                // $this->db->where('id', $row->id);
                    return $row;
                } else {
                  
                    return false;
                }
        }
        
           

}
