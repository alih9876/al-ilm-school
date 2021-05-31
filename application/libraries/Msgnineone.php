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

    public function __construct($array)
    {
        $this->_CI = &get_instance();

        $this->authKey  = $array['authkey'];
        $this->senderId = $array['senderid'];
        
    }

    public function sendSMS($to, $message)
    {
        echo $message;
        return;
        $postData = array(
            "sender"  => "SOCKET",
            'route'   => $this->route,
            "country" => "91",
            'sms'     => array(array('message' => $message, 'to' => array($to))),

        );

$mykey = $this->authKey;
$SMSurl = 'http://zitasms.com/api/premium.php?api='.$mykey.'&numbers='.$to.'&text='.urlencode($message);
$SMSurl = 'http://gateway.wca.edu.pk/services/send.php?key=e2448105c9d3afcd237c2bd065668133d8e6fc08&number='.$to.'&message='.urlencode($message).'&devices=5|0';
// exit;
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$SMSurl);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
curl_setopt($ch, CURLOPT_HEADER, 0);
$response = curl_exec ($ch);
// echo $response;
// var_dump($result);

        $err      = curl_error($ch);
        // var_dump($err);
        curl_close($ch);
        // exit;
        return true;
        // if ($err) {
        //     echo "cURL Error #:" . $err;
        // } else {
        //     echo $response;
        // }

    }
    public function sendSMSWCA($to, $message)
    {
        echo $message;
        return;
        $postData = array(
            "sender"  => "SOCKET",
            'route'   => $this->route,
            "country" => "91",
            'sms'     => array(array('message' => $message, 'to' => array($to))),

        );

        $mykey = $this->authKey;
        $SMSurl = 'http://gateway.wca.edu.pk/services/send.php?key=e2448105c9d3afcd237c2bd065668133d8e6fc08&number='.$to.'&message='.urlencode($message).'&devices=5|0';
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
