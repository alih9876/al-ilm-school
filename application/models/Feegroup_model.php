<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feegroup_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function get($id = null) {
        $this->db->select()->from('fee_groups');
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


    public function checkFeeGroupByName($name) {
        $this->db->select()->from('fee_groups');
        $this->db->where('is_system', 0);
        $this->db->where('name', $name);
        $this->db->or_where('name', $name);
        $this->db->order_by('id','desc');
        $query = $this->db->get();
        // print_r($query->row_array());
        // exit;
        return $query->row_array();
    }



    function getArrearFeeGroupID() {
        $this->db->select('fee_groups.id')->from('fee_groups');
        $this->db->where('name', 'ARREARS');
        $this->db->or_where('name', 'Arrears');
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row_array();
        } else {
            return FALSE;
        }
    }


    public function getAnnualGroupIDByName() {
        $this->db->select()->from('fee_groups');
        $this->db->where('is_system', 0);
        $this->db->where('name', "ANNUAL CHARGES");
        $this->db->or_where('name', "Annual Charges");
        $this->db->or_where('name', "annual charges");
        $this->db->order_by('id');
        $query = $this->db->get();
        return $query->row_array();
    }


    public function getAdmissionGroupIDByName() {
        $this->db->select()->from('fee_groups');
        $this->db->where('is_system', 0);
        $this->db->where('name', "ADMISSION CHARGES");
        $this->db->or_where('name', "Admission Charges");
        $this->db->or_where('name', "admission charges");
        $this->db->order_by('id');
        $query = $this->db->get();
        return $query->row_array();
    }



    public function getTutionGroupIDsByName() {
        $this->db->select()->from('fee_groups');
        $this->db->where('is_system', 0);
        $this->db->where('name', "TUTION FEE ( SCIENCE )");
        $this->db->or_where('name', "TUTION FEE ( COMMERECE )");
        $this->db->or_where('name', "TUTION FEE ( ARTS )");
        $this->db->or_where('name', "TUTION FEE M.COM FUU");
        $this->db->or_where('name', "TUTION FEE M.COM SU");
        $this->db->or_where('name', "Tution Fee ( SCIENCE )");
        $this->db->or_where('name', "Tution Fee ( COMMERECE )");
        $this->db->or_where('name', "Tution Fee ( ARTS )");
        $this->db->or_where('name', "Tution Fee M.COM FUU");
        $this->db->or_where('name', "Tution Fee M.COM SU");
        $this->db->or_where('name', "Tution fee ( SCIENCE )");
        $this->db->or_where('name', "Tution fee ( COMMERECE )");
        $this->db->or_where('name', "Tution fee ( ARTS )");
        $this->db->or_where('name', "Tution fee M.COM FUU");
        $this->db->or_where('name', "Tution fee M.COM SU");
        
        $this->db->order_by('id');
        $query = $this->db->get();
        return $query->result_array();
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
        $this->db->delete('fee_groups');
		$message      = DELETE_RECORD_CONSTANT." On  fee groups id ".$id;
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
            $this->db->update('fee_groups', $data);
			$message      = UPDATE_RECORD_CONSTANT." On  fee groups id ".$data['id'];
			$action       = "Update";
			$record_id    = $id = $data['id'];
			$this->log($message, $record_id, $action);
			
        } else {
            $this->db->insert('fee_groups', $data);
            $id= $this->db->insert_id();
			$message      = INSERT_RECORD_CONSTANT." On  fee groups id ".$id;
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
        $this->db->where('name', $name);
        $this->db->where('id !=', $id);

        $query = $this->db->get('fee_groups');
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function checkGroupExistsByName($name) {
        $this->db->where('name', $name);
        $query = $this->db->get('fee_groups');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }


    function getActiveFeeGroups($session_id,$month_name = null,$month_name_capital= null,$month_name_small = null) {
      
        $this->db->select('fee_groups.*')->from('fee_groups');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.fee_groups_id = fee_groups.id');
        // $this->db->where('fee_groups.month_number', $month_number);
        $this->db->group_start();
        $this->db->like('fee_groups.name', $month_name_capital, 'both');
        $this->db->or_like('fee_groups.name', $month_name, 'both');
        $this->db->or_like('fee_groups.name', $month_name_small, 'both');
        $this->db->group_end();
        $this->db->where('fee_groups_feetype.session_id', $session_id);
        $this->db->group_by('fee_groups_feetype.fee_groups_id');
        $this->db->order_by('fee_groups.id');
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row_array();
        } else {
            return FALSE;
        }
    }






    function getCurrentMonthFeeGroupID( $fullMonthName1, $fullMonthName2,$fullMonthName3,$fullMonthName4) {
        $this->db->select('fee_groups.id')->from('fee_groups');
        $this->db->like('name', $fullMonthName1);
        $this->db->or_like('name', $fullMonthName2);
        $this->db->or_like('name', $fullMonthName3);
        $this->db->or_like('name', $fullMonthName4);
        $this->db->order_by('fee_groups.id','desc');
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row_array();
        } else {
            return FALSE;
        }
    }




}
