<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}



class Msgnineone
{

    private $_CI;
  
    public $route    = "4";
    public $authKey  = "";
    public $senderId = "";
    public $url      = "http://zitasms.com/api/premium.php";

    public function __construct($array=null)
    {
        $this->_CI = &get_instance();

        if(!empty($array)){
            $this->authKey  = $array['authkey'];
            $this->senderId = $array['senderid'];
        }
        
    }

    public function sendSMS($to, $message)
    {

        // return;
   
        $postData = array(
            "sender"  => "SOCKET",
            'route'   => $this->route,
            "country" => "91",
            'sms'     => array(array('message' => $message, 'to' => array($to))),

        );

        

        $mykey = $this->authKey;
        $SMSurl = 'http://zitasms.com/api/premium.php?api='.$mykey.'&numbers='.$to.'&text='.urlencode($message);
        $setting = $this->_CI->setting_model->getSetting();
        $sms_sender = $setting->sms_sender;
        $sms_hold=$setting->sms_hold;
        $instance_id=$setting->instance_id;
        $access_token=$setting->access_token;
        $WhatsApp_Url   =$setting->whatsapp_url;

        
        // var_dump($sms_hold);
        // exit("14");
        // echo $sms_sender;
        
        if($sms_hold == 0){
            if($sms_sender == 'wca'){
                $SMSurl = 'http://gateway.wca.edu.pk/services/send.php?key=e2448105c9d3afcd237c2bd065668133d8e6fc08&number='.$to.'&message='.urlencode($message).'&devices=15|1';
            }elseif($sms_sender == 'whatsapp'){
              
                $firstPart = substr($to, 0, strpos($to, '3'));
                if($firstPart != '92'){
                    $position = strpos($to, '0');
                    if ($position !== false) {
                        $modifiedString = substr_replace($to, '92', $position, strlen('0'));
                        $length = strlen($modifiedString);
                        if($length == 12){
                            $message = urlencode($message);
                            $SMSurl = "$WhatsApp_Url?number=$modifiedString&type=text&message=$message&instance_id=$instance_id&access_token=$access_token"; 
                        }
                    }
                }
                else if($firstPart === '+92'){
                    $position = strpos($to, '+92');
                    if ($position !== false) {
                        $modifiedString = substr_replace($to, '92', $position, strlen('+92'));
                        $length = strlen($modifiedString);
                        if($length == 12){
                            $message = urlencode($message);
                            $SMSurl = "$WhatsApp_Url?number=$modifiedString&type=text&message=$message&instance_id=$instance_id&access_token=$access_token"; 
                        }
                    }
                }
                else if($firstPart === '92'){
                    $length = strlen($to);
                    if($length == 12){
                        $message = urlencode($message);
                        // print_r($to);
                        // exit;
                        $SMSurl = "$WhatsApp_Url?number=$to&type=text&message=$message&instance_id=$instance_id&access_token=$access_token"; 
                        // echo $SMSurl;
                    }
                }
            }
            else{
                $SMSurl = 'http://maskedsms.wca.edu.pk/zero.php?apikey=dfa1f421c62bd26e7bc882c79ea68c3e&phone='.$to.'&sender=WCA&message='.urlencode($message);   
            }
            $response = null;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL,$SMSurl);
            curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $response = curl_exec ($ch);
            $err      = curl_error($ch);
            curl_close($ch);
            $Response = json_decode($response);
            // if(is_array($Response)){
            //     if($Response->status != 'error'){
            //         log_message('success', "SMS Sent = ".json_encode(['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]));
            //         $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);

            //     }
            // }else{
            //     if($response != "SMS successfully Sent."){
            //        log_message('error', "SMS Not Sent = ".$response);
            //        $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 0, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
            //    }else{
            //     $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
            //     log_message('error', "SMS Sent = ".json_encode(['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]));
            // }
            // }
        $err      = curl_error($ch);
        curl_close($ch);
    if(is_array($Response)){
        if($Response->status != 'error'){
            log_message('success', "SMS Sent = ".json_encode(['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]));
            $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
    
        }
        else{
            log_message('error', "SMS Not Sent = ".$response);
            $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 0, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
        }
    }
    else if($response != null){
        if($response != "SMS successfully Sent."){
        log_message('error', "SMS Not Sent = ".$response);
        $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 0, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
        }
        else{
            $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
            log_message('success', "SMS Sent = ".json_encode(['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")])); 
        }
    }
        else{
        $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
        log_message('success', "SMS Sent = ".json_encode(['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]));
    }
        return true;


        

        
    }
    else{
        $this->_CI->db->insert('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 0, 'hold' => 1, 'sent_from' => $sms_sender, 'sent_on' => date("Y-m-d H:i:s")]);
        return true;
    }
        // echo $SMSurl;

        // exit;


}
















public function sendSMS1($id,$to, $message)
{
    $setting = $this->_CI->setting_model->getSetting();
    $sms_sender = $setting->sms_sender;
    $sms_hold=$setting->sms_hold;


    if($sms_hold == 0){

        if($sms_sender == 'wca'){
            $SMSurl = 'http://gateway.wca.edu.pk/services/send.php?key=e2448105c9d3afcd237c2bd065668133d8e6fc08&number='.$to.'&message='.urlencode($message).'&devices=8|0';
        }else{
            $SMSurl = 'http://maskedsms.wca.edu.pk/zero.php?apikey=dfa1f421c62bd26e7bc882c79ea68c3e&phone='.$to.'&sender=WCA&message='.$message;
        }
        $this->_CI->db->where('id',$id);
        $this->_CI->db->update('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 1, 'hold' => 0, 'sent_on' => date("Y-m-d H:i:s")]);
    }
    else{
     $this->_CI->db->where('id',$id);
     $this->_CI->db->update('sms_logs', ['send_to' => $to, 'stext' => $message, 'sent' => 0, 'hold' => 1, 'sent_on' => date("Y-m-d H:i:s")]);

 }
 echo $SMSurl;

        // exit;
 $ch = curl_init();

 curl_setopt($ch, CURLOPT_URL,$SMSurl);
 curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
 curl_setopt($ch, CURLOPT_HEADER, 0);
 $response = curl_exec ($ch);
 if($response != "SMS successfully Sent."){
   log_message('error', "SMS Not Sent = ".$response);
}
        // var_dump($response);

$err      = curl_error($ch);
        // var_dump($err);
curl_close($ch);


exit;
return true;
        // if ($err) {
        //     echo "cURL Error #:" . $err;
        // } else {
        //     echo $response;
        // }

}

public function sendSMSWCA($to, $message)
{
    $postData = array(
        "sender"  => "SOCKET",
        'route'   => $this->route,
        "country" => "91",
        'sms'     => array(array('message' => $message, 'to' => array($to))),

    );

    $mykey = $this->authKey;
    $SMSurl = 'http://gateway.wca.edu.pk/services/send.php?key=e2448105c9d3afcd237c2bd065668133d8e6fc08&number='.$to.'&message='.urlencode($message).'&devices=8|0';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,$SMSurl);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $response = curl_exec ($ch);
        // echo $response;
    $err      = curl_error($ch);

    curl_close($ch);
    return true;

}

}
