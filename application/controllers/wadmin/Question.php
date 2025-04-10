<?php

if (!defined('BASEPATH')) {
  exit('No direct script access allowed');
}

class Question extends Admin_Controller
{

  public function read($id)
  {

    if (!$this->rbac->hasPrivilege('question_bank', 'can_view')) {
      access_denied();
    }

    $this->session->set_userdata('top_menu', 'Online_Examinations');
    $this->session->set_userdata('sub_menu', 'Online_Examinations/question');
    $question            = $this->question_model->get($id);
    $data['question']    = $question;
    $questionOpt         = $this->customlib->getQuesOption();
    $data['questionOpt'] = $questionOpt;
    $this->load->view('layout/header', $data);
    $this->load->view('admin/question/read', $data);
    $this->load->view('layout/footer', $data);
  }
  public function index()
  {


    if (!$this->rbac->hasPrivilege('question_bank', 'can_view')) {
      access_denied();
    }



    $this->session->set_userdata('top_menu', 'Online_Examinations');
    $this->session->set_userdata('sub_menu', 'Online_Examinations/question');
    $role = $this->session->userdata['admin']['roles'];
    $data['is_admin'] = true;
// print_r($this->session->userdata);
    if(isset($role['Teacher'])){
      $data['is_admin'] = false;
      $questionList         = $this->question_model->get(null, true);
    }else{
      $questionList         = $this->question_model->get();
    }

    
    $data['questionList'] = $questionList;
    $subject_result       = $this->subject_model->get();
    $data['subjectlist']  = $subject_result;
    $questionOpt          = $this->customlib->getQuesOption();
    $data['campuses'] = $this->getCampuses();
    $data['questionOpt']  = $questionOpt;
    

    $this->load->view('layout/header', $data);
    $this->load->view('admin/question/question', $data);
    $this->load->view('layout/footer', $data);
  }

  function qprint(){
    $subject_name = $this->input->post('subject_name');
    $subject = $this->input->post('subject');
    $correct = $this->input->post('correct');
    if(!empty($correct)){
      $data['correct'] = true;
    }


    $questions = $this->input->post('questions');
        $chapters = $this->input->post('chapters');
        
        $a_subjects = array();
        $a_questions = array();
        
                $a_subjects[] = $subject;
        foreach ($questions as $key => $question) {
            if(!empty($question))
                $a_questions[$chapters[$key]] = $question;
        }
        // print_r($a_subjects);
        $subjects = $a_subjects;
        $questions = $a_questions;
        $fQuestions = array();
        
        foreach ($a_questions as $chapter => $question) {
            if(!empty($question)){
                $sql = 'SELECT * FROM questions AS t1 JOIN (SELECT id FROM questions  WHERE chapter_id = '.$chapter.' ORDER BY RAND() LIMIT '.$question.') as t2 ON t1.id=t2.id';
                $query = $this->db->query($sql);
                if($query->num_rows() > 0){
                    $res = $query->result_array();
                    foreach ($res as $question) {
                        $fQuestions[] = $question;
                    }
                }
            }
        }
        $data['sch_setting'] = $this->setting_model->getSetting();
        $data['subject'] = $subject_name;
    $data['questions'] = $fQuestions;
    // print_r($data['sch_setting']);exit;

    $this->load->view('layout/header', $data);
    $this->load->view('admin/question/questionsPrint', $data);
    $this->load->view('layout/footer', $data);

  }


  function question_print() {
   if (!$this->rbac->hasPrivilege('subject', 'can_view')) {
    access_denied();
  }
  $this->session->set_userdata('top_menu','Academics');
  $this->session->set_userdata('sub_menu','Academics/subject');
  $data['title'] = 'Add subject';
  $subject_result = $this->subject_model->get();
  $data['subjectlist'] = $subject_result;
  $data['subject_types']=$this->customlib->subjectType();
  $this->form_validation->set_rules('name', $this->lang->line('subject_name'), 'trim|required|xss_clean|callback__check_name_exists');
  $this->form_validation->set_rules('type', $this->lang->line('type'), 'trim|required|xss_clean');
  if ($this->input->post('code')) {
    $this->form_validation->set_rules('code', $this->lang->line('code'), 'trim|required|callback__check_code_exists');
  }
  if ($this->form_validation->run() == FALSE) {
    $this->load->view('layout/header', $data);
    $this->load->view('admin/question/subjectList', $data);
    $this->load->view('layout/footer', $data);
  } else {
    $data = array(
      'name' => $this->input->post('name'),
      'code' => $this->input->post('code'),
      'type' => $this->input->post('type'),
    );
    $this->subject_model->add($data);
    $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$this->lang->line('success_message').'</div>');
    redirect('wadmin/subject/index');
  }
}



private function getCampuses()
{
  $this->db->from('campuses');

  $this->db->order_by('campus_name');

  $query = $this->db->get();

  return $query->result_array();
}

public function getQuestionByID()
{
  $id = $this->input->post('recordid');

  $question_result = $this->question_model->get($id);
  // print_r($question_result);
  // exit;
  echo json_encode(array('status' => 1, 'result' => $question_result));
}

public function add()
{

  if (!$this->rbac->hasPrivilege('question_bank', 'can_add')) {
    access_denied();
  }

  $questionType = $this->input->post('question_type');

  $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'trim|required|xss_clean');
  $this->form_validation->set_rules('question', $this->lang->line('question'), 'trim|required|xss_clean');
  $this->form_validation->set_rules('question_type', "Question Type", 'trim|required|xss_clean');
  if($questionType === 'MCQs'){
  $this->form_validation->set_rules('opt_a', $this->lang->line('option_A'), 'trim|required|xss_clean');
  $this->form_validation->set_rules('opt_b', $this->lang->line('option_B'), 'trim|required|xss_clean');
  $this->form_validation->set_rules('opt_c', $this->lang->line('option_C'), 'trim|required|xss_clean');
  $this->form_validation->set_rules('opt_d', $this->lang->line('option_D'), 'trim|required|xss_clean');
  $this->form_validation->set_rules('correct', $this->lang->line('answer'), 'trim|required|xss_clean');
  }

  if ($this->form_validation->run() == false) {

    if($questionType === 'MCQs'){
    $msg = array(
      'subject_id' => form_error('subject_id'),
      'question'   => form_error('question'),
      'question_type'   => form_error('question_type'),
      'opt_a'      => form_error('opt_a'),
      'opt_b'      => form_error('opt_b'),
      'opt_c'      => form_error('opt_c'),
      'opt_d'      => form_error('opt_d'),
      'correct'    => form_error('correct'),
    );
  }
  else{
    $msg = array(
      'subject_id' => form_error('subject_id'),
      'question'   => form_error('question'),
      'question_type'   => form_error('question_type'),
    );
  }

    $array = array('status' => 0, 'error' => $msg, 'message' => '');

  } else {

 
    $insert_data = array(
      'subject_id' => $this->input->post('subject_id'),
      'question'   => $this->input->post('question'),
      'question_type'   => $questionType,
      'opt_a'      => $this->input->post('opt_a'),
      'opt_b'      => $this->input->post('opt_b'),
      'opt_c'      => $this->input->post('opt_c'),
      'opt_d'      => $this->input->post('opt_d'),
      'opt_e'      => $this->input->post('opt_e'),
      'correct'    => $this->input->post('correct'),
      'chapter_id'    => $this->input->post('chapter_id'),
    );

  
    $id = $this->input->post('recordid');
    if ($id != 0) {
      $insert_data['id'] = $id;
    }else{

    }
  // print_r($insert_data);
  //   exit;
    $id = $this->question_model->add($insert_data);
    $campuses = $this->input->post('campus_ids');
    $subject = $this->input->post('subject_id');

    $this->db->where('id', $this->input->post('chapter_id'));
    $chp = $this->db->get('subject_chapters');
    $chp = $chp->row_array();
    $chapter = $chp['chapter'];

    $this->db->where('id', $subject);
    $subj = $this->db->get('subjects');
    $subj = $subj->row_array();
    $subject = $subj['name'];
      // exit;

    $campus_urls = $this->input->post('campus_urls');
                // print_r($campus_urls);
//                 print_r($id);
// exit;
    if(!empty($campuses)){

      foreach ($campuses as $index=>$campus_id) {
        $data['q_id'] = $id;
        $data['campus_id'] = $campus_id;
        $check=$this->question_model->q_campus_check($data);
     
        if(empty($check)){
        
          $this->question_model->q_campus_add($data);
        }
      
        $url = $campus_urls[$index];
        if(!empty($url)){
                  // Call the API to post to other campus
          $data_string = ['questions'=>$insert_data, 'subject' => $subject, 'chapter' =>  $chapter];
          $this->post_to_campus($url, $data_string);
        }
      }
    }
    $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('success_message'));

  }

    echo json_encode($array);
}

private function  post_to_campus($url, $data_string){
    // print_r($data_string);exit;
  $url = $url.'Webservice/add_question';
  $curl_handle = curl_init();
  curl_setopt($curl_handle, CURLOPT_URL, $url);
  curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($curl_handle, CURLOPT_POST, 1);
  $fields_string = http_build_query($data_string);
  curl_setopt($curl_handle, CURLOPT_POSTFIELDS, $fields_string);

    // Optional, delete this line if your API is open
    // curl_setopt($curl_handle, CURLOPT_USERPWD, $username . ':' . $password);

  $buffer = curl_exec($curl_handle);
  curl_close($curl_handle);

  $result = json_decode($buffer);

    // var_dump($buffer);

}

public function  sync_questions($subjct){


    // echo $q->num_rows();exit; 
  if(empty($subjct)){
    echo json_encode(array('status' => 1, 'result' => $question_result));
    exit;
  }



  $this->db->order_by('name');
  $this->db->where('id', $subjct);
  $all_subjects = $this->db->get('subjects');

  $all_subjects = $all_subjects->result_array();
  $msg = '';
  $campuses = $this->getCampuses();
  foreach ($all_subjects as $single_subject) {
    $sid = $single_subject['id'];
    $sname = $single_subject['name'];
    $this->db->from('questions');
    $this->db->where('subject_id', $sid);
    $q = $this->db->get();

    if($q->num_rows() > 0){
      $questions = $q->result_array();
      $qsts = array();

      $this->db->where("subject_id", $subjct);
      $this->db->from("subject_chapters");
      $q = $this->db->get();
      $chapters = array();
      if($q->num_rows() > 0){
        foreach ($q->result_array() as $chapter) {
          $chapters[] = $chapter['chapter'];
        }
      }


      foreach ($questions as $index=>$question) {
        $qsts = array();
        $question['subject'] = $sname;
        $question['chapter'] = '';

        //Get Chapter
        $this->db->where("id", $question['chapter_id']);
        $this->db->from("subject_chapters");
        $q = $this->db->get();
        $question['chapter'] = '';
        if($q->num_rows() > 0){
          $chap = $q->row_array();
          $question['chapter'] = $chap['chapter'];
        }
        $qsts[] = $question;
      // }
        // }
    // if(count($qsts) == 100 || $index == (count($questions)-1) ){
        $fields['questions'] = $qsts;
        $fields['subject'] = $sname;
        $fields['chapters'] = $chapters;


          // var_dump($fields);exit;


        foreach ($campuses as $campus) {
          $url = $campus['campus_url'];
          if(empty($url))
            continue;

            // echo 'urluiy==';
          $url = $url.'Webservice/sync_questions';
          $curl_handle = curl_init();
          curl_setopt($curl_handle, CURLOPT_URL, $url);
          curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, 1);
          curl_setopt($curl_handle, CURLOPT_POST, 1);
          $fields_string = http_build_query($fields);
          curl_setopt($ch2, CURLOPT_HTTPHEADER, array(  
           'Content-Type: application/json',  
           'Content-Length: ' . strlen($fields_string),)  
        );

          curl_setopt($curl_handle, CURLOPT_POSTFIELDS, $fields_string);

          $buffer = curl_exec($curl_handle);
          curl_close($curl_handle);

          $result = json_decode($buffer);
          if(isset($result->status) &&  $result->status != 1){
            if($result->status == 3){
              echo json_encode(array('msg' => $result->msg));
              exit;
            }
          }else{
            $msg .= $result->msg."\n";
          }
        }
      }
    }
    $qsts = array();
    if(isset($result) && !empty($result)){
      echo json_encode(array('msg' => $msg));
    }else{
      echo json_encode(array('msg' => 'No questions found'));
    }
  }



}

public function getRecord($id)
{

  $result            = $this->question_model->get_result($id);
  $result['options'] = $this->question_model->get_option($id);
  $result['ans']     = $this->question_model->get_answer($id);
  echo json_encode($result);

}

public function delete($id)
{
  if (!$this->rbac->hasPrivilege('question_bank', 'can_delete')) {
    access_denied();
  }
  $this->question_model->remove($id);
  redirect('wadmin/question', 'refresh');
}


public function getimages()
{
  $keyword         = "";
  $page            = $this->input->post('page');
  $keyword         = $this->input->post('query');
  $per_page_record = 12;

  if ($page > 1) {
    $start = (($page - 1) * $per_page_record);
    $page  = $page;
  } else {
    $start = 0;
  }

  $file_type    = "Image";

  $result       = $this->cms_media_model->fetch_details($per_page_record, $start, $keyword, $file_type);
  $result_count = $this->cms_media_model->count_all($keyword, $file_type);

  $data['result']       = $result;
  $data['result_count'] = $result_count;
  $data['pagination']=$this->getpagination($result_count,$per_page_record,$page);

  $page = $this->load->view('admin/question/_getimages', $data, true);
  echo json_encode(array('page' => $page,'count'=>$data['result_count'],'pagination'=>$data['pagination']));
}

function getpagination($total_data,$limit,$page){
  $output="";
  $output .= '<ul class="pagination">';

  $total_links = ceil($total_data/$limit);
  $previous_link = '';
  $next_link = '';
  $page_link = '';

// echo $total_links;
  $page_array=array();
  if($total_links > 4)
  {
    if($page < 5)
    {
      for($count = 1; $count <= 5; $count++)
      {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
    else
    {
      $end_limit = $total_links - 5;
      if($page > $end_limit)
      {
        $page_array[] = 1;
        $page_array[] = '...';
        for($count = $end_limit; $count <= $total_links; $count++)
        {
          $page_array[] = $count;
        }
      }
      else
      {
        $page_array[] = 1;
        $page_array[] = '...';
        for($count = $page - 1; $count <= $page + 1; $count++)
        {
          $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
      }
    }
  }
  else
  {

    for($count = 1; $count <= $total_links; $count++)
    {
      $page_array[] = $count;
    }
  }


  for($count = 0; $count < count($page_array); $count++)
  {
    if($page == $page_array[$count])
    {
      $page_link .= '
      <li class="page-item active">
      <a class="page-link" href="#">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
      </li>
      ';

      $previous_id = $page_array[$count] - 1;
      if($previous_id > 0)
      {
        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'">Previous</a></li>';
      }
      else
      {
        $previous_link = '
        <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
        </li>
        ';
      }
      $next_id = $page_array[$count] + 1;
      if($next_id >= $total_links)
      {
        $next_link = '
        <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
        </li>
        ';
      }
      else
      {
        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'">Next</a></li>';
      }
    }
    else
    {
      if($page_array[$count] == '...')
      {
        $page_link .= '
        <li class="page-item disabled">
        <a class="page-link" href="#">...</a>
        </li>
        ';
      }
      else
      {
        $page_link .= '
        <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'">'.$page_array[$count].'</a></li>
        ';
      }
    }
  }

  $output .= $previous_link . $page_link . $next_link;
  $output .= '</ul>';

  return $output;
}

public function get_chapters($id){
  if(!empty($id)){
    $this->db->where('subject_id', $id);
    $this->db->from('subject_chapters');
    $q = $this->db->get();
    $opt = '';
    if($q->num_rows() > 0){
      $opt .= '<option value="">Select Chapter</option>';
      foreach ($q->result_array() as $chapter) {
        $opt .= '<option value="'.$chapter['id'].'">'.$chapter['chapter'].'</option>';
      }
    }
    $response['chapters'] = $opt;
    echo json_encode($response);
    exit;

  }
}

}
