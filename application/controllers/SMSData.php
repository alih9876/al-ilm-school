<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class SMSData extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->model("classteacher_model");
        $this->load->model("Smslog_model");
        // $this->load->library('msgnineone');
        $this->mailer;
    }

    public function ajaxSMSData(){
        if (!$this->rbac->hasPrivilege('sms_dashboard', 'can_view')) {
            access_denied();
        }

        $smslogsinfo=$this->Smslog_model->getall();
       
        $data['smslogsinfo']=$smslogsinfo;

        $sms_data = array(); 

        if($data['smslogsinfo']){
        
            foreach ($data['smslogsinfo'] as $smsloginfo)
            {
                $sms_data[]= array(  
                    $smsloginfo->id,
                    $smsloginfo->send_to,
                    $smsloginfo->stext,
                    $smsloginfo->sent,
                    $smsloginfo->hold,
                    $smsloginfo->sent_on,
                );
            }
        }
        ksort($sms_data);
        $sms_data = array_values($sms_data);
       
        // dd($sms_data);

        $output = array($sms_data);
    echo json_encode($output);

    }

}