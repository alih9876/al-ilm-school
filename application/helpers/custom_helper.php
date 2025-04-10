<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

if (!function_exists(' getNetFineAmount')) {
    function getNetFineAmount($amount) {
        $CI =& get_instance();
        $sch_setting_detail =  $CI->setting_model->getSetting();
        $fine_type = $sch_setting_detail->fine_type;
        $fine_value = $sch_setting_detail->fine_value;
        if( $fine_type &&  $fine_value){
            if($fine_type == "Absolute"){
                $temp_net_fine = $fine_value;
                $net_fine = number_format($temp_net_fine, 2, '.', '');
            }
            else{
                $temp_1 = $fine_value/100;
                $temp_net_fine = $amount * $temp_1;
                $net_fine = number_format($temp_net_fine, 2, '.', '');
            }
       }
       else{
        $fine_type = "Percentage";
        $fine_value = 1;
        $temp_1 = $fine_value/100;
        $temp_net_fine = $amount * $temp_1;
        $net_fine = number_format($temp_net_fine, 2, '.', '');
       }
       $net_fine_amount =  number_format($net_fine+ $amount,2,'.','');
       return  $net_fine_amount;
    }

}

if (!function_exists(' number_to_words_updated')) {
    function convert_number_to_words($number) {
        $hyphen = ' ';
        $conjunction = ' and ';
        $separator = ' ';
        $negative = 'negative ';
        $decimal = ' and Cents ';

        $dictionary = array(
            0 => 'Zero',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Fourty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety',
            100 => 'Hundred',
            1000 => 'Thousand',
            1000000 => 'Million',
        );


        if (!is_numeric($number)) {
            return false;
        }
    
        
      

        if ($number < 0) {
            return $negative . convert_number_to_words(abs($number));
        }
    
        $string = $fraction = null;
    

        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }


        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int)($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . convert_number_to_words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int)($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= convert_number_to_words($remainder);
                }
                break;
        }


     
        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string)$fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }
    
        return $string;
    
    }}




if (!function_exists(' number_to_words')) {
function number_to_words($number) {
    $words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );

    if ($number < 20) {
        return ucfirst($words[$number]);
    }

    if ($number < 100) {
        return ucfirst($words[($number / 10) * 10] . ' ' . $words[$number % 10]);
    }

    if ($number < 1000) {
        return ucfirst($words[floor($number / 100)] . ' Hundred ' . number_to_words($number % 100));
    }

    if ($number < 1000000) {
        return ucfirst(number_to_words(floor($number / 1000)) . ' Thousand ' . number_to_words($number % 1000));
    }

    if ($number < 1000000000) {
        return ucfirst(number_to_words(floor($number / 1000000)) . ' Million ' . number_to_words($number % 1000000));
    }

    if ($number < 1000000000000) {
        return ucfirst(number_to_words(floor($number / 1000000000)) . ' Billion ' . number_to_words($number % 1000000000));
    }

    return '';

}}




if (!function_exists('get_studentid_from_studentfeesmasterid')) {

    function get_studentid_from_studentfeesmasterid($student_fees_master_id)
    {

        $Student_id = null;
        $CI = &get_instance();
        $CI->db->from('student_fees_master');
        $CI->db->where('id', $student_fees_master_id);
        $CI->db->order_by('student_fees_master.id');
        $query  = $CI->db->get();
        $result = $query->row_array();
        if(!empty($result)){
            $Student_session_id = $result['student_session_id'];
            $CI = &get_instance();
            $CI->db->from('student_session');
            $CI->db->where('id', $Student_session_id);
            $CI->db->order_by('student_session.id');
            $query  = $CI->db->get();
            $result2 = $query->row_array();
            if(!empty($result2)){
                $Student_id = $result2['student_id'];
            }
            else{
                /////////
                $Student_id = null;
            }
        }
        else{
            //////
            $Student_id = null;
        }
        return $Student_id;
    }

}


if (!function_exists('is_subAttendence')) {

    function is_subAttendence()
    {

        $CI = &get_instance();
        $CI->db->select('sch_settings.id,sch_settings.lang_id,sch_settings.attendence_type,sch_settings.is_rtl,sch_settings.timezone,
          sch_settings.name,sch_settings.email,sch_settings.biometric,sch_settings.biometric_device,sch_settings.phone,languages.language,
          sch_settings.address,sch_settings.dise_code,sch_settings.date_format,sch_settings.currency,sch_settings.currency_symbol,sch_settings.start_month,sch_settings.session_id,sch_settings.image,sch_settings.theme,sessions.session'
        );
        $CI->db->from('sch_settings');
        $CI->db->join('sessions', 'sessions.id = sch_settings.session_id');
        $CI->db->join('languages', 'languages.id = sch_settings.lang_id');
        $CI->db->order_by('sch_settings.id');
        $query  = $CI->db->get();
        $result = $query->row();
    
        if ($result->attendence_type) {
            return true;
        }
        return false;

    }

}

if (!function_exists('get_subjects')) {

    function get_subjects($class_batch_id)
    {
        $CI = &get_instance();
        $CI->db->select('class_batch_subjects.*,subjects.name as `subject_name`');
        $CI->db->from('class_batch_subjects');
        $CI->db->join('subjects', 'subjects.id = class_batch_subjects.subject_id');
        $CI->db->where('class_batch_id', $class_batch_id);
        $CI->db->order_by('class_batch_subjects.id', 'asc');

        $query         = $CI->db->get();
        $return_string = '<option value="">--Select--</option>';
        $result        = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {
                $return_string .= '<option value="' . $result_value->id . '">' . $result_value->subject_name . '</option>';
            }
        }
        return $return_string;
    }

}
if(!function_exists('RunInBackground')){
    function RunInBackground($data = array()) {
    ob_end_clean();
    header("Content-Encoding: none");
    header("Connection: close");
    ignore_user_abort();
    ob_start();
    if (!empty($data)) {
        header('Content-Type: application/json');
        echo json_encode($data);
    }
    $size = ob_get_length();
    header("Content-Length: $size");
    ob_end_flush();
    flush();
    session_write_close();
    if (is_callable('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
}
}
if(!function_exists('subject_chapters')){
    function subject_chapters($subject){
        $CI = &get_instance();
        $CI->db->where('subject_id', $subject);
        $CI->db->order_by('id');
        $CI->db->from('subject_chapters');
        $q = $CI->db->get();
        if($q->num_rows() > 0){
            // echo 'yes'.$subject;
            return $q->result_array();
        }
        return array();
    }
}
if(!function_exists('chapter_questions')){
    function chapter_questions($chapter_id){
        $CI = &get_instance();
        $CI->db->where('chapter_id', $chapter_id);
        $CI->db->from('questions');
        $q = $CI->db->get();
        return $q->num_rows();
    }
}
if(!function_exists('subject_questions')){
    function subject_questions($subject){
        $CI = &get_instance();
        $CI->db->where('subject_id', $subject);
        $CI->db->where('chapter_id', null);
        $CI->db->from('questions');
        $q = $CI->db->get();
        if($q->num_rows() > 0){
            // echo 'yes'.$subject;
            return $q->result_array();
        }
        return array();
    }
}

if (!function_exists('readmorelink')) {

    function readmorelink($string, $link = false)
    {
        $string = strip_tags($string);
        if (strlen($string) > 150) {

            // truncate string
            $stringCut = substr($string, 0, 150);
            $endPoint  = strrpos($stringCut, ' ');

            //if the string doesn't contain any space then it will cut without word basis.
            $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
            $string .= ($link) ? "<a href='" . $link . "' target='_blank'>Read more...</a>" : "....";
        }

        return $string;
    }

}

if (!function_exists('readmorelinkUser')) {

    function readmorelinkUser($string, $link = false)
    {
        $string = strip_tags($string);
        if (strlen($string) > 150) {

            // truncate string
            $stringCut = substr($string, 0, 150);
            $endPoint  = strrpos($stringCut, ' ');

            //if the string doesn't contain any space then it will cut without word basis.
            $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);

            $string .= ($link) ? "<a href='#" . $link . "' data-toggle='collapse' aria-expanded='false' aria-controls='" . $link . "' >Read more...</a>" : "....";
        }

        return $string;
    }

}

function expensegraphColors($color = null)
{

    $colors = array(
       '1' => "#9966ff",
        '2' => "#36a2eb",
        '3' => "#ff9f40",
        '4' => "#715d20",
        '5' => "#c9cbcf",
        '6' => "#4bc0c0",
        '7' => "#ffcd56",
        '8' => "#66aa18",
    );
    if ($color == null) {
        return $colors;
    } else {
        return $colors[$color];
    }
}
function incomegraphColors($color = null)
{

    $colors = array(
        '1' => "#66aa18",
        '2' => "#ffcd56",
        '3' => "#4bc0c0",
        '4' => "#c9cbcf",
        '5' => "#715d20",
        '6' => "#ff9f40",
        '7' => "#36a2eb",
        '8' => "#9966ff",
    );
    if ($color == null) {
        return $colors;
    } else {
        return $colors[$color];
    }

}
function isJSON($string)
{
    return is_string($string) && is_array(json_decode($string, true)) && (json_last_error() == JSON_ERROR_NONE) ? true : false;
}

function currentTime()
{
    return date("d/m/y : H:i:s", time());
}

function markSheetDigit()
{
    $number   = 190908100.25;
    $no       = floor($number);
    $point    = round($number - $no, 2) * 100;
    $hundred  = null;
    $digits_1 = strlen($no);
    $i        = 0;
    $str      = array();
    $words    = array('0' => '', '1'          => 'one', '2'       => 'two',
        '3'                   => 'three', '4'     => 'four', '5'      => 'five', '6' => 'six',
        '7'                   => 'seven', '8'     => 'eight', '9'     => 'nine',
        '10'                  => 'ten', '11'      => 'eleven', '12'   => 'twelve',
        '13'                  => 'thirteen', '14' => 'fourteen',
        '15'                  => 'fifteen', '16'  => 'sixteen', '17'  => 'seventeen',
        '18'                  => 'eighteen', '19' => 'nineteen', '20' => 'twenty',
        '30'                  => 'thirty', '40'   => 'forty', '50'    => 'fifty',
        '60'                  => 'sixty', '70'    => 'seventy',
        '80'                  => 'eighty', '90'   => 'ninety');
    $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
    while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number  = floor($no % $divider);
        $no      = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural  = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str[]   = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
                . " " . $words[$number % 10] . " "
                . $digits[$counter] . $plural . " " . $hundred;
        } else {
            $str[] = null;
        }

    }
    $str    = array_reverse($str);
    $result = implode('', $str);
    $points = ($point) ?
    "." . $words[$point / 10] . " " .
    $words[$point = $point % 10] : '';
    return $result . $points;

}
