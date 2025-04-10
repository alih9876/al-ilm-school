<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Stuattendence_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->current_date    = $this->setting_model->getDateYmd();
        $this->load->model("staffattendancemodel");
        $this->load->model("student_model");
        $this->config->load("mailsms");
        $this->load->library('mailsmsconf');

    }

    public function get($id = null)
    {
        $this->db->select()->from('student_attendences');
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

    //////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////
    public function get_shifts($id = null)
    {
        $this->db->select()->from('shifts');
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
    ///////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////

    public function get_shift_classes($id, $session_id){
        $this->db->where('shift_id', $id);
        $sshifts = $this->db->get('student_shifts');
        $sids = array();
        $classes = array();
        if($sshifts->num_rows() > 0){
            $sshifts = $sshifts->result();
            foreach ($sshifts as $shift) {
                $sids[] = $shift->student_id;
            }
            if(!empty($sids)){
                $res = $this->db->query("SELECT DISTINCT class_id from student_session WHERE session_id = ".$session_id." AND  student_id IN  (".implode(",", $sids).")");
                $res = $res->result();
                foreach ($res as $class) {
                    $classes[] = $class->class_id;
                }                
            }
            return $classes;
            if(!empty($classes)){
                /*$res = $this->db->query("SELECT * FROM classes WHERE in IN (".implode(",", $classes).")");
                return $class_array = $res->result();*/
            }
            // print_r($classes);exit;
            
        }
        
    }
    public function remove_shift($id)
    {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        $this->db->delete('shifts'); //class record delete.

        $this->db->where('shift_id', $id);
        $this->db->delete('student_shifts'); //class_sections record delete.

        $this->db->where('shift_id', $id);
        $this->db->update('staff', ['shift_id' => null]); //staff record delete.

        $message   = DELETE_RECORD_CONSTANT . " On shifts id " . $id;
        $action    = "Delete";
        $record_id = $id;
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

    public function onlineattendence($data)
    {

        $this->db->where('student_session_id', $data['student_session_id']);
        $this->db->where('date', $data['date']);
        $q = $this->db->get('student_attendences');

        if ($q->num_rows() == 0) {
            $this->db->insert('student_attendences', $data);
            return ($this->db->affected_rows() != 1) ? false : true;
        }
        return false;

    }

    public function add($data)
    {



        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('student_attendences', $data);
            $message   = UPDATE_RECORD_CONSTANT . " On  student attendences id " . $data['id'];
            $action    = "Update";
            $record_id = $data['id'];
            $this->log($message, $record_id, $action);
            
        } else {
            $this->db->insert('student_attendences', $data);
            $id        = $this->db->insert_id();
            $message   = INSERT_RECORD_CONSTANT . " On  student attendences id " . $id;
            $action    = "Insert";
            $record_id = $id;
            $this->log($message, $record_id, $action);
            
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
                //return $return_value;
            }
        }

        public function add_shift($data, $calsses)
        {

        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('shifts', $data);
            $class_id = $data['id'];
            $message      = UPDATE_RECORD_CONSTANT." On shifts id ".$data['id'];
            $action       = "Update";
            $record_id    = $data['id'];
            $shift_id = $data['id'];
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
            $this->db->insert('shifts', $data);
            $shift_id = $this->db->insert_id();

            $message      = INSERT_RECORD_CONSTANT." On shifts id ".$shift_id;
            $action       = "Insert";
            $record_id    = $shift_id;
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

        $st_shifts_array = array();
        // var_dump($calsses);
        // exit;
        
        if(is_array($calsses)){
            foreach ($calsses as $vec_key => $class) {
                $studentsList          = $this->student_model->searchByClassSection($class);
                foreach ($studentsList as $student) {
                    $student_id = $student['id'];
                    $shift_array = array(
                        'student_id'   => $student_id,
                        'shift_id' => $shift_id,
                    );
                    // $this->db->where('student_id', $student_id);
                    // $this->db->delete('student_shifts');
                    $st_shifts_array[] = $shift_array;
                }

            }
        }
        if(!empty($st_shifts_array)){
            $this->db->where('shift_id', $shift_id);
            $this->db->delete('student_shifts');
            $this->db->insert_batch('student_shifts', $st_shifts_array);
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
    }


    public function searchAttendenceClassSection($class_id, $section_id, $date)
    {

        $sql = "select student_sessions.attendence_id,student_sessions.attendence_dt,students.firstname,student_sessions.date,student_sessions.remark,student_sessions.biometric_attendence,students.roll_no,students.admission_no,students.lastname,student_sessions.attendence_type_id,student_sessions.id as student_session_id, attendence_type.type as `att_type`,attendence_type.key_value as `key` from students ,(SELECT student_session.id,student_session.student_id ,IFNULL(student_attendences.date, 'xxx') as date,IFNULL(student_attendences.created_at, 'xxx') as attendence_dt,student_attendences.remark,student_attendences.biometric_attendence, IFNULL(student_attendences.id, 0) as attendence_id,student_attendences.attendence_type_id FROM `student_session` LEFT JOIN student_attendences ON student_attendences.student_session_id=student_session.id  and student_attendences.date=" . $this->db->escape($date) . " where  student_session.session_id=" . $this->db->escape($this->current_session) . " and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . ") as student_sessions   LEFT JOIN attendence_type ON attendence_type.id=student_sessions.attendence_type_id where student_sessions.student_id = students.id and students.is_active = 'yes' ORDER BY students.id desc";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function searchAttendenceReport($class_id, $section_id, $date)
    {

        $sql = "select student_sessions.attendence_id,students.firstname,student_sessions.date,student_sessions.remark,students.roll_no,students.admission_no,students.lastname,student_sessions.attendence_type_id,student_sessions.id as student_session_id, attendence_type.type as `att_type`,attendence_type.key_value as `key` from students ,(SELECT student_session.id,student_session.student_id ,IFNULL(student_attendences.date, 'xxx') as date,student_attendences.remark, IFNULL(student_attendences.id, 0) as attendence_id,student_attendences.attendence_type_id FROM `student_session` LEFT JOIN student_attendences ON student_attendences.student_session_id=student_session.id  and student_attendences.date=" . $this->db->escape($date) . " where  student_session.session_id=" . $this->db->escape($this->current_session) . " and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . ") as student_sessions   LEFT JOIN attendence_type ON attendence_type.id=student_sessions.attendence_type_id where student_sessions.student_id=students.id  and students.is_active = 'yes' ";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function searchAttendenceClassSectionPrepare($class_id, $section_id, $date)
    {
        $query = $this->db->query("select student_sessions.attendence_id,student_sessions.remark,students.firstname,students.admission_no,student_sessions.date,students.roll_no,students.lastname,student_sessions.attendence_type_id,student_sessions.id as student_session_id from students ,(SELECT student_session.id,student_session.student_id ,IFNULL(student_attendences.date, 'xxx') as date,student_attendences.remark,IFNULL(student_attendences.id, 0) as attendence_id,student_attendences.attendence_type_id FROM `student_session` RIGHT JOIN student_attendences ON student_attendences.student_session_id=student_session.id  and student_attendences.date=" . $this->db->escape($date) . " where  student_session.session_id=" . $this->db->escape($this->current_session) . " and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . ") as student_sessions where student_sessions.student_id=students.id ");
        return $query->result_array();
    }

    public function searchBAttendenceClassSectionPrepare($class_id, $section_id, $date)
    {
     $query = "
     SELECT students.firstname,students.admission_no,students.roll_no,
     students.lastname,student_session.id
     as student_session_id, b.posted,b.log_time,b.device
     from biometric_logs b 
     LEFT JOIN students ON students.id = b.student_id
     LEFT JOIN student_session ON student_session.student_id = b.student_id
     WHERE DATE(log_time) = " . $this->db->escape($date) . "
     AND student_session.session_id=" . $this->db->escape($this->current_session) . " and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id);
            // exit;
     $query = $this->db->query($query);
           /* WHERE 
            ,
            (SELECT student_session.id,student_session.student_id ,IFNULL(student_attendences.date, 'xxx') as date,student_attendences.remark,IFNULL(student_attendences.id, 0) as attendence_id,student_attendences.attendence_type_id FROM `student_session` RIGHT JOIN student_attendences ON student_attendences.student_session_id=student_session.id  and student_attendences.date=" . $this->db->escape($date) . " where  student_session.session_id=" . $this->db->escape($this->current_session) . " and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . ") as student_sessions where student_sessions.student_id=students.id ");*/
            return $query->result_array();
        }

        public function count_attendance_obj($month, $year, $student_id, $attendance_type = 1)
        {

            $query = $this->db->select('count(*) as attendence')->join("student_session", "student_attendences.student_session_id = student_session.id")->where(array('student_attendences.student_session_id' => $student_id, 'month(date)' => $month, 'year(date)' => $year, 'student_attendences.attendence_type_id' => $attendance_type))->get("student_attendences");

            return $query->row()->attendence;

        }

        public function attendanceYearCount()
        {

            $query = $this->db->select("distinct year(date) as year")->get("student_attendences");

            return $query->result_array();
        }

        public function getTodayDayAttendance($total_student){

           $query = $this->db->query("SELECT 
            concat(round((sum( case when `attendence_type_id`=1 then 1 else 0 end)*100/".$total_student."),2),'%') as present, concat(round((sum( case when `attendence_type_id`=3 then 1 else 0 end)*100/".$total_student."),2),'%') as late,
                concat(round((sum( case when `attendence_type_id`=4 then 1 else 0 end)*100/".$total_student."),2),'%') as absent,concat(round((sum( case when `attendence_type_id`=6 then 1 else 0 end)*100/".$total_student."),2),'%') as half_day,sum( case when `attendence_type_id`=1 then 1 else 0 end) as total_present,sum( case when `attendence_type_id`=3 then 1 else 0 end) as total_late,sum( case when `attendence_type_id`=4 then 1 else 0 end) as total_absent,sum( case when `attendence_type_id`=6 then 1 else 0 end) as total_half_day FROM `student_attendences` inner join student_session on student_attendences.student_session_id=student_session.id where date_format(date,'%Y-%m-%d')='".date('Y-m-d')."' and student_session.session_id='".$this->current_session."'");
            return $query->row_array();
        }

        public function student_attendences($condition,$date_condition){

           $query=$this->db->query("SELECT `classes`.`id` AS `class_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`,  `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`father_name`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`gender`, `students`.`rte`, `student_session`.`session_id`,`date` FROM `student_attendences` INNER JOIN `student_session` ON `student_session`.`id` = `student_attendences`.`student_session_id` INNER JOIN `students` ON `student_session`.`student_id` = `students`.`id` JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` JOIN `sections` ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE `student_session`.`session_id` = '".$this->current_session."' AND `students`.`is_active` = 'yes' ".$condition." group by students.id  ORDER BY `students`.`id`");

        // $this->db->select('classes.id AS `class_id`,students.id,classes.class,sections.id AS `section_id`,sections.section,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,     students.dob ,students.current_address,    students.permanent_address,IFNULL(students.category_id, 0) as `category_id`,IFNULL(categories.category, "") as `category`,      students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code ,students.father_name , students.guardian_name , students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.gender,students.rte,student_session.session_id,')->from('student_attendences');
        // $this->db->join('student_session', 'student_session.id = student_attendences.student_session_id','inner');
        // $this->db->join('students', 'student_session.student_id = students.id','inner');        
        // $this->db->join('classes', 'student_session.class_id = classes.id');
        // $this->db->join('sections', 'sections.id = student_session.section_id');
        // $this->db->join('categories', 'students.category_id = categories.id','left');
        // $this->db->where('student_session.session_id', $this->current_session);
        // $this->db->where('students.is_active', 'yes');

        // $this->db->group_by('students.id');

        // if ($condition != null) {

        //     $this->db->where($condition);

        // }

        // $this->db->order_by('students.id');
        // $query = $this->db->get();
           return $query->result_array();
       }

       public function checkholidatbydate($date){
        $where['attendence_type_id']='5';
        $where['date']=date('Y-m-d',strtotime($date));
        $query=$this->db->select('count(*) as day ')->where($where)->get('student_attendences')->row_array();
        return $query['day'];

    }

    public function biometric_attlog($limit=null,$offset=NULL){
        return $this->db->select('student_attendences.*,CONCAT_WS(students.firstname," ",students.lastname) as name')->from('student_attendences')->join('student_session','student_session.id=student_attendences.student_session_id','left')->join('students','student_session.student_id=students.id','left')->where('biometric_attendence',1)->limit($limit, $offset)->get()->result_array();
    }

    public function biometric_attlogcount(){
        $count=$this->db->select('count(*) as total')->from('student_attendences')->where('biometric_attendence',1)->get()->row_array();
        return $count['total'];
    }









































    ///////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////
    public function process_biometric($session_id)
    {
        $this->db->select()->from('biometric_logs');
        $this->db->where('posted', 0);
        $this->db->order_by('log_time');
        // $this->db->where('staff_id', 2);
        $query = $this->db->get();
        $logs = $query->result_array();


        // var_dump($logs);exit;
        $st_log_ids = array();
        $stf_log_ids = array();
        $present_list = array();
        // ini_set('display_errors', 1);
        $this->load->model("setting_model");
        $settings = $this->setting_model->getSetting();   
        


        foreach ($logs as $log) {
            $utype = $log['utype'];
            if($utype == 2){
                //Staff Attendance
                $this->db->where('id', $log['staff_id']);
                $sshift = $this->db->get('staff');

                if($sshift->num_rows() > 0){
                    // exit;
                    $ashift = $sshift->row();   
                    $ashift = $ashift->shift_id;
                    $shift = $this->get_shifts($ashift);

                    if(!isset($shift['shift_start']))
                        continue;
                    $sch_start = $shift['shift_start'];
                    $sch_end = $shift['shift_end'];
                    $mark_late = $shift['mark_late'];
                    $mark_absent = $shift['mark_absent'];
                    $checkout_start = $shift['checkout_start']; 


                }
                else 
                    continue;
                $ltime = new DateTime($log['log_time']);
                $date = $ltime->format('Y-m-d');
                $time = $ltime->format('H:i:s');
                
                



                $endTime = strtotime("+".$mark_late." minutes", strtotime($sch_start));
                $mark_late = date("H:i:s", $endTime);

                $endTime = strtotime("+".$mark_absent." minutes", strtotime($sch_start));
                $mark_absent = date("H:i:s", $endTime);
                $check = '';
                // echo $time;
                // echo $mark_late;
                


                



                if(strtotime($time) <= strtotime($sch_start) || strtotime($time) <= strtotime($mark_late)){
                    // $check = 'Checkin';
                    $check = 1;

                }
                if(strtotime($time) >= strtotime($mark_late) && strtotime($time) < strtotime($mark_absent) ){
                    // echo $check = 'Late Checkin';
                    $check = 2;

                }
                if(strtotime($time) >= strtotime($mark_absent) && strtotime($time) < strtotime($checkout_start)){
                    // $check = 'Absent';
                    $check = 3;

                }
                
                if(strtotime($time) >= strtotime($checkout_start) ){
                    // $check = 'checkout';
                    $check = 7;

                }




                $this->db->order_by('check_time', 'DESC');
                $this->db->where([
                    'staff_id' => $log['staff_id'],
                    'date' => date('Y-m-d',strtotime($log['log_time']))
                ]);
                
                $check_record = $this->db->get('staff_attendance');






                // var_dump($check_record);exit;
                if($check_record->num_rows() > 0 && $check != 7){
               

                    $res = $check_record->row();

                    if( $res->staff_attendance_type_id == 1 || $res->staff_attendance_type_id == 2){
                        $this->db->where('id', $log['id']);
                        $this->db->update('biometric_logs', ['log_type'=>10,'posted'=>1]);
                        continue;
                    }
                    if($res->staff_attendance_type_id == 4){
                     $this->db->where('id',$log['id']);
                     $this->db->update('biometric_logs',['posted'=>1, 'log_type'=> 10]);   
                     continue;
                 }
             }
            //  else if($check_record->num_rows() > 0 && $check == 7){

            //  }
             else{
                if($check == 7){
                  
                }
            }






            $arr = array(
                'staff_id' => $log['staff_id'],
                'staff_attendance_type_id' => $check,
                'check_time' => $log['log_time'],
                'date' => date('Y-m-d',strtotime($log['log_time'])),
                'created_at' => date('Y-m-d h:i:s'),
                'remark' => 'auto marked biometric'
            );

            $stf_log_ids[] = $log['staff_id'];  

            
                // print_r($arr);
                $this->db->order_by('check_time', 'DESC');
                $this->db->where([
                    'staff_id' => $log['staff_id'],
                    'date' => date('Y-m-d',strtotime($log['log_time'])),
                    'staff_attendance_type_id' => 7,
                ]);
                
                $check_exists = $this->db->get('staff_attendance');

                if($check_exists->num_rows() === 0){
            $this->staffattendancemodel->add($arr);
                }


                // var_dump( $stf_log_ids);
                // exit("6");

            $this->db->where('id',$log['id']);
            $this->db->update('biometric_logs',['posted'=>1]);
        }
    }
        // exit;
    


    if(!empty($stf_log_ids)){


        $this->db->from('staff');
        $this->db->where("is_active", 1);
        $query = $this->db->get();
        $staff = $query->result_array();



       // print_r($staff);exit;
        $absent_list = array();
        if(!empty($staff)){
            foreach ($staff as $stf) {
                $check_rec = $this->db->query("SELECT count(*) as numb FROM staff_attendance WHERE staff_id = ".$stf['id']." AND date = '". date('Y-m-d',strtotime($log['log_time'])) ."' ");
                $res = $check_rec->row();


                if($res->numb == 0){
                    $absent_list[] = $stf['id'];



                    $arr = array(
                        'staff_id' => $stf['id'],
                        'created_at' => date('Y-m-d h:i:s'),
                        'staff_attendance_type_id' => 3,
                        'date' => date('Y-m-d',strtotime($log['log_time'])),
                        'remark' => 'auto marked absent biometric'
                    );
                    $insert_id = $this->staffattendancemodel->add($arr);    
                }

            }
            $attendance_list['present'] = $stf_log_ids;
            $attendance_list['absent'] = $absent_list;



            if (!empty($absent_list) || !empty($st_log_ids)) {
                // print_r($attendance_list);exit;
                $this->mailsmsconf->mailsms('staff_attendence', $attendance_list, $date);

                    // var_dump("HIIIIIIIIIIIIIIIIIII");
                    // exit("4");
            }
        }
    }
        // var_dump($stf_log_ids);
        // exit("2");

        // exit;
}
















































    ///////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////////
public function periodic_biometric_students($session_id)
{

    $st_log_ids = array();
    $stf_log_ids = array();
    $present_list = array();        
    $this->load->model("setting_model");
    $settings = $this->setting_model->getSetting();


    $this->db->select()->from('biometric_logs');
    $this->db->where('posted', 0);
    $this->db->where('utype', 1);
    $query = $this->db->get();
    $logs = $query->result_array();   

    foreach ($logs as $log) {
       
        $this->db->where('student_id', $log['student_id']);
        $sshift = $this->db->get('student_shifts');
        if($sshift->num_rows() > 0){
          
            $ashift = $sshift->row();   
            $ashift = $ashift->shift_id;
            $shift = $this->get_shifts($ashift);
                    // var_dump($shift);
            $sch_start = $shift['shift_start'];
            $sch_end = $shift['shift_end'];
            $mark_late = $shift['mark_late'];
            $mark_absent = $shift['mark_absent'];
            $checkout_start = $shift['checkout_start'];
        }
        else {
         
            continue;
        }
   
     
        $ltime = new DateTime($log['log_time']);
        $date = $ltime->format('Y-m-d');
        $time = $ltime->format('h:i:s');

        $endTime = strtotime("+".$mark_late." minutes", strtotime($sch_start));
        $mark_late = date("h:i:s", $endTime);

        $endTime = strtotime("+".$mark_absent." minutes", strtotime($sch_start));
        $mark_absent = date("h:i:s", $endTime);

        $check = 10;

        if(strtotime($time) <= strtotime($sch_start) || strtotime($time) <= strtotime($mark_late)){
                    // $check = 'Checkin';
            $check = 1;
        }
        if(strtotime($time) >= strtotime($mark_late) && strtotime($time) < strtotime($mark_absent) ){
                    // $check = 'Late Checkin';
            $check = 3;
        }
        if(strtotime($time) >= strtotime($mark_absent) && strtotime($time) < strtotime($checkout_start)){
                    // $check = 'Absent';
            $check = 4;
        }

        if(strtotime($time) >= strtotime($checkout_start) ){
                    // $check = 'checkout';
            $check = 7;
        }
                // var_dump($check);
                // continue;
        if($check == 10){
                    // echo $time;
                    // echo 'asd';
                    // echo $checkout_start;
                    // echo $sch_start;exit;
        }                

        $this->db->select('id','student_id')->from('student_session');
        $this->db->where('student_id', $log['student_id']);
        $this->db->order_by('id','desc');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
                // echo 'yes';exit;
            $qr = $q->row_array();
            $student_session_id = $qr['id'];
            $stuattendence = array();
            $stuattendence['student_session_id'] = $student_session_id;
            $stuattendence['biometric_attendence'] = 1;
            $stuattendence['date'] = $date;
            $stuattendence['remark'] = 'Biometric auto marked';
            $stuattendence['attendence_type_id'] = $check;

            $stuattendence['is_active'] = 'no';
            $this->db->where($stuattendence);
                    //Check if already exists
                    // print_r($stuattendence);
            $check_record = $this->db->get('student_attendences');
                    // var_dump($check_record->num_rows());
            if($check_record->num_rows() > 0){
                $this->db->where('id', $log['id']);
                $this->db->update('biometric_logs', ['log_type'=>10,'posted'=>1]);
                continue;
            }
            $stuattendence['check_time'] = $log['log_time'];
            $stuattendence['biometric_device_data'] = json_encode($log);
            $stuattendence['created_at'] = date('Y-m-d H:i:s');
            $stuattendence['updated_at'] = date('Y-m-d H:i:s');

            $this->db->insert('student_attendences', $stuattendence);
            $st_log_ids[] = $log['student_id'];
            $present_list[] = $student_session_id;
            if($this->db->affected_rows() == 1){
                $this->db->where('id',$log['id']);
                $this->db->update('biometric_logs',['log_type' => $check, 'posted'=>1]);
            }else{

            }

        }
    }
//    print_r($ii);
//    exit;
//    print_r($st_log_ids);
//    exit;
    if(!empty($st_log_ids)){
        $this->db->select('id,student_id')->from('student_session');
        $this->db->where('session_id', $session_id);

        $query = $this->db->get();
        $date = date('m.d.Y',strtotime($log['log_time']));

        echo 'sending to present';
        $this->mailsmsconf->mailsms('present_attendence', $present_list, $date);
    }
  
}





















    //////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////
public function process_biometric_students($session_id)
{
    $st_log_ids = array();
    $stf_log_ids = array();
    $present_list = array();        
    $this->load->model("setting_model");
    $settings = $this->setting_model->getSetting();

//Total 713 Records

    $this->db->select()->from('biometric_logs');
    $this->db->where('posted', 0);
    $this->db->where('utype', 1);

    // $this->db->where('DATE(log_time)','2023-11-23');
    // $this->db->limit(200, 0);
    // $this->db->limit(200);
    $query = $this->db->get();
    $logs = $query->result_array();  
    // echo count($logs); exit;
    foreach ($logs as $log) {

        $this->db->where('student_id', $log['student_id']);
        $sshift = $this->db->get('student_shifts');
        if($sshift->num_rows() > 0){

            $ashift = $sshift->row();   
            $ashift = $ashift->shift_id;
            $shift = $this->get_shifts($ashift);
                    // var_dump($shift);
            $sch_start = $shift['shift_start'];
            $sch_end = $shift['shift_end'];
            $mark_late = $shift['mark_late'];
            $mark_absent = $shift['mark_absent'];
            $checkout_start = $shift['checkout_start'];
        }
        else {
            continue;
        }

     

        $ltime = new DateTime($log['log_time']);
        $date = $ltime->format('Y-m-d');
        $time = $ltime->format('h:i:s');

        $endTime = strtotime("+".$mark_late." minutes", strtotime($sch_start));
        $mark_late = date("h:i:s", $endTime);

        $endTime = strtotime("+".$mark_absent." minutes", strtotime($sch_start));
        $mark_absent = date("h:i:s", $endTime);

        $check = 10;

        if(strtotime($time) <= strtotime($sch_start) || strtotime($time) <= strtotime($mark_late)){
                    // $check = 'Checkin';
            $check = 1;
        }
        if(strtotime($time) >= strtotime($mark_late) && strtotime($time) < strtotime($mark_absent) ){
                    // $check = 'Late Checkin';
            $check = 3;
        }
        if(strtotime($time) >= strtotime($mark_absent) && strtotime($time) < strtotime($checkout_start)){
                    // $check = 'Absent';
            $check = 4;
        }

        if(strtotime($time) >= strtotime($checkout_start) ){
                    // $check = 'checkout';
            $check = 7;
        }
                // var_dump($check);
                // continue;
        if($check == 10){
                    // echo $time;
                    // echo 'asd';
                    // echo $checkout_start;
                    // echo $sch_start;exit;
        }                

        $this->db->select('id','student_id')->from('student_session');
        $this->db->where('student_id', $log['student_id']);
        $this->db->order_by('id','desc');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
                // echo 'yes';exit;
            $qr = $q->row_array();
            $student_session_id = $qr['id'];
            $stuattendence = array();
            $stuattendence['student_session_id'] = $student_session_id;

            $stuattendence['biometric_attendence'] = 1;
            $stuattendence['date'] = $date;
            $stuattendence['remark'] = 'Biometric auto marked';
            $stuattendence['attendence_type_id'] = $check;

            $stuattendence['is_active'] = 'no';
            $this->db->where($stuattendence);
                    //Check if already exists
                    // print_r($stuattendence);
            $check_record = $this->db->get('student_attendences');
                    // var_dump($check_record->num_rows());
                  

            if($check_record->num_rows() > 0){
                $this->db->where('id', $log['id']);
                $this->db->update('biometric_logs', ['log_type'=>10,'posted'=>1]);
                continue;
            }
         
            //Total Log entries for today date  = 305
            $stuattendence['check_time'] = $log['log_time'];
            $stuattendence['biometric_device_data'] = json_encode($log);
            $stuattendence['created_at'] = date('Y-m-d H:i:s');
            $stuattendence['updated_at'] = date('Y-m-d H:i:s');
            ++$count;
            $this->db->insert('student_attendences', $stuattendence);
            $st_log_ids[] = $log['student_id'];
            $present_list[] = $student_session_id;
            if($this->db->affected_rows() == 1){
                $this->db->where('id',$log['id']);
                $this->db->update('biometric_logs',['log_type' => $check, 'posted'=>1]);

            }else{
                    // print_r($this->db->error());
            }

        }
    }

/*            //Temp ABC
        $this->db->select()->from('biometric_logs');
        $this->db->where('posted', 0);
        $this->db->where('raw_data IS NOT NULL', NULL, FALSE);
        $this->db->where('student_id IS NULL', NULL, FALSE);
        $this->db->where('staff_id IS NULL', NULL, FALSE);
        $query = $this->db->get();
        $logs = $query->result_array();      
        foreach ($logs as $log) {
            $raw = $log['raw_data'];
            $alog = explode(";", $raw);
            if(!empty($alog)){
                $this->db->where('biometric_id', $alog[0]);
                $abd = $this->db->get('students');
                $abd = $abd->row();
                if(!empty($abd)){
                  $log['student_id'] = $abd->id;
                  $log['utype'] = 1;
                  $this->db->where('id', $log['id']);
                  $this->db->update('biometric_logs', $log);
              }else{
                continue;
            }
            continue;
        }else{
            continue;
        }
        $this->db->where('student_id', $log['student_id']);
        $sshift = $this->db->get('student_shifts');
        if($sshift->num_rows() > 0){

            $ashift = $sshift->row();   
            $ashift = $ashift->shift_id;
            $shift = $this->get_shifts($ashift);
                    // var_dump($shift);
            $sch_start = $shift['shift_start'];
            $sch_end = $shift['shift_end'];
            $mark_late = $shift['mark_late'];
            $mark_absent = $shift['mark_absent'];
            $checkout_start = $shift['checkout_start'];
        }
        else {
            continue;
        }
        $ltime = new DateTime($log['log_time']);
        $date = $ltime->format('Y-m-d');
        $time = $ltime->format('h:i:s');

        $endTime = strtotime("+".$mark_late." minutes", strtotime($sch_start));
        $mark_late = date("h:i:s", $endTime);

        $endTime = strtotime("+".$mark_absent." minutes", strtotime($sch_start));
        $mark_absent = date("h:i:s", $endTime);

        $check = 10;

        if(strtotime($time) <= strtotime($sch_start) || strtotime($time) <= strtotime($mark_late)){
                    // $check = 'Checkin';
            $check = 1;
        }
        if(strtotime($time) >= strtotime($mark_late) && strtotime($time) < strtotime($mark_absent) ){
                    // $check = 'Late Checkin';
            $check = 3;
        }
        if(strtotime($time) >= strtotime($mark_absent) && strtotime($time) < strtotime($checkout_start)){
                    // $check = 'Absent';
            $check = 4;
        }

        if(strtotime($time) >= strtotime($checkout_start) ){
                    // $check = 'checkout';
            $check = 7;
        }
                // var_dump($check);
                // continue;
        if($check == 10){
                    // echo $time;
                    // echo 'asd';
                    // echo $checkout_start;
                    // echo $sch_start;exit;
        }                

        $this->db->select('id','student_id')->from('student_session');
        $this->db->where('student_id', $log['student_id']);
        $this->db->order_by('id','desc');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
                // echo 'yes';exit;
            $qr = $q->row_array();
            $student_session_id = $qr['id'];
            $stuattendence = array();
            $stuattendence['student_session_id'] = $student_session_id;

            $stuattendence['biometric_attendence'] = 1;
            $stuattendence['date'] = $date;
            $stuattendence['remark'] = 'Biometric auto marked';
            $stuattendence['attendence_type_id'] = $check;

            $stuattendence['is_active'] = 'no';
            $this->db->where($stuattendence);
                    //Check if already exists
                    // print_r($stuattendence);
            $check_record = $this->db->get('student_attendences');
                    // var_dump($check_record->num_rows());
            if($check_record->num_rows() > 0){
                $this->db->where('id', $log['id']);
                $this->db->update('biometric_logs', ['log_type'=>10,'posted'=>1]);
                continue;
            }
            $stuattendence['check_time'] = $log['log_time'];
            $stuattendence['biometric_device_data'] = json_encode($log);
            $stuattendence['created_at'] = date('Y-m-d H:i:s');
            $stuattendence['updated_at'] = date('Y-m-d H:i:s');

            $this->db->insert('student_attendences', $stuattendence);
            $st_log_ids[] = $log['student_id'];
            $present_list[] = $student_session_id;
            if($this->db->affected_rows() == 1){
                $this->db->where('id',$log['id']);
                $this->db->update('biometric_logs',['log_type' => $check, 'posted'=>1]);

            }else{
                    // print_r($this->db->error());
            }

        }
    }
            //Temp ABC*/
    // exit;
    if(!empty($st_log_ids)){
        /*$this->db->select('id,student_id')->from('student_session');
        $this->db->where('session_id', $session_id);
        
        $query = $this->db->get();*/
        $date = date('m.d.Y',strtotime($log['log_time']));

     
            // echo 'sending to present';
        
        $this->mailsmsconf->mailsms('present_attendence', $present_list, $date);
                // echo count($present_list);
            // echo 'sent to present';

            // exit;
       /* $absent_list = array();
        // var_dump($query);
        if($query->num_rows() > 0){
            $sessions = $query->result_array();
            // print_r($sessions);exit;
            foreach ($sessions as $session) {
               if(in_array($session['student_id'], $st_log_ids)){
                // echo 'Here it is';exit;
                //Attendance marked, don't do anything
               }else{
                // Mark this as absent
                $stuattendence = array();
                $stuattendence['student_session_id'] = $session['id'];
                $stuattendence['biometric_attendence'] = 1;
                $stuattendence['date'] = date('Y-m-d',strtotime($log['log_time']));
                $stuattendence['attendence_type_id'] = 4;
                $stuattendence['is_active'] = 'no';
                $stuattendence['remark'] = 'auto marked absent on biometric update';
                $stuattendence['created_at'] = date('Y-m-d H:i:s');
                $stuattendence['updated_at'] = date('Y-m-d H:i:s');

                    // $this->db->where('student_session_id', $stuattendence['student_session_id']);
                    // $this->db->where('date', $stuattendence['date']);
                    // $this->db->delete('student_attendences');

                $absent_list[] = $stuattendence['student_session_id'];
                        // exit;
                $this->db->insert('student_attendences', $stuattendence);

                    // $log_ids[] = $log['student_id'];
                if($this->db->affected_rows() == 1){
                }else{
                    // print_r($this->db->error());
                }

            }
        }
        if (!empty($absent_list)) {
            $this->mailsmsconf->mailsms('absent_attendence', $absent_list, $date);
        }
    }*/
}
}


















    //////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////////////////
public function process_absent_students($session_id, $date = NULL) {
    if($date == NULL)
        $date = date("Y-m-d");
    $this->db->where('date', $date);
    $this->db->where('attendence_type_id', 1);
    $st_log_ids = array();
    $today_present = $this->db->get("student_attendences");
    if($today_present->num_rows() > 0){
        $tps = $today_present->result_array();
        foreach($tps as $tp){
            $this->db->where("id", $tp['student_session_id']);
            $qr = $this->db->get("student_session");
            $res = $qr->row_array();
            $st_log_ids[] = $res['student_id'];
        }
    }

    // CHeck for shifts that time has passed and later get student ids of those shifts.
    $res = $this->db->query("SELECT id from `shifts` where DATE_FORMAT(NOW()+INTERVAL 5 HOUR,'%H:%i:%s') > shift_start+INTERVAL 1 HOUR");
    $shifts = array();
    $res = $res->result();
    foreach ($res as $shft) {
        $shifts[] = $shft->id;
    }
$shift_students = array();
    if(!empty($shifts))
{
    $res = $this->db->query("SELECT students.id from `students` LEFT JOIN student_shifts ss ON ss.student_id = students.id WHERE ss.shift_id IN (".implode(",", $shifts).")");
    
    $res = $res->result();
    foreach ($res as $sst) {
        $shift_students[] = $sst->id;
    }
}
    // echo "SELECT id from `shifts` where DATE_FORMAT(NOW(),'%H:%i:%s') > shift_start+INTERVAL 1 HOUR";
    // print_r($shifts);exit;


    $this->db->select('id,student_id')->from('student_session');
    $this->db->where('session_id', $session_id);
    $query = $this->db->get();
    $absent_list = array();
        // var_dump($query);

    if($query->num_rows() > 0){
        $sessions = $query->result_array();
            // print_r($sessions);exit;

        foreach ($sessions as $session) {
           if(in_array($session['student_id'], $st_log_ids)){
                //Attendance marked, don't do anything

           }else{
            if(!in_array($session['student_id'], $shift_students)){
                continue;
                // It means user is not in a shift till this time.
            }
                // Mark this as absent

            $stuattendence = array();
            $stuattendence['student_session_id'] = $session['id'];
            $stuattendence['biometric_attendence'] = 1;
            $stuattendence['date'] = $date;
            $stuattendence['attendence_type_id'] = 4;
            $stuattendence['is_active'] = 'no';
            $stuattendence['remark'] = 'auto marked absent on biometric update';
            

            $this->db->where($stuattendence);
            $q = $this->db->get('student_attendences');

            if ($q->num_rows() > 0) {
                continue;
            }

            $stuattendence['created_at'] = date('Y-m-d H:i:s');
            $stuattendence['updated_at'] = date('Y-m-d H:i:s');


            $absent_list[] = $stuattendence['student_session_id'];
                        // exit;
            $this->db->insert('student_attendences', $stuattendence);

                    // $log_ids[] = $log['student_id'];
            if($this->db->affected_rows() == 1){
            }else{
                    // print_r($this->db->error());
            }

        }
    }


    $date = date("m.d.Y");

    if (!empty($absent_list)) {
        $this->mailsmsconf->mailsms('absent_attendence', $absent_list, $date);
        
    }
}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////































}