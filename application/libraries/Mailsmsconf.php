<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Mailsmsconf
{

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->config->load("mailsms");
        $this->CI->load->library('smsgateway');
        $this->CI->load->library('mailgateway');
        $this->CI->load->model('examresult_model');
        $this->CI->load->model('student_model');
        $this->CI->load->model('setting_model');
        $this->config_mailsms = $this->CI->config->item('mailsms');
    }

    public function mailsms($send_for, $sender_details, $date = null, $exam_schedule_array = null)
    {
        // return;
      
        
        $send_for = $this->config_mailsms[$send_for];

        $chk_mail_sms = $this->CI->customlib->sendMailSMS($send_for);

       

        // var_dump($chk_mail_sms);exit;
        if (!empty($chk_mail_sms)) {
         
            if ($send_for == "student_admission") {
                if ($chk_mail_sms['mail'] && $chk_mail_sms['template'] != "") {
                    $this->CI->mailgateway->sentRegisterMail($sender_details['student_id'], $sender_details['email'], $chk_mail_sms['template']);
                }
                if ($chk_mail_sms['sms'] && $chk_mail_sms['template'] != "") {
                    $this->CI->smsgateway->sentRegisterSMS($sender_details['student_id'], $sender_details['contact_no'], $chk_mail_sms['template']);
                }
            } elseif ($send_for == "exam_result") {

                $this->sendResult($chk_mail_sms, $sender_details, $chk_mail_sms['template']);

            } elseif ($send_for == "login_credential") {

                if ($chk_mail_sms['mail'] && $chk_mail_sms['template'] != "") {

                    $this->CI->mailgateway->sendLoginCredential($chk_mail_sms, $sender_details, $chk_mail_sms['template']);

                }
                if ($chk_mail_sms['sms'] && $chk_mail_sms['template'] != "") {
                    $this->CI->smsgateway->sendLoginCredential($chk_mail_sms, $sender_details, $chk_mail_sms['template']);
                }
            } elseif ($send_for == "fee_submission") {
                // $invoice = json_decode($sender_details->invoice);

                if ($chk_mail_sms['mail'] && $chk_mail_sms['template'] != "") {
                    $this->CI->mailgateway->sentAddFeeMail($sender_details, $chk_mail_sms['template']);

                }

                if ($chk_mail_sms['sms'] && $chk_mail_sms['template'] != "") {

                    $this->CI->smsgateway->sentAddFeeSMS($sender_details, $chk_mail_sms['template']);
                }

                if ($chk_mail_sms['notification'] && $chk_mail_sms['template'] != "") {
                    $this->CI->smsgateway->sentAddFeeNotification($sender_details, $chk_mail_sms['template']);
                }
            } elseif ($send_for == "absent_attendence") {

             

                $this->sendAbsentAttendance($chk_mail_sms, $sender_details, $date, $chk_mail_sms['template'], $exam_schedule_array);

            
            }
            elseif ($send_for == "staff_attendence") {
                $this->sendStaffAttendance($chk_mail_sms, $sender_details, $date, $chk_mail_sms['template'], $exam_schedule_array);        
            // var_dump($send_for);
            // exit("0");
            }elseif ($send_for == "present_attendence") {
                // echo 'prensenting';
                $this->sendPresentAttendance($chk_mail_sms, $sender_details, $date, $chk_mail_sms['template'], $exam_schedule_array);
            } elseif ($send_for == "fees_reminder") {

                if ($chk_mail_sms['mail'] && $chk_mail_sms['template'] != "") {
                    $this->CI->mailgateway->sentMail($sender_details, $chk_mail_sms['template'], 'Fees Reminder');

                }

                if ($chk_mail_sms['sms'] && $chk_mail_sms['template'] != "") {
                    $this->CI->smsgateway->sendSMS($sender_details->guardian_phone, $chk_mail_sms['template'], $sender_details,$sender_details->student_id);
                }

                if ($chk_mail_sms['notification'] && $chk_mail_sms['template'] != "") {
                    $this->CI->smsgateway->sentNotification($sender_details->parent_app_key, $chk_mail_sms['template'], $sender_details);
                }

            } elseif ($send_for == "homework") {

                $this->sendHomework($chk_mail_sms, $sender_details, $chk_mail_sms['template']);
            } else {

            }
        }
     
        //===============
    }

    public function mailsmsalumnistudent($sender_details)
    {
        if ($sender_details['email_value'] == 'yes') {
            $this->CI->mailgateway->sentMailToAlumni($sender_details);
        }
        if ($sender_details['sms_value'] == 'yes') {
            $this->CI->smsgateway->sentSMSToAlumni($sender_details);
        }
    }

    public function sendResult($chk_mail_sms, $exam_result, $template)
    {
        if ($chk_mail_sms['mail'] or $chk_mail_sms['sms'] or $chk_mail_sms['notification']) {

            if (!empty($exam_result['exam_result'])) {
                foreach ($exam_result['exam_result'] as $res_key => $res_value) {

                    $detail = array(
                        'student_id' => $res_value->student_id,
                        'student_name'   => $res_value->firstname . " " . $res_value->lastname,
                        'exam_roll_no'   => $res_value->exam_roll_no,
                        'email'          => $res_value->email,
                        'exam'           => $exam_result['exam']->exam,
                        'guardian_phone' => $res_value->guardian_phone,
                        'guardian_email' => $res_value->guardian_email,
                        'app_key'        => $res_value->app_key,
                        'parent_app_key' => $res_value->parent_app_key,
                    );

                    if ($chk_mail_sms['mail'] && $detail['guardian_email'] != "") {

                        $this->CI->mailgateway->sentExamResultMail($detail, $template);
                    }
                    if ($chk_mail_sms['mail'] && $detail['email'] != "") {

                        $this->CI->mailgateway->sentExamResultMailStudent($detail, $template);
                    }
                    if ($chk_mail_sms['sms'] && $detail['guardian_phone'] != "") {
                        $this->CI->smsgateway->sentExamResultSMS($detail, $template);
                    }
                    if ($chk_mail_sms['notification'] && ($detail['parent_app_key'] != "" || $detail['app_key'] != "")) {
                        $this->CI->smsgateway->sentExamResultNotification($detail, $template);
                    }

                }

            }

        }
    }

    private function send_sms_class($class){
        // echo $class;exit;
      
        $CI = &get_instance();
        $CI->db->where('id', $class);
        $CI->db->where('send_sms',1);
        $a = $CI->db->get('classes');
        // print_r($a);exit;
        if($a->num_rows() > 0)
            return true;
        return false;
    }

    public function sendAbsentAttendance($chk_mail_sms, $student_session_array, $date, $template, $subject_attendence)
    {

        // var_dump($chk_mail_sms);
        if ($chk_mail_sms['mail'] or $chk_mail_sms['sms'] or $chk_mail_sms['notification']) {
          
            $student_result = $this->getAbsentStudentlist($student_session_array);        
    
            if (!empty($student_result)) {
             
                foreach ($student_result as $student_result_v) {
                    $myDateTime = DateTime::createFromFormat('m.d.Y', $date);

                 
               
                    if($student_result_v->is_active == 'no')
                        continue;
                       
                    if(!$this->send_sms_class($student_result_v->class_id) )
                        continue;
                    // sleep(5);
                    $detail = array(
                        'date'                => $myDateTime->format('d-m-Y'),
                        'student_id'       => $student_result_v->id,
                        'parent_app_key'      => $student_result_v->parent_app_key,
                        'firstname'           => $student_result_v->firstname,
                        'lastname'            => $student_result_v->lastname,
                        'mobileno'            => $student_result_v->mobileno,
                        'email'               => $student_result_v->email,
                        'father_name'         => $student_result_v->father_name,
                        'father_phone'        => $student_result_v->father_phone,
                        'father_occupation'   => $student_result_v->father_occupation,
                        'mother_name'         => $student_result_v->mother_name,
                        'mother_phone'        => $student_result_v->mother_phone,
                        'guardian_name'       => $student_result_v->guardian_name,
                        'guardian_phone'      => $student_result_v->guardian_phone,
                        'guardian_occupation' => $student_result_v->guardian_occupation,
                        'guardian_email'      => $student_result_v->guardian_email,
                    );
                    if (isset($subject_attendence) && !empty($subject_attendence)) {
                        $detail['time_from']    = $subject_attendence->time_from;
                        $detail['time_to']      = $subject_attendence->time_to;
                        $detail['subject_name'] = $subject_attendence->name;
                        $detail['subject_code'] = $subject_attendence->code;
                        $detail['subject_type'] = $subject_attendence->type;
                    }

                  

                    if ($chk_mail_sms['mail']) {
                        $this->CI->mailgateway->sentAbsentStudentMail($detail, $template);

                    }
                    if ($chk_mail_sms['sms']) {

                        // echo 'asdasdasdasd';exit;
                        $this->CI->smsgateway->sentAbsentStudentSMS($detail, $template);
                    }
                    if ($chk_mail_sms['notification']) {

                        $this->CI->smsgateway->sentAbsentStudentNotification($detail, $template);
                    }
                }
            }
        }
       
    }

    public function sendStaffAttendance($chk_mail_sms, $staff_list, $date, $template, $subject_attendence)
    {

     

        $present = $staff_list['present'];
        $absent = $staff_list['absent'];
        // var_dump($chk_mail_sms);
      
        if ($chk_mail_sms['mail'] or $chk_mail_sms['sms'] or $chk_mail_sms['notification']) {
           
            if (!empty($present)) {
                //Send Present SMS
                $mlms = array();
                $present =  array_unique($present);
                // var_dump($present);exit;
                foreach ($present as $pres) {
                    $where = array(
                        'staff_id' => $pres,
                        'date' => $date
                    );

                    $this->CI->db->where($where);
                    // $this->CI->db->order_by('check_time');
                    $this->CI->db->where('staff_attendance_type_id <>', 3);
                    $res = $this->CI->db->get('staff_attendance');
                    
                    $this->CI->db->where('id',$pres);
                    $emp = $this->CI->db->get('staff');
                    $emp = $emp->row();


               

                    if($res->num_rows() > 0){
                        $rest = $res->result();

                        $lms = '';
                        foreach ($rest as $att) {

                            $this->CI->db->where('id', $att->staff_attendance_type_id);
                            $atl = $this->CI->db->get('staff_attendance_type');
                            $atl = $atl->row();
                            if($atl->key_value == 'A')
                                continue;

                            // print_r($att);
                            if(!empty($att->check_time)){
                                $lms .= $atl->key_value.'='.date('h:i:s', strtotime($att->check_time)).',';
                            }else{
                                $lms .= $atl->type.'=,';
                            }
                        }
                        if(empty($lms))
                            continue;
                        $mlms[] = $emp->name.' '.$emp->surname.':'.$lms;
                    }

                  
                }

            
                // var_dump($mlms);exit;
                if(!empty($mlms)){
                    $myDateTime = DateTime::createFromFormat('Y-m-d', $date);
                    $mdt = $myDateTime->format('d-m-Y');
                    
                    $msg = "Present Staff on ".$mdt." \n";
                    $msg .= implode("\n", $mlms);
                
                    // echo 'sms sent';exit;
                    $setting = $this->CI->setting_model->getSetting();
                    $numbers = $setting->notif_numbers;
                    if(!empty($numbers)){
                        $numbers = explode(",", $numbers);
                        foreach ($numbers as $number) {
                        // echo $msg;
                            $this->CI->smsgateway->sentStaffAttendanceSMS($number, $msg);
                        }
                    }
                // exit;
                }
              
            }

         

            if (!empty($absent)) {
                //Send Present SMS
                $mlms = array();
                foreach ($absent as $pres) {
                    if(in_array($pres, $present))
                        continue;
                    $where = array(
                        'staff_id' => $pres,
                        'date' => $date
                    );                   
                    
                    $this->CI->db->where('id',$pres);
                    $emp = $this->CI->db->get('staff');
                    $emp = $emp->row();

                    $mlms[] = $emp->name.' '.$emp->surname."\n";
                }

                
          

                if(!empty($mlms)){
                    $myDateTime = DateTime::createFromFormat('Y-m-d', $date);
                    $mdt = $myDateTime->format('d-m-Y');
                    $msg = "Absent Staff on ".date("d-m-Y", strtotime($date))." \n";
                    $msg .= implode("\n", $mlms);
                // echo 'sms sent';exit;
                    $setting = $this->CI->setting_model->getSetting();
                    $numbers = $setting->notif_numbers;

                 

                    if(!empty($numbers)){
                        $numbers = explode(",", $numbers);
                        foreach ($numbers as $number) {
                        // echo $msg;
                            $this->CI->smsgateway->sentStaffAttendanceSMS($number, $msg);

                            // var_dump($numbers);
                            // exit("91");

                        }
                    }
                // exit;
                }
                
            }
        }

    
        // exit;
    }

    public function sendPresentAttendance($chk_mail_sms, $student_session_array, $date, $template, $subject_attendence)
    {
                // echo count($student_session_array);exit;
        if ($chk_mail_sms['mail'] or $chk_mail_sms['sms'] or $chk_mail_sms['notification']) {
            $student_result = $this->getAbsentStudentlist($student_session_array);
            if (!empty($student_result)) {
                
                $npa = array();
            
                //Total Log entries uptil Now is 163
                // ini_set('MAX_EXECUTION_TIME', '-1');
                foreach ($student_result as $student_result_k => $student_result_v) {
                    // echo $student_result_v->class_id;
                    if(!$this->send_sms_class($student_result_v->class_id) ){
                        // echo 'cant sed class';
                        continue;
                    }
                
                       //Total Log entries uptil Now is 162
                    // sleep(10);
                
             
                    
                    $myDateTime = DateTime::createFromFormat('m.d.Y', $date);
                
              
                    $mdt = $myDateTime->format('Y-m-d');
                    $qr = "SELECT * FROM `student_attendences` WHERE `biometric_device_data` LIKE '%\"student_id\":\"".$student_result_v->id."%'  AND `date` = '".$mdt."' AND (`attendence_type_id` = 1 OR `attendence_type_id` = 3)";
                    $gres = $this->CI->db->query($qr);
                    $time = '';
                    // var_dump($gres);exit;
               
                    if($gres->num_rows() > 0){
                        $tm = $gres->row();
                        $time = date('H:i:s', strtotime($tm->check_time));
                        $atype = $tm->attendence_type_id;
                    }
                    else{
                        $npa[$student_result_v->id] = $student_result_v->firstname.' '.$student_result_v->lastname;
                        // echo 'nahi hy time';
                        continue;
                    }
                 
                    if(empty($time)){
                        // echo 'empty hy time';
                        $npa[$student_result_v->id] = $student_result_v->firstname.' '.$student_result_v->lastname;
                        continue;
                    }
                      //Total Log entries uptil Now is 161
                    // ++$count;
                    $detail = array(
                        'date'                => $myDateTime->format('d-m-Y'),
                        'student_id'       => $student_result_v->id,
                        'time'                => $time,
                        'atype'                => $atype,
                        'parent_app_key'      => $student_result_v->parent_app_key,
                        'firstname'           => $student_result_v->firstname,
                        'lastname'            => $student_result_v->lastname,
                        'mobileno'            => $student_result_v->mobileno,
                        'email'               => $student_result_v->email,
                        'father_name'         => $student_result_v->father_name,
                        'father_phone'        => $student_result_v->father_phone,
                        'father_occupation'   => $student_result_v->father_occupation,
                        'mother_name'         => $student_result_v->mother_name,
                        'mother_phone'        => $student_result_v->mother_phone,
                        'guardian_name'       => $student_result_v->guardian_name,
                        'guardian_phone'      => $student_result_v->guardian_phone,
                        'guardian_occupation' => $student_result_v->guardian_occupation,
                        'guardian_email'      => $student_result_v->guardian_email,
                    );
                    if (isset($subject_attendence) && !empty($subject_attendence)) {
                        $detail['time_from']    = $subject_attendence->time_from;
                        $detail['time_to']      = $subject_attendence->time_to;
                        $detail['subject_name'] = $subject_attendence->name;
                        $detail['subject_code'] = $subject_attendence->code;
                        $detail['subject_type'] = $subject_attendence->type;
                    }

                    if ($chk_mail_sms['mail']) {
                        $this->CI->mailgateway->sentPresentStudentMail($detail, $template);

                    }
                    if ($chk_mail_sms['sms']) {
                        $this->CI->smsgateway->sentPresentStudentSMS($detail, $template);
                    }
                    if ($chk_mail_sms['notification']) {
                        $this->CI->smsgateway->sentPresentStudentNotification($detail, $template);
                    }
                }
         
                // print_r($npa);
            }
        }
    }

    public function getAbsentStudentlist($student_session_array)
    {

    
        $result = $this->CI->student_model->getStudentListBYStudentsessionID($student_session_array);
      
        
        if (!empty($result)) {
            return $result;
        }
        return false;
    }

    public function sendHomework($chk_mail_sms, $student_details, $template)
    {

        $student_sms_list          = array();
        $student_email_list        = array();
        $student_notification_list = array();
        if ($chk_mail_sms['mail'] or $chk_mail_sms['sms'] or $chk_mail_sms['notification']) {
            $class_id      = ($student_details['class_id']);
            $section_id    = ($student_details['section_id']);
            $homework_date = $student_details['homework_date'];
            $submit_date   = $student_details['submit_date'];
            $subject       = $student_details['subject'];
            $student_list  = $this->CI->student_model->getStudentByClassSectionID($class_id, $section_id);

            if (!empty($student_list)) {
                foreach ($student_list as $student_key => $student_value) {

                    if ($student_value['app_key'] != "") {
                        $student_notification_list[] = array(
                            'app_key'       => $student_value['app_key'],
                            'class'         => $student_value['class'],
                            'section'       => $student_value['section'],
                            'homework_date' => $homework_date,
                            'submit_date'   => $submit_date,
                            'subject'       => $subject,
                            'admission_no'  => $student_value['admission_no'],
                            'student_name'  => $student_value['firstname'] . " " . $student_value['lastname'],
                        );

                    }
                    if ($student_value['parent_app_key'] != "") {
                        $student_notification_list[] = array(
                            'app_key'       => $student_value['parent_app_key'],
                            'class'         => $student_value['class'],
                            'section'       => $student_value['section'],
                            'homework_date' => $homework_date,
                            'submit_date'   => $submit_date,
                            'subject'       => $subject,
                            'admission_no'  => $student_value['admission_no'],
                            'student_name'  => $student_value['firstname'] . " " . $student_value['lastname'],
                        );

                    }

                    if ($student_value['email'] != "") {
                        $student_email_list[$student_value['email']] = array(
                            'class'         => $student_value['class'],
                            'section'       => $student_value['section'],
                            'homework_date' => $homework_date,
                            'submit_date'   => $submit_date,
                            'subject'       => $subject,
                            'admission_no'  => $student_value['admission_no'],
                            'student_name'  => $student_value['firstname'] . " " . $student_value['lastname'],
                        );

                    }
                    if ($student_value['guardian_email'] != "") {
                        $student_email_list[$student_value['guardian_email']] = array(
                            'class'         => $student_value['class'],
                            'section'       => $student_value['section'],
                            'homework_date' => $homework_date,
                            'submit_date'   => $submit_date,
                            'subject'       => $subject,
                            'admission_no'  => $student_value['admission_no'],
                            'student_name'  => $student_value['firstname'] . " " . $student_value['lastname'],
                        );

                    }
                    if ($student_value['mobileno'] != "") {
                        $student_sms_list[$student_value['mobileno']] = array(
                            'class'         => $student_value['class'],
                            'section'       => $student_value['section'],
                            'student_id'       => $student_value['id'],
                            'homework_date' => $homework_date,
                            'submit_date'   => $submit_date,
                            'subject'       => $subject,
                            'admission_no'  => $student_value['admission_no'],
                            'student_name'  => $student_value['firstname'] . " " . $student_value['lastname'],
                        );

                    }
                    if ($student_value['guardian_phone'] != "") {
                        $student_sms_list[$student_value['guardian_phone']] = array(
                            'class'         => $student_value['class'],
                            'section'       => $student_value['section'],
                            'student_id'       => $student_value['id'],
                            'homework_date' => $homework_date,
                            'submit_date'   => $submit_date,
                            'subject'       => $subject,
                            'admission_no'  => $student_value['admission_no'],
                            'student_name'  => $student_value['firstname'] . " " . $student_value['lastname'],
                        );
                    }

                }

                if ($chk_mail_sms['mail']) {

                    if ($student_email_list) {
                        $this->CI->mailgateway->sentHomeworkStudentMail($student_email_list, $template);

                    }
                }

                if ($chk_mail_sms['sms']) {

                    if ($student_sms_list) {
                        $this->CI->smsgateway->sentHomeworkStudentSMS($student_sms_list, $template);
                    }

                }

                if ($chk_mail_sms['notification']) {

                    if (!empty($student_notification_list)) {
                        $this->CI->smsgateway->sentHomeworkStudentNotification($student_notification_list, $template);
                    }

                }

            }

        }
    }

}
