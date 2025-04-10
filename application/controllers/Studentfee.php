<?php
require 'vendor/autoload.php';
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// require_once dirname(__FILE__).'/dompdf/src/autoloader.php';

// use Zend\Barcode\Barcode;
class Studentfee extends Admin_Controller
{

    
    public function __construct()
    {
     
        parent::__construct();
        // $pdf = new dompdf(); 
      
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->search_type        = $this->config->item('search_type');
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }


    ////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////
    public function index()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        } 

        $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
        $this->session->set_userdata('sub_menu', 'studentfee/index');
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeSearch', $data);
        $this->load->view('layout/footer', $data);

    }
    ///////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////

    public function collection_report()
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }

        $data['collect_by'] = $this->studentfeemaster_model->get_feesreceived_by();

        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['group_by']   = $this->customlib->get_groupby();

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/collection_report');

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];

        } else {

            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';

        }

        if (isset($_POST['collect_by']) && $_POST['collect_by'] != '') {

            $data['received_by'] = $received_by = $_POST['collect_by'];

        } else {

            $data['received_by'] = $received_by = '';

        }

        if (isset($_POST['group']) && $_POST['group'] != '') {

            $data['group_byid'] = $group = $_POST['group'];

        } else {

            $data['group_byid'] = $group = '';
        }

        $collect_by          = array();
        $collection          = array();
        $start_date          = date('Y-m-d', strtotime($dates['from_date']));
        $end_date            = date('Y-m-d', strtotime($dates['to_date']));
        $data['collectlist'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date);

        $this->form_validation->set_rules('search_type', $this->lang->line('search') . " " . $this->lang->line('type'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('collect_by', $this->lang->line('collect') . " " . $this->lang->line('by'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('group', $this->lang->line('group') . " " . $this->lang->line('by'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $data['results'] = array();

        } else {

            $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date, $received_by, $group);

            if ($group != '') {

                if ($group == 'class') {

                    $group_by = 'class_id';

                } elseif ($group == 'collection') {

                    $group_by = 'received_by';

                } elseif ($group == 'mode') {

                    $group_by = 'payment_mode';

                }

                foreach ($data['results'] as $key => $value) {

                    $collection[$value[$group_by]][] = $value;

                }

            } else {

                $s = 0;
                foreach ($data['results'] as $key => $value) {

                    $collection[$s++] = array($value);

                }

            }

            $data['results'] = $collection;

        }
        //print_r( $data['results']); exit;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/collection_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function pdf()
    {
        $this->load->helper('pdf_helper');
    }

    public function search()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title']           = 'Student Search';
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $button                  = $this->input->post('search');
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $resultlist         = $this->student_model->searchByClassSection($class, $section);
                        $data['resultlist'] = $resultlist;
                    }
                } else if ($search == 'search_full') {
                    $resultlist         = $this->student_model->searchFullText($search_text);
                    $data['resultlist'] = $resultlist;
                }
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/studentfeeSearch', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function feesearch()
    {
        if (!$this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feesearch');
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $feesessiongroup   = $this->feesessiongroup_model->getFeesByGroup();

        $data['feesessiongrouplist'] = $feesessiongroup;
        $data['fees_group']          = "";
        if (isset($_POST['feegroup_id']) && $_POST['feegroup_id'] != '') {
            $data['fees_group'] = $_POST['feegroup_id'];
        }

        $this->form_validation->set_rules('feegroup_id', $this->lang->line('fee_group'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data['student_due_fee'] = array();
            $feegroup_id             = $this->input->post('feegroup_id');
            $feegroup                = explode("-", $feegroup_id);
            $feegroup_id             = $feegroup[0];
            $fee_groups_feetype_id   = $feegroup[1];
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $student_due_fee         = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
                    $amt_due                                                  = $student_due_fee_value['amount'];
                    $student_due_fee[$student_due_fee_key]['amount_discount'] = 0;
                    $student_due_fee[$student_due_fee_key]['amount_fine']     = 0;
                    $a                                                        = json_decode($student_due_fee_value['amount_detail']);
                    if (!empty($a)) {
                        $amount          = 0;
                        $amount_discount = 0;
                        $amount_fine     = 0;

                        foreach ($a as $a_key => $a_value) {
                            $amount          = $amount + $a_value->amount;
                            $amount_discount = $amount_discount + $a_value->amount_discount;
                            $amount_fine     = $amount_fine + $a_value->amount_fine;
                        }
                        if ($amt_due <= $amount) {
                            unset($student_due_fee[$student_due_fee_key]);
                        } else {

                            $student_due_fee[$student_due_fee_key]['amount_detail']   = $amount;
                            $student_due_fee[$student_due_fee_key]['amount_discount'] = $amount_discount;
                            $student_due_fee[$student_due_fee_key]['amount_fine']     = $amount_fine;
                        }
                    }
                }
            }

            $data['student_due_fee'] = $student_due_fee;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function reportbyname()
    {
        if (!$this->rbac->hasPrivilege('fees_statement', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/reportbyname');
        $data['title']     = 'student fees';
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;

        if ($this->input->server('REQUEST_METHOD') == "GET") {

            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByName', $data);
            $this->load->view('layout/footer', $data);

        } else {

            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');

            if ($this->form_validation->run() == false) {

                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);

            } else {

                $data['student_due_fee']      = array();
                $class_id                     = $this->input->post('class_id');
                $section_id                   = $this->input->post('section_id');
                $student_id                   = $this->input->post('student_id');
                $student                      = $this->student_model->get($student_id);
                $data['student']              = $student;
                $student_due_fee              = $this->studentfeemaster_model->getStudentFees($student['student_session_id']);
                $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
                $data['student_discount_fee'] = $student_discount_fee;
                $data['student_due_fee']      = $student_due_fee;
                $data['class_id']             = $class_id;
                $data['section_id']           = $section_id;
                $data['student_id']           = $student_id;
                $category                     = $this->category_model->get();
                $data['categorylist']         = $category;
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function reportbyclass()
    {
        $data['title']     = 'student fees';
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $student_fees_array      = array();
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $student_result          = $this->student_model->searchByClassSection($class_id, $section_id);
            $data['student_due_fee'] = array();
            if (!empty($student_result)) {
                foreach ($student_result as $key => $student) {
                    $student_array                      = array();
                    $student_array['student_detail']    = $student;
                    $student_session_id                 = $student['student_session_id'];
                    $student_id                         = $student['id'];
                    $student_due_fee                    = $this->studentfee_model->getDueFeeBystudentSection($class_id, $section_id, $student_session_id);
                    $student_array['fee_detail']        = $student_due_fee;
                    $student_fees_array[$student['id']] = $student_array;
                }
            }
            $data['class_id']           = $class_id;
            $data['section_id']         = $section_id;
            $data['student_fees_array'] = $student_fees_array;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title']      = 'studentfee List';
        $studentfee         = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeShow', $data);
        $this->load->view('layout/footer', $data);
    }


    ////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////
    public function deleteFee()
    {
        $deleted_discount=0;
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_delete')) {
            access_denied();
        }
        $invoice_id  = $this->input->post('main_invoice');
        $sub_invoice = $this->input->post('sub_invoice');
        $student_session_id= $this->input->post('student_session_id');
        $fee_session_group_id= $this->input->post('fee_session_group_id');
        if (!empty($invoice_id)) {
           $deleted_discount = $this->studentfee_model->remove($invoice_id, $sub_invoice);
        //    var_dump($result);
        //    exit;
        }
        $getresult= $this->studentfeemaster_model->get(array('fee_session_group_id'=>$fee_session_group_id,'student_session_id'=>$student_session_id));
        $total_discount=$getresult['amount'];
        $total_discount -= $deleted_discount;
        if($this->studentfeemaster_model->ifStudentFeeExist($fee_session_group_id, $student_session_id))
          {
              // $this->studentfeemaster_model->deleteByStudentSession($_POST['student_session_id']);
              $id = $this->studentfeemaster_model->update(array('fee_session_group_id'=>$fee_session_group_id,'amount'=>$total_discount,'student_session_id'=>$student_session_id));
          
          } 

        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    ////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////

    public function deleteStudentDiscount()
    {

        $discount_id = $this->input->post('discount_id');
        if (!empty($discount_id)) {
            $data = array('id' => $discount_id, 'status' => 'assigned', 'payment_id' => "");
            $this->feediscount_model->updateStudentDiscount($data);
        }
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }


    ////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////

    public function getcollectfee()
    {
        $setting_result      = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record              = $this->input->post('data');
        $record_array        = json_decode($record);

        $fees_array = array();
        foreach ($record_array as $key => $value) {
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id         = $value->fee_master_id;
            $fee_session_group_id  = $value->fee_session_group_id;
            $feeList               = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[]          = $feeList;
        }
        $data['feearray'] = $fees_array;
        $result           = array(
            'view' => $this->load->view('studentfee/getcollectfee', $data, true),
        );

        $this->output->set_output(json_encode($result));

    }




    ///////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////
   
/////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////





    public function deleteTransportFee()
    {
        $id = $this->input->post('feeid');
        $this->studenttransportfee_model->remove($id);
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    public function delete($id)
    {
        $data['title'] = 'studentfee List';
        $this->studentfee_model->remove($id);
        redirect('studentfee/index');
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'Add studentfee';
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">' . $this->lang->line('success_message') . '</div>');
            redirect('studentfee/index');
        }
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_edit')) {
            access_denied();
        }
        $data['title']      = 'Edit studentfees';
        $data['id']         = $id;
        $studentfee         = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id'       => $id,
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">' . $this->lang->line('update_message') . '</div>');
            redirect('studentfee/index');
        }
    }














    public function editstudentfee()
    {
        // print_r($this->input->post()); exit;
        $this->form_validation->set_rules('student_fees_master_id', $this->lang->line('fee_master'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('student'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('receipt_no', "Receipt Number", 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount_discount', $this->lang->line('discount'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount_fine', $this->lang->line('fine'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('payment_mode', $this->lang->line('payment'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'edit_amount'                 => form_error('amount'),
                'edit_receipt_no'             => form_error('receipt_no'),
                'edit_student_fees_master_id' => form_error('student_fees_master_id'),
                'edit_fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
                'edit_amount_discount'        => form_error('amount_discount'),
                'edit_amount_fine'            => form_error('amount_fine'),
                'edit_payment_mode'           => form_error('payment_mode'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());

            $collected_by             = " Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
            $student_fees_discount_id = $this->input->post('student_fees_discount_id');
            $json_array               = array(
                'amount'          => $this->input->post('amount'),
                'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
                'amount_discount' => $this->input->post('amount_discount'),
                'amount_fine'     => $this->input->post('amount_fine'),
                'description'     => $this->input->post('description') . $collected_by,
                'payment_mode'    => $this->input->post('payment_mode'),
                'total_amount'    => $this->input->post('total_amount'),
                 'receipt_no'      => $this->input->post('receipt_no'),
                 'fee_finalize'    => 0,
                // 'deposite_id'      => $this->input->post('deposite_id'),
                 'inv_no'      => $this->input->post('inv_no'),
          
            );
            $data = array(
                'student_fees_master_id' => $this->input->post('student_fees_master_id'),
                'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id'),
                'amount_detail'          => $json_array,
                'receipt_no'            => $this->input->post('receipt_no'),
                /*'total_amount'          => $this->input->post('total_amount'),*/
                // 'inv_no'      => $this->input->post('inv_no'),
                // 'fee_finalize'    => 0,
                // 'deposite_id'      => $this->input->post('deposite_id'),
               

                
            );
            // echo json_encode($data);

            $send_to        = $this->input->post('guardian_phone');
            $email          = $this->input->post('guardian_email');
            $parent_app_key = $this->input->post('parent_app_key');
            $inserted_id    = $this->studentfeemaster_model->edit_fee_deposit($data, $send_to, $student_fees_discount_id);
            $mailsms_array  = $this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id'));

            $mailsms_array->invoice        = $inserted_id;
            $mailsms_array->contact_no     = $send_to;
            $mailsms_array->student_fees_master_id     = $this->input->post('student_fees_master_id');
            $mailsms_array->email          = $email;
            $mailsms_array->parent_app_key = $parent_app_key;

            $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);

            $array = array('status' => 'success', 'error' => '');
            echo json_encode($array);
        }
    }












  
////////////////////////////////
    /////////////////////////////////
    public function printFeesByName()
    {
        $data                = array('payment' => "0");
        $record              = $this->input->post('data');
        $invoice_id          = $this->input->post('main_invoice');
        $sub_invoice_id      = $this->input->post('sub_invoice');
        $student_session_id  = $this->input->post('student_session_id');
        $setting_result      = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $student             = $this->studentsession_model->searchStudentsBySession($student_session_id);

        $fee_record             = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
        $data['student']        = $student;
        $data['sub_invoice_id'] = $sub_invoice_id;
        $data['feeList']        = $fee_record;
        $this->load->view('print/printFeesByName', $data);
    }


    public function getdata()
    {
        $data                = array();
        $record              = $this->input->post('data');
        $date           = $this->input->post('date');
        $deposite_id          = $this->input->post('deposite_id');
        $inv_no              = $this->input->post('inv_no');
        $student_session_id  = $this->input->post('student_session_id');
        $student_fees_master_id  = $this->input->post('student_fees_master_id');
        $student_session_id  = $this->input->post('student_session_id');
        $fee_session_group_id  = $this->input->post('fee_session_group_id');
        $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
        $receipt_no  = $this->input->post('receipt_no');
        $balance  = $this->input->post('balance');
       
        $amount  = $this->input->post('amount');
        $total_amount  = $this->input->post('total_amount');
        $amount_discount  = $this->input->post('amount_discount');
        $amount_fine  = $this->input->post('amount_fine');
        $payment_mode=$this->input->post('payment_mode');
        
        // $setting_result      = $this->setting_model->get();
        // $data['settinglist'] = $setting_result;
        // $student             = $this->studentsession_model->searchStudentsBySession($student_session_id);

        // $fee_record             = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
        $data['deposite_id']        = $deposite_id;
        $data['inv_no']        = $inv_no;
        $data['date']        = $date;
        $data['student_session_id']        = $student_session_id;
        $data['student_fees_master_id']        = $student_fees_master_id;
        $data['fee_groups_feetype_id']        = $fee_groups_feetype_id;
        $data['student_session_id']        = $student_session_id;
        $data['fee_session_group_id']        = $fee_session_group_id;
        $data['receipt_no']        = $receipt_no;
        $data['total_amount']        = $total_amount;
        $data['amount']        = $amount;
        $data['amount_discount']        = $amount_discount;
        $data['amount_fine']        = $amount_fine;
        $data['payment_mode']        = $payment_mode;
        $data['balance']        = $balance;

        echo json_encode($data);
    }
    /////////////////////////////////////////////
//////////////////////////////////////////////











public function getdata1()
{
    $data                = array();
    $record              = $this->input->post('data');
    // $deposite_id          = $this->input->post('deposite_id');
    // $inv_no              = $this->input->post('inv_no');
    // $student_session_id  = $this->input->post('student_session_id');
    $student_fees_master_id  = $this->input->post('student_fees_master_id');
    $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
    $student_session_id  = $this->input->post('student_session_id');
    $fee_session_group_id  = $this->input->post('fee_session_group_id');
    // $receipt_no  = $this->input->post('receipt_no');
   
    // $amount  = $this->input->post('amount');
    $total_amount  = $this->input->post('total_amount');
    $balance  = $this->input->post('balance');
    // $amount_discount  = $this->input->post('amount_discount');
    // $amount_fine  = $this->input->post('amount_fine');
    // $payment_mode=$this->input->post('payment_mode');
    
    // $setting_result      = $this->setting_model->get();
    // $data['settinglist'] = $setting_result;
    // $student             = $this->studentsession_model->searchStudentsBySession($student_session_id);

    // $fee_record             = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
    // $data['deposite_id']        = $deposite_id;
    // $data['inv_no']        = $inv_no;
    // $data['student_session_id']        = $student_session_id;
    $data['student_fees_master_id']        =  $student_fees_master_id;
    $data['student_session_id']        = $student_session_id;
    $data['fee_groups_feetype_id']        = $fee_groups_feetype_id;
     $data['fee_session_group_id']        = $fee_session_group_id;
    // $data['receipt_no']        = $receipt_no;
    $data['total_amount']        = $total_amount;
    $data['balance']        = $balance;
    // $data['amount']        = $amount;
    // $data['amount_discount']        = $amount_discount;
    // $data['amount_fine']        = $amount_fine;
    // $data['payment_mode']        = $payment_mode;

    echo json_encode($data);
}









////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
////////////////////////////////////////////////////
    public function printFeesByGroup()
    {
        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        $fee_master_id         = $this->input->post('fee_master_id');
        $fee_session_group_id  = $this->input->post('fee_session_group_id');
        $setting_result        = $this->setting_model->get();
        $data['settinglist']   = $setting_result;
        $data['feeList']       = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);

        $this->load->view('print/printFeesByGroup', $data);
    }

    ////////////////////////////////////////////////////
    /////////////////////////////////////////////////
    //////////////////////////////////////////////////////
    ///////////////////////////////////////////////////
    public function printFeesByGroupArray()
    {
        $setting_result = $this->setting_model->get();

        $data['settinglist'] = $setting_result;
        $record              = $this->input->post('data');
        $record_array        = json_decode($record);
        $fees_array          = array();
        foreach ($record_array as $key => $value) {
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id         = $value->fee_master_id;
            $fee_session_group_id  = $value->fee_session_group_id;
            $feeList               = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[]          = $feeList;
        }
        $data['feearray'] = $fees_array;
        $this->load->view('print/printFeesByGroupArray', $data);
    }
    /////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////

    public function searchpayment()
    {
        if (!$this->rbac->hasPrivilege('search_fees_payment', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/searchpayment');
        $data['title'] = 'Edit studentfees';

        $this->form_validation->set_rules('paymentid', $this->lang->line('payment_id'), 'trim|xss_clean');
        $this->form_validation->set_rules('receipt_no', "Receipt Number", 'trim|xss_clean');
        if ($this->form_validation->run() == false) {

        } else {
            $paymentid = ($this->input->post('paymentid'))?$this->input->post('paymentid'):NULL;
            $receipt_no = ($this->input->post('receipt_no'))?$this->input->post('receipt_no'):NULL;
            $invoice    = explode("/", $paymentid);
            $receipt = explode("/", $receipt_no);

            if (array_key_exists(0, $invoice) && array_key_exists(1, $invoice)) {
                $invoice_id             = $invoice[0];
                $sub_invoice_id         = $invoice[1];
                $feeList                = $this->studentfeemaster_model->getFeeByInvoiceAndReceipt($invoice_id, $sub_invoice_id,$receipt_no);
                $data['fl']        = $feeList;
                $data['sub_invoice_id'] = $sub_invoice_id;
                //print_r($feeList); exit;
            } else if($receipt_no!=NULL){
                //echo $receipt[1]; exit;
                // $receipt_no             = $receipt[0];
                // $sub_invoice_id         = $receipt[1];
                $feeList                = $this->studentfeemaster_model->getFeeByInvoiceAndReceipt(NULL, NULL,$receipt_no);
                $data['fl']        = $feeList;
                $data['receipt_no']        = $receipt_no;
                //$data['sub_invoice_id'] = $sub_invoice_id;
                // print_r($data); exit;
            } else {
                $data['feeList'] = array();
            }
        }
        // print_r($data['fl']);exit;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/searchpayment', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addfeegroup()
    {
        $this->form_validation->set_rules('fee_session_groups', $this->lang->line('fee_group'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_session_groups' => form_error('fee_session_groups'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $student_session_id     = $this->input->post('student_session_id');
            $fee_session_groups     = $this->input->post('fee_session_groups');
            $student_sesssion_array = isset($student_session_id) ? $student_session_id : array();
            $student_ids            = $this->input->post('student_ids');
            $delete_student         = array_diff($student_ids, $student_sesssion_array);

            $preserve_record = array();
            if (!empty($student_sesssion_array)) {
                foreach ($student_sesssion_array as $key => $value) {
                    $insert_array = array(
                        'student_session_id'   => $value,
                        'fee_session_group_id' => $fee_session_groups,
                    );
                    // print_r($insert_array); exit;
                    $inserted_id = $this->studentfeemaster_model->add($insert_array);

                    $preserve_record[] = $inserted_id;
                }
            }
            if (!empty($delete_student)) {
                // print_r($delete_student);
                $this->studentfeemaster_model->delete($fee_session_groups, $delete_student);
            }

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }


    public function addvoucher($id)
    {
        if (!$this->rbac->hasPrivilege('fee_voucher', 'can_add') && !$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
            access_denied();
        }
                $data['sch_setting']     = $this->sch_setting_detail;
               
        $data['title'] = 'Student Detail';

        $paidID = null;
        $unpaidID = null;
        $getStudentLatestPaidVoucher = $this->studentfeemaster_model->getStudentLatestPaidVoucher($id);
        if(!empty($getStudentLatestPaidVoucher)){
            if($getStudentLatestPaidVoucher['has_adjustment']){
                if(!$getStudentLatestPaidVoucher['has_adjustment_forwarded']){
                    if($getStudentLatestPaidVoucher['has_adjustment_paid']){
                        $paidID = $getStudentLatestPaidVoucher['id'];
                    }
                    else{
                        $unpaidID = $getStudentLatestPaidVoucher['id'];  
                        $paidID = $getStudentLatestPaidVoucher['id'];
                    }
                }
                else{
                    $paidID = $getStudentLatestPaidVoucher['id'];
                }
            }
            else{
                $paidID = $getStudentLatestPaidVoucher['id']; 
            }  
        }
        $data['paidID'] = $paidID;

    
        $getStudentLatestUnPaidVoucher = $this->studentfeemaster_model->getStudentLatestUnPaidVoucher($id);
        if(!empty($getStudentLatestUnPaidVoucher)){
            if($unpaidID == null){
            $unpaidID = $getStudentLatestUnPaidVoucher['id'];
            }
            if($getStudentLatestUnPaidVoucher['has_adjustment']){
                if($getStudentLatestUnPaidVoucher['has_adjustment_paid']){
                    $data['paidID'] =$getStudentLatestUnPaidVoucher['id'];
                }
                else{
                    $data['paidID'] = $paidID; 
                }
            }
            else{
                $data['paidID'] = $paidID; 
            }
        }
        $data['unpaidID'] = $unpaidID;

        // print_r($data['paidID'].'-------'.$data['unpaidID']);
        // exit;
        $getAllStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($id);
        if(!empty($getAllStudentVouchers)){
             $isPaidCount = 0;
             foreach ($getAllStudentVouchers as $key => $value) {
                 if($value->is_paid){
                     $isPaidCount +=1;
                 }
             }
        }
        $data["isPaidCount"] = $isPaidCount;

        $student         = $this->student_model->getByStudentSession($id);
        $data['student'] = $student;

        $student_due_fee = $this->studentfeemaster_model->getStudentFees($id);

        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($id);

        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;

        $current_session_value= $this->setting_model->getCurrentSession();
        $studentAllVouchers              = $this->studentfeemaster_model->getStudentAllVouchers($student['student_session_id'],$current_session_value);
        $data['student_all_vouchers']      = $studentAllVouchers;
        $data['last_key'] = end(array_keys($data['student_all_vouchers'])); // Get the last key index
        // print_r(count($data['student_all_vouchers']));
        // exit;
        $category                     = $this->category_model->get();
        $data['categorylist']         = $category;
        $class_section                = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]        = $class_section;
        $session                      = $this->setting_model->getCurrentSession();
        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;
        // print_r( $student_due_fee);
        // exit;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentAddfeeVoucher', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addfee($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_add') && !$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
                $data['sch_setting']     = $this->sch_setting_detail;
             
                $getAllStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($id);
           
                $hasVouchers = 0;
                if(!empty($getAllStudentVouchers)){
                     $hasVouchers = 1;
                }
                $data["hasVouchers"] = $hasVouchers;
                $data["studentSessionID"] = $id;

        $data['title'] = 'Student Detail';

        $student         = $this->student_model->getByStudentSession($id);
        $data['student'] = $student;
        $data["studentID"] = $student['id'];
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($id);

        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($id);

        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;

        $current_session_value= $this->setting_model->getCurrentSession();
        $studentAllVouchers              = $this->studentfeemaster_model->getStudentAllVouchers($student['student_session_id'],$current_session_value);
        $data['student_all_vouchers']      = $studentAllVouchers;

        $category                     = $this->category_model->get();
        $data['categorylist']         = $category;
        $class_section                = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]        = $class_section;
        $session                      = $this->setting_model->getCurrentSession();
        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;
      
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentAddfee', $data);
        $this->load->view('layout/footer', $data);
    }
    


    //////////////////////////////////////////////
    public function addfeegroup_student()
    {
        // print_r($_POST); exit;
        $insert_array= array();
       $fee_session_group_array = array();


       $student_session_id = $this->input->post('student_session_id');
       
        $Flag = TRUE;
        $Name = '';
       if(isset($_POST['selected'])){
        foreach($_POST['selected'] as $key => $value){
            $fee_session_group_array[] = $value['fee_session_group_id'];
            $student_session_id = $value['student_session_id'];
            $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id);
            if(!empty($student_due_fee)){
            foreach ($student_due_fee as $key => $fee) {
                foreach ($fee->fees as $fee_key => $fee_value) {
                    $fee_paid = 0;
                    $fee_discount = 0;
                    $fee_fine = 0;
                    $Fee_session_group_id = $fee_value->fee_session_group_id;
                    $Student_session_id = $fee_value->student_session_id;
                    $Amount = $value['amount'];
                if($Fee_session_group_id == $value['fee_session_group_id'] && $Student_session_id == $value['student_session_id']){
                    if (!empty($fee_value->amount_detail)) {
                        $fee_deposits = json_decode(($fee_value->amount_detail));
                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                            $fee_paid = $fee_paid + $fee_deposits_value->amount;
                            $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                            $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                        }
                    }
                    if($Amount != 0){
                        if ($fee_discount+$fee_paid>$Amount) {
                            $Name = $fee_value->code;
                            $Flag = FALSE;
                            break 3;
                            
                        }
                    
                    }
                }
            }
            }
        }  
            if($this->studentfeemaster_model->ifStudentFeeExist($value['fee_session_group_id'],$value['student_session_id']))
            {
                // $this->studentfeemaster_model->deleteByStudentSession($_POST['student_session_id']);
                // $inserted_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount_discount'],'student_session_id'=>$value['student_session_id']));
                $inserted_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1));
                // if($value['amount_discount']>0 || $value['amount_discount']>0.00)
                // {
                    
             
                //     $json_array               = array(
                //         'amount'          => 0,
                //         'date'            => date('Y-m-d'),
                //         'amount_discount' => $value['amount_discount'],
                //         'amount_fine'     => 0,
                //         'description'     => 'Discount on Fees Add' ,
                //         'payment_mode'    => 'Cash',
                //         'receipt_no'      => 1,
                //         'fee_finalize'    => 0,
                //         'inv_no'    => 0,
                //     );
                //     $data = array(
                //         'student_fees_master_id' => $inserted_id,
                //         'fee_groups_feetype_id'  => $value['fee_groups_feetype_id'],
                //         'amount_detail'          => $json_array,
                //         'receipt_no'            => 1,
                //         'fee_finalize'    => 0,
                //     );
                //     $inserted_id    = $this->studentfeemaster_model->fee_deposit1($data,$inserted_id,$value['fee_groups_feetype_id'],$value['amount_discount'], 00000000000000 , '');
                //     // print_r( $inserted_id);
                //     // exit;
                // }
            }    
        }
    }
            if($Flag){
            $this->studentfeemaster_model->delete_by_group($student_session_id, $fee_session_group_array);  
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
            }
            else{
                $array = array('status' => 'fail', 'message' => $Name.' amount entered is less than amount paid!');
            echo json_encode($array);  
            }
        
    }




    /////////////////////////////////////////////
    public function geBalanceFee()
    {
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('fee_groups_feetype_id'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_fees_master_id', 'student_fees_master_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_session_id', 'student_session_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $data                   = array();
            $student_session_id     = $this->input->post('student_session_id');
            $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
            $student_fees_master_id = $this->input->post('student_fees_master_id');
            $remain_amount_object   = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
            $discount_not_applied   = $this->getNotAppliedDiscount($student_session_id);
            $remain_amount          = json_decode($remain_amount_object)->balance;
            $remain_amount_fine     = json_decode($remain_amount_object)->fine_amount;

            $array = array('status' => 'success', 'error' => '', 'balance' => $remain_amount, 'discount_not_applied' => $discount_not_applied, 'remain_amount_fine' => $remain_amount_fine);
            echo json_encode($array);
        }
    }

    public function getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id)
    {
        $data                           = array();
        $data['fee_groups_feetype_id']  = $fee_groups_feetype_id;
        $data['student_fees_master_id'] = $student_fees_master_id;
        $result                         = $this->studentfeemaster_model->studentDeposit($data);
        $amount_balance                 = 0;
        $amount                         = 0;
        $amount_fine                    = 0;
        $amount_discount                = 0;
        $fine_amount                    = 0;
        $fee_fine_amount                = 0;
        $due_amt                        = $result->amount;
        if (strtotime($result->due_date) < strtotime(date('Y-m-d'))) {
            $fee_fine_amount = $result->fine_amount;
        }

        if ($result->is_system) {
            $due_amt = $result->student_fees_master_amount;
        }

        $amount_detail = json_decode($result->amount_detail);
        if (is_object($amount_detail)) {

            foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                $amount          = $amount + $amount_detail_value->amount;
                $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
                $amount_fine     = $amount_fine + $amount_detail_value->amount_fine;
            }
        }

        $amount_balance = $due_amt - ($amount + $amount_discount);
        $fine_amount    = abs($amount_fine - $fee_fine_amount);
        $array          = array('status' => 'success', 'error' => '', 'balance' => $amount_balance, 'fine_amount' => $fine_amount);
        return json_encode($array);
    }

    public function check_deposit()
    {
        if ($this->input->post('amount') != "" && $this->input->post('amount_discount') != "") {
            if ($this->input->post('amount' < 0 || $this->input->post('amount_discount') < 0)) {
                $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_less_than_zero'));
                return false;
            } else {
                $student_fees_master_id = $this->input->post('student_fees_master_id');
                $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
                $deposit_amount         = $this->input->post('amount') + $this->input->post('amount_discount');
                $remain_amount          = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
                $remain_amount          = json_decode($remain_amount)->balance;
                if ($remain_amount < $deposit_amount) {
                    $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_greater_than_remaining'));
                    return false;
                } else {
                    return true;
                }
            }
            return true;
        }
        return true;
    }

    // public function check_discount()
    // {
    //     if ($this->input->post('amount') != "" && $this->input->post('amount_discount') != "") {
    //         if ($this->input->post('amount' < 0 || $this->input->post('amount_discount') < 0)) {
    //             $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_less_than_zero'));
    //             return false;
    //         } else {
    //             $student_fees_master_id = $this->input->post('student_fees_master_id');
    //             $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
    //             $deposit_amount         = $this->input->post('amount') + $this->input->post('amount_discount');
    //             $remain_amount          = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
    //             $remain_amount          = json_decode($remain_amount)->balance;
    //             if ($remain_amount < $deposit_amount) {
    //                 $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_greater_than_remaining'));
    //                 return false;
    //             } else {
    //                 return true;
    //             }
    //         }
    //         return true;
    //     }
    //     return true;
    // }

    // public function check_deposit1()
    // {
    //     if ($this->input->post('amount') != "" && $this->input->post('amount_discount') != "") {
    //         if ($this->input->post('amount' < 0)||$this->input->post('amount_discount' < 0)) {
    //             $this->form_validation->set_message('check_deposit1', $this->lang->line('deposit_amount_can_not_be_less_than_zero'));
    //             return false;
    //         } else {
    //             $student_fees_master_id = $this->input->post('student_fees_master_id');
    //             $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
    //             $deposit_amount         = $this->input->post('amount') + $this->input->post('amount_discount');
    //             $remain_amount          = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
    //             $remain_amount          = json_decode($remain_amount)->balance;
    //             if ($remain_amount < $deposit_amount) {
    //                 $this->form_validation->set_message('check_deposit1', $this->lang->line('deposit_amount_can_not_be_greater_than_remaining'));
    //                 return false;
    //             } else {
    //                 return true;
    //             }
    //         }
    //         return true;
    //     }
    //     return true;
    // }

    

    public function getNotAppliedDiscount($student_session_id)
    {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

    public function addfeegrp()
    {

        $staff_record = $this->session->userdata('admin');

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('row_counter[]', 'Fees List', 'required|trim|xss_clean');
        $this->form_validation->set_rules('collected_date', 'Date', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'row_counter'    => form_error('row_counter'),
                'collected_date' => form_error('collected_date'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $collected_array = array();
            $collected_by    = " Collected By: " . $this->customlib->getAdminSessionUserName();

            $total_row = $this->input->post('row_counter');
            foreach ($total_row as $total_row_key => $total_row_value) {

                $this->input->post('student_fees_master_id_' . $total_row_value);
                $this->input->post('fee_groups_feetype_id_' . $total_row_value);

                $json_array = array(
                    'amount'          => $this->input->post('fee_amount_' . $total_row_value),
                    'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('collected_date'))),
                    'description'     => $this->input->post('fee_gupcollected_note') . $collected_by,
                    'amount_discount' => 0,
                    'amount_fine'     => 0,
                    'payment_mode'    => $this->input->post('payment_mode_fee'),
                    'received_by'     => $staff_record['id'],
                );
                $collected_array[] = array(
                    'student_fees_master_id' => $this->input->post('student_fees_master_id_' . $total_row_value),
                    'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id_' . $total_row_value),
                    'amount_detail'          => $json_array,
                );

            }

            $inserted_id = $this->studentfeemaster_model->fee_deposit_collections($collected_array);
            $array       = array('status' => 1, 'error' => '');
            echo json_encode($array);
        }
    }


    public function generateRandomNumber($length = 6){
        // $unique_id = uniqid();
        // $serial_number_int = hexdec($unique_id);
        // $random_integer = mt_rand(1000, 99999);
        // $final_serial_number = $serial_number_int + $random_integer;
        $min = pow(10, $length - 1);
        $max = pow(10, $length) - 1;
        $rand_number = mt_rand($min,$max);
        // print_r($rand_number);
        // exit;
        return $rand_number;
    }

      public function checkRandomNumber($temp_serial_number){
        while (true) {
            $check_serial_number_exists = $this->student_model->CheckSerialNumber($temp_serial_number);
            if($check_serial_number_exists){
                $temp_serial_number = $this->generateRandomNumber(6);
            }
            else{
                break;
            }
        }
        return $temp_serial_number;
    }


    public function endCycle($d1, $months)
    {
        $date = new DateTime($d1);

        // call second function to add the months
        $newDate = $date->add($this->add_months($months, $date));

        // // goes back 1 day from date, remove if you want same day of month
        // $newDate->sub(new DateInterval('P1D')); 

        //formats final date to Y-m-d form
        $dateReturned = $newDate->format('Y-m-d'); 

        return $dateReturned;
    }


    public function add_months($months, DateTime $dateObject) 
    {
        $next = new DateTime($dateObject->format('Y-m-d'));
        $next->modify('last day of +'.$months.' month');

        if($dateObject->format('d') > $next->format('d')) {
            return $dateObject->diff($next);
        } else {
            return new DateInterval('P'.$months.'M');
        }
    }


      

    public function fee_vouchers_print_class_wise()
    {
        if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
            access_denied();
        } 

        $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
        $this->session->set_userdata('sub_menu', 'studentfee/fee_vouchers_print_class_wise');
        $data['title']     = 'Class Fee Vouchers';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentClassVouchers', $data);
        $this->load->view('layout/footer', $data);

    }


    public function printClassVouchers()
    {
        if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
            access_denied();
        } 

        $class_id=$this->input->post('class_id');
        $section_id=$this->input->post('section_id');
        $month_year=$this->input->post('date_month');
        $newDate = date('m-Y', strtotime($month_year));
        $voucher_ids = array();
        $resultlist     = $this->studentfee_model->getAllStudentFeeVouchersWithClassAndSection($class_id,$section_id,$newDate);
        if(!empty($resultlist)){
            foreach ($resultlist as $key => $list) {
                $voucher_ids[] = $list['id'];
            }
        }
        $combined_view = '';
        if(!empty($voucher_ids)){
            foreach ($voucher_ids as $key => $id) {
             $combined_view .= $this->generateVoucherHtml($id);   
            }
        }
       
        echo $combined_view;
      
        // $class             = $this->class_model->get();
        // $data['classlist'] = $class;
        // $this->load->view('layout/header', $data);
        // $this->load->view('studentfee/studentClassVouchers', $data);
        // $this->load->view('layout/footer', $data);

    }


    public function generateVoucherHtml($voucher_id)
    {
      
        if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
            access_denied();
        }
        $this->load->library('pdf');
        $dompdf = new PDF();
        $voucher_info                   = $this->studentfee_model->getVoucherSerialNumber($voucher_id);
        if($voucher_info){
            $serial_number = $voucher_info['serial_number'];
        }
        else{
            $serial_number = null; 
        }
         $data['voucher_serial_number']       = $serial_number;
         $voucher_items_details                   = $this->studentfee_model->getVoucherItems($voucher_id);
         $data['resultlist']       = $voucher_items_details;
         $voucher_detail                   = $this->studentfee_model->getVoucherDetail($voucher_id);
         $month_year =   $voucher_detail['month_year'];
         $array1 = explode('-',$month_year);
         $year = $array1[1];
         $month_number = $array1[0];
         $data['invoice_year']       = $year;
         $data['voucherDetail']       = $voucher_detail;

         if( $voucher_detail['equal_one_time_instalment']){
            $instal_num = 1;
        }
        else if($voucher_detail['equal_monthly_instalment']){
            $instal_num = 12;
        }
        else if($voucher_detail['equal_quartely_instalment']){
            $instal_num = 4;
        }
        else if($voucher_detail['equal_biannual_instalment']){
            $instal_num = 2;
        }
        else{
            $instal_num = null;  
        }
    

$current_session_value= $this->setting_model->getCurrentSession();
       $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($voucher_detail['student_id'],$current_session_value);
        $data['instal_num'] = $instal_num;
        $data['total_inst'] = $get_student_total_challan_count;

        if($voucher_detail['has_adjustment'] && $voucher_detail['adjustment_amount'] > 0
        && !$voucher_detail['has_adjustment_paid']){
            $VoucherDetailAmount = $voucher_detail['net_amount'] + $voucher_detail['adjustment_amount'];
        }
        else{
            $VoucherDetailAmount = $voucher_detail['net_amount'];
        }

        $words = convert_number_to_words((int)$VoucherDetailAmount);
        $data['num_words'] = $words;

        $data['instal_num'] = $voucher_detail['total_instalments'];
        $data['total_inst'] = $voucher_detail['instalment_number'];

         $school_name = $this->sch_setting_detail->name;
         $data['school_name']       = $school_name;
         $data['bank_name']       = $this->sch_setting_detail->bank_name;
         $data['branch_name']       = $this->sch_setting_detail->branch_name;
         $data['account_no']       = $this->sch_setting_detail->account_number;
         $data['account_title']       = $this->sch_setting_detail->account_title;
         $data['voucher_instructions']   =  $this->sch_setting_detail->voucher_instructions;
       
         $issue_date = date('d-m-Y');
         $data['issue_date']       = $issue_date;
         $due_date = $voucher_detail['due_date'];
         $due_date = date('d-m-Y',strtotime($due_date));
         $data['due_date']       = $due_date;
         $data['month_name']       = date('F',mktime(0, 0, 0, $month_number, 1));
         $fine_value       = $this->sch_setting_detail->fine_value;
         $data['fine_value'] = $fine_value;
         $fine_am = $voucher_detail['fine'];
         $net_fine_amount = $voucher_detail['net_amount'] + $fine_am;
         $data['fine_amount'] = $net_fine_amount;
         $fine_type       = $this->sch_setting_detail->fine_type;
         if($fine_type == "Percentage"){
            $data['fine_type'] = "%";
         }
         else{
            $data['fine_type'] = "abs"; 
         }
   
   
        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
        $bar_code=$generator->getBarcode($serial_number, $generator::TYPE_CODE_128);
        $data['barCode'] = $bar_code;
        //  print_r( $bar_code);
        //  exit;
     
    

        $html = $this->load->view('studentfee/studentFeeVoucherChallan', ["info" => $data,"data"=>"dummydata"], TRUE);
        // print_r($html);
        // exit;
    return $html;  
    }



    

    public function generateVoucherPDF($voucher_id)
    {
        if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
            access_denied();
        }
        $this->load->library('pdf');
        $dompdf = new PDF();
        $voucher_info                   = $this->studentfee_model->getVoucherSerialNumber($voucher_id);
        if($voucher_info){
            $serial_number = $voucher_info['serial_number'];
        }
        else{
            $serial_number = null; 
        }
         $data['voucher_serial_number']       = $serial_number;
         $voucher_items_details                   = $this->studentfee_model->getVoucherItems($voucher_id);
         $data['resultlist']       = $voucher_items_details;
        //  print_r($data['resultlist']);
        //  exit;
         $voucher_detail                   = $this->studentfee_model->getVoucherDetail($voucher_id);
         $month_year =   $voucher_detail['month_year'];
         $array1 = explode('-',$month_year);
         $year = $array1[1];
         $month_number = $array1[0];
         $data['invoice_year']       = $year;
         $data['voucherDetail']       = $voucher_detail;
         $school_name = $this->sch_setting_detail->name;
         $data['school_name']       = $school_name;
         $data['bank_name']       = $this->sch_setting_detail->bank_name;
         $data['branch_name']       = $this->sch_setting_detail->branch_name;
         $data['account_no']       = $this->sch_setting_detail->account_number;
         $data['account_title']       = $this->sch_setting_detail->account_title;
         $data['voucher_instructions']   =  $this->sch_setting_detail->voucher_instructions;
        //  print_r( $this->sch_setting_detail->voucher_instructions);
        //  exit;
         $issue_date = date('d-m-Y');



        if( $voucher_detail['equal_one_time_instalment']){
            $instal_num = 1;
        }
        else if($voucher_detail['equal_monthly_instalment']){
            $instal_num = 12;
        }
        else if($voucher_detail['equal_quartely_instalment']){
            $instal_num = 4;
        }
        else if($voucher_detail['equal_biannual_instalment']){
            $instal_num = 2;
        }
        else{
            $instal_num = null;  
        }
    

$current_session_value= $this->setting_model->getCurrentSession();
       $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($voucher_detail['student_id'],$current_session_value);
        $data['instal_num'] = $voucher_detail['total_instalments'];
        $data['total_inst'] = $voucher_detail['instalment_number'];
        if($voucher_detail['has_adjustment'] && $voucher_detail['adjustment_amount'] > 0
                        && !$voucher_detail['has_adjustment_paid']){
                            $VoucherDetailAmount = $voucher_detail['net_amount'] + $voucher_detail['adjustment_amount'];
                        }
                        else{
                            $VoucherDetailAmount = $voucher_detail['net_amount'];
                        }
        $words = convert_number_to_words((int)$VoucherDetailAmount);
       $data['num_words'] = $words;
     


         $data['issue_date']       = $issue_date;
         $due_date = $voucher_detail['due_date'];
         $due_date = date('d-m-Y',strtotime($due_date));
         $data['due_date']       = $due_date;
         $data['month_name']       = date('F',mktime(0, 0, 0, $month_number, 1));
     
         $fine_value       = $this->sch_setting_detail->fine_value;
         $data['fine_value'] = $fine_value;
         $fine_am = $voucher_detail['fine'];
         $net_fine_amount = $voucher_detail['net_amount'] + $fine_am;
         $data['fine_amount'] = $net_fine_amount;
         $fine_type       = $this->sch_setting_detail->fine_type;
         if($fine_type == "Percentage"){
            $data['fine_type'] = "%";
         }
         else{
            $data['fine_type'] = "abs"; 
         }
        //  $this->load->library('zend');
        //  $this->zend->load('Zend/Barcode');
        //  $barcodeOptions = array('text' => $serial_number,
        //  'barHeight' =>50
        // );
        //  $rendererOptions = array('imageType'=>'png');
        //  $barcodeImage = Zend_Barcode::factory('code128', 'image', $barcodeOptions, $rendererOptions)->render();
        //  $barcodeImage = Zend_Barcode::factory('Code128', 'image', $barcodeOptions,$rendererOptions)->draw();
        //  $barcodeimage = 'barcode-' .date('m-d-Y-H-i-s') . '.png';
        //  imagepng( $barcodeImage,"./views/" . $barcodeimage);
        //  $data['barcodeImage'] =  $barcodeimage;
       
        //  move_uploaded_file($barcodeImage, ".assets/uploads/barcode/" . $barcodeimage);
        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
        $bar_code=$generator->getBarcode($serial_number, $generator::TYPE_CODE_128);
        $data['barCode'] = $bar_code;
        //  print_r( $bar_code);
        //  exit;
     
    

        $html = $this->load->view('studentfee/studentFeeVoucherChallan', ["info" => $data,"data"=>"dummydata"], TRUE);
        // print_r( $html);
        // exit;
        $dompdf->loadHtml($html);
        $dompdf->set_option('chroot',base_url());
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("challan-form"); 
      
      
   
      
    }



    public function generateVoucherPDFBackup($voucher_id)
    {
        if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
            access_denied();
        }
        $this->load->library('pdf');
        $dompdf = new PDF();
        $voucher_info                   = $this->studentfee_model->getVoucherSerialNumber($voucher_id);
        if($voucher_info){
            $serial_number = $voucher_info['serial_number'];
        }
        else{
            $serial_number = null; 
        }
         $data['voucher_serial_number']       = $serial_number;
         $voucher_items_details                   = $this->studentfee_model->getVoucherItems($voucher_id);
         $data['resultlist']       = $voucher_items_details;
         $voucher_detail                   = $this->studentfee_model->getVoucherDetail($voucher_id);
         $month_year =   $voucher_detail['month_year'];
         $array1 = explode('-',$month_year);
         $year = $array1[1];
         $month_number = $array1[0];
         $data['invoice_year']       = $year;
         $data['voucherDetail']       = $voucher_detail;
         $school_name = $this->sch_setting_detail->name;
         $data['school_name']       = $school_name;
         $data['bank_name']       = $this->sch_setting_detail->bank_name;
         $data['branch_name']       = $this->sch_setting_detail->branch_name;
         $data['account_no']       = $this->sch_setting_detail->account_number;
         $data['account_title']       = $this->sch_setting_detail->account_title;
         $data['voucher_instructions']   =  $this->sch_setting_detail->voucher_instructions;
        //  print_r( $this->sch_setting_detail->voucher_instructions);
        //  exit;
         $issue_date = date('d-m-Y');



        if( $voucher_detail['equal_one_time_instalment']){
            $instal_num = 1;
        }
        else if($voucher_detail['equal_monthly_instalment']){
            $instal_num = 12;
        }
        else if($voucher_detail['equal_quartely_instalment']){
            $instal_num = 4;
        }
        else if($voucher_detail['equal_biannual_instalment']){
            $instal_num = 2;
        }
        else{
            $instal_num = null;  
        }
    

$current_session_value= $this->setting_model->getCurrentSession();
       $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($voucher_detail['student_id'],$current_session_value);
        $data['instal_num'] = $voucher_detail['total_instalments'];
        $data['total_inst'] = $voucher_detail['instalment_number'];
        $words = convert_number_to_words((int)$voucher_detail['net_amount']);
       $data['num_words'] = $words;
     


         $data['issue_date']       = $issue_date;
         $due_date = $voucher_detail['due_date'];
         $due_date = date('d-m-Y',strtotime($due_date));
         $data['due_date']       = $due_date;
         $data['month_name']       = date('F',mktime(0, 0, 0, $month_number, 1));
     
         $fine_value       = $this->sch_setting_detail->fine_value;
         $data['fine_value'] = $fine_value;
         $fine_am = $voucher_detail['fine'];
         $net_fine_amount = $voucher_detail['net_amount'] + $fine_am;
         $data['fine_amount'] = $net_fine_amount;
         $fine_type       = $this->sch_setting_detail->fine_type;
         if($fine_type == "Percentage"){
            $data['fine_type'] = "%";
         }
         else{
            $data['fine_type'] = "abs"; 
         }
        //  $this->load->library('zend');
        //  $this->zend->load('Zend/Barcode');
        //  $barcodeOptions = array('text' => $serial_number,
        //  'barHeight' =>50
        // );
        //  $rendererOptions = array('imageType'=>'png');
        //  $barcodeImage = Zend_Barcode::factory('code128', 'image', $barcodeOptions, $rendererOptions)->render();
        //  $barcodeImage = Zend_Barcode::factory('Code128', 'image', $barcodeOptions,$rendererOptions)->draw();
        //  $barcodeimage = 'barcode-' .date('m-d-Y-H-i-s') . '.png';
        //  imagepng( $barcodeImage,"./views/" . $barcodeimage);
        //  $data['barcodeImage'] =  $barcodeimage;
       
        //  move_uploaded_file($barcodeImage, ".assets/uploads/barcode/" . $barcodeimage);
        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
        $bar_code=$generator->getBarcode($serial_number, $generator::TYPE_CODE_128);
        $data['barCode'] = $bar_code;
        //  print_r( $bar_code);
        //  exit;
     
    

        $html = $this->load->view('studentfee/studentFeeVoucherChallan', ["info" => $data,"data"=>"dummydata"], TRUE);
        // print_r( $html);
        // exit;
        $dompdf->loadHtml($html);
        $dompdf->set_option('chroot',base_url());
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("challan-form"); 
      
      
   
      
    }


        public function fee_vouchers()
        {
            if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
                access_denied();
            }
         


            $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
            $this->session->set_userdata('sub_menu', 'studentfee/fee_vouchers');

            $class             = $this->class_model->get();
            $data['classlist']       = $class;
            $data['title']           = 'Fee Vouchers';
            $student                   = $this->student_model->get();
            $session                   = $this->session_model->get();
            $data['studentlist']       = $student;
            $data['sessionlist']       = $session;
            $button                  = $this->input->post('search');
            $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
            $data['sch_setting']     = $this->sch_setting_detail;
        
            if ($this->input->server('REQUEST_METHOD') == "GET") {
            
                $resultlist         = $this->studentfee_model->getAllFeeVouchers();
                $data['resultlist'] = $resultlist;
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/studentFeeVouchersList', $data);
                $this->load->view('layout/footer', $data);
            } else {
               
                $student       = $this->input->post('student_id');
                $session       = $this->input->post('session_id');
                $search      = $this->input->post('search');
                if (isset($search)) {
                    if ($search == 'search_filter') {
                        $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');
                        if ($this->form_validation->run() == false) {
    
                        } else {
                            $resultlist         = $this->studentfee_model->getAllStudentFeeVouchersWithSearch($student,$session);
                            $data['resultlist'] = $resultlist;
                        }
                    }
                    $this->load->view('layout/header', $data);
                    $this->load->view('studentfee/studentFeeVouchersList', $data);
                    $this->load->view('layout/footer', $data);
                }
            }
         
        }




        public function view_voucher_detail($voucher_id)
        {
            if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
                access_denied();
            }
            $data['title']           = 'Voucher Detail';
            $voucher_info                   = $this->studentfee_model->getVoucherSerialNumber($voucher_id);
            if($voucher_info){
                $serial_number = $voucher_info['serial_number'];
            }
            else{
                $serial_number = null; 
            }
             $data['voucher_serial_number']       = $serial_number;

            $voucher_items_details                   = $this->studentfee_model->getVoucherItems($voucher_id);
            $data['resultlist']       = $voucher_items_details;
            // print_r( $data['resultlist']);
            // exit;
            $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
            $data['sch_setting']     = $this->sch_setting_detail;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentFeeVoucherDetail', $data);
            $this->load->view('layout/footer', $data);

          
        }




        public function delete_voucher($voucher_id) {
          
            $data['title'] = 'Voucher List';
            $this->studentfee_model->removeFeeVoucher($voucher_id);
            redirect('studentfee/fee_vouchers');
        }




        public function student_fee_vouchers($student_session_id)
        {
            if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
                access_denied();
            }
            $data['title']           = 'Student Fee Vouchers';
            $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
            $data['sch_setting']     = $this->sch_setting_detail;
            $resultlist         = $this->studentfee_model->getAllStudentVouchersOnly($student_session_id);
            // print_r($resultlist);
            // exit;
            $data['resultlist'] = $resultlist;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentFeeVouchersListIndividual', $data);
            $this->load->view('layout/footer', $data);

            // if ($this->input->server('REQUEST_METHOD') == "GET") {
              
            // } else {
            //     $student       = $this->input->post('student_id');
            //     $search      = $this->input->post('search');
            //     if (isset($search)) {
            //         if ($search == 'search_filter') {
            //             $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');
            //             if ($this->form_validation->run() == false) {
    
            //             } else {
            //                 $resultlist         = $this->studentfee_model->getAllStudentFeeVouchers($student);
            //                 $data['resultlist'] = $resultlist;
            //             }
            //         }
            //         $this->load->view('layout/header', $data);
            //         $this->load->view('studentfee/studentFeeVouchersList', $data);
            //         $this->load->view('layout/footer', $data);
            //     }
            // }
        }




        public function collect_fee_voucher()
        {
            if (!$this->rbac->hasPrivilege('fee_voucher', 'can_view')) {
                access_denied();
            }

            $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
            $this->session->set_userdata('sub_menu', 'studentfee/collect_fee_voucher');

            $data['title']           = 'Collect Fee Voucher';
            $button                  = $this->input->post('search');
            $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
            $data['sch_setting']     = $this->sch_setting_detail;
            if ($this->input->server('REQUEST_METHOD') == "GET") {
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/collectFeeVoucher', $data);
                $this->load->view('layout/footer', $data);
            } else {
                $serial_number       = $this->input->post('serial_number');
                $this->form_validation->set_rules('serial_number', "Voucher Serial Number", 'trim|required|xss_clean');
                if ($this->form_validation->run() == false) {
                    $data['error_message'] = "Serial Number Is Required";
                    $this->load->view('layout/header', $data);
                    $this->load->view('studentfee/collectFeeVoucher', $data);
                    $this->load->view('layout/footer', $data);
                } else {
                    $searched_vocuher_id         = $this->studentfee_model->SearchVoucherIDBySerialNumber($serial_number);
                    if($searched_vocuher_id){
                        $data['items_exists'] = 1;
                        $data['error_message'] = "";
                        $student         = $this->student_model->getByStudentSession($searched_vocuher_id['student_session_id']);
                        $student_session_id = $searched_vocuher_id['student_session_id'];
                        $voucher_id = $searched_vocuher_id['id'];
                        $data['voucher_id'] = $voucher_id;
                        $data['voucher_is_paid'] = $searched_vocuher_id['is_paid'];
                        $data['voucher_is_payable'] = $searched_vocuher_id['is_payable'];
                        $data['student_session_id'] = $student_session_id;
                        $data['DUEDate'] = $searched_vocuher_id['due_date'];
                        // print_r($searched_vocuher_id);
                        // exit;
                        $data['student'] = $student;
                        $student_due_fee = $this->studentfeemaster_model->getStudentFeesByVoucherId($searched_vocuher_id['id']);
                      
                        $student_voucher              = $this->studentfeemaster_model->getStudentVoucher($student_session_id);
                        $data['student_voucher']      = $student_voucher;
                        // print_r($student_voucher['due_date']);
                        // exit;
                        $data['student_due_fee'] = $student_due_fee;
                        $fine_value       = $this->sch_setting_detail->fine_value;
                        if($fine_value){
                        $data['fine_value'] = $fine_value;
                        }
                        else{
                        $data['fine_value'] = 1;   
                        }
                        $fine_type       = $this->sch_setting_detail->fine_type;
                        if($fine_type){
                        $data['fine_type'] = $fine_type;
                        }
                        else{
                            $data['fine_type'] = "Percentage";    
                        }
                       

                        // print_r($data['student_due_fee']);
                        // exit;
                        $this->load->view('layout/header', $data);
                        $this->load->view('studentfee/collectFeeVoucher', $data);
                        $this->load->view('layout/footer', $data);
                     
                      
                    }
                    else{
                        $data['items_exists'] = 0;
                        $data['error_message'] = "Given Serial Number Does Not Exists";
                        $this->load->view('layout/header', $data);
                        $this->load->view('studentfee/collectFeeVoucher', $data);
                        $this->load->view('layout/footer', $data);
                    }
                    // print_r( $searched_vocuher_id);
                    // exit;
                }
                    // $this->load->view('layout/header', $data);
                    // $this->load->view('studentfee/collectFeeVoucher', $data);
                    // $this->load->view('layout/footer', $data);
                }
         
        }



        public function add_student_challan(){
            $voucher_id = $this->input->post('fee_voucher_id');
            $student_session_id = $this->input->post('voucher_student_session_id');
            $collected_data = array();
            $payment_date = null;
            $staff_id = null;
            $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session($voucher_id,$student_session_id);
            if(!empty( $student_fee_master)){
                foreach ($student_fee_master as $key => $data) {
                    $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                    $staff_id = $this->customlib->getStaffID();
                    $given_payment_date = $this->input->post('payment_date');
                    if($given_payment_date){
                        $payment_date = date('Y-m-d',strtotime($given_payment_date));
                        $payment_time = date('Y-m-d H:i:s a',strtotime($payment_date));
                    }
                    else{
                        $payment_time = date('Y-m-d H:i:s a');
                        $payment_date = date('Y-m-d');
                    }
                 
                    $collected_by             = "Fee Challan is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time;
                    $json_array               = array(
                        'amount'          => $data['item_amount'],
                        'date'            => $payment_date,
                        'amount_discount' => $data['item_discount'],
                        'amount_fine'     => 0.00,
                        'description'     => $collected_by,
                        'payment_mode'    => "Cash",
                        'total_amount'    => $data['item_amount'],
                        'receipt_no'      => null,
                        'fee_finalize'    => 0,
                    );
                    $data_collect = array(
                        'student_fees_master_id' => $data['student_fees_master_id'],
                        'fee_groups_feetype_id'  => $data['fee_groups_feetype_id'],
                        'amount_detail'          => $json_array,
                        'receipt_no'            => null,
                        'voucher_id'            => $voucher_id,
                        /*'total_amount'          => $this->input->post('total_amount'),*/
                    );
                    $send_to        = $data['guardian_phone'];
                    $email          = $data['guardian_email'];
                    $parent_app_key = $data['student_parent_key'];
                    $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);
                    // $mailsms_array  = $this->feegrouptype_model->getFeeGroupByID($data['fee_groups_feetype_id']);
                    // $mailsms_array->invoice        = $inserted_id;
                    // $mailsms_array->contact_no     = $send_to;
                    // $mailsms_array->email          = $email;
                    // $mailsms_array->parent_app_key = $parent_app_key;
                    // $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);
                 
                }
                $voucher_id=$this->studentfeemaster_model->update_payment_status_of_challan($staff_id, $payment_date,$voucher_id);
                if($voucher_id){
                    redirect('studentfee/fee_vouchers');
                }
                else{
                    redirect('studentfee/collect_fee_voucher');
                }
                // print_r($voucher_id);
                // exit;
                // $array = array('status' => 'success', 'error' => '');
                // echo json_encode($array);
            }
            redirect('studentfee/collect_fee_voucher');
          
        }



        public function delete_voucher_adjustment(){
            $voucher_id = $this->input->post('fee_voucher_id');
            $voucher_item_id = $this->input->post('voucher_item_id');
            $voucher_item_adjustment_id = $this->input->post('voucher_item_adjustment_id');
            $voucher_adjustment_amount = $this->input->post('voucher_adjustment_amount');
            $voucher_amount = $this->input->post('voucher_amount');
          
            $student_session_id = $this->input->post('student_session_id');
          
        
            if($voucher_adjustment_amount < 0){
                $PositiveAdjustmentAmount = -($voucher_adjustment_amount);
                $AllAmount=$voucher_amount - $voucher_adjustment_amount;
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
             
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment - $PositiveAdjustmentAmount;
                        }
                        else{
                            $sr_data['total_paid_payment'] = $PositiveAdjustmentAmount;
                        }
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                   
                        $update = $this->studentfeemaster_model->update_voucher( $sr_data);

                    }
                  
                }
            }
            else{
                $AllAmount=$voucher_amount + $voucher_adjustment_amount;
            }
           
            $removeFeeVoucherItems = $this->studentfeemaster_model->removeAdjustmentRecordFromFeeVoucherItems($voucher_id);
            $removeStudentMaster = $this->studentfeemaster_model->removeAdjustmentRecordFromStudentFeeMaster($voucher_id);
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            if( $fine_type &&  $fine_value){
                if($fine_type == "Absolute"){
                    $temp_net_fine = $fine_value;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
                else{
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = $AllAmount * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
           }
           else{
            $fine_type = "Percentage";
            $fine_value = 1;
            $temp_1 = $fine_value/100;
            $temp_net_fine = $AllAmount * $temp_1;
            $net_fine = number_format($temp_net_fine, 2, '.', '');
           }

      $main_voucher_array = array(
                'id' => $voucher_id,
                'student_session_id' => $student_session_id,
                // 'total_amount' => $voucher_amount + $voucher_adjustment_amount,
                // 'net_amount' => $voucher_amount + $voucher_adjustment_amount,
                'total_amount' => $AllAmount,
                'net_amount' => $AllAmount,
                'fine' => $net_fine,
                'adjustment_amount' => null,
                'has_adjustment' => 0
           );

    
           $updateFeeVoucher = $this->student_model->CreateFeeVoucher($main_voucher_array);
           if($voucher_item_adjustment_id != null){
                $deleteAdjustmentEntry = $this->student_model->DeleteAdjustmentEntry($voucher_item_adjustment_id);
           }
           if( $removeFeeVoucherItems && $removeStudentMaster  && $updateFeeVoucher){
            $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Adjustment Record For Given Voucher Deleted Successfully!");
            echo json_encode($array);
          }
          else{
                $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                echo json_encode($array);
          }
        }








        
        public function delete_voucher_edit_group(){
            $voucher_id = $this->input->post('fee_voucher_id');
            $voucher_item_id = $this->input->post('voucher_item_id');
            $voucher_master_id = $this->input->post('voucher_master_id');
            $voucher_item_amount = $this->input->post('voucher_item_amount');
            // $voucher_item_adjustment_id = $this->input->post('voucher_item_adjustment_id');
            // $voucher_adjustment_amount = $this->input->post('voucher_adjustment_amount');
            $voucher_amount = $this->input->post('voucher_amount');
            $student_session_id = $this->input->post('student_session_id');
            $AllAmount =  $voucher_amount - $voucher_item_amount;
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
         

       
            // print_r($CheckEdit);
            // exit;
            $get_student_vouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
            if(!empty($get_student_vouchers)){
                foreach ($get_student_vouchers as $key => $st_voucher) {
                    $sr_data = array();
                    $srdata['id'] = $st_voucher->id;
                    if($st_voucher->total_remaining_after_paid != null){
                        $srdata['total_remaining_after_paid'] = number_format($st_voucher->total_remaining_after_paid - $voucher_item_amount,2,'.','');
                    }
                    $srdata['total_actual_amount'] =number_format( $st_voucher->total_actual_amount - $voucher_item_amount,2,'.','');
                    $srdata['total_after_initial_payment '] =number_format(  $st_voucher->total_after_initial_payment - $voucher_item_amount,2,'.','');
                    
                    ///////TOTAL FINE
                    if( $fine_type &&  $fine_value){
                        if($fine_type == "Absolute"){
                            $temp_net_fine_2 = $fine_value;
                            $net_fine_2 = number_format($temp_net_fine_2, 2, '.', '');
                        }
                        else{
                            $temp_11 = $fine_value/100;
                            $temp_net_fine_2 = $srdata['total_after_initial_payment '] * $temp_11;
                            $net_fine_2 = number_format($temp_net_fine_2, 2, '.', '');
                        }
                   }
                   else{
                    $fine_type = "Percentage";
                    $fine_value = 1;
                    $temp_11 = $fine_value/100;
                    $temp_net_fine_2 = $srdata['total_after_initial_payment '] * $temp_11;
                    $net_fine_2 = number_format($temp_net_fine_2, 2, '.', '');
               
                   }
                   $srdata['total_fine'] =number_format($net_fine_2,2,'.','');
                
                    $add = $this->studentfeemaster_model->update_voucher( $srdata);
             
                }

                $CheckVoucherAdjustments=$this->studentfeemaster_model->getVoucherItemsWithoutAdjustment($voucher_id);
                if(!empty($CheckVoucherAdjustments)){
                     $Item_ID = null;
                     $Master_ID = null;
                     foreach ($CheckVoucherAdjustments as $key => $value) {
                         $Item_ID = $value['id'];
                         $Master_ID = $value['student_fees_master_id'];
                     }
                     if($Item_ID && $Master_ID){
                         $it_data['id'] = $Item_ID;
                         $it_data['amount'] = number_format($AllAmount,2,'.','');
                         $it_data['actual_amount'] =number_format($AllAmount,2,'.','');
                         $upt_1=$this->student_model->CreateFeeVoucherItem($it_data);
     
                         $ms_data['id'] = $Master_ID;
                         $ms_data['amount'] = number_format($AllAmount,2,'.','');
                         $ms_data['actual_amount'] = number_format($AllAmount,2,'.','');
                         $upt_2=$this->student_model->CreateMasterItem($ms_data);
                     }
                }

            }

            $removeFeeVoucherItems = $this->studentfeemaster_model->removeVoucherItemBYID($voucher_item_id);
            $removeStudentMaster = $this->studentfeemaster_model->removeStudentMasterItemBYID($voucher_master_id);
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            if( $fine_type &&  $fine_value){
                if($fine_type == "Absolute"){
                    $temp_net_fine = $fine_value;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
                else{
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = $AllAmount * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
           }
           else{
            $fine_type = "Percentage";
            $fine_value = 1;
            $temp_1 = $fine_value/100;
            $temp_net_fine = $AllAmount * $temp_1;
            $net_fine = number_format($temp_net_fine, 2, '.', '');
           }

           $CheckEdit = $this->studentfeemaster_model->getEditFeeGroupsCount($voucher_id);
           if($CheckEdit == 0){
                $Has_Edit = 0;
           }
           else{
                $Has_Edit = 1;
           }
      $main_voucher_array = array(
                'id' => $voucher_id,
                'student_session_id' => $student_session_id,
                // 'total_amount' => $voucher_amount + $voucher_adjustment_amount,
                // 'net_amount' => $voucher_amount + $voucher_adjustment_amount,
                'total_amount' => $AllAmount,
                'net_amount' => $AllAmount,
                'fine' => $net_fine,
                'has_edit' => $Has_Edit,
                // 'adjustment_amount' => null,
                // 'has_adjustment' => 0
           );

           $updateFeeVoucher = $this->student_model->CreateFeeVoucher($main_voucher_array);
        
           if( $removeFeeVoucherItems && $removeStudentMaster  && $updateFeeVoucher){
            $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Edited Fee Group For Given Voucher Deleted Successfully!");
            echo json_encode($array);
          }
          else{
                $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                echo json_encode($array);
          }
        }


        public function revert_adjustment_payment_negative(){
        
          
            $DeleteIDs = array();
            $voucher_id = $this->input->post('fee_voucher_id');
            $voucher_is_paid = $this->input->post('fee_voucher_is_paid');
            $voucher_item_id = $this->input->post('fee_voucher_item_id');
            $voucher_item_amount = $this->input->post('fee_voucher_item_amount');
            $voucher_item_adjustment_id = $this->input->post('fee_voucher_item_adjustment_id');
            $voucher_item_master_id = $this->input->post('fee_voucher_item_master_id');
          
            $totalSumDeleted = 0;
            $student_session_id = $this->input->post('student_session_id');
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            $isPositive = 0;
            $isVoucherWithoutAdjustment = 1;
            // $getIDs = $this->studentfeemaster_model->getVoucherIDsFromAdjustmentID($voucher_item_adjustment_id);
         
            $getArray = $this->studentfeemaster_model->getVoucherAdjustmentDetail($voucher_item_adjustment_id);
            $getIDs = json_decode($getArray['vouchers']);

            $getFullAdjustmentInfo = $this->studentfeemaster_model->getFullAdjustmentInfo($voucher_item_adjustment_id);
            $getFullAdjustmentAmount = $getFullAdjustmentInfo['amount'];
      
            if(!empty($getIDs)){
                foreach ($getIDs as $key => $get) {
                    // $DeleteIDs[] = $get['fee_voucher_id'];
                    $DeleteIDs[] = $get;
                }
               
            }
            $DeleteIDs = array_unique($DeleteIDs);
        
            // print_r($DeleteIDs);
            // exit;
            if ($voucher_item_adjustment_id  != null) {
                $deleted_amount = $this->studentfee_model->removeDepositeAdjustment($voucher_item_adjustment_id);
                if(!empty($DeleteIDs)){
                 
                    foreach ($DeleteIDs as $key => $v_id) {
                      
                        // $deleted_amount = $this->studentfee_model->removeDepositeVoucher($v_id);
                        $updateItem1 =   $this->student_model->RemoveFeeVoucherItemByAdjustmentID($voucher_item_adjustment_id,$v_id);
                        $updateMaster1 =   $this->student_model->RemoveMasterItemByAdjustmentID($voucher_item_adjustment_id,$v_id);

                        $getVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($v_id);
                        if(!empty($getVoucherDetail)){
                            $postive = -($getVoucherDetail['adjustment_amount']);
                            if($getVoucherDetail['adjustment_amount'] < 0 && $getVoucherDetail['net_amount'] <= $postive){
                      
                                if($getVoucherDetail['is_paid']){
                                    $voucherdata = array();
                                    $voucherdata['id'] = $v_id;
                                    $voucherdata['is_paid'] = 0;
                                    $voucherdata['is_payable'] = 1;
                                    $voucherdata['payment_date'] = null;
                                    $voucherdata['paid_by'] = null;
                                    $voucherdata['has_adjustment'] = 0;
                                    $voucherdata['has_adjustment_paid'] = 0;
                                    $voucherdata['adjustment_amount'] = null;
                                    $voucherdata['linked_adjustment_id'] = null;
                                }
                                else{
                                    $TOTAL=$getVoucherDetail['net_amount'] + $postive;
                                    $fine_type = $this->sch_setting_detail->fine_type;
                                    $fine_value = $this->sch_setting_detail->fine_value;
                                    if( $fine_type &&  $fine_value){
                                        if($fine_type == "Absolute"){
                                            $temp_net_fine = $fine_value;
                                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                                        }
                                        else{
                                            $temp_1 = $fine_value/100;
                                            $temp_net_fine =  $TOTAL * $temp_1;
                                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                                        }
                                   }
                                   else{
                                    $fine_type = "Percentage";
                                    $fine_value = 1;
                                    $temp_1 = $fine_value/100;
                                    $temp_net_fine =  $TOTAL * $temp_1;
                                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                                   }
    
                                    $voucherdata = array();
                                    $voucherdata['id'] = $v_id;
                                    $voucherdata['is_paid'] = 0;
                                    $voucherdata['is_payable'] = 1;
                                    $voucherdata['payment_date'] = null;
                                    $voucherdata['net_amount'] = $TOTAL;
                                    $voucherdata['total_amount'] = $TOTAL;
                                    $voucherdata['paid_by'] = null;
                                    $voucherdata['has_adjustment'] = 0;
                                    $voucherdata['has_adjustment_paid'] = 0;
                                    $voucherdata['adjustment_amount'] = null;
                                }
                                    $update = $this->studentfeemaster_model->update_voucher( $voucherdata);
                            }
                            else{
                                $TOTAL=$getVoucherDetail['net_amount'] + $postive;
                                $fine_type = $this->sch_setting_detail->fine_type;
                                $fine_value = $this->sch_setting_detail->fine_value;
                                if( $fine_type &&  $fine_value){
                                    if($fine_type == "Absolute"){
                                        $temp_net_fine = $fine_value;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                                    else{
                                        $temp_1 = $fine_value/100;
                                        $temp_net_fine =  $TOTAL * $temp_1;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                               }
                               else{
                                $fine_type = "Percentage";
                                $fine_value = 1;
                                $temp_1 = $fine_value/100;
                                $temp_net_fine =  $TOTAL * $temp_1;
                                $net_fine = number_format($temp_net_fine, 2, '.', '');
                               }

                                $voucherdata = array();
                                $voucherdata['id'] = $v_id;
                                $voucherdata['is_paid'] = 0;
                                $voucherdata['is_payable'] = 1;
                                $voucherdata['payment_date'] = null;
                                $voucherdata['net_amount'] = $TOTAL;
                                $voucherdata['total_amount'] = $TOTAL;
                                $voucherdata['paid_by'] = null;
                                $voucherdata['has_adjustment'] = 0;
                                $voucherdata['has_adjustment_paid'] = 0;
                                $voucherdata['adjustment_amount'] = null;
                                $update = $this->studentfeemaster_model->update_voucher( $voucherdata);
                            }
                        }
                    }

                    $totalAmountUpdated = 0;
                    $totalSumDeleted =  $getFullAdjustmentAmount;
                    $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                    if(!empty($getStudentVouchers)){
                        foreach ($getStudentVouchers as $key => $vh) {
                            $sr_data = array();
                            $sr_data['id'] = $vh->id;
                            if($vh->total_paid_payment!= null){
                                $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                            }
                           
                            $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                            $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                            $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                          
                            $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                        }
                      
                    }

                   $update = $this->student_model->DeleteAdjustmentEntry($voucher_item_adjustment_id);
                   
                if( $update || $update2){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Adjustment Related Payment Vouchers Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }
                }
              
            
             }

        }

        public function revert_voucher_payment_great_adjustment(){
            $DeleteIDs = array();
            $voucher_id = $this->input->post('fee_voucher_id');
            $student_session_id = $this->input->post('student_session_id');
            $voucher_item_adjustment_id = $this->input->post('adjustment_id');
         
         
        
            $totalSumDeleted = 0;

            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            $isPositive = 0;
            $isVoucherWithoutAdjustment = 1;
            $getArray = $this->studentfeemaster_model->getVoucherAdjustmentDetail($voucher_item_adjustment_id);
            $getIDs = json_decode($getArray['vouchers']);

          
            $getFullAdjustmentInfo = $this->studentfeemaster_model->getFullAdjustmentInfo($voucher_item_adjustment_id);
            $getFullAdjustmentAmount = $getFullAdjustmentInfo['amount'];
          
            if(!empty($getIDs)){
                foreach ($getIDs as $key => $get) {
                    $DeleteIDs[] = $get;
                }
               
            }
            $DeleteIDs = array_unique($DeleteIDs);
        
          
            if ($voucher_item_adjustment_id  != null) {
                $deleted_amount = $this->studentfee_model->removeDepositeAdjustment($voucher_item_adjustment_id);
                if(!empty($DeleteIDs)){
                 
                    foreach ($DeleteIDs as $key => $v_id) {
                      
                        // $deleted_amount = $this->studentfee_model->removeDepositeVoucher($v_id);
                        $updateItem1 =   $this->student_model->RemoveFeeVoucherItemByAdjustmentID($voucher_item_adjustment_id,$v_id);
                        $updateMaster1 =   $this->student_model->RemoveMasterItemByAdjustmentID($voucher_item_adjustment_id,$v_id);

                        $getVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($v_id);
                        if(!empty($getVoucherDetail)){
                            $postive = -($getVoucherDetail['adjustment_amount']);
                            if($getVoucherDetail['adjustment_amount'] < 0 && $getVoucherDetail['net_amount'] <= $postive){
                      
                                if($getVoucherDetail['is_paid']){
                                    $voucherdata = array();
                                    $voucherdata['id'] = $v_id;
                                    $voucherdata['is_paid'] = 0;
                                    $voucherdata['is_payable'] = 1;
                                    $voucherdata['payment_date'] = null;
                                    $voucherdata['paid_by'] = null;
                                    $voucherdata['has_adjustment'] = 0;
                                    $voucherdata['has_adjustment_paid'] = 0;
                                    $voucherdata['adjustment_amount'] = null;
                                }
                                else{
                                    $TOTAL=$getVoucherDetail['net_amount'] + $postive;
                                    $fine_type = $this->sch_setting_detail->fine_type;
                                    $fine_value = $this->sch_setting_detail->fine_value;
                                    if( $fine_type &&  $fine_value){
                                        if($fine_type == "Absolute"){
                                            $temp_net_fine = $fine_value;
                                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                                        }
                                        else{
                                            $temp_1 = $fine_value/100;
                                            $temp_net_fine =  $TOTAL * $temp_1;
                                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                                        }
                                   }
                                   else{
                                    $fine_type = "Percentage";
                                    $fine_value = 1;
                                    $temp_1 = $fine_value/100;
                                    $temp_net_fine =  $TOTAL * $temp_1;
                                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                                   }
    
                                    $voucherdata = array();
                                    $voucherdata['id'] = $v_id;
                                    $voucherdata['is_paid'] = 0;
                                    $voucherdata['is_payable'] = 1;
                                    $voucherdata['payment_date'] = null;
                                    $voucherdata['net_amount'] = $TOTAL;
                                    $voucherdata['total_amount'] = $TOTAL;
                                    $voucherdata['paid_by'] = null;
                                    $voucherdata['has_adjustment'] = 0;
                                    $voucherdata['has_adjustment_paid'] = 0;
                                    $voucherdata['adjustment_amount'] = null;
                                }
                                    $update = $this->studentfeemaster_model->update_voucher( $voucherdata);
 
                            }
                            else{
                                $TOTAL=$getVoucherDetail['net_amount'] + $postive;
                                $fine_type = $this->sch_setting_detail->fine_type;
                                $fine_value = $this->sch_setting_detail->fine_value;
                                if( $fine_type &&  $fine_value){
                                    if($fine_type == "Absolute"){
                                        $temp_net_fine = $fine_value;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                                    else{
                                        $temp_1 = $fine_value/100;
                                        $temp_net_fine =  $TOTAL * $temp_1;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                               }
                               else{
                                $fine_type = "Percentage";
                                $fine_value = 1;
                                $temp_1 = $fine_value/100;
                                $temp_net_fine =  $TOTAL * $temp_1;
                                $net_fine = number_format($temp_net_fine, 2, '.', '');
                               }

                                $voucherdata = array();
                                $voucherdata['id'] = $v_id;
                                $voucherdata['is_paid'] = 0;
                                $voucherdata['is_payable'] = 1;
                                $voucherdata['payment_date'] = null;
                                $voucherdata['net_amount'] = $TOTAL;
                                $voucherdata['total_amount'] = $TOTAL;
                                $voucherdata['paid_by'] = null;
                                $voucherdata['has_adjustment'] = 0;
                                $voucherdata['has_adjustment_paid'] = 0;
                                $voucherdata['adjustment_amount'] = null;
                                $voucherdata['linked_adjustment_id'] = null;
                                $update = $this->studentfeemaster_model->update_voucher( $voucherdata);
                            }
                        }
                    }

                    $totalAmountUpdated = 0;
                    $totalSumDeleted =  $getFullAdjustmentAmount;
                    $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                    if(!empty($getStudentVouchers)){
                        foreach ($getStudentVouchers as $key => $vh) {
                            $sr_data = array();
                            $sr_data['id'] = $vh->id;
                            if($vh->total_paid_payment!= null){
                                $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                            }
                           
                            $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                            $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                            $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                          
                            $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                        }
                      
                    }

                   $update = $this->student_model->DeleteAdjustmentEntry($voucher_item_adjustment_id);
                   
                if( $update || $update2){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Adjustment Related Payment Vouchers Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }
                }
              
            
             }
        }
        public function revert_voucher_payment(){
            $voucher_id = $this->input->post('fee_voucher_id');
            $totalSumDeleted = 0;
            $student_session_id = $this->input->post('student_session_id');
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            $isPositive = 0;
            $isVoucherWithoutAdjustment = 1;
         
            if ($voucher_id != null) {
              
                $deleted_amount = $this->studentfee_model->removeDepositeVoucher($voucher_id);
                $getVoucherAdjustmentItems =   $this->studentfeemaster_model->getVoucherAdjustmentItems($voucher_id);
               
                $totalAmountUpdated = 0;
                $voucherItemIds = array();
                $studentMasterIds = array();
               
            if(!empty($getVoucherAdjustmentItems)){
                $isVoucherWithoutAdjustment = 0;
                    foreach ($getVoucherAdjustmentItems as $key => $value) {
                        $voucherItemIds[] = $value['id'];
                        $studentMasterIds[] = $value['student_fees_master_id'];
                        if($key == 1){
                            if($value['amount'] > 0){
                                $isPositive = 1;
                                $totalAmountUpdated += $value['amount'];
                                $totalSumDeleted += $value['amount'];
                            }
                            else{
                                $isPositive = 0 ;
                            }
                        }
                        else{
                            $totalAmountUpdated += $value['amount'];
                            $totalSumDeleted += $value['amount'];
                        }
                    }
                   
               
       
                if(!empty($voucherItemIds)){
                    foreach ($voucherItemIds as $key => $id) {
                        $this->studentfeemaster_model->removeVoucherItemBYID($id);
                    }
                    foreach ($studentMasterIds as $key => $id2) {
                        $this->studentfeemaster_model->removeStudentMasterItemBYID($id2);
                    }
                }
                if( $fine_type &&  $fine_value){
                    if($fine_type == "Absolute"){
                        $temp_net_fine = $fine_value;
                        $net_fine_2 = number_format($temp_net_fine, 2, '.', '');
                    }
                    else{
                        $temp_1 = $fine_value/100;
                        $temp_net_fine =  $totalAmountUpdated * $temp_1;
                        $net_fine_2 = number_format($temp_net_fine, 2, '.', '');
                    }
               }
               else{
                $fine_type = "Percentage";
                $fine_value = 1;
                $temp_1 = $fine_value/100;
                $temp_net_fine =  $totalAmountUpdated * $temp_1;
                $net_fine_2 = number_format($temp_net_fine, 2, '.', '');
               }
             
                $voucherdata = array();
                $voucherdata['id'] = $voucher_id;
                $voucherdata['is_paid'] = 0;
                $voucherdata['paid_by'] = null;
                $voucherdata['total_amount'] = $totalAmountUpdated;
                $voucherdata['net_amount'] = $totalAmountUpdated;
                $voucherdata['fine'] = $net_fine_2;
                $voucherdata['payment_date'] = null;
                $voucherdata['is_payable'] = 1;
                $voucherdata['has_adjustment'] = 0;
                $voucherdata['has_adjustment_paid'] = 0;
                $voucherdata['adjustment_amount'] = null;
                $update = $this->studentfeemaster_model->update_voucher( $voucherdata);
            }  
            
                $string = "ADJUSTMENT(ONE-TIME) - ".$voucher_id; 
                $getCarryAdjustmentInfo =   $this->studentfeemaster_model->getCarryAdjustmentInfo($string,$student_session_id);
                
                if(!empty($getCarryAdjustmentInfo)){
                    $isVoucherWithoutAdjustment = 0;
                    $currentVoucherID = $getCarryAdjustmentInfo['fee_voucher_id'];
                    $currentVoucherItemID = $getCarryAdjustmentInfo['id'];
                    $currentMasterID = $getCarryAdjustmentInfo['student_fees_master_id'];
                    $currentAmount = $getCarryAdjustmentInfo['amount'];
                    if($currentAmount < 0){
                        $currentAmount = -($currentAmount);
                    }
                   
                    $this->studentfeemaster_model->removeVoucherItemBYID($currentVoucherItemID);
                    $this->studentfeemaster_model->removeStudentMasterItemBYID($currentMasterID );
                    $getCurrentVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($currentVoucherID);
                    $previousVoucherAmount = $getCurrentVoucherDetail['total_amount'];
                   
                    if($isPositive == 0){
                        $totalSumDeleted +=  $currentAmount;
                        $totalCarryAmountUpdated = $previousVoucherAmount+ $currentAmount;
                    }
                    else{
                            $totalSumDeleted -=  $currentAmount;
                            $totalCarryAmountUpdated = $previousVoucherAmount - $currentAmount;
                    }
                    if( $fine_type &&  $fine_value){
                        if($fine_type == "Absolute"){
                            $temp_net_fine = $fine_value;
                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                        }
                        else{
                            $temp_1 = $fine_value/100;
                            $temp_net_fine =  $totalCarryAmountUpdated * $temp_1;
                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                        }
                   }
                   else{
                    $fine_type = "Percentage";
                    $fine_value = 1;
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = $totalCarryAmountUpdated * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                   }
                 
                   $voucherdata = array();
                   $voucherdata['id'] = $currentVoucherID;
                   $voucherdata['is_paid'] = 0;
                   $voucherdata['paid_by'] = null;
                   $voucherdata['total_amount'] = $totalCarryAmountUpdated;
                   $voucherdata['net_amount'] = $totalCarryAmountUpdated;
                   $voucherdata['fine'] = $net_fine;
                   $voucherdata['payment_date'] = null;
                   $voucherdata['is_payable'] = 1;
                   $voucherdata['has_adjustment'] = 0;
                   $voucherdata['has_adjustment_paid'] = 0;
                   $voucherdata['adjustment_amount'] = null;
                   $update = $this->studentfeemaster_model->update_voucher( $voucherdata);
                  
                }
            
                if($isVoucherWithoutAdjustment){
                    $getCurrentVoucherDetail2 = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
                    $NetVoucherAmount = $getCurrentVoucherDetail2['total_amount'];
                    if( $fine_type &&  $fine_value){
                        if($fine_type == "Absolute"){
                            $temp_net_fine = $fine_value;
                            $net_fine_3 = number_format($temp_net_fine, 2, '.', '');
                        }
                        else{
                            $temp_1 = $fine_value/100;
                            $temp_net_fine =  $NetVoucherAmount * $temp_1;
                            $net_fine_3 = number_format($temp_net_fine, 2, '.', '');
                        }
                   }
                   else{
                    $fine_type = "Percentage";
                    $fine_value = 1;
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = $NetVoucherAmount * $temp_1;
                    $net_fine_3 = number_format($temp_net_fine, 2, '.', '');
                   }
                   $voucherdata = array();
                   $voucherdata['id'] = $voucher_id;
                   $voucherdata['is_paid'] = 0;
                   $voucherdata['paid_by'] = null;
                   $voucherdata['total_amount'] = $NetVoucherAmount;
                   $voucherdata['net_amount'] = $NetVoucherAmount;
                   $voucherdata['fine'] = $net_fine_3;
                   $voucherdata['payment_date'] = null;
                   $voucherdata['is_payable'] = 1;
                   $voucherdata['has_adjustment'] = 0;
                   $voucherdata['has_adjustment_paid'] = 0;
                   $voucherdata['adjustment_amount'] = null;
                   $update = $this->studentfeemaster_model->update_voucher( $voucherdata);

                    $totalSumDeleted = $NetVoucherAmount;
                }
             
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                        }
                       
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }

                if( $update || $update2){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Voucher Payment Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }
             }

        }




        public function revert_voucher_payment_2(){
           
            $voucher_id = $this->input->post('fee_voucher_id');
            $totalSumDeleted = 0;
            $student_session_id = $this->input->post('student_session_id');
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            $isPositive = 0;
            $isVoucherWithoutAdjustment = 1;
         
          
            if ($voucher_id != null) {
              
            
                $HasVoucherAdjustment = $this->studentfeemaster_model->checkVoucherAdjustment($voucher_id);
          
    if($HasVoucherAdjustment){
                // $deleted_amount = $this->studentfee_model->removeDepositeVoucherWithoutAdjustment($voucher_id);
                $getCurrentVoucherDetail5 = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
                // $getVoucherAdjustmentItems =   $this->studentfeemaster_model->getVoucherAdjustmentItems($voucher_id);
                $getVoucherItemsWithoutAdjustment =   $this->studentfeemaster_model->getVoucherItemsWithoutAdjustment($voucher_id);
              
                $totalAmountUpdated = 0;
                $voucherItemIds = array();
                $studentMasterIds = array();
            
            if(!empty($getVoucherItemsWithoutAdjustment)){
           
                $isVoucherWithoutAdjustment = 0;
                    foreach ($getVoucherItemsWithoutAdjustment as $key => $value) {
                        $netTotal = $value['amount'];
                        $POSITIVE = -($getCurrentVoucherDetail5['adjustment_amount']);
                        if($getCurrentVoucherDetail5['adjustment_amount'] < 0 && $getCurrentVoucherDetail5['net_amount'] > $POSITIVE){
                            $totalSumDeleted += $getCurrentVoucherDetail5['net_amount'];
                        }
                        else{
                            $totalSumDeleted += $netTotal;
                        }
                     
                        $voucherItemIds[] = $value['id'];
                        $studentMasterIds[] = $value['student_fees_master_id'];
                    }
                   
                if(!empty($voucherItemIds)){
                    foreach ($voucherItemIds as $key => $id) {
                        $data1 = array();
                        $data1['id'] =  $id;
                        $data1['has_paid'] =  0;
                        $data1['payment_receipt_no'] =  null;
                        $data1['payment_mode'] =  null;
                        $data1['payment_detail'] =  null;
                        $updateItem =   $this->student_model->CreateFeeVoucherItem($data1);
                    }
                    foreach ($studentMasterIds as $key => $id2) {
                        $data2 = array();
                        $data2['id'] =  $id2;
                        $data2['has_paid'] =  0;
                        $updateMaster =   $this->student_model->CreateMasterItem($data2);
                    }
                }
            
                $voucherdata = array();
                $voucherdata['id'] = $voucher_id;
                $voucherdata['is_paid'] = 0;
                $voucherdata['paid_by'] = null;
                $voucherdata['payment_date'] = null;
                $voucherdata['is_payable'] = 1;
                $update = $this->studentfeemaster_model->update_voucher( $voucherdata);
         
                
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                        }
                       
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }

                if( $update || $update2){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Voucher Payment Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }
                }
             }
             else{
              
                $getCurrentVoucherDetail2 = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);

                $removeFeeVoucherItems = $this->studentfeemaster_model->removeAdjustmentRecordFromFeeVoucherItems($voucher_id);
                $removeStudentMaster = $this->studentfeemaster_model->removeAdjustmentRecordFromStudentFeeMaster($voucher_id);

                $NetVoucherAmount = $getCurrentVoucherDetail2['total_amount'];
                if( $fine_type &&  $fine_value){
                    if($fine_type == "Absolute"){
                        $temp_net_fine = $fine_value;
                        $net_fine_3 = number_format($temp_net_fine, 2, '.', '');
                    }
                    else{
                        $temp_1 = $fine_value/100;
                        $temp_net_fine =  $NetVoucherAmount * $temp_1;
                        $net_fine_3 = number_format($temp_net_fine, 2, '.', '');
                    }
               }
               else{
                $fine_type = "Percentage";
                $fine_value = 1;
                $temp_1 = $fine_value/100;
                $temp_net_fine = $NetVoucherAmount * $temp_1;
                $net_fine_3 = number_format($temp_net_fine, 2, '.', '');
               }
               $voucherdata = array();
               $voucherdata['id'] = $voucher_id;
               $voucherdata['is_paid'] = 0;
               $voucherdata['paid_by'] = null;
               $voucherdata['total_amount'] = $NetVoucherAmount;
               $voucherdata['net_amount'] = $NetVoucherAmount;
               $voucherdata['fine'] = $net_fine_3;
               $voucherdata['payment_date'] = null;
               $voucherdata['is_payable'] = 1;
               $voucherdata['has_adjustment'] = 0;
               $voucherdata['has_adjustment_paid'] = 0;
               $voucherdata['has_previous_voucher_adjustment'] = 0;
               $voucherdata['has_previous_voucher_adjustment_paid'] = 0;
               $voucherdata['has_previous_voucher_adjustment_amount'] = null;
               $voucherdata['adjustment_amount'] = null;
            //    print_r($voucherdata);
            //    exit;
               $update = $this->studentfeemaster_model->update_voucher( $voucherdata);

                $totalSumDeleted = $NetVoucherAmount;

                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                        }
                       
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }


                if( $update){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Voucher Payment Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }

             }
            }

        }



        public function revert_adjustment_payment(){
           
            $voucher_id = $this->input->post('fee_voucher_id');
            $voucher_item_id = $this->input->post('fee_voucher_item_id');
            $voucher_item_amount = $this->input->post('fee_voucher_item_amount');
            $voucher_item_adjustment_id = $this->input->post('fee_voucher_item_adjustment_id');
            $voucher_item_master_id = $this->input->post('fee_voucher_item_master_id');
        
            $totalSumDeleted = 0;
            $student_session_id = $this->input->post('student_session_id');
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            $isPositive = 0;
            $isVoucherWithoutAdjustment = 1;
         
            if ($voucher_item_adjustment_id  != null) {
                $deleted_amount = $this->studentfee_model->removeDepositeVoucherAdjustment($voucher_id);
                $data1 = array();
                $data1['id'] =  $voucher_item_id;
                $data1['adjustment_id'] =  $voucher_item_adjustment_id;
                $data1['has_paid'] =  0;
                $data1['payment_receipt_no'] =  null;
                $data1['payment_mode'] =  null;
                $data1['payment_detail'] =  null;
                $updateItem =   $this->student_model->CreateFeeVoucherItem($data1);

                $data2 = array();
                $data2['id'] =  $voucher_item_master_id;
                $data2['adjustment_id'] =  $voucher_item_adjustment_id;
                $data2['has_paid'] =  0;
                $updateMaster =   $this->student_model->CreateMasterItem($data2);
              
                $totalAmountUpdated = 0;
                $totalSumDeleted =  $voucher_item_amount;


                $voucherdata = array();
                $voucherdata['id'] = $voucher_id;
                $voucherdata['has_adjustment_paid'] = 0;
                $update = $this->studentfeemaster_model->update_voucher( $voucherdata);


                $ajData = array();
                $ajData['id'] = $voucher_item_adjustment_id;
                $ajData['payment_mode'] = null;
                $ajData['payment_date'] = null;
                $ajData['updated_at'] = date('Y-m-d h:i:s');
                $ajData['receipt_no'] = null;
                $ajData['payment_details'] = null;
                   $update = $this->student_model->CreateAdjustmentEntry( $ajData);
             
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                        }
                       
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }
                if( $update || $update2){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Adjustment Payment Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }
             }

        }






        public function revert_adjustment_payment_2(){
        
          
            $voucher_id = $this->input->post('fee_voucher_id');
            $voucher_is_paid = $this->input->post('fee_voucher_is_paid');
            $voucher_item_id = $this->input->post('fee_voucher_item_id');
            $voucher_item_amount = $this->input->post('fee_voucher_item_amount');
            $voucher_item_adjustment_id = $this->input->post('fee_voucher_item_adjustment_id');
            $voucher_item_master_id = $this->input->post('fee_voucher_item_master_id');
        
            $totalSumDeleted = 0;
            $student_session_id = $this->input->post('student_session_id');
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            $isPositive = 0;
            $isVoucherWithoutAdjustment = 1;
        
         
          
            if ($voucher_item_adjustment_id  != null) {
          
                $deleted_amount = $this->studentfee_model->removeDepositeVoucherAdjustment($voucher_id);
                $data1 = array();
                $data1['id'] =  $voucher_item_id;
                $data1['adjustment_id'] =  $voucher_item_adjustment_id;
                $data1['has_paid'] =  0;
                $data1['payment_receipt_no'] =  null;
                $data1['payment_mode'] =  null;
                $data1['payment_detail'] =  null;

              
                $updateItem =   $this->student_model->CreateFeeVoucherItem($data1);

              

                $data2 = array();
                $data2['id'] =  $voucher_item_master_id;
                $data2['adjustment_id'] =  $voucher_item_adjustment_id;
                $data2['has_paid'] =  0;
                $updateMaster =   $this->student_model->CreateMasterItem($data2);
              
                $totalAmountUpdated = 0;
                $totalSumDeleted =  $voucher_item_amount;


                $voucherdata = array();
                $voucherdata['id'] = $voucher_id;
                $voucherdata['has_adjustment_paid'] = 0;
                $update = $this->studentfeemaster_model->update_voucher( $voucherdata);


                $ajData = array();
                $ajData['id'] = $voucher_item_adjustment_id;
                $ajData['payment_mode'] = null;
                $ajData['payment_date'] = null;
                $ajData['updated_at'] = date('Y-m-d h:i:s');
                $ajData['receipt_no'] = null;
                $ajData['payment_details'] = null;
                   $update = $this->student_model->CreateAdjustmentEntry( $ajData);
                // print_r( $totalSumDeleted);
                // exit;
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                        }
                       
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }
                if( $update || $update2){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Adjustment Payment Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }
             }

        }




      


        public function revert_adjustment_payment_onetime(){
            $voucher_id = $this->input->post('fee_voucher_id');
            $voucher_is_paid = $this->input->post('fee_voucher_is_paid');
            $voucher_item_id = $this->input->post('fee_voucher_item_id');
            $voucher_item_amount = $this->input->post('fee_voucher_item_amount');
            $voucher_item_adjustment_id = $this->input->post('fee_voucher_item_adjustment_id');
            $voucher_item_master_id = $this->input->post('fee_voucher_item_master_id');
        
            $totalSumDeleted = 0;
            $student_session_id = $this->input->post('student_session_id');
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            $isPositive = 0;
            $isVoucherWithoutAdjustment = 1;
        
          
            if ($voucher_item_adjustment_id  != null) {
          
                // print_r($voucher_item_master_id);
                // exit;
                
                $deleted_amount = $this->studentfee_model->removeDepositeVoucherAdjustment($voucher_id);
                $data1 = array();
                $data1['id'] =  $voucher_item_id;
                $data1['adjustment_id'] =  $voucher_item_adjustment_id;
                $data1['has_paid'] =  0;
                $updateItem =   $this->student_model->CreateFeeVoucherItem($data1);

                // print_r($voucher_item_adjustment_id);
                // exit;

                $data2 = array();
                $data2['id'] =  $voucher_item_master_id;
                $data2['adjustment_id'] =  $voucher_item_adjustment_id;
                $data2['has_paid'] =  0;
                $updateMaster =   $this->student_model->CreateMasterItem($data2);
              
                $totalAmountUpdated = 0;
                $totalSumDeleted =  $voucher_item_amount;


                $voucherdata = array();
                $voucherdata['id'] = $voucher_id;
                $voucherdata['has_previous_voucher_adjustment_paid'] = 0;
                $update = $this->studentfeemaster_model->update_voucher( $voucherdata);


                $ajData = array();
                $ajData['id'] = $voucher_item_adjustment_id;
                $ajData['payment_mode'] = null;
                $ajData['payment_date'] = null;
                $ajData['updated_at'] = date('Y-m-d h:i:s');
                $ajData['receipt_no'] = null;
                $ajData['payment_details'] = null;
                   $update = $this->student_model->CreateAdjustmentEntry( $ajData);
                // print_r( $totalSumDeleted);
                // exit;
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
               
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment - $totalSumDeleted;
                        }
                       
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update2 = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }
                if( $update || $update2){
                    $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Adjustment Payment Reverted Successfully!");
                    echo json_encode($array);
                  }
                  else{
                        $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                        echo json_encode($array);
                  }
             }

        }




public function DepositeVoucherAdjustmentAmount($voucher_id= null,
$voucher_has_adjustment = null, $total_voucher_adjustment_amount = null, $voucher_serial_number = null,
$student_session_id = null){
     
  

        $getCurrentVoucherAdjustmentEntries = $this->studentfeemaster_model->getCurrentVoucherAdjustmentEntries($voucher_id);
        $getCurrentStudentMasterAdjustmentEntries = $this->studentfeemaster_model->getCurrentStudentMasterAdjustmentEntries($voucher_id);
        if(!empty($getCurrentVoucherAdjustmentEntries)){
            foreach ($getCurrentVoucherAdjustmentEntries as $key => $CurrentVoucherAdjustmentEntry) {
                if($key == 1){
                    $voucher_item_id = $CurrentVoucherAdjustmentEntry['id'];                   
                }
             
            }
        }
        if(!empty($getCurrentStudentMasterAdjustmentEntries)){
            foreach ($getCurrentStudentMasterAdjustmentEntries as $key => $CurrentStudentMasterAdjustmentEntry) {
                if($key == 1){
                    $voucher_item_student_master_id = $CurrentStudentMasterAdjustmentEntry['id'];  
                   
                }
             
            }
        }
      
        $session    = $this->setting_model->getCurrentSession();
        $payment_time = date('Y-m-d H:i:s a');
        $payment_date = date('Y-m-d');
        $receipt_no = $voucher_serial_number;
        $payment_mode = 'Cash';
        $total_voucher_adjustment_discount = 0.00;
     
       
        $collected_data = array();
        $staff_id = null;
        // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session($voucher_id,$student_session_id);
        $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session3($voucher_id,$student_session_id,$voucher_item_student_master_id);
   
        if(!empty( $student_fee_master)){
         
          
            $getCurrentVoucherAdjustmentEntry = $this->studentfeemaster_model->getCurrentVoucherAdjustmentEntryByID($voucher_item_id);
            $getCurrentStudentMasterAdjustmentEntry = $this->studentfeemaster_model->getCurrentStudentMasterAdjustmentEntryByID($voucher_item_student_master_id);
            if(!empty($getCurrentVoucherAdjustmentEntry)){
               
                $ar_data = array();
                $ar_data['id'] =$getCurrentVoucherAdjustmentEntry['id'];
                $ar_data['has_paid'] = 1;
                $ar_data['payment_time'] = date('Y-m-d h:i:s');
                $update = $this->studentfeemaster_model->update_voucher_item( $ar_data);
            }
            if(!empty($getCurrentStudentMasterAdjustmentEntry)){
              
                $ar_data = array();
                $ar_data['id'] = $getCurrentStudentMasterAdjustmentEntry['id'];
                $ar_data['has_paid'] = 1;
                $ar_data['payment_time'] = date('Y-m-d h:i:s');
                $update = $this->studentfeemaster_model->update_student_master( $ar_data);
              
            }
         
            foreach ($student_fee_master as $key => $data) {
            
                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $staff_id = $this->customlib->getStaffID();
                // 'description'     => $this->input->post('description') . $collected_by,
               

                $collected_by             = "Fee Voucher Adjustment is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time;
            
                $json_array               = array(
                    'amount'          => $data['item_amount'],
                    'date'            => $payment_date,
                    'amount_discount' => $data['item_discount'],
                    'amount_fine'     => 0.00,
                    'description'     => $this->input->post('description') . $collected_by,
                    'payment_mode'    => $payment_mode,
                    'total_amount'    => $total_voucher_adjustment_amount,
                    'receipt_no'      => $receipt_no,
                    'fee_finalize'    => 0,
                );
                $data_collect = array(
                    'student_fees_master_id' => $data['student_fees_master_id'],
                    'fee_groups_feetype_id'  => $data['fee_groups_feetype_id'],
                    'total_paid_amount'  =>$total_voucher_adjustment_amount,
                    'amount_detail'          => $json_array,
                    'receipt_no'            => $receipt_no,
                    'voucher_id'            => $voucher_id,
                    'is_voucher_adjustment'            => 1,
                    /*'total_amount'          => $this->input->post('total_amount'),*/
                );
              
                $send_to        = $data['guardian_phone'];
                $email          = $data['guardian_email'];
                $parent_app_key = $data['student_parent_key'];
                $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);
              
             
            }
            $getCurrentVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
            if(!empty($getCurrentVoucherDetail)){
                $u_data = array();
                $u_data['id'] = $getCurrentVoucherDetail['id'];
                $u_data['has_adjustment_paid'] = 1;
                $updateV = $this->studentfeemaster_model->update_voucher( $u_data);
            }
     
         
        }
        return true;
       
}
        public function add_voucher_adjustment(){
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $session                      = $this->setting_model->getCurrentSession();
            $voucher_id = $this->input->post('fee_voucher_id');
            $student_session_id = $this->input->post('voucher_student_session_id');
            $given_original_amount = (int)$this->input->post('voucher_original_amount');
            $voucher_instalments = $this->input->post('voucher_instalments');
            $given_amount = $this->input->post('payment_amount');
            $showAdjustmentAmount = $given_amount;
            $hiddenCheck = $this->input->post('hiddenCheck');
            $collectDateAdjustment = $this->input->post('collectDateAdjustment');
            $receiptnoAdjustment = $this->input->post('receiptnoAdjustment');
            $paymentModeAdjustment = $this->input->post('paymentModeAdjustment');
            $UpdatedPaidAmount = null;
            // $netAmount = $given_original_amount - $given_amount;
            if($collectDateAdjustment){
                $payment_date_adjust = date('Y-m-d',strtotime($collectDateAdjustment));
                $payment_time_adjust = date('Y-m-d H:i:s a');
            }
            else{
                $payment_time_adjust = date('Y-m-d H:i:s a');
                $payment_date_adjust = date('Y-m-d');
            }
            $NewAdjustmentID = null;
            $voucherIDs = array();
          
         
            $payable_voucher_ids = array();
            $voucher_id = null;
            $netAmount = 0;
            $netAmountUpdated =  $given_amount;
            $adjustmentAmountUpdated =  $given_amount;
            $latest_payable_voucher_adjustment_amount = 0;
            $latest_payable_voucher_id = 0;
            $getUnpaidVoucherList = $this->studentfeemaster_model->getUnpaidVoucherList($student_session_id);
         
            if(!empty($getUnpaidVoucherList)){
                foreach ($getUnpaidVoucherList as $key => $UnPaidVoucher) {
                    $UnPaidVoucherOriginalAmount = (int)$UnPaidVoucher['net_amount'];
                    $netAmount = $UnPaidVoucherOriginalAmount-$netAmountUpdated;
              
                    if($netAmount <= 0){
                        $netAmountUpdated = -($netAmount);
                        $adjustmentAmountUpdated =  $netAmount;
                        $payable_voucher_ids[] = $UnPaidVoucher['id'];
                    }
                    else{
                        $voucher_id = $UnPaidVoucher['id'];
                        break;
                    }
                }
            }
            $staff_id = $this->customlib->getStaffID();
        
           
            if(!empty($payable_voucher_ids)){
                $getLastVoucherID = $this->studentfeemaster_model->getStudentLastVoucher($student_session_id);
                $LastVoucherID =  $getLastVoucherID['id'];
               
               
              
                $count = 0;
                $UpdatedPaidAmount = $given_amount;
                $UpdatedPaidAmountTemp = $UpdatedPaidAmount;
                $UpdatedPaidAmountTemp2 = $UpdatedPaidAmount;
              
              
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
             
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment + $UpdatedPaidAmountTemp;
                        }
                        else{
                            $sr_data['total_paid_payment'] = $UpdatedPaidAmountTemp;
                        }
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                        // print_r($sr_data);
                        // exit;
                        $update = $this->studentfeemaster_model->update_voucher( $sr_data);

                    }
                  
                }
              
                $voucherIDs =  $payable_voucher_ids;
                $FirstID = $payable_voucher_ids[0];
                $voucherIDsString = json_encode($voucherIDs);
                $AdjustmentAmount = $UpdatedPaidAmountTemp2;
                $aj_payment_details = "Rs:".$AdjustmentAmount." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
                . "(" . $staff_record['employee_id'] . ") At ".$payment_time_adjust." <br>With Receipt No: ".$receiptnoAdjustment." <br>And Payment Mode: ".$paymentModeAdjustment;
                $main_adjustment_array = array(
                    'amount' => $AdjustmentAmount,
                    'vouchers' => $voucherIDsString,
                    'receipt_no' => $receiptnoAdjustment,
                    'payment_mode' => $paymentModeAdjustment,
                    'payment_date' => $payment_date_adjust,
                    'payment_details' => $aj_payment_details,
                    'created_by' => $staff_id,
               );
             
               $processed_adjustment_id = $this->student_model->CreateAdjustmentEntry($main_adjustment_array);
               $NewAdjustmentID = $processed_adjustment_id;
               $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session2_single($FirstID,$student_session_id);
               $data_fee_groups_feetype_id = $this->getAdjustmentFeeGroupFeeTypeID();
                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $collected_by             = "Fee Adjustment is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time_adjust;
                $json_array               = array(
                    'amount'          => (int)$given_amount,
                    'date'            => $payment_date_adjust,
                    'amount_discount' => 0.00,
                    'amount_fine'     => 0.00,
                    'description'     => $collected_by,
                    'payment_mode'    => $paymentModeAdjustment,
                    'total_amount'    => (int)$given_amount,
                    'receipt_no'      => $receiptnoAdjustment,
                    'fee_finalize'    => 0,
                );
                $data_collect = array(
                    'student_fees_master_id' =>  $student_fee_master['student_fees_master_id'],
                    'fee_groups_feetype_id'  =>  $data_fee_groups_feetype_id,
                    'total_paid_amount'  =>(int) $given_amount,
                    'amount_detail'          => $json_array,
                    'receipt_no'            => $receiptnoAdjustment,
                    'is_voucher_adjustment'            => 1,
                    'adjustment_id'            =>  $NewAdjustmentID,
                 
                );
                $send_to        = $student_fee_master['guardian_phone'];
                $email          = $student_fee_master['guardian_email'];
                $parent_app_key = $student_fee_master['student_parent_key'];
                $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);

                foreach ($payable_voucher_ids as $key => $v_id) {

                    $voucherDetail = $this->studentfeemaster_model->getVoucherDetailByID( $v_id);
                  
                    $voucher_serial_number = $voucherDetail['serial_number'];
                    $receipt_no = $voucher_serial_number;

                    // // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session2($v_id,$student_session_id);
                    // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session2_single($v_id,$student_session_id);
                
                    $payment_time = date('Y-m-d H:i:s a');
                    $payment_date = date('Y-m-d'); 
                    if(!empty( $student_fee_master)){
                        $GETVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($v_id);
                        $VoucherNetAmount =  (int)$GETVoucherDetail['net_amount'];
                       
                        $VoucherHasAdjustment =  $GETVoucherDetail['has_adjustment'];
                        $VoucherSerialNumber =  $GETVoucherDetail['serial_number'];
                      
                        if($VoucherNetAmount < $UpdatedPaidAmountTemp2){  //means Create Two Entries For Current payable voucher one for instalment and one for adjustment
                            $PostitiveVoucherNetAdjustmentUpdated = $UpdatedPaidAmountTemp2-$VoucherNetAmount;
                          
                            $NegativeVoucherNetAdjustmentUpdated = -($PostitiveVoucherNetAdjustmentUpdated);
                            $VoucherNetAmountUpdated = $VoucherNetAmount;
                            $VoucherNetAmountUpdated2 = $VoucherNetAmount;
                            $NegativeVoucherNetAdjustmentUpdated2 = -($VoucherNetAmountUpdated2);
                            $PostitiveVoucherNetAdjustmentUpdated = number_format($PostitiveVoucherNetAdjustmentUpdated,2,'.',''); 
                            $NegativeVoucherNetAdjustmentUpdated = number_format($NegativeVoucherNetAdjustmentUpdated,2,'.',''); 
                            $NegativeVoucherNetAdjustmentUpdated2 = number_format($NegativeVoucherNetAdjustmentUpdated2,2,'.',''); 
                            $VoucherNetAmountUpdated = number_format($VoucherNetAmountUpdated,2,'.',''); 
                            $latest_payable_voucher_adjustment_amount = $NegativeVoucherNetAdjustmentUpdated;
                            $latest_payable_voucher_id = $v_id;
                            if($LastVoucherID == $v_id){
                                $NegativeVoucherNetAdjustmentUpdated2 = -($UpdatedPaidAmountTemp2);
                                $NegativeVoucherNetAdjustmentUpdated2 = number_format($NegativeVoucherNetAdjustmentUpdated2,2,'.',''); 
                            }


                         


                            $responseFull = $this->AddVoucherAdjustments($v_id,$VoucherNetAmountUpdated,$NegativeVoucherNetAdjustmentUpdated2,$student_session_id,$NewAdjustmentID,$receiptnoAdjustment,$paymentModeAdjustment,$payment_date_adjust,$payment_time_adjust,$showAdjustmentAmount);
                           
                            // $responseF = $this->DepositeVoucherAdjustmentAmount($v_id,$VoucherHasAdjustment,$PostitiveVoucherNetAdjustmentUpdated,$VoucherSerialNumber,$student_session_id);
                         
                        }
                        else if($VoucherNetAmount == $UpdatedPaidAmountTemp2){//means Create One Entry For Current payable voucher one for instalment
                          
                            $VoucherNetAmountUpdated = $VoucherNetAmount;
                            $PostitiveVoucherNetAdjustmentUpdated = $UpdatedPaidAmountTemp2-$VoucherNetAmount;
                            $NegativeVoucherNetAdjustmentUpdated = -( $UpdatedPaidAmountTemp2);
                            $NegativeVoucherNetAdjustmentUpdated = number_format($NegativeVoucherNetAdjustmentUpdated,2,'.',''); 
                            $VoucherNetAmountUpdated = number_format($VoucherNetAmountUpdated,2,'.',''); 
                            $PostitiveVoucherNetAdjustmentUpdated = number_format($PostitiveVoucherNetAdjustmentUpdated,2,'.',''); 
                            $latest_payable_voucher_adjustment_amount = $PostitiveVoucherNetAdjustmentUpdated;
                            $latest_payable_voucher_id = $v_id;
                       
                            $responseFull = $this->AddVoucherSingleAdjustment($v_id,$VoucherNetAmountUpdated,$PostitiveVoucherNetAdjustmentUpdated,$student_session_id,$NewAdjustmentID,$receiptnoAdjustment,$paymentModeAdjustment,$payment_date_adjust,$payment_time_adjust,$showAdjustmentAmount);
                            // $responseFull3 = $this->AddVoucherSingleAdjustment2($v_id,$VoucherNetAmountUpdated,$NegativeVoucherNetAdjustmentUpdated,$student_session_id,$NewAdjustmentID,$receiptnoAdjustment,$paymentModeAdjustment,$payment_date_adjust,$payment_time_adjust,$showAdjustmentAmount);
                         
                        }
                        else{
                            $responseFull = true;
                        }
                        $UpdatedPaidAmountTemp2 =  $UpdatedPaidAmountTemp2-$VoucherNetAmount;
                  
                
                        $staff_id = $this->customlib->getStaffID();
                        $payment_time = date('Y-m-d H:i:s a');
                        $payment_date = date('Y-m-d'); 
                  
                        $voucher_id_done=$this->studentfeemaster_model->update_payment_status_of_challan($staff_id, $payment_date,$v_id);
                        $responseFull = $voucher_id;
                    }
                }
                $response = true; 
            }
       
          
            if($voucher_id != null){
                $staff_id = $this->customlib->getStaffID();
           
                $getVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
                $voucherNetAmount = (int)$getVoucherDetail['net_amount'];
                $given_updated_amount = $netAmountUpdated;
                $netInstallmentAmount = $voucherNetAmount - $given_updated_amount;
               
                if(empty($payable_voucher_ids)){
                    $NewAdjustmentID = null;
                $voucherIDs[] =  $voucher_id;
                $voucherIDs = json_encode($voucherIDs);
                $UpdatedPaidAmount = $netInstallmentAmount;
                $AdjustmentAmount = $given_updated_amount;
                $main_adjustment_array = array(
                    'amount' => $AdjustmentAmount,
                    'vouchers' => $voucherIDs,
                    'receipt_no' => null,
                    'payment_mode' => null,
                    'payment_date' => null,
                    'created_by' => $staff_id,
               );
               $processed_adjustment_id = $this->student_model->CreateAdjustmentEntry($main_adjustment_array);
               $NewAdjustmentID = $processed_adjustment_id;
            //    print_r($main_adjustment_array);
            //    exit;
                }
                if(!empty($payable_voucher_ids)){
                 
                    if($latest_payable_voucher_adjustment_amount != 0 || $latest_payable_voucher_adjustment_amount != 0.00){
                        $voucherIDs[] =  $voucher_id;
                        $voucherIDsString2 = json_encode($voucherIDs);
                        $main_adjustment_array_2 = array(
                            'id' => $NewAdjustmentID,
                            'vouchers' => $voucherIDsString2,
                            'updated_at' => date('Y-m-d'),
                       );
                       $processed_adjustment_id_2 = $this->student_model->CreateAdjustmentEntry($main_adjustment_array_2);
                       $response = $this->AddVoucherAdjustments2($voucher_id,$voucherNetAmount,$latest_payable_voucher_adjustment_amount,$student_session_id,$NewAdjustmentID,$receiptnoAdjustment,$paymentModeAdjustment,$payment_date_adjust,$payment_time_adjust,$showAdjustmentAmount);
                    // $response = $this->carryAdjustment($voucher_id,$voucherNetAmount,$latest_payable_voucher_adjustment_amount,$student_session_id,$latest_payable_voucher_id);
                    }
                    else{
                       
                 
                        $response = true;
                    }
                }
                else{
                 
                $netAmount = number_format( $netInstallmentAmount,2,'.','');      //INSTALMENT AMOUNT
                $given_amount = number_format($adjustmentAmountUpdated,2,'.','');  //ADJUSTMENT AMOUNT

                   $feeGroupName1 = "Installment Fee";
                   $feeTypeName1 = "Installment Fee";
                   $feeGroupName2 = "Adjustment Fee";
                   $feeTypeName2 = "Adjustment Fee";
                   $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
                   $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);

                   if($checkFeeGroup1){
                    $InstalmentFeeGroupID = $checkFeeGroup1['id'];
                }
                else{
                    $dataArray['name'] = $feeGroupName1;
                    $dataArray['description'] = $feeGroupName1;
                    $dataArray['type'] = "college";
                    $InstalmentFeeGroupID = $this->feegroup_model->add($dataArray);
                }
                if($checkFeeType1){
                    $InstalmentFeeTypeID = $checkFeeType1['id'];
                }
                else{
                    $dataArray2['type'] = $feeTypeName1;
                    $dataArray2['code'] = $feeTypeName1;
                    $dataArray2['description'] = $feeTypeName1;
                    $InstalmentFeeTypeID = $this->feetype_model->add($dataArray2);
                }
             
                $checkFeeSessionGroup1 = $this->feesessiongroup_model->getByFeeGroupID($InstalmentFeeGroupID);
                if($checkFeeSessionGroup1){
                    $InstalmentFeeSessionGroupID = $checkFeeSessionGroup1['id'];
                }
                else{
                    $session                      = $this->setting_model->getCurrentSession();
                    $dataArray3['fee_groups_id'] = $InstalmentFeeGroupID;
                    $dataArray3['session_id'] = $session;
                    $InstalmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
                }
                $checkFeeGroupFeeType1 = $this->feegrouptype_model->getByFeeSessionGroupID($InstalmentFeeGroupID,$InstalmentFeeTypeID,$InstalmentFeeSessionGroupID);
                if($checkFeeGroupFeeType1){
                    $dataArray4['id'] =$checkFeeGroupFeeType1['id'];
                    $dataArray4['amount'] =  $netAmount;
                    $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
                    $InstalmentFeeGroupFeeTypeID = $checkFeeGroupFeeType1['id'];
                    // print_r( $data2);
                    // exit;
                }
                else{
                    $session                      = $this->setting_model->getCurrentSession();
                    $dataArray4['fee_session_group_id'] = $InstalmentFeeSessionGroupID;
                    $dataArray4['fee_groups_id'] = $InstalmentFeeGroupID;
                    $dataArray4['feetype_id'] = $InstalmentFeeTypeID;
                    $dataArray4['session_id'] = $session;
                    $dataArray4['amount'] = $netAmount;
                    $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
                }
    
    
                $dataArray = [];
                $dataArray2 = [];
                $dataArray3 = [];
                $dataArray4 = [];
    
                $checkFeeGroup2 = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
                $checkFeeType2 = $this->feetype_model->getFeeTypeByName($feeTypeName2);
                if($checkFeeGroup2){
                    $AdjustmentFeeGroupID = $checkFeeGroup2['id'];
                }
                else{
                    $dataArray['name'] = $feeGroupName2;
                    $dataArray['description'] = $feeGroupName2;
                    $dataArray['type'] = "college";
                    $AdjustmentFeeGroupID = $this->feegroup_model->add($dataArray);
                }
                if($checkFeeType2){
                    $AdjustmentFeeTypeID = $checkFeeType2['id'];
                }
                else{
                    $dataArray2['type'] = $feeTypeName2;
                    $dataArray2['code'] = $feeTypeName2;
                    $dataArray2['description'] = $feeTypeName2;
                    $AdjustmentFeeTypeID = $this->feetype_model->add($dataArray2);
                }
                $checkFeeSessionGroup2 = $this->feesessiongroup_model->getByFeeGroupID($AdjustmentFeeGroupID);
                if($checkFeeSessionGroup2){
                    $AdjustmentFeeSessionGroupID = $checkFeeSessionGroup2['id'];
                }
                else{
                    $session                      = $this->setting_model->getCurrentSession();
                    $dataArray3['fee_groups_id'] = $AdjustmentFeeGroupID;
                    $dataArray3['session_id'] = $session;
                    $AdjustmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
                }
                $checkFeeGroupFeeType2 = $this->feegrouptype_model->getByFeeSessionGroupID($AdjustmentFeeGroupID,$AdjustmentFeeTypeID,$AdjustmentFeeSessionGroupID);
                if($checkFeeGroupFeeType2){
                    $dataArray4['id'] =$checkFeeGroupFeeType2['id'];
                    $dataArray4['amount'] =  $given_amount;
                    $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
                    $AdjustmentFeeGroupFeeTypeID = $checkFeeGroupFeeType2['id'];
                }
                else{
                    $session                      = $this->setting_model->getCurrentSession();
                    $dataArray4['fee_session_group_id'] = $AdjustmentFeeSessionGroupID;
                    $dataArray4['fee_groups_id'] = $AdjustmentFeeGroupID;
                    $dataArray4['feetype_id'] = $AdjustmentFeeTypeID;
                    $dataArray4['session_id'] = $session;
                    $dataArray4['amount'] = $given_amount;
                    $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
                }
                $InstalmentFeeGroupFeeTypeID = (int)$InstalmentFeeGroupFeeTypeID;
                $InstalmentFeeSessionGroupID = (int)$InstalmentFeeSessionGroupID;
                $AdjustmentFeeGroupFeeTypeID = (int)$AdjustmentFeeGroupFeeTypeID;
                $AdjustmentFeeSessionGroupID = (int)$AdjustmentFeeSessionGroupID;
                $fine_type = $this->sch_setting_detail->fine_type;
                $fine_value = $this->sch_setting_detail->fine_value;
                if( $fine_type &&  $fine_value){
                    if($fine_type == "Absolute"){
                        $temp_net_fine = $fine_value;
                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                    }
                    else{
                        $temp_1 = $fine_value/100;
                        $temp_net_fine = $netAmount * $temp_1;
                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                    }
               }
               else{
                $fine_type = "Percentage";
                $fine_value = 1;
                $temp_1 = $fine_value/100;
                $temp_net_fine = $netAmount * $temp_1;
                $net_fine = number_format($temp_net_fine, 2, '.', '');
               }
            //    $get_student_fine = $this->studentfee_model->getStudentFineBySession($student_session_id,$session);
            //    if($get_student_fine){
            //        $oldFineVal = $get_student_fine['total_fine'];
            //        $totalFine = $oldFineVal+ $net_fine;
            //    }
            //    else{
            //        $totalFine = $net_fine;
            //    }
            //    $totalFine = number_format($totalFine, 2, '.', '');
            
                $main_voucher_array = array(
                    'id' => $voucher_id,
                    'student_session_id' => $student_session_id,
                    'total_amount' => $netAmount,
                    'net_amount' => $netAmount,
                    'fine' => $net_fine,
                    // 'total_fine' => $totalFine,
                    'adjustment_amount' => $given_amount,
                    'has_adjustment' => 1
               );
               $formatted_time = date('Y-m-d h:i:s');
          
               $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
    
            //    $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
                $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
                'actual_amount' => $netAmount,'amount'=>$netAmount,
                'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
                'has_adjustment'=>1,
            'has_paid'=>0,'payment_time'=>$formatted_time));
    
                $voucher_item_array = array(
                    'fee_voucher_id' => $voucher_id,
                    'fee_groups_feetype_id' =>  $InstalmentFeeGroupFeeTypeID,
                    'fee_session_group_id' => $InstalmentFeeSessionGroupID,
                    'actual_amount' => $netAmount,
                    // 'actual_after_initial_payment' => $actual_after_initial,
                    'amount' => $netAmount,
                    'discount' => 0.00,
                    'student_fees_master_id' => $student_fees_master_id,
                    'has_adjustment' => 1,
            'has_paid'=>0,
            'payment_time'=>$formatted_time
               );
               $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
    
               $voucher_item_array = array();
               $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$AdjustmentFeeSessionGroupID,
               'actual_amount' => $given_amount,'amount'=>$given_amount,
               'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
               'has_adjustment'=>1,   'adjustment_id' => $NewAdjustmentID,
               'has_paid'=>0,'payment_time'=>$formatted_time));
               
               $voucher_item_array = array(
                   'fee_voucher_id' => $voucher_id,
                   'fee_groups_feetype_id' =>  $AdjustmentFeeGroupFeeTypeID,
                   'fee_session_group_id' => $AdjustmentFeeSessionGroupID,
                   'actual_amount' => $given_amount,
                   // 'actual_after_initial_payment' => $actual_after_initial,
                   'amount' => $given_amount,
                   'discount' => 0.00,
                   'student_fees_master_id' => $student_fees_master_id_2,
                   'has_adjustment' => 1,
                   'adjustment_id' => $NewAdjustmentID,
                   'has_paid'=>0,
                   'payment_time'=>$formatted_time
              );
              $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
              
            }
            // $response = true;
        }
        if($response){
            $array = array('status' => 'success','student_session_id'=> $student_session_id,'PaidAmount'=>$UpdatedPaidAmount, 'error' => '', 'message' => "Adjustment Amount Saved Successfully");
            echo json_encode($array);
          }
          else{
            $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
            echo json_encode($array);
          }
            // print_r($AdjustmentFeeSessionGroupID);
            // exit;
        }
        public function carryAdjustment($voucher_id = null,$voucher_amount = null,$voucher_adjustment_amount = null,$student_session_id = null,$previous_voucher_id = null){
            $session    = $this->setting_model->getCurrentSession();
            $nextUnpaidVoucherID = $voucher_id;
            $nextUnpaidVoucherOriginalAmount = $voucher_amount;
          

            $feeGroupName2 = "Adjustment Fee";
            $feeTypeName2 = "Adjustment Fee";
            $getArrearFeeGroupID = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
            $ArrearFeeGroupID = $getArrearFeeGroupID['id'];
            $getArrearFeeTypeID = $this->feetype_model->getFeeTypeByName($feeTypeName2);
            $ArrearFeeTypeID = $getArrearFeeTypeID['id'];

            $getArrearFeeSessionGroupID =  $this->feesessiongroup_model->getByFeeGroupID($ArrearFeeGroupID); 
            if($getArrearFeeSessionGroupID){
                $ArrearFeeSessionGroupID = $getArrearFeeSessionGroupID['id'];   
            }
            else{
                $data1['fee_groups_id'] = $ArrearFeeGroupID;
                $data1['session_id'] = $session;
                $ArrearFeeSessionGroupID =  $this->feesessiongroup_model->addGroup($data1); 
            }

            $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->getByFeeSessionGroupID($ArrearFeeGroupID,$ArrearFeeTypeID,$ArrearFeeSessionGroupID); 
            if($getArrearFeeGroupFeeTypeInfo){
                $data2['id'] = $getArrearFeeGroupFeeTypeInfo['id'];
                $data2['amount'] =  $voucher_adjustment_amount;
                $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo['id'];
            }
            else{
                $data2['fee_session_group_id'] = $ArrearFeeSessionGroupID;
                $data2['fee_groups_id'] =  $ArrearFeeGroupID;
                $data2['feetype_id'] =  $ArrearFeeTypeID;
                $data2['session_id'] =  $session;
                $data2['amount'] =  $voucher_adjustment_amount;
                $data2['fine_type'] =  'none';
                $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->get( $ArrearFeeGroupFeeTypeID); 
                $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo->fee_session_group_id;
                $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo->id;
            }   
        
            $fee_group_amount =    $voucher_adjustment_amount;  
             $TOTAL = $nextUnpaidVoucherOriginalAmount+$fee_group_amount;
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            if( $fine_type &&  $fine_value){
                if($fine_type == "Absolute"){
                    $temp_net_fine = $fine_value;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
                else{
                    $temp_1 = $fine_value/100;
                    $temp_net_fine =  $TOTAL * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
           }
           else{
            $fine_type = "Percentage";
            $fine_value = 1;
            $temp_1 = $fine_value/100;
            $temp_net_fine =  $TOTAL * $temp_1;
            $net_fine = number_format($temp_net_fine, 2, '.', '');
           }
         
            $main_voucher_array = array(
                'id' => $nextUnpaidVoucherID,
                'student_session_id' => $student_session_id,
                'total_amount' => $nextUnpaidVoucherOriginalAmount+$fee_group_amount,
                'net_amount' => $nextUnpaidVoucherOriginalAmount+$fee_group_amount,
                'fine' => $net_fine,
           );
      
           $formatted_time = date('Y-m-d h:i:s');
           $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
        //    $arrearInfo = "ARREARS - ".$voucher_id;
        //    $adjustmentInfo = "ADJUSTMENT(ONE-TIME) - ".$voucher_id;
           $adjustmentInfo = "ADJUSTMENT(ONE-TIME) - ".$previous_voucher_id;
           $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=> $stored_fee_session_group_id,
           'amount'=>$fee_group_amount,
           'student_session_id'=>$student_session_id,'is_system'=>1,
           'voucher_id'=>$nextUnpaidVoucherID,'arrear_info'=>$adjustmentInfo,
           'payment_time' => $formatted_time,));
         
            $voucher_item_array = array(
            'fee_voucher_id' => $nextUnpaidVoucherID,
            'fee_groups_feetype_id' => $stored_fee_groups_feetype_id,
            'fee_session_group_id' => $stored_fee_session_group_id,
            'amount' => $fee_group_amount,
            'discount' => 0.00,
            'payment_time' => $formatted_time,
            'student_fees_master_id' => $student_fees_master_id,
            'arrear_info' => $adjustmentInfo,
            );
                $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                return $response;
        }
        public function AddVoucherAdjustments($voucher_id= null,$netAmount = null,$given_amount = null,$student_session_id = null,$NewAdjustmentID = null,$receipt_no = null, $payment_mode = null,$payment_date = null,$payment_time = null,$AdAmount = null){
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $feeGroupName1 = "Installment Fee";
            $feeTypeName1 = "Installment Fee";
            $feeGroupName2 = "Adjustment Fee";
            $feeTypeName2 = "Adjustment Fee";
            $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
            $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);
         
            if($checkFeeGroup1){
             $InstalmentFeeGroupID = $checkFeeGroup1['id'];
         }
         else{
             $dataArray['name'] = $feeGroupName1;
             $dataArray['description'] = $feeGroupName1;
             $dataArray['type'] = "college";
             $InstalmentFeeGroupID = $this->feegroup_model->add($dataArray);
         }
         if($checkFeeType1){
             $InstalmentFeeTypeID = $checkFeeType1['id'];
         }
         else{
             $dataArray2['type'] = $feeTypeName1;
             $dataArray2['code'] = $feeTypeName1;
             $dataArray2['description'] = $feeTypeName1;
             $InstalmentFeeTypeID = $this->feetype_model->add($dataArray2);
         }
         $checkFeeSessionGroup1 = $this->feesessiongroup_model->getByFeeGroupID($InstalmentFeeGroupID);
         if($checkFeeSessionGroup1){
             $InstalmentFeeSessionGroupID = $checkFeeSessionGroup1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray3['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray3['session_id'] = $session;
             $InstalmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
         }
         $checkFeeGroupFeeType1 = $this->feegrouptype_model->getByFeeSessionGroupID($InstalmentFeeGroupID,$InstalmentFeeTypeID,$InstalmentFeeSessionGroupID);
         if($checkFeeGroupFeeType1){
            $dataArray4['id'] =$checkFeeGroupFeeType1['id'];
            $dataArray4['amount'] =  $netAmount;
            $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
             $InstalmentFeeGroupFeeTypeID = $checkFeeGroupFeeType1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray4['fee_session_group_id'] = $InstalmentFeeSessionGroupID;
             $dataArray4['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray4['feetype_id'] = $InstalmentFeeTypeID;
             $dataArray4['session_id'] = $session;
             $dataArray4['amount'] = $netAmount;
             $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
         }


         $dataArray = [];
         $dataArray2 = [];
         $dataArray3 = [];
         $dataArray4 = [];

         $checkFeeGroup2 = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
         $checkFeeType2 = $this->feetype_model->getFeeTypeByName($feeTypeName2);
         if($checkFeeGroup2){
             $AdjustmentFeeGroupID = $checkFeeGroup2['id'];
         }
         else{
             $dataArray['name'] = $feeGroupName2;
             $dataArray['description'] = $feeGroupName2;
             $dataArray['type'] = "college";
             $AdjustmentFeeGroupID = $this->feegroup_model->add($dataArray);
         }
         if($checkFeeType2){
             $AdjustmentFeeTypeID = $checkFeeType2['id'];
         }
         else{
             $dataArray2['type'] = $feeTypeName2;
             $dataArray2['code'] = $feeTypeName2;
             $dataArray2['description'] = $feeTypeName2;
             $AdjustmentFeeTypeID = $this->feetype_model->add($dataArray2);
         }
         $checkFeeSessionGroup2 = $this->feesessiongroup_model->getByFeeGroupID($AdjustmentFeeGroupID);
         if($checkFeeSessionGroup2){
             $AdjustmentFeeSessionGroupID = $checkFeeSessionGroup2['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray3['fee_groups_id'] = $AdjustmentFeeGroupID;
             $dataArray3['session_id'] = $session;
             $AdjustmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
         }
         $checkFeeGroupFeeType2 = $this->feegrouptype_model->getByFeeSessionGroupID($AdjustmentFeeGroupID,$AdjustmentFeeTypeID,$AdjustmentFeeSessionGroupID);
         if($checkFeeGroupFeeType2){
             $dataArray4['id'] =$checkFeeGroupFeeType2['id'];
             $dataArray4['amount'] =  $given_amount;
             $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
             $AdjustmentFeeGroupFeeTypeID = $checkFeeGroupFeeType2['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray4['fee_session_group_id'] = $AdjustmentFeeSessionGroupID;
             $dataArray4['fee_groups_id'] = $AdjustmentFeeGroupID;
             $dataArray4['feetype_id'] = $AdjustmentFeeTypeID;
             $dataArray4['session_id'] = $session;
             $dataArray4['amount'] = $given_amount;
             $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
         }
         $InstalmentFeeGroupFeeTypeID = (int)$InstalmentFeeGroupFeeTypeID;
         $InstalmentFeeSessionGroupID = (int)$InstalmentFeeSessionGroupID;
         $AdjustmentFeeGroupFeeTypeID = (int)$AdjustmentFeeGroupFeeTypeID;
         $AdjustmentFeeSessionGroupID = (int)$AdjustmentFeeSessionGroupID;
         $fine_type = $this->sch_setting_detail->fine_type;
         $fine_value = $this->sch_setting_detail->fine_value;
         if( $fine_type &&  $fine_value){
             if($fine_type == "Absolute"){
                 $temp_net_fine = $fine_value;
                 $net_fine = number_format($temp_net_fine, 2, '.', '');
             }
             else{
                 $temp_1 = $fine_value/100;
                 $temp_net_fine = $netAmount * $temp_1;
                 $net_fine = number_format($temp_net_fine, 2, '.', '');
             }
        }
        else{
         $fine_type = "Percentage";
         $fine_value = 1;
         $temp_1 = $fine_value/100;
         $temp_net_fine = $netAmount * $temp_1;
         $net_fine = number_format($temp_net_fine, 2, '.', '');
        }
  
     
         $main_voucher_array = array(
             'id' => $voucher_id,
             'student_session_id' => $student_session_id,
             'total_amount' => $netAmount,
             'net_amount' => $netAmount,
             'fine' => $net_fine,
             // 'total_fine' => $totalFine,
             'adjustment_amount' => $given_amount,
             'has_adjustment' => 1,
             'has_adjustment_paid' => 1,
             'linked_adjustment_id' => $NewAdjustmentID
        );
        $formatted_time = date('Y-m-d h:i:s');
   
        $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

      
     

         $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
         'actual_amount' => $netAmount,'amount'=>$netAmount,
         'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
         'has_adjustment'=>1,
     'has_paid'=>1,'payment_time'=>$formatted_time));

     $aj_data = "Rs:".(int)($netAmount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
     . "(" . $staff_record['employee_id'] . ") <br>After Applying Adjustment Of Rs:".(int)($AdAmount)." With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;

         $voucher_item_array = array(
             'fee_voucher_id' => $voucher_id,
             'fee_groups_feetype_id' =>  $InstalmentFeeGroupFeeTypeID,
             'fee_session_group_id' => $InstalmentFeeSessionGroupID,
             'actual_amount' => $netAmount,
             // 'actual_after_initial_payment' => $actual_after_initial,
             'amount' => $netAmount,
             'discount' => 0.00,
             'student_fees_master_id' => $student_fees_master_id,
             'has_adjustment' => 1,
             'payment_receipt_no' => $receipt_no,
             'payment_mode' => $payment_mode,
             'payment_detail' => $aj_data,
     'has_paid'=>1,
     'payment_time'=>$formatted_time
        );
        $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);

      

    //     $voucher_item_array = array();
    //     $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$AdjustmentFeeSessionGroupID,
    //     'actual_amount' => $given_amount,'amount'=>$given_amount,
    //     'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
    //     'has_adjustment'=>1,'adjustment_id'=>$NewAdjustmentID,
    //     'has_paid'=>1,'payment_time'=>$formatted_time));
        
        
    //     $voucher_item_array = array(
    //         'fee_voucher_id' => $voucher_id,
    //         'fee_groups_feetype_id' =>  $AdjustmentFeeGroupFeeTypeID,
    //         'fee_session_group_id' => $AdjustmentFeeSessionGroupID,
    //         'actual_amount' => $given_amount,
    //         // 'actual_after_initial_payment' => $actual_after_initial,
    //         'amount' => $given_amount,
    //         'discount' => 0.00,
    //         'student_fees_master_id' => $student_fees_master_id_2,
    //         'has_adjustment' => 1,
    //         'adjustment_id'=>$NewAdjustmentID,
    //         'has_paid'=>1,
    //         'payment_time'=>$formatted_time
    //    );
     
    //    $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                return $response;
        }






        public function AddVoucherAdjustments2($voucher_id= null,$netAmount = null,$given_amount = null,$student_session_id = null,$NewAdjustmentID = null,$receipt_no = null , $payment_mode = null,$payment_date = null,$payment_time = null,$AdAmount = null){
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $feeGroupName1 = "Installment Fee";
            $feeTypeName1 = "Installment Fee";
            $feeGroupName2 = "Adjustment Fee";
            $feeTypeName2 = "Adjustment Fee";
            $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
            $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);
         
            if($checkFeeGroup1){
             $InstalmentFeeGroupID = $checkFeeGroup1['id'];
         }
         else{
             $dataArray['name'] = $feeGroupName1;
             $dataArray['description'] = $feeGroupName1;
             $dataArray['type'] = "college";
             $InstalmentFeeGroupID = $this->feegroup_model->add($dataArray);
         }
         if($checkFeeType1){
             $InstalmentFeeTypeID = $checkFeeType1['id'];
         }
         else{
             $dataArray2['type'] = $feeTypeName1;
             $dataArray2['code'] = $feeTypeName1;
             $dataArray2['description'] = $feeTypeName1;
             $InstalmentFeeTypeID = $this->feetype_model->add($dataArray2);
         }
         $checkFeeSessionGroup1 = $this->feesessiongroup_model->getByFeeGroupID($InstalmentFeeGroupID);
         if($checkFeeSessionGroup1){
             $InstalmentFeeSessionGroupID = $checkFeeSessionGroup1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray3['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray3['session_id'] = $session;
             $InstalmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
         }
         $checkFeeGroupFeeType1 = $this->feegrouptype_model->getByFeeSessionGroupID($InstalmentFeeGroupID,$InstalmentFeeTypeID,$InstalmentFeeSessionGroupID);
         if($checkFeeGroupFeeType1){
            $dataArray4['id'] =$checkFeeGroupFeeType1['id'];
            $dataArray4['amount'] =  $netAmount;
            $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
             $InstalmentFeeGroupFeeTypeID = $checkFeeGroupFeeType1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray4['fee_session_group_id'] = $InstalmentFeeSessionGroupID;
             $dataArray4['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray4['feetype_id'] = $InstalmentFeeTypeID;
             $dataArray4['session_id'] = $session;
             $dataArray4['amount'] = $netAmount;
             $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
         }


         $dataArray = [];
         $dataArray2 = [];
         $dataArray3 = [];
         $dataArray4 = [];

         $checkFeeGroup2 = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
         $checkFeeType2 = $this->feetype_model->getFeeTypeByName($feeTypeName2);
         if($checkFeeGroup2){
             $AdjustmentFeeGroupID = $checkFeeGroup2['id'];
         }
         else{
             $dataArray['name'] = $feeGroupName2;
             $dataArray['description'] = $feeGroupName2;
             $dataArray['type'] = "college";
             $AdjustmentFeeGroupID = $this->feegroup_model->add($dataArray);
         }
         if($checkFeeType2){
             $AdjustmentFeeTypeID = $checkFeeType2['id'];
         }
         else{
             $dataArray2['type'] = $feeTypeName2;
             $dataArray2['code'] = $feeTypeName2;
             $dataArray2['description'] = $feeTypeName2;
             $AdjustmentFeeTypeID = $this->feetype_model->add($dataArray2);
         }
         $checkFeeSessionGroup2 = $this->feesessiongroup_model->getByFeeGroupID($AdjustmentFeeGroupID);
         if($checkFeeSessionGroup2){
             $AdjustmentFeeSessionGroupID = $checkFeeSessionGroup2['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray3['fee_groups_id'] = $AdjustmentFeeGroupID;
             $dataArray3['session_id'] = $session;
             $AdjustmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
         }
         $checkFeeGroupFeeType2 = $this->feegrouptype_model->getByFeeSessionGroupID($AdjustmentFeeGroupID,$AdjustmentFeeTypeID,$AdjustmentFeeSessionGroupID);
         if($checkFeeGroupFeeType2){
             $dataArray4['id'] =$checkFeeGroupFeeType2['id'];
             $dataArray4['amount'] =  $given_amount;
             $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
             $AdjustmentFeeGroupFeeTypeID = $checkFeeGroupFeeType2['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray4['fee_session_group_id'] = $AdjustmentFeeSessionGroupID;
             $dataArray4['fee_groups_id'] = $AdjustmentFeeGroupID;
             $dataArray4['feetype_id'] = $AdjustmentFeeTypeID;
             $dataArray4['session_id'] = $session;
             $dataArray4['amount'] = $given_amount;
             $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
         }
         $InstalmentFeeGroupFeeTypeID = (int)$InstalmentFeeGroupFeeTypeID;
         $InstalmentFeeSessionGroupID = (int)$InstalmentFeeSessionGroupID;
         $AdjustmentFeeGroupFeeTypeID = (int)$AdjustmentFeeGroupFeeTypeID;
         $AdjustmentFeeSessionGroupID = (int)$AdjustmentFeeSessionGroupID;
         $fine_type = $this->sch_setting_detail->fine_type;
         $fine_value = $this->sch_setting_detail->fine_value;
         if( $fine_type &&  $fine_value){
             if($fine_type == "Absolute"){
                 $temp_net_fine = $fine_value;
                 $net_fine = number_format($temp_net_fine, 2, '.', '');
             }
             else{
                 $temp_1 = $fine_value/100;
                 $temp_net_fine = $netAmount * $temp_1;
                 $net_fine = number_format($temp_net_fine, 2, '.', '');
             }
        }
        else{
         $fine_type = "Percentage";
         $fine_value = 1;
         $temp_1 = $fine_value/100;
         $temp_net_fine = $netAmount * $temp_1;
         $net_fine = number_format($temp_net_fine, 2, '.', '');
        }
  
  

         $main_voucher_array = array(
             'id' => $voucher_id,
             'student_session_id' => $student_session_id,
            //  'total_amount' => $netAmount,
            //  'net_amount' => $netAmount,
             'total_amount' => $netAmount+$given_amount,
             'net_amount' => $netAmount+$given_amount,
             'fine' => $net_fine,
             // 'total_fine' => $totalFine,
             'adjustment_amount' => $given_amount,
             'has_adjustment' => 1,
             'has_adjustment_paid' => 1
        );
        $formatted_time = date('Y-m-d h:i:s');
   
        $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

      
     

         $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
         'actual_amount' => $netAmount+$given_amount,'amount'=>$netAmount+$given_amount,
         'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
         'has_adjustment'=>1,
     'has_paid'=>0,'payment_time'=>$formatted_time));

    

         $voucher_item_array = array(
             'fee_voucher_id' => $voucher_id,
             'fee_groups_feetype_id' =>  $InstalmentFeeGroupFeeTypeID,
             'fee_session_group_id' => $InstalmentFeeSessionGroupID,
             'actual_amount' =>$netAmount+$given_amount,
             // 'actual_after_initial_payment' => $actual_after_initial,
             'amount' => $netAmount+$given_amount,
             'discount' => 0.00,
             'student_fees_master_id' => $student_fees_master_id,
             'has_adjustment' => 1,
     'has_paid'=>0,
     'payment_time'=>$formatted_time
        );
        $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);

      

        $aj_data = "Rs:".(int)($AdAmount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
        . "(" . $staff_record['employee_id'] . ") <br>And Currently Adjusted Here With Rs:".(int)($given_amount)." With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;

        $voucher_item_array = array();
        $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$AdjustmentFeeSessionGroupID,
        'actual_amount' => $given_amount,'amount'=>$given_amount,
        'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
        'has_adjustment'=>1,'adjustment_id'=>$NewAdjustmentID,
        'has_paid'=>1,'payment_time'=>$formatted_time));
        
        
        $voucher_item_array = array(
            'fee_voucher_id' => $voucher_id,
            'fee_groups_feetype_id' =>  $AdjustmentFeeGroupFeeTypeID,
            'fee_session_group_id' => $AdjustmentFeeSessionGroupID,
            'actual_amount' => $given_amount,
            // 'actual_after_initial_payment' => $actual_after_initial,
            'amount' => $given_amount,
            'discount' => 0.00,
            'student_fees_master_id' => $student_fees_master_id_2,
            'has_adjustment' => 1,
            'payment_receipt_no' => $receipt_no,
            'payment_mode' => $payment_mode,
            'payment_detail' => $aj_data,
            'adjustment_id'=>$NewAdjustmentID,
            'has_paid'=>1,
            'payment_time'=>$formatted_time
       );
     
       $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                return $response;
        }




public function AddVoucherSingle($voucher_id= null,$netAmount = null,$given_amount=null,$student_session_id = null,$receipt_no = null, $payment_mode = null){
    $feeGroupName1 = "Installment Fee";
    $feeTypeName1 = "Installment Fee";
    $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
    $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);
 
    if($checkFeeGroup1){
     $InstalmentFeeGroupID = $checkFeeGroup1['id'];
 }
 else{
     $dataArray['name'] = $feeGroupName1;
     $dataArray['description'] = $feeGroupName1;
     $dataArray['type'] = "college";
     $InstalmentFeeGroupID = $this->feegroup_model->add($dataArray);
 }
 if($checkFeeType1){
     $InstalmentFeeTypeID = $checkFeeType1['id'];
 }
 else{
     $dataArray2['type'] = $feeTypeName1;
     $dataArray2['code'] = $feeTypeName1;
     $dataArray2['description'] = $feeTypeName1;
     $InstalmentFeeTypeID = $this->feetype_model->add($dataArray2);
 }
 $checkFeeSessionGroup1 = $this->feesessiongroup_model->getByFeeGroupID($InstalmentFeeGroupID);
 if($checkFeeSessionGroup1){
     $InstalmentFeeSessionGroupID = $checkFeeSessionGroup1['id'];
 }
 else{
     $session                      = $this->setting_model->getCurrentSession();
     $dataArray3['fee_groups_id'] = $InstalmentFeeGroupID;
     $dataArray3['session_id'] = $session;
     $InstalmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
 }
 $checkFeeGroupFeeType1 = $this->feegrouptype_model->getByFeeSessionGroupID($InstalmentFeeGroupID,$InstalmentFeeTypeID,$InstalmentFeeSessionGroupID);
 if($checkFeeGroupFeeType1){
    
    //  $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
     $InstalmentFeeGroupFeeTypeID = $checkFeeGroupFeeType1['id'];
 }
 else{
     $session                      = $this->setting_model->getCurrentSession();
     $dataArray4['fee_session_group_id'] = $InstalmentFeeSessionGroupID;
     $dataArray4['fee_groups_id'] = $InstalmentFeeGroupID;
     $dataArray4['feetype_id'] = $InstalmentFeeTypeID;
     $dataArray4['session_id'] = $session;
     $dataArray4['amount'] = $netAmount;
     $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
 }

 $InstalmentFeeGroupFeeTypeID = (int)$InstalmentFeeGroupFeeTypeID;
 $InstalmentFeeSessionGroupID = (int)$InstalmentFeeSessionGroupID;

 $fine_type = $this->sch_setting_detail->fine_type;
 $fine_value = $this->sch_setting_detail->fine_value;
 if( $fine_type &&  $fine_value){
     if($fine_type == "Absolute"){
         $temp_net_fine = $fine_value;
         $net_fine = number_format($temp_net_fine, 2, '.', '');
     }
     else{
         $temp_1 = $fine_value/100;
         $temp_net_fine = $netAmount * $temp_1;
         $net_fine = number_format($temp_net_fine, 2, '.', '');
     }
}
else{
 $fine_type = "Percentage";
 $fine_value = 1;
 $temp_1 = $fine_value/100;
 $temp_net_fine = $netAmount * $temp_1;
 $net_fine = number_format($temp_net_fine, 2, '.', '');
}


 $main_voucher_array = array(
     'id' => $voucher_id,
     'student_session_id' => $student_session_id,
     'total_amount' => $netAmount,
     'net_amount' => $netAmount,
     'fine' => $net_fine,
     // 'total_fine' => $totalFine,
    //  'adjustment_amount' => $given_amount,
    //  'has_adjustment' => 1,
    //  'has_adjustment_paid' => 1
);
$formatted_time = date('Y-m-d h:i:s');

$processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

// $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
 $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
 'actual_amount' => $netAmount,'amount'=>$netAmount,
 'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
 'has_adjustment'=>1,
'has_paid'=>1,'payment_time'=>$formatted_time));

$staff_record = $this->staff_model->get($this->customlib->getStaffID());
$aj_data = "Rs:".(int)($netAmount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
. "(" . $staff_record['employee_id'] . ") <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;
 $voucher_item_array = array(
     'fee_voucher_id' => $voucher_id,
     'fee_groups_feetype_id' =>  $InstalmentFeeGroupFeeTypeID,
     'fee_session_group_id' => $InstalmentFeeSessionGroupID,
     'actual_amount' => $netAmount,
     // 'actual_after_initial_payment' => $actual_after_initial,
     'amount' => $netAmount,
     'discount' => 0.00,
     'student_fees_master_id' => $student_fees_master_id,
     'has_adjustment' => 1,
     'payment_receipt_no'=> $receipt_no,
     'payment_mode'=> $payment_mode,
    'payment_detail'=>$aj_data,
'has_paid'=>1,
'payment_time'=>$formatted_time
);
$response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
        return $response;
}



public function AddVoucherSingleAdjustmentWithEdit($voucher_id= null,$netAmount = null,$given_amount=null,$student_session_id = null,$NewAdjustmentID = null,$receipt_no = null,$payment_mode = null,$payment_date = null,$payment_time = null,$AdAmount = null){
    $staff_record = $this->staff_model->get($this->customlib->getStaffID());
    $feeGroupName1 = "Installment Fee";
    $feeTypeName1 = "Installment Fee";
    $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
    $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);
 
    if($checkFeeGroup1){
     $InstalmentFeeGroupID = $checkFeeGroup1['id'];
 }
 else{
     $dataArray['name'] = $feeGroupName1;
     $dataArray['description'] = $feeGroupName1;
     $dataArray['type'] = "college";
     $InstalmentFeeGroupID = $this->feegroup_model->add($dataArray);
 }
 if($checkFeeType1){
     $InstalmentFeeTypeID = $checkFeeType1['id'];
 }
 else{
     $dataArray2['type'] = $feeTypeName1;
     $dataArray2['code'] = $feeTypeName1;
     $dataArray2['description'] = $feeTypeName1;
     $InstalmentFeeTypeID = $this->feetype_model->add($dataArray2);
 }
 $checkFeeSessionGroup1 = $this->feesessiongroup_model->getByFeeGroupID($InstalmentFeeGroupID);
 if($checkFeeSessionGroup1){
     $InstalmentFeeSessionGroupID = $checkFeeSessionGroup1['id'];
 }
 else{
     $session                      = $this->setting_model->getCurrentSession();
     $dataArray3['fee_groups_id'] = $InstalmentFeeGroupID;
     $dataArray3['session_id'] = $session;
     $InstalmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
 }
 $checkFeeGroupFeeType1 = $this->feegrouptype_model->getByFeeSessionGroupID($InstalmentFeeGroupID,$InstalmentFeeTypeID,$InstalmentFeeSessionGroupID);
 if($checkFeeGroupFeeType1){
    
    //  $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
     $InstalmentFeeGroupFeeTypeID = $checkFeeGroupFeeType1['id'];
 }
 else{
     $session                      = $this->setting_model->getCurrentSession();
     $dataArray4['fee_session_group_id'] = $InstalmentFeeSessionGroupID;
     $dataArray4['fee_groups_id'] = $InstalmentFeeGroupID;
     $dataArray4['feetype_id'] = $InstalmentFeeTypeID;
     $dataArray4['session_id'] = $session;
     $dataArray4['amount'] = $netAmount;
     $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
 }

 $InstalmentFeeGroupFeeTypeID = (int)$InstalmentFeeGroupFeeTypeID;
 $InstalmentFeeSessionGroupID = (int)$InstalmentFeeSessionGroupID;

 $fine_type = $this->sch_setting_detail->fine_type;
 $fine_value = $this->sch_setting_detail->fine_value;
 if( $fine_type &&  $fine_value){
     if($fine_type == "Absolute"){
         $temp_net_fine = $fine_value;
         $net_fine = number_format($temp_net_fine, 2, '.', '');
     }
     else{
         $temp_1 = $fine_value/100;
         $temp_net_fine = $netAmount * $temp_1;
         $net_fine = number_format($temp_net_fine, 2, '.', '');
     }
}
else{
 $fine_type = "Percentage";
 $fine_value = 1;
 $temp_1 = $fine_value/100;
 $temp_net_fine = $netAmount * $temp_1;
 $net_fine = number_format($temp_net_fine, 2, '.', '');
}


 $main_voucher_array = array(
     'id' => $voucher_id,
     'student_session_id' => $student_session_id,
     'total_amount' => $netAmount,
     'net_amount' => $netAmount,
     'fine' => $net_fine,
     // 'total_fine' => $totalFine,
    //  'adjustment_amount' => $given_amount,
    //  'has_adjustment' => 1,
    //  'has_adjustment_paid' => 1,
    //  'linked_adjustment_id' => $NewAdjustmentID
);
$formatted_time = date('Y-m-d h:i:s');

$processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

// $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
 $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
 'actual_amount' => $netAmount,'amount'=>$netAmount,
 'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
 'has_adjustment'=>1,
'has_paid'=>0,'payment_time'=>$formatted_time));

 $voucher_item_array = array(
     'fee_voucher_id' => $voucher_id,
     'fee_groups_feetype_id' =>  $InstalmentFeeGroupFeeTypeID,
     'fee_session_group_id' => $InstalmentFeeSessionGroupID,
     'actual_amount' => $netAmount,
     // 'actual_after_initial_payment' => $actual_after_initial,
     'amount' => $netAmount,
     'discount' => 0.00,
     'student_fees_master_id' => $student_fees_master_id,
     'has_adjustment' => 1,
    //  'payment_receipt_no' => $receipt_no,
    //  'payment_mode' => $payment_mode,
    //  'payment_detail' => $aj_data,
'has_paid'=>0,
'payment_time'=>$formatted_time
);
$response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
        return $response;
}


        public function AddVoucherSingleAdjustment($voucher_id= null,$netAmount = null,$given_amount=null,$student_session_id = null,$NewAdjustmentID = null,$receipt_no = null,$payment_mode = null,$payment_date = null,$payment_time = null,$AdAmount = null){
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $feeGroupName1 = "Installment Fee";
            $feeTypeName1 = "Installment Fee";
            $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
            $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);
         
            if($checkFeeGroup1){
             $InstalmentFeeGroupID = $checkFeeGroup1['id'];
         }
         else{
             $dataArray['name'] = $feeGroupName1;
             $dataArray['description'] = $feeGroupName1;
             $dataArray['type'] = "college";
             $InstalmentFeeGroupID = $this->feegroup_model->add($dataArray);
         }
         if($checkFeeType1){
             $InstalmentFeeTypeID = $checkFeeType1['id'];
         }
         else{
             $dataArray2['type'] = $feeTypeName1;
             $dataArray2['code'] = $feeTypeName1;
             $dataArray2['description'] = $feeTypeName1;
             $InstalmentFeeTypeID = $this->feetype_model->add($dataArray2);
         }
         $checkFeeSessionGroup1 = $this->feesessiongroup_model->getByFeeGroupID($InstalmentFeeGroupID);
         if($checkFeeSessionGroup1){
             $InstalmentFeeSessionGroupID = $checkFeeSessionGroup1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray3['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray3['session_id'] = $session;
             $InstalmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
         }
         $checkFeeGroupFeeType1 = $this->feegrouptype_model->getByFeeSessionGroupID($InstalmentFeeGroupID,$InstalmentFeeTypeID,$InstalmentFeeSessionGroupID);
         if($checkFeeGroupFeeType1){
            
            //  $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
             $InstalmentFeeGroupFeeTypeID = $checkFeeGroupFeeType1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray4['fee_session_group_id'] = $InstalmentFeeSessionGroupID;
             $dataArray4['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray4['feetype_id'] = $InstalmentFeeTypeID;
             $dataArray4['session_id'] = $session;
             $dataArray4['amount'] = $netAmount;
             $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
         }
       
         $InstalmentFeeGroupFeeTypeID = (int)$InstalmentFeeGroupFeeTypeID;
         $InstalmentFeeSessionGroupID = (int)$InstalmentFeeSessionGroupID;
      
         $fine_type = $this->sch_setting_detail->fine_type;
         $fine_value = $this->sch_setting_detail->fine_value;
         if( $fine_type &&  $fine_value){
             if($fine_type == "Absolute"){
                 $temp_net_fine = $fine_value;
                 $net_fine = number_format($temp_net_fine, 2, '.', '');
             }
             else{
                 $temp_1 = $fine_value/100;
                 $temp_net_fine = $netAmount * $temp_1;
                 $net_fine = number_format($temp_net_fine, 2, '.', '');
             }
        }
        else{
         $fine_type = "Percentage";
         $fine_value = 1;
         $temp_1 = $fine_value/100;
         $temp_net_fine = $netAmount * $temp_1;
         $net_fine = number_format($temp_net_fine, 2, '.', '');
        }
  
     
         $main_voucher_array = array(
             'id' => $voucher_id,
             'student_session_id' => $student_session_id,
             'total_amount' => $netAmount,
             'net_amount' => $netAmount,
             'fine' => $net_fine,
             // 'total_fine' => $totalFine,
             'adjustment_amount' => $given_amount,
             'has_adjustment' => 1,
             'has_adjustment_paid' => 1,
             'linked_adjustment_id' => $NewAdjustmentID
        );
        $formatted_time = date('Y-m-d h:i:s');
   
        $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

        // $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
         $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
         'actual_amount' => $netAmount,'amount'=>$netAmount,
         'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
         'has_adjustment'=>1,
     'has_paid'=>1,'payment_time'=>$formatted_time));

     $aj_data = "Rs:".(int)($netAmount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
     . "(" . $staff_record['employee_id'] . ") <br>After Applying Adjustment Of Rs:".(int)($AdAmount)." With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;

         $voucher_item_array = array(
             'fee_voucher_id' => $voucher_id,
             'fee_groups_feetype_id' =>  $InstalmentFeeGroupFeeTypeID,
             'fee_session_group_id' => $InstalmentFeeSessionGroupID,
             'actual_amount' => $netAmount,
             // 'actual_after_initial_payment' => $actual_after_initial,
             'amount' => $netAmount,
             'discount' => 0.00,
             'student_fees_master_id' => $student_fees_master_id,
             'has_adjustment' => 1,
             'payment_receipt_no' => $receipt_no,
             'payment_mode' => $payment_mode,
             'payment_detail' => $aj_data,
     'has_paid'=>1,
     'payment_time'=>$formatted_time
        );
        $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                return $response;
        }





public function getAdjustmentFeeGroupFeeTypeID(){
    $staff_record = $this->staff_model->get($this->customlib->getStaffID());
    $feeGroupName2 = "Adjustment Fee";
    $feeTypeName2 = "Adjustment Fee";
   
    $dataArray = [];
    $dataArray2 = [];
    $dataArray3 = [];
    $dataArray4 = [];

    $checkFeeGroup2 = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
    $checkFeeType2 = $this->feetype_model->getFeeTypeByName($feeTypeName2);
    if($checkFeeGroup2){
        $AdjustmentFeeGroupID = $checkFeeGroup2['id'];
    }
    else{
        $dataArray['name'] = $feeGroupName2;
        $dataArray['description'] = $feeGroupName2;
        $dataArray['type'] = "college";
        $AdjustmentFeeGroupID = $this->feegroup_model->add($dataArray);
    }
    if($checkFeeType2){
        $AdjustmentFeeTypeID = $checkFeeType2['id'];
    }
    else{
        $dataArray2['type'] = $feeTypeName2;
        $dataArray2['code'] = $feeTypeName2;
        $dataArray2['description'] = $feeTypeName2;
        $AdjustmentFeeTypeID = $this->feetype_model->add($dataArray2);
    }
    $checkFeeSessionGroup2 = $this->feesessiongroup_model->getByFeeGroupID($AdjustmentFeeGroupID);
    if($checkFeeSessionGroup2){
        $AdjustmentFeeSessionGroupID = $checkFeeSessionGroup2['id'];
    }
    else{
        $session                      = $this->setting_model->getCurrentSession();
        $dataArray3['fee_groups_id'] = $AdjustmentFeeGroupID;
        $dataArray3['session_id'] = $session;
        $AdjustmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
    }
    $checkFeeGroupFeeType2 = $this->feegrouptype_model->getByFeeSessionGroupID($AdjustmentFeeGroupID,$AdjustmentFeeTypeID,$AdjustmentFeeSessionGroupID);
    if($checkFeeGroupFeeType2){
        $dataArray4['id'] =$checkFeeGroupFeeType2['id'];
        $dataArray4['amount'] =  $given_amount;
        $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
        $AdjustmentFeeGroupFeeTypeID = $checkFeeGroupFeeType2['id'];
    }
    else{
        $session                      = $this->setting_model->getCurrentSession();
        $dataArray4['fee_session_group_id'] = $AdjustmentFeeSessionGroupID;
        $dataArray4['fee_groups_id'] = $AdjustmentFeeGroupID;
        $dataArray4['feetype_id'] = $AdjustmentFeeTypeID;
        $dataArray4['session_id'] = $session;
        $dataArray4['amount'] = $given_amount;
        $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
    }

    $AdjustmentFeeGroupFeeTypeID = (int)$AdjustmentFeeGroupFeeTypeID;
    $AdjustmentFeeSessionGroupID = (int)$AdjustmentFeeSessionGroupID;

    return $AdjustmentFeeGroupFeeTypeID;
}

        public function AddVoucherSingleAdjustment2($voucher_id= null,$netAmount = null,$given_amount=null,$student_session_id = null,$NewAdjustmentID = null,$receipt_no = null,$payment_mode = null,$payment_date = null,$payment_time = null,$AdAmount = null){
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $feeGroupName2 = "Adjustment Fee";
            $feeTypeName2 = "Adjustment Fee";
            $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
            $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);
         
            $dataArray = [];
            $dataArray2 = [];
            $dataArray3 = [];
            $dataArray4 = [];
   
            $checkFeeGroup2 = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
            $checkFeeType2 = $this->feetype_model->getFeeTypeByName($feeTypeName2);
            if($checkFeeGroup2){
                $AdjustmentFeeGroupID = $checkFeeGroup2['id'];
            }
            else{
                $dataArray['name'] = $feeGroupName2;
                $dataArray['description'] = $feeGroupName2;
                $dataArray['type'] = "college";
                $AdjustmentFeeGroupID = $this->feegroup_model->add($dataArray);
            }
            if($checkFeeType2){
                $AdjustmentFeeTypeID = $checkFeeType2['id'];
            }
            else{
                $dataArray2['type'] = $feeTypeName2;
                $dataArray2['code'] = $feeTypeName2;
                $dataArray2['description'] = $feeTypeName2;
                $AdjustmentFeeTypeID = $this->feetype_model->add($dataArray2);
            }
            $checkFeeSessionGroup2 = $this->feesessiongroup_model->getByFeeGroupID($AdjustmentFeeGroupID);
            if($checkFeeSessionGroup2){
                $AdjustmentFeeSessionGroupID = $checkFeeSessionGroup2['id'];
            }
            else{
                $session                      = $this->setting_model->getCurrentSession();
                $dataArray3['fee_groups_id'] = $AdjustmentFeeGroupID;
                $dataArray3['session_id'] = $session;
                $AdjustmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
            }
            $checkFeeGroupFeeType2 = $this->feegrouptype_model->getByFeeSessionGroupID($AdjustmentFeeGroupID,$AdjustmentFeeTypeID,$AdjustmentFeeSessionGroupID);
            if($checkFeeGroupFeeType2){
                $dataArray4['id'] =$checkFeeGroupFeeType2['id'];
                $dataArray4['amount'] =  $given_amount;
                $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);
                $AdjustmentFeeGroupFeeTypeID = $checkFeeGroupFeeType2['id'];
            }
            else{
                $session                      = $this->setting_model->getCurrentSession();
                $dataArray4['fee_session_group_id'] = $AdjustmentFeeSessionGroupID;
                $dataArray4['fee_groups_id'] = $AdjustmentFeeGroupID;
                $dataArray4['feetype_id'] = $AdjustmentFeeTypeID;
                $dataArray4['session_id'] = $session;
                $dataArray4['amount'] = $given_amount;
                $AdjustmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
            }
       
            $AdjustmentFeeGroupFeeTypeID = (int)$AdjustmentFeeGroupFeeTypeID;
            $AdjustmentFeeSessionGroupID = (int)$AdjustmentFeeSessionGroupID;

            $main_voucher_array = array(
                'id' => $voucher_id,
                'student_session_id' => $student_session_id,
                'adjustment_amount' => $given_amount,
                'has_adjustment' => 1,
                'has_adjustment_paid' => 1
           );
           $formatted_time = date('Y-m-d h:i:s');
      
           $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

        $formatted_time = date('Y-m-d h:i:s');
        // $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
        $voucher_item_array = array();
        $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$AdjustmentFeeSessionGroupID,
        'actual_amount' => $given_amount,'amount'=>$given_amount,
        'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$voucher_id,
        'has_adjustment'=>1,'adjustment_id'=>$NewAdjustmentID,
        'has_paid'=>1,'payment_time'=>$formatted_time));
        
        
        $voucher_item_array = array(
            'fee_voucher_id' => $voucher_id,
            'fee_groups_feetype_id' =>  $AdjustmentFeeGroupFeeTypeID,
            'fee_session_group_id' => $AdjustmentFeeSessionGroupID,
            'actual_amount' => $given_amount,
            // 'actual_after_initial_payment' => $actual_after_initial,
            'amount' => $given_amount,
            'discount' => 0.00,
            'student_fees_master_id' => $student_fees_master_id_2,
            'has_adjustment' => 1,
            'adjustment_id'=>$NewAdjustmentID,
            'has_paid'=>1,
            'payment_time'=>$formatted_time
       );
     
       $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                return $response;
        }


        public function add_student_voucher(){
            $voucher_id = $this->input->post('fee_voucher_id');
            $voucherDetail = $this->studentfeemaster_model->getVoucherDetailByID( $voucher_id);
            $voucher_serial_number = $voucherDetail['serial_number'];
            $receipt_no = $voucher_serial_number;
            $student_session_id = $this->input->post('voucher_student_session_id');
            $voucher_has_adjustment = $this->input->post('voucher_adjustment');
            $has_voucher_adjustment_paid = $this->input->post('voucher_adjustment_paid');
            $AdjustmentID = null;
            $voucher_adjustment_amount = $this->input->post('voucher_adjustment_amount');
            $voucher_net_amount = $this->input->post('voucher_net_amount');
            $given_payment_date = $this->input->post('payment_date');
         
            $collected_data = array();
            $payment_date = null;
            $staff_id = null;

            if($LastVoucherID ==  $voucher_id){
                $getDetail = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
                $t=$getDetail['total_paid_payment'] + $voucher_net_amount;
                if( $t < $getDetail['total_after_initial_payment']){
                    $t1 = (int)$getDetail['total_after_initial_payment'] - $t;
                    $voucher_net_amount = $voucher_net_amount+$t1;
                }
            }
          

            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session($voucher_id,$student_session_id);
            $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session_single($voucher_id,$student_session_id);
            if(!empty( $student_fee_master)){
             
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
            
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment + $voucher_net_amount;
                        }
                        else{
                            $sr_data['total_paid_payment'] = $voucher_net_amount;
                        }

                        if((int)$sr_data['total_paid_payment'] > (int)$vh->total_after_initial_payment){
                            $sr_data['total_paid_payment'] = $vh->total_after_initial_payment;
                            $sr_data['total_remaining_after_paid'] = 0.00;
                        }

                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                    
                        $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }


                $getCurrentVoucherAdjustmentEntries = $this->studentfeemaster_model->getCurrentVoucherAdjustmentEntries($voucher_id);
                $getCurrentStudentMasterAdjustmentEntries = $this->studentfeemaster_model->getCurrentStudentMasterAdjustmentEntries($voucher_id);
                if(!empty($getCurrentVoucherAdjustmentEntries)){
                    foreach ($getCurrentVoucherAdjustmentEntries as $key => $CurrentVoucherAdjustmentEntry) {
                        if($key == 0){
                            $ar_data = array();
                            $ar_data['id'] = $CurrentVoucherAdjustmentEntry['id'];
                            $ar_data['has_paid'] = 1;
                            $ar_data['payment_time'] = date('Y-m-d h:i:s');
                            $ar_data['payment_receipt_no'] = $receipt_no;
                            $ar_data['payment_mode'] = "Cash";
                            $ar_data['payment_time'] = date('Y-m-d h:i:s');
                            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                            $ar_data['payment_detail'] = "Rs:".(int)($voucher_net_amount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
                            . "(" . $staff_record['employee_id'] . ") <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: Cash";
                            $update = $this->studentfeemaster_model->update_voucher_item( $ar_data);
                                           
                        }
                        if($key == 1){
                            $AdjustmentID = $CurrentVoucherAdjustmentEntry['adjustment_id'];
                        }
                     
                    }
                }
                if(!empty($getCurrentStudentMasterAdjustmentEntries)){
                    foreach ($getCurrentStudentMasterAdjustmentEntries as $key => $CurrentStudentMasterAdjustmentEntry) {
                        if($key == 0){
                            $ar_data = array();
                            $ar_data['id'] = $CurrentStudentMasterAdjustmentEntry['id'];
                            $ar_data['has_paid'] = 1;
                            $ar_data['payment_time'] = date('Y-m-d h:i:s');
                         
                            $update = $this->studentfeemaster_model->update_student_master( $ar_data);
                           
                        }
                     
                    }
                }
                else{
                    $responseFull = $this->AddVoucherSingle($voucher_id,$voucher_net_amount,0.00,$student_session_id,$receipt_no,"Cash");
                    // print_r($getCurrentStudentMasterAdjustmentEntries);
                    // exit;
                }
                

                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $staff_id = $this->customlib->getStaffID();
             
                if($given_payment_date){
                    $payment_date = date('Y-m-d',strtotime($given_payment_date));
                    $payment_time = date('Y-m-d H:i:s a',strtotime($payment_date));
                }
                else{
                    $payment_time = date('Y-m-d H:i:s a');
                    $payment_date = date('Y-m-d');
                }
            
                $collected_by             = "Fee Challan is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time;
                $json_array               = array(
                    'amount'          => (int)$voucher_net_amount,
                    'date'            => $payment_date,
                    'amount_discount' => 0.00,
                    'amount_fine'     => 0.00,
                    'description'     => $collected_by,
                    'payment_mode'    => "Cash",
                    'total_amount'    => (int)$voucher_net_amount,
                    'receipt_no'      => $receipt_no,
                    'fee_finalize'    => 0,
                );
                $data_collect = array(
                    'student_fees_master_id' => $student_fee_master['student_fees_master_id'],
                    'fee_groups_feetype_id'  => $student_fee_master['fee_groups_feetype_id'],
                    'total_paid_amount'  => (int)$voucher_net_amount,
                    'amount_detail'          => $json_array,
                    'receipt_no'            => $receipt_no,
                    'voucher_id'            => $voucher_id,
                    /*'total_amount'          => $this->input->post('total_amount'),*/
                );
                $send_to        = $student_fee_master['guardian_phone'];
                $email          = $student_fee_master['guardian_email'];
                $parent_app_key = $student_fee_master['student_parent_key'];
                $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);
                // $mailsms_array  = $this->feegrouptype_model->getFeeGroupByID($data['fee_groups_feetype_id']);
                // $mailsms_array->invoice        = $inserted_id;
                // $mailsms_array->contact_no     = $send_to;
                // $mailsms_array->email          = $email;
                // $mailsms_array->parent_app_key = $parent_app_key;
                // $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);

                $voucher_id=$this->studentfeemaster_model->update_payment_status_of_challan($staff_id, $payment_date,$voucher_id);
             
                if($voucher_id){
                    // print_r($voucher_adjustment_amount);
                    // exit;
                    if($voucher_has_adjustment && $voucher_adjustment_amount > 0 && !$has_voucher_adjustment_paid){
                     
                        // $ov_data = array();
                        // $ov_data['id'] = $voucher_id;
                        // $ov_data['has_adjustment_forwarded'] = 1;
                        // $updateOldVoucher=$this->studentfeemaster_model->update_voucher($ov_data);
                        // $removeOldVoucherAdjustment1=$this->studentfeemaster_model->removeSingleAdjustmentFromStudentFeeMaster($voucher_id,$AdjustmentID);
                        // $removeOldVoucherAdjustment2=$this->studentfeemaster_model->removeSingleAdjustmentFromFeeVoucherItems($voucher_id,$AdjustmentID);
                        // $getNextUnpaidVoucher = $this->studentfeemaster_model->getNextUnpaidVoucher($voucher_id,$student_session_id);
                        
                        // $getNextUnpaidVoucher = $this->studentfeemaster_model->getNextUnpaidVoucher($voucher_id,$student_session_id);
                        // if($getNextUnpaidVoucher){

                        
                        //     $nextUnpaidVoucherID = $getNextUnpaidVoucher['id'];
                        //     $nextUnpaidVoucherOriginalAmount = $getNextUnpaidVoucher['total_amount'];
                       

                        //     $feeGroupName2 = "Adjustment Fee";
                        //     $feeTypeName2 = "Adjustment Fee";
                        //     $getArrearFeeGroupID = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
                        //     $ArrearFeeGroupID = $getArrearFeeGroupID['id'];
                        //     $getArrearFeeTypeID = $this->feetype_model->getFeeTypeByName($feeTypeName2);
                        //     $ArrearFeeTypeID = $getArrearFeeTypeID['id'];

                         

                       


                        //     $getArrearFeeSessionGroupID =  $this->feesessiongroup_model->getByFeeGroupID($ArrearFeeGroupID); 
                        //     if($getArrearFeeSessionGroupID){
                        //         $ArrearFeeSessionGroupID = $getArrearFeeSessionGroupID['id'];   
                        //     }
                        //     else{
                        //         $data1['fee_groups_id'] = $ArrearFeeGroupID;
                        //         $data1['session_id'] = $session;
                        //         $ArrearFeeSessionGroupID =  $this->feesessiongroup_model->addGroup($data1); 
                        //     }

                      

                           
                        //     $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->getByFeeSessionGroupID($ArrearFeeGroupID,$ArrearFeeTypeID,$ArrearFeeSessionGroupID); 
                        //     if($getArrearFeeGroupFeeTypeInfo){
                        //         $data2['id'] = $getArrearFeeGroupFeeTypeInfo['id'];
                        //         $data2['amount'] =  $voucher_adjustment_amount;
                        //         $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                        //         $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                        //         $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo['id'];
                        //     }
                        //     else{
                        //         $data2['fee_session_group_id'] = $ArrearFeeSessionGroupID;
                        //         $data2['fee_groups_id'] =  $ArrearFeeGroupID;
                        //         $data2['feetype_id'] =  $ArrearFeeTypeID;
                        //         $data2['session_id'] =  $session;
                        //         $data2['amount'] =  $voucher_adjustment_amount;
                        //         $data2['fine_type'] =  'none';
                        //         $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                        //         $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->get( $ArrearFeeGroupFeeTypeID); 
                        //         $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo->fee_session_group_id;
                        //         $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo->id;
                        //     } 
                          
                        //     $fee_group_amount =    $voucher_adjustment_amount;  
                        //      $TOTAL = $nextUnpaidVoucherOriginalAmount+$fee_group_amount;
                        //     $fine_type = $this->sch_setting_detail->fine_type;
                        //     $fine_value = $this->sch_setting_detail->fine_value;
                        //     if( $fine_type &&  $fine_value){
                        //         if($fine_type == "Absolute"){
                        //             $temp_net_fine = $fine_value;
                        //             $net_fine = number_format($temp_net_fine, 2, '.', '');
                        //         }
                        //         else{
                        //             $temp_1 = $fine_value/100;
                        //             $temp_net_fine =  $TOTAL * $temp_1;
                        //             $net_fine = number_format($temp_net_fine, 2, '.', '');
                        //         }
                        //    }
                        //    else{
                        //     $fine_type = "Percentage";
                        //     $fine_value = 1;
                        //     $temp_1 = $fine_value/100;
                        //     $temp_net_fine =  $TOTAL * $temp_1;
                        //     $net_fine = number_format($temp_net_fine, 2, '.', '');
                        //    }
                         
                  
                        //    $main_voucher_array = array(
                        //     'id' => $nextUnpaidVoucherID,
                        //     'student_session_id' => $student_session_id,
                        //     'total_amount' => $nextUnpaidVoucherOriginalAmount+$fee_group_amount,
                        //     'net_amount' => $nextUnpaidVoucherOriginalAmount+$fee_group_amount,
                        //     // 'total_amount' => $nextUnpaidVoucherOriginalAmount,
                        //     // 'net_amount' => $nextUnpaidVoucherOriginalAmount,
                        //     'has_previous_voucher_adjustment' => 1,
                        //     'has_previous_voucher_adjustment_amount' => $fee_group_amount,
                        //     // 'adjustment_amount' => $fee_group_amount,
                        //     'fine' => $net_fine,
                        //     );

                       
                        //         $formatted_time = date('Y-m-d h:i:s');
                        //         $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
                     
                        // }  
                    }


                    // redirect('studentfee/addfee/'.$student_session_id);
                    redirect('studentfee/addvoucher/'.$student_session_id);
                }
                else{
                    redirect('studentfee/addvoucher/'.$student_session_id);
                    // redirect('studentfee/addfee/'.$student_session_id);
                    // redirect('studentfee/collect_fee_voucher');
                }
             
            }
            redirect('studentfee/addvoucher/'.$student_session_id);
            // redirect('studentfee/addfee/'.$student_session_id);
            // redirect('studentfee/collect_fee_voucher');
          
        }





        public function collect_student_voucher_adjustment(){
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
            $session    = $this->setting_model->getCurrentSession();
            $voucher_id = $this->input->post('collect_fee_voucher_id');
            $voucher_item_id = $this->input->post('collect_fee_voucher_item_id');
            $voucher_item_adjustment_id = $this->input->post('collect_fee_voucher_item_adjustment_id');
            $voucher_item_student_master_id = $this->input->post('collect_fee_voucher_item_student_fee_master_id');
            $voucher_has_adjustment = $this->input->post('voucher_adjustment');
            $voucher_adjustment_amount = $this->input->post('voucher_adjustment_amount');
            $voucher_net_amount = $this->input->post('voucher_net_amount_2');
            $student_session_id = $this->input->post('collect_voucher_student_session_id');
            $voucher_serial_number = $this->input->post('collect_fee_voucher_serial_number');
        
            $given_payment_date = $this->input->post('collect_date');
            if($given_payment_date){
                $payment_date = date('Y-m-d',strtotime($given_payment_date));
                // $payment_time = date('Y-m-d H:i:s a',strtotime($payment_date));
                $payment_time = date('Y-m-d H:i:s a');
            }
            else{
                $payment_time = date('Y-m-d H:i:s a');
                $payment_date = date('Y-m-d');
            }
            $receipt_no = $this->input->post('collect_receipt_no');
            if($this->input->post('collect_receipt_no')){
                $receipt_no = $this->input->post('collect_receipt_no');
            }
            else{
                $receipt_no = $voucher_serial_number;
            }
            $total_voucher_adjustment_amount = $this->input->post('collect_amount');
            $payment_mode = $this->input->post('collect_payment_mode_fee');
            $aj_data = array();
            $aj_data['id'] = $voucher_item_adjustment_id;
            $aj_data['payment_mode'] = $payment_mode;
            $aj_data['payment_date'] = $payment_date;
            $aj_data['receipt_no'] = $receipt_no;
            $aj_data['updated_at'] = date('Y-m-d h:i:s');
            $aj_data_2 = "Rs:".$total_voucher_adjustment_amount." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
            . "(" . $staff_record['employee_id'] . ") At ".$payment_time." <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;
            $aj_data['payment_details'] = "Rs:".$total_voucher_adjustment_amount." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
            . "(" . $staff_record['employee_id'] . ") At ".$payment_time." <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;
            $updateAdjustment = $this->student_model->CreateAdjustmentEntry( $aj_data);

         
            $total_voucher_adjustment_discount = $this->input->post('collect_amount_discount');
         
            $description = $this->input->post('collect_description');
           
            $collected_data = array();
            $staff_id = null;
            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session($voucher_id,$student_session_id);
            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session3($voucher_id,$student_session_id,$voucher_item_student_master_id);
            $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session3_single($voucher_id,$student_session_id,$voucher_item_student_master_id);
       
            if(!empty( $student_fee_master)){
             
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
          
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment + $total_voucher_adjustment_amount;
                        }
                        else{
                            $sr_data['total_paid_payment'] = $total_voucher_adjustment_amount;
                        }
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }
             
                $getCurrentVoucherAdjustmentEntry = $this->studentfeemaster_model->getCurrentVoucherAdjustmentEntryByID($voucher_item_id);
                $getCurrentStudentMasterAdjustmentEntry = $this->studentfeemaster_model->getCurrentStudentMasterAdjustmentEntryByID($voucher_item_student_master_id);
                if(!empty($getCurrentVoucherAdjustmentEntry)){
                   
                    $ar_data = array();
                    $ar_data['id'] =$getCurrentVoucherAdjustmentEntry['id'];
                    $ar_data['has_paid'] = 1;
                    $ar_data['payment_time'] = date('Y-m-d h:i:s');
                    $ar_data['payment_receipt_no'] = $receipt_no;
                    $ar_data['payment_mode'] = $payment_mode;
                    $ar_data['payment_detail'] = $aj_data_2;

                  
                    $update = $this->studentfeemaster_model->update_voucher_item( $ar_data);
                }
                if(!empty($getCurrentStudentMasterAdjustmentEntry)){
                  
                    $ar_data = array();
                    $ar_data['id'] = $getCurrentStudentMasterAdjustmentEntry['id'];
                    $ar_data['has_paid'] = 1;
                    $ar_data['payment_time'] = date('Y-m-d h:i:s');
                    $update = $this->studentfeemaster_model->update_student_master( $ar_data);
                  
                }
             

                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $staff_id = $this->customlib->getStaffID();
      

                $collected_by             = "Fee Voucher Adjustment is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time;
            
                $json_array               = array(
                    'amount'          => (int)$total_voucher_adjustment_amount,
                    'date'            => $payment_date,
                    'amount_discount' => 0.00,
                    'amount_fine'     => 0.00,
                    'description'     => $this->input->post('description') . $collected_by,
                    'payment_mode'    => $payment_mode,
                    'total_amount'    => (int)$total_voucher_adjustment_amount,
                    'receipt_no'      => $receipt_no,
                    'fee_finalize'    => 0,
                );
                $data_collect = array(
                    'student_fees_master_id' => $student_fee_master['student_fees_master_id'],
                    'fee_groups_feetype_id'  => $student_fee_master['fee_groups_feetype_id'],
                    'total_paid_amount'  => (int)$total_voucher_adjustment_amount,
                    'amount_detail'          => $json_array,
                    'receipt_no'            => $receipt_no,
                    'voucher_id'            => $voucher_id,
                    
                    'is_voucher_adjustment'            => 1,
                    'adjustment_id'            => $voucher_item_adjustment_id,
                );
              
                $send_to        = $student_fee_master['guardian_phone'];
                $email          = $student_fee_master['guardian_email'];
                $parent_app_key = $student_fee_master['student_parent_key'];
                $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);
              
             

                $getCurrentVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
                if(!empty($getCurrentVoucherDetail)){
                    $u_data = array();
                    $u_data['id'] = $getCurrentVoucherDetail['id'];
                    $u_data['has_adjustment_paid'] = 1;
                    $updateV = $this->studentfeemaster_model->update_voucher( $u_data);
                }
         
             
            }
            redirect('studentfee/addvoucher/'.$student_session_id);
           
          
        }






        public function collect_student_voucher_adjustment_2(){
         
            $session    = $this->setting_model->getCurrentSession();
            $voucher_id = $this->input->post('collect_fee_voucher_id');
            $voucher_item_id = $this->input->post('collect_fee_voucher_item_id');
            $voucher_item_adjustment_id = $this->input->post('collect_fee_voucher_item_adjustment_id');
            $voucher_item_student_master_id = $this->input->post('collect_fee_voucher_item_student_fee_master_id');
            $voucher_has_adjustment = $this->input->post('voucher_adjustment');
            $voucher_adjustment_amount = $this->input->post('voucher_adjustment_amount');
            $voucher_net_amount = $this->input->post('voucher_net_amount_2');
            $student_session_id = $this->input->post('collect_voucher_student_session_id');
            $voucher_serial_number = $this->input->post('collect_fee_voucher_serial_number');
        
            $given_payment_date = $this->input->post('collect_date');
            if($given_payment_date){
                $payment_date = date('Y-m-d',strtotime($given_payment_date));
                // $payment_time = date('Y-m-d H:i:s a',strtotime($payment_date));
                $payment_time = date('Y-m-d H:i:s a');
            }
            else{
                $payment_time = date('Y-m-d H:i:s a');
                $payment_date = date('Y-m-d');
            }
            $receipt_no = $this->input->post('collect_receipt_no');
            if($this->input->post('collect_receipt_no')){
                $receipt_no = $this->input->post('collect_receipt_no');
            }
            else{
                $receipt_no = $voucher_serial_number;
            }
            $payment_mode = $this->input->post('collect_payment_mode_fee');
            $total_voucher_adjustment_amount = $this->input->post('collect_amount');
            $aj_data = array();
            $aj_data['id'] = $voucher_item_adjustment_id;
            $aj_data['payment_mode'] = $payment_mode;
            $aj_data['payment_date'] = $payment_date;
            $aj_data['receipt_no'] = $receipt_no;
            $aj_data['updated_at'] = date('Y-m-d h:i:s');
            $aj_data_2 = "Rs:".(int)($total_voucher_adjustment_amount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
            . "(" . $staff_record['employee_id'] . ") At ".$payment_time." <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;
            $aj_data['payment_details'] = "Rs:".(int)($total_voucher_adjustment_amount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
            . "(" . $staff_record['employee_id'] . ") At ".$payment_time." <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;
            $updateAdjustment = $this->student_model->CreateAdjustmentEntry( $aj_data);

     
            $total_voucher_adjustment_discount = $this->input->post('collect_amount_discount');
         
            $description = $this->input->post('collect_description');
           
            $collected_data = array();
            $staff_id = null;
            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session($voucher_id,$student_session_id);
            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session3($voucher_id,$student_session_id,$voucher_item_student_master_id);
            $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session3_single($voucher_id,$student_session_id,$voucher_item_student_master_id);
       
            if(!empty( $student_fee_master)){
             
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
          
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment + $total_voucher_adjustment_amount;
                        }
                        else{
                            $sr_data['total_paid_payment'] = $total_voucher_adjustment_amount;
                        }
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }
             
                $getCurrentVoucherAdjustmentEntry = $this->studentfeemaster_model->getCurrentVoucherAdjustmentEntryByID($voucher_item_id);
                $getCurrentStudentMasterAdjustmentEntry = $this->studentfeemaster_model->getCurrentStudentMasterAdjustmentEntryByID($voucher_item_student_master_id);
                if(!empty($getCurrentVoucherAdjustmentEntry)){
                   
                    $ar_data = array();
                    $ar_data['id'] =$getCurrentVoucherAdjustmentEntry['id'];
                    $ar_data['has_paid'] = 1;
                    $ar_data['payment_time'] = date('Y-m-d h:i:s');
                    $ar_data['payment_receipt_no'] = $receipt_no;
                    $ar_data['payment_mode'] = $payment_mode;
                    $ar_data['payment_detail'] = $aj_data_2;

                
                    $update = $this->studentfeemaster_model->update_voucher_item( $ar_data);
                }
                if(!empty($getCurrentStudentMasterAdjustmentEntry)){
                  
                    $ar_data = array();
                    $ar_data['id'] = $getCurrentStudentMasterAdjustmentEntry['id'];
                    $ar_data['has_paid'] = 1;
                    $ar_data['payment_time'] = date('Y-m-d h:i:s');
                    $update = $this->studentfeemaster_model->update_student_master( $ar_data);
                  
                }
             

                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $staff_id = $this->customlib->getStaffID();
           
                $collected_by             = "Fee Voucher Adjustment is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time;
            
                $json_array               = array(
                    'amount'          => (int)$total_voucher_adjustment_amount,
                    'date'            => $payment_date,
                    'amount_discount' => 0.00,
                    'amount_fine'     => 0.00,
                    'description'     => $this->input->post('description') . $collected_by,
                    'payment_mode'    => $payment_mode,
                    'total_amount'    => (int)$total_voucher_adjustment_amount,
                    'receipt_no'      => $receipt_no,
                    'fee_finalize'    => 0,
                );
                $data_collect = array(
                    'student_fees_master_id' => $student_fee_master['student_fees_master_id'],
                    'fee_groups_feetype_id'  => $student_fee_master['fee_groups_feetype_id'],
                    'total_paid_amount'  => (int)$total_voucher_adjustment_amount,
                    'amount_detail'          => $json_array,
                    'receipt_no'            => $receipt_no,
                    'voucher_id'            => $voucher_id,
                    'is_voucher_adjustment'            => 1,
                    'adjustment_id'            => $voucher_item_adjustment_id,
                );
              
                $send_to        = $student_fee_master['guardian_phone'];
                $email          = $student_fee_master['guardian_email'];
                $parent_app_key = $student_fee_master['student_parent_key'];
                $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);
              
             


                $getCurrentVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
                if(!empty($getCurrentVoucherDetail)){
                    $u_data = array();
                    $u_data['id'] = $getCurrentVoucherDetail['id'];
                    $u_data['has_adjustment_paid'] = 1;
                    $updateV = $this->studentfeemaster_model->update_voucher( $u_data);
                }
         
             
            }
            redirect('studentfee/addvoucher/'.$student_session_id);
           
          
        }






        
        public function collect_student_voucher_adjustment_onetime(){
            $session    = $this->setting_model->getCurrentSession();
            $voucher_id = $this->input->post('collect_fee_voucher_id');
            $voucher_item_id = $this->input->post('collect_fee_voucher_item_id');
            $voucher_item_adjustment_id = $this->input->post('collect_fee_voucher_item_adjustment_id');
            $voucher_item_student_master_id = $this->input->post('collect_fee_voucher_item_student_fee_master_id');
            $voucher_has_adjustment = $this->input->post('voucher_adjustment');
            $voucher_adjustment_amount = $this->input->post('voucher_adjustment_amount');
            $voucher_has_previous_adjustment = $this->input->post('voucher_previous_adjustment');
            $voucher_previous_adjustment_amount = $this->input->post('voucher_previous_adjustment_amount');
            $voucher_net_amount = $this->input->post('voucher_net_amount_2');
            $student_session_id = $this->input->post('collect_voucher_student_session_id');
            $voucher_serial_number = $this->input->post('collect_fee_voucher_serial_number');
        
          
            $given_payment_date = $this->input->post('collect_date');
            if($given_payment_date){
                $payment_date = date('Y-m-d',strtotime($given_payment_date));
                // $payment_time = date('Y-m-d H:i:s a',strtotime($payment_date));
                $payment_time = date('Y-m-d H:i:s a');
            }
            else{
                $payment_time = date('Y-m-d H:i:s a');
                $payment_date = date('Y-m-d');
            }
            $receipt_no = $this->input->post('collect_receipt_no');
            if($this->input->post('collect_receipt_no')){
                $receipt_no = $this->input->post('collect_receipt_no');
            }
            else{
                $receipt_no = $voucher_serial_number;
            }
            $total_voucher_adjustment_amount = $this->input->post('collect_amount');
            $payment_mode = $this->input->post('collect_payment_mode_fee');
            $aj_data = array();
            $aj_data['id'] = $voucher_item_adjustment_id;
            $aj_data['payment_mode'] = $payment_mode;
            $aj_data['payment_date'] = $payment_date;
            $aj_data['receipt_no'] = $receipt_no;
            $aj_data['updated_at'] = date('Y-m-d h:i:s');
            $aj_data['payment_details'] = "Rs:".(int)($total_voucher_adjustment_amount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
            . "(" . $staff_record['employee_id'] . ") At ".$payment_time." <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;

         

            $updateAdjustment = $this->student_model->CreateAdjustmentEntry( $aj_data);

         
            $total_voucher_adjustment_discount = $this->input->post('collect_amount_discount');
         
            $description = $this->input->post('collect_description');
           
            $collected_data = array();
            $staff_id = null;
            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session($voucher_id,$student_session_id);
            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session3($voucher_id,$student_session_id,$voucher_item_student_master_id);
            $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session3_single($voucher_id,$student_session_id,$voucher_item_student_master_id);
          
            if(!empty( $student_fee_master)){
             
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
          
                if(!empty($getStudentVouchers)){
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment + $total_voucher_adjustment_amount;
                        }
                        else{
                            $sr_data['total_paid_payment'] = $total_voucher_adjustment_amount;
                        }
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                      
                        $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }
             
                $getCurrentVoucherAdjustmentEntry = $this->studentfeemaster_model->getCurrentVoucherAdjustmentEntryByID($voucher_item_id);
                $getCurrentStudentMasterAdjustmentEntry = $this->studentfeemaster_model->getCurrentStudentMasterAdjustmentEntryByID($voucher_item_student_master_id);
              
                if(!empty($getCurrentVoucherAdjustmentEntry)){
                   
                    $ar_data = array();
                    $ar_data['id'] =$getCurrentVoucherAdjustmentEntry['id'];
                    $ar_data['has_paid'] = 1;
                    $ar_data['payment_time'] = date('Y-m-d h:i:s');
                    $update = $this->studentfeemaster_model->update_voucher_item( $ar_data);
                }
                if(!empty($getCurrentStudentMasterAdjustmentEntry)){
                  
                    $ar_data = array();
                    $ar_data['id'] = $getCurrentStudentMasterAdjustmentEntry['id'];
                    $ar_data['has_paid'] = 1;
                    $ar_data['payment_time'] = date('Y-m-d h:i:s');
                    $update = $this->studentfeemaster_model->update_student_master( $ar_data);
                  
                }
             

                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $staff_id = $this->customlib->getStaffID();
            
                $collected_by             = "Fee Voucher Adjustment is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time;
            
                $json_array               = array(
                    'amount'          =>  (int)$total_voucher_adjustment_amount,
                    'date'            => $payment_date,
                    'amount_discount' => 0.00,
                    'amount_fine'     => 0.00,
                    'description'     => $this->input->post('description') . $collected_by,
                    'payment_mode'    => $payment_mode,
                    'total_amount'    => (int)$total_voucher_adjustment_amount,
                    'receipt_no'      => $receipt_no,
                    'fee_finalize'    => 0,
                );
                $data_collect = array(
                    'student_fees_master_id' => $student_fee_master['student_fees_master_id'],
                    'fee_groups_feetype_id'  => $student_fee_master['fee_groups_feetype_id'],
                    'total_paid_amount'  => (int)$total_voucher_adjustment_amount,
                    'amount_detail'          => $json_array,
                    'receipt_no'            => $receipt_no,
                    'voucher_id'            => $voucher_id,
                    'is_voucher_adjustment'            => 1,
                    'adjustment_id'            => $voucher_item_adjustment_id,
                    /*'total_amount'          => $this->input->post('total_amount'),*/
                );
              
                $send_to        = $student_fee_master['guardian_phone'];
                $email          = $student_fee_master['guardian_email'];
                $parent_app_key = $student_fee_master['student_parent_key'];
                $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);
            

                $getCurrentVoucherDetail = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
              
                if(!empty($getCurrentVoucherDetail)){
                    $u_data = array();
                    $u_data['id'] = $getCurrentVoucherDetail['id'];
                    $u_data['has_previous_voucher_adjustment_paid'] = 1;
                    $updateV = $this->studentfeemaster_model->update_voucher( $u_data);
                }
         
             
            }
            redirect('studentfee/addvoucher/'.$student_session_id);
           
          
        }




public function forward_adjustment(){

    $voucher_id = $this->input->post('fee_voucher_id');
    $voucher_is_paid = $this->input->post('fee_voucher_is_paid');
    $has_voucher_adjustment_paid = $this->input->post('voucher_has_adjustment_paid');
    $voucher_item_id = $this->input->post('fee_voucher_item_id');
    $voucher_adjustment_amount = $this->input->post('fee_voucher_item_amount');
    $AdjustmentID = $this->input->post('fee_voucher_item_adjustment_id');
    $voucher_item_master_id = $this->input->post('fee_voucher_item_master_id');
    $student_session_id = $this->input->post('student_session_id');
    $fine_type = $this->sch_setting_detail->fine_type;
    $fine_value = $this->sch_setting_detail->fine_value;
  

    if($voucher_id && $voucher_is_paid && !$has_voucher_adjustment_paid){

        $getNextUnpaidVoucher = $this->studentfeemaster_model->getNextUnpaidVoucher($voucher_id,$student_session_id);
        if($getNextUnpaidVoucher){
            $nextUnpaidVoucherID = $getNextUnpaidVoucher['id'];
            $nextUnpaidVoucherOriginalAmount = $getNextUnpaidVoucher['total_amount'];
         
            $feeGroupName2 = "Adjustment Fee";
            $feeTypeName2 = "Adjustment Fee";
            $getArrearFeeGroupID = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
            $ArrearFeeGroupID = $getArrearFeeGroupID['id'];
            $getArrearFeeTypeID = $this->feetype_model->getFeeTypeByName($feeTypeName2);
            $ArrearFeeTypeID = $getArrearFeeTypeID['id'];

            $getArrearFeeSessionGroupID =  $this->feesessiongroup_model->getByFeeGroupID($ArrearFeeGroupID); 
            if($getArrearFeeSessionGroupID){
                $ArrearFeeSessionGroupID = $getArrearFeeSessionGroupID['id'];   
            }
            else{
                $data1['fee_groups_id'] = $ArrearFeeGroupID;
                $data1['session_id'] = $session;
                $ArrearFeeSessionGroupID =  $this->feesessiongroup_model->addGroup($data1); 
            }

            $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->getByFeeSessionGroupID($ArrearFeeGroupID,$ArrearFeeTypeID,$ArrearFeeSessionGroupID); 
            if($getArrearFeeGroupFeeTypeInfo){
                $data2['id'] = $getArrearFeeGroupFeeTypeInfo['id'];
                $data2['amount'] =  $voucher_adjustment_amount;
                $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo['id'];
            }
            else{
                $data2['fee_session_group_id'] = $ArrearFeeSessionGroupID;
                $data2['fee_groups_id'] =  $ArrearFeeGroupID;
                $data2['feetype_id'] =  $ArrearFeeTypeID;
                $data2['session_id'] =  $session;
                $data2['amount'] =  $voucher_adjustment_amount;
                $data2['fine_type'] =  'none';
                $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->get( $ArrearFeeGroupFeeTypeID); 
                $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo->fee_session_group_id;
                $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo->id;
            }   
        

            $feeGroupName1 = "Installment Fee";
            $feeTypeName1 = "Installment Fee";
            $checkFeeGroup1 = $this->feegroup_model->checkFeeGroupByName($feeGroupName1);
            $checkFeeType1 = $this->feetype_model->getFeeTypeByName($feeTypeName1);
         
            if($checkFeeGroup1){
             $InstalmentFeeGroupID = $checkFeeGroup1['id'];
         }
         else{
             $dataArray['name'] = $feeGroupName1;
             $dataArray['description'] = $feeGroupName1;
             $dataArray['type'] = "college";
             $InstalmentFeeGroupID = $this->feegroup_model->add($dataArray);
         }
         if($checkFeeType1){
             $InstalmentFeeTypeID = $checkFeeType1['id'];
         }
         else{
             $dataArray2['type'] = $feeTypeName1;
             $dataArray2['code'] = $feeTypeName1;
             $dataArray2['description'] = $feeTypeName1;
             $InstalmentFeeTypeID = $this->feetype_model->add($dataArray2);
         }
         $checkFeeSessionGroup1 = $this->feesessiongroup_model->getByFeeGroupID($InstalmentFeeGroupID);
         if($checkFeeSessionGroup1){
             $InstalmentFeeSessionGroupID = $checkFeeSessionGroup1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray3['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray3['session_id'] = $session;
             $InstalmentFeeSessionGroupID = $this->feesessiongroup_model->addGroup($dataArray3);  
         }
         $checkFeeGroupFeeType1 = $this->feegrouptype_model->getByFeeSessionGroupID($InstalmentFeeGroupID,$InstalmentFeeTypeID,$InstalmentFeeSessionGroupID);
         if($checkFeeGroupFeeType1){
             $InstalmentFeeGroupFeeTypeID = $checkFeeGroupFeeType1['id'];
         }
         else{
             $session                      = $this->setting_model->getCurrentSession();
             $dataArray4['fee_session_group_id'] = $InstalmentFeeSessionGroupID;
             $dataArray4['fee_groups_id'] = $InstalmentFeeGroupID;
             $dataArray4['feetype_id'] = $InstalmentFeeTypeID;
             $dataArray4['session_id'] = $session;
             $dataArray4['amount'] = $netAmount;
             $InstalmentFeeGroupFeeTypeID = $this->feegrouptype_model->add($dataArray4);   
         }
        
         $InstalmentFeeGroupFeeTypeID = (int)$InstalmentFeeGroupFeeTypeID;
         $InstalmentFeeSessionGroupID = (int)$InstalmentFeeSessionGroupID;

            $fee_group_amount =    $voucher_adjustment_amount;  
             $TOTAL = $nextUnpaidVoucherOriginalAmount+$fee_group_amount;
           
     
            $fine_type = $this->sch_setting_detail->fine_type;
            $fine_value = $this->sch_setting_detail->fine_value;
            if( $fine_type &&  $fine_value){
                if($fine_type == "Absolute"){
                    $temp_net_fine = $fine_value;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
                else{
                    $temp_1 = $fine_value/100;
                    $temp_net_fine =  $nextUnpaidVoucherOriginalAmount * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
           }
           else{
            $fine_type = "Percentage";
            $fine_value = 1;
            $temp_1 = $fine_value/100;
            $temp_net_fine =  $nextUnpaidVoucherOriginalAmount * $temp_1;
            $net_fine = number_format($temp_net_fine, 2, '.', '');
           }
         
            $main_voucher_array = array(
                'id' => $nextUnpaidVoucherID,
                'student_session_id' => $student_session_id,
                'total_amount' => $nextUnpaidVoucherOriginalAmount,
                'net_amount' => $nextUnpaidVoucherOriginalAmount,
                'has_adjustment' => 1,
                'adjustment_amount' => $fee_group_amount,
                'fine' => $net_fine,
                // 'total_amount' => $nextUnpaidVoucherOriginalAmount,
                // 'net_amount' => $nextUnpaidVoucherOriginalAmount,
                // 'has_previous_voucher_adjustment' => 1,
                // 'has_previous_voucher_adjustment_amount' => $fee_group_amount,
           
           );
     
        
   
        $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
        $formatted_time = date('Y-m-d h:i:s');

        $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$InstalmentFeeSessionGroupID,
        'actual_amount' => $nextUnpaidVoucherOriginalAmount,'amount'=>$nextUnpaidVoucherOriginalAmount,
        'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$nextUnpaidVoucherID,
        'has_adjustment'=>1,
    'has_paid'=>0,'payment_time'=>$formatted_time));

    
        $voucher_item_array = array(
            'fee_voucher_id' => $nextUnpaidVoucherID,
            'fee_groups_feetype_id' =>  $InstalmentFeeGroupFeeTypeID,
            'fee_session_group_id' => $InstalmentFeeSessionGroupID,
            'actual_amount' => $nextUnpaidVoucherOriginalAmount,
            // 'actual_after_initial_payment' => $actual_after_initial,
            'amount' => $nextUnpaidVoucherOriginalAmount,
            'discount' => 0.00,
            'student_fees_master_id' => $student_fees_master_id,
            'has_adjustment' => 1,
    'has_paid'=>0,
    'payment_time'=>$formatted_time
       );
       $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);

       $voucher_item_array = array();

         $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID2(array('fee_session_group_id'=>$stored_fee_session_group_id,
         'actual_amount' => $fee_group_amount,'amount'=>$fee_group_amount,
         'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$nextUnpaidVoucherID,
         'has_adjustment'=>1,
         'adjustment_id'=>$AdjustmentID,
     'has_paid'=>0,'payment_time'=>$formatted_time));


         $voucher_item_array = array(
             'fee_voucher_id' => $nextUnpaidVoucherID,
             'fee_groups_feetype_id' =>  $stored_fee_groups_feetype_id,
             'fee_session_group_id' => $stored_fee_session_group_id,
             'actual_amount' => $fee_group_amount,
             // 'actual_after_initial_payment' => $actual_after_initial,
             'amount' => $fee_group_amount,
             'discount' => 0.00,
             'student_fees_master_id' => $student_fees_master_id_2,
             'has_adjustment' => 1,
             'adjustment_id'=>$AdjustmentID,
             'has_paid' => 0,
     'payment_time'=>$formatted_time
        );
        $response_2 = $this->student_model->CreateFeeVoucherItem($voucher_item_array);

        $voucher_array = array();
        $voucher_array[] = $nextUnpaidVoucherID;
        $aj1_data = array();
        $aj1_data['id'] = $AdjustmentID;
        $aj1_data['vouchers'] = json_encode( $voucher_array);
        $updateAdjustment1 = $this->student_model->CreateAdjustmentEntry( $aj1_data);

            $ov_data = array();
            $ov_data['id'] = $voucher_id;
            $ov_data['has_adjustment'] = 0;
            $ov_data['adjustment_amount'] = null;
            $ov_data['has_adjustment_paid'] = 0;
            $ov_data['has_adjustment_forwarded'] = 0;
            $ov_data['linked_adjustment_id'] = null;
            $updateOldVoucher=$this->studentfeemaster_model->update_voucher($ov_data);
            $removeOldVoucherAdjustment1=$this->studentfeemaster_model->removeSingleAdjustmentFromStudentFeeMaster($voucher_id,$AdjustmentID);
            $removeOldVoucherAdjustment2=$this->studentfeemaster_model->removeSingleAdjustmentFromFeeVoucherItems($voucher_id,$AdjustmentID);

            if( $response || $response_2){
                $array = array('status' => 'success','student_session_id'=> $student_session_id, 'error' => '', 'message' => "Adjustment Forwarded Successfully!");
                echo json_encode($array);
              }
              else{
                    $array = array('status' => 'fail','student_session_id'=> $student_session_id, 'error' => '', 'message' => "SomeThing Went Wrong.");
                    echo json_encode($array);
              }

        }  
    }
 
}

        public function collect_student_voucher(){
          
           

            $session    = $this->setting_model->getCurrentSession();
            $voucher_id = $this->input->post('collect_fee_voucher_id');
            $voucher_has_adjustment = $this->input->post('voucher_adjustment');
            $voucher_adjustment_amount = $this->input->post('voucher_adjustment_amount');
            $has_voucher_adjustment_paid = $this->input->post('voucher_adjustment_paid');
            $voucher_net_amount = $this->input->post('voucher_net_amount_2');
            $student_session_id = $this->input->post('collect_voucher_student_session_id');
            $getLastVoucherID = $this->studentfeemaster_model->getStudentLastVoucher($student_session_id);
            $LastVoucherID =  $getLastVoucherID['id'];
            $AdjustmentID = null;
           
           
            $voucher_serial_number = $this->input->post('collect_fee_voucher_serial_number');
         
            $given_payment_date = $this->input->post('collect_date');
            if($given_payment_date){
                $payment_date = date('Y-m-d',strtotime($given_payment_date));
                // $payment_time = date('Y-m-d H:i:s a',strtotime($payment_date));
                $payment_time = date('Y-m-d H:i:s a');
            }
            else{
                $payment_time = date('Y-m-d H:i:s a');
                $payment_date = date('Y-m-d');
            }
            $receipt_no = $this->input->post('collect_receipt_no');
            if($this->input->post('collect_receipt_no')){
                $receipt_no = $this->input->post('collect_receipt_no');
            }
            else{
                $receipt_no = $voucher_serial_number;
            }
         
            $total_voucher_amount = $this->input->post('collect_amount');
          
            $total_voucher_discount = $this->input->post('collect_amount_discount');
            $payment_mode = $this->input->post('collect_payment_mode_fee');
            $description = $this->input->post('collect_description');
       
            if($LastVoucherID ==  $voucher_id){
                $getDetail = $this->studentfeemaster_model->getVoucherDetailByID($voucher_id);
                $t=$getDetail['total_paid_payment'] + $total_voucher_amount;
                if( $t < $getDetail['total_after_initial_payment']){
                    $t1 = (int)$getDetail['total_after_initial_payment'] - $t;
                    $total_voucher_amount = $total_voucher_amount+$t1;
                }
            }
         
           
            $collected_data = array();
            $staff_id = null;
          
            // $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session($voucher_id,$student_session_id);
            $student_fee_master = $this->studentfeemaster_model->get_student_feemasterid_from_voucher_and_session_single($voucher_id,$student_session_id);
         
            if(!empty( $student_fee_master)){
                $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
              
                if(!empty($getStudentVouchers)){
                 
                    foreach ($getStudentVouchers as $key => $vh) {
                        $sr_data = array();
                        $sr_data['id'] = $vh->id;
                       
                        if($vh->total_paid_payment!= null){
                            $sr_data['total_paid_payment'] = $vh->total_paid_payment + $total_voucher_amount;
                        }
                        else{
                            $sr_data['total_paid_payment'] = $total_voucher_amount;
                        }
                        
                      
                        if((int)$sr_data['total_paid_payment'] > (int)$vh->total_after_initial_payment){
                            $sr_data['total_paid_payment'] = $vh->total_after_initial_payment;
                            $sr_data['total_remaining_after_paid'] = 0.00;
                        }
                    
                      
                        $sr_data['total_remaining_after_paid'] = $vh->total_after_initial_payment - $sr_data['total_paid_payment'];
                        $sr_data['total_remaining_after_paid'] = number_format($sr_data['total_remaining_after_paid'],2,'.','');
                        $sr_data['total_paid_payment'] = number_format($sr_data['total_paid_payment'],2,'.','');
                    //    print_r($sr_data);
                    //     exit;
                        $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                    }
                  
                }
             
                $getCurrentVoucherAdjustmentEntries = $this->studentfeemaster_model->getCurrentVoucherAdjustmentEntries($voucher_id);
                $getCurrentStudentMasterAdjustmentEntries = $this->studentfeemaster_model->getCurrentStudentMasterAdjustmentEntries($voucher_id);
         
                if(!empty($getCurrentVoucherAdjustmentEntries)){
                    foreach ($getCurrentVoucherAdjustmentEntries as $key => $CurrentVoucherAdjustmentEntry) {
                        if($key == 0){
                            $ar_data = array();
                            $ar_data['id'] = $CurrentVoucherAdjustmentEntry['id'];
                            $ar_data['has_paid'] = 1;
                            $ar_data['payment_receipt_no'] = $receipt_no;
                            $ar_data['payment_mode'] = $payment_mode;
                            $ar_data['payment_time'] = date('Y-m-d h:i:s');
                            $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                            $ar_data['payment_detail'] = "Rs:".(int)($total_voucher_amount)." Collected And Mark As Paid<br> By: " . $this->customlib->getAdminSessionUserName() 
                            . "(" . $staff_record['employee_id'] . ") <br>With Receipt No: ".$receipt_no." <br>And Payment Mode: ".$payment_mode;
                            $update = $this->studentfeemaster_model->update_voucher_item( $ar_data);
                           
                        }
                        if($key == 1){
                            $AdjustmentID = $CurrentVoucherAdjustmentEntry['adjustment_id'];
                        }
                     
                    }
                }
                if(!empty($getCurrentStudentMasterAdjustmentEntries)){
                    foreach ($getCurrentStudentMasterAdjustmentEntries as $key => $CurrentStudentMasterAdjustmentEntry) {
                        if($key == 0){
                            $ar_data = array();
                            $ar_data['id'] = $CurrentStudentMasterAdjustmentEntry['id'];
                            $ar_data['has_paid'] = 1;
                            $ar_data['payment_time'] = date('Y-m-d h:i:s');
                         
                            $update = $this->studentfeemaster_model->update_student_master( $ar_data);
                           
                        }
                     
                    }
                }
                else{
                    $responseFull = $this->AddVoucherSingle($voucher_id,$total_voucher_amount,0.00,$student_session_id,$receipt_no,$payment_mode);
                    // print_r($getCurrentStudentMasterAdjustmentEntries);
                    // exit;
                }
             
                

                $staff_record = $this->staff_model->get($this->customlib->getStaffID());
                $staff_id = $this->customlib->getStaffID();
            
                $collected_by             = "Fee Voucher is Collected And Mark As Paid By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ") At ".$payment_time;
                $json_array               = array(
                    'amount'          => (int)$total_voucher_amount,
                    'date'            => $payment_date,
                    'amount_discount' => 0.00,
                    'amount_fine'     => 0.00,
                    'description'     => $collected_by,
                    'payment_mode'    => $payment_mode,
                    'total_amount'    => (int)$total_voucher_amount,
                    'receipt_no'      => $receipt_no,
                    'fee_finalize'    => 0,
                );
                $data_collect = array(
                    'student_fees_master_id' => $student_fee_master['student_fees_master_id'],
                    'fee_groups_feetype_id'  => $student_fee_master['fee_groups_feetype_id'],
                    'total_paid_amount'  => (int)$total_voucher_amount,
                    'amount_detail'          => $json_array,
                    'receipt_no'            => $receipt_no,
                    'voucher_id'            => $voucher_id,
                );
                $send_to        = $student_fee_master['guardian_phone'];
                $email          = $student_fee_master['guardian_email'];
                $parent_app_key = $student_fee_master['student_parent_key'];
                $inserted_id    = $this->studentfeemaster_model->fee_deposit($data_collect, $send_to);

                $voucher_id=$this->studentfeemaster_model->update_payment_status_of_challan($staff_id, $payment_date,$voucher_id);
         
                if($voucher_id){
                    // if($voucher_has_adjustment && $voucher_adjustment_amount > 0){
                    if($voucher_has_adjustment && $voucher_adjustment_amount > 0 && !$has_voucher_adjustment_paid){

                        // $ov_data = array();
                        // $ov_data['id'] = $voucher_id;
                        // $ov_data['has_adjustment_forwarded'] = 1;
                        // $updateOldVoucher=$this->studentfeemaster_model->update_voucher($ov_data);
                        // $removeOldVoucherAdjustment1=$this->studentfeemaster_model->removeSingleAdjustmentFromStudentFeeMaster($voucher_id,$AdjustmentID);
                        // $removeOldVoucherAdjustment2=$this->studentfeemaster_model->removeSingleAdjustmentFromFeeVoucherItems($voucher_id,$AdjustmentID);
                        // $getNextUnpaidVoucher = $this->studentfeemaster_model->getNextUnpaidVoucher($voucher_id,$student_session_id);

                        // if($getNextUnpaidVoucher){
                        //     $nextUnpaidVoucherID = $getNextUnpaidVoucher['id'];
                        //     $nextUnpaidVoucherOriginalAmount = $getNextUnpaidVoucher['total_amount'];
                         
                    
                        //     $feeGroupName2 = "Adjustment Fee";
                        //     $feeTypeName2 = "Adjustment Fee";
                        //     $getArrearFeeGroupID = $this->feegroup_model->checkFeeGroupByName($feeGroupName2);
                        //     $ArrearFeeGroupID = $getArrearFeeGroupID['id'];
                        //     $getArrearFeeTypeID = $this->feetype_model->getFeeTypeByName($feeTypeName2);
                        //     $ArrearFeeTypeID = $getArrearFeeTypeID['id'];

                        //     $getArrearFeeSessionGroupID =  $this->feesessiongroup_model->getByFeeGroupID($ArrearFeeGroupID); 
                        //     if($getArrearFeeSessionGroupID){
                        //         $ArrearFeeSessionGroupID = $getArrearFeeSessionGroupID['id'];   
                        //     }
                        //     else{
                        //         $data1['fee_groups_id'] = $ArrearFeeGroupID;
                        //         $data1['session_id'] = $session;
                        //         $ArrearFeeSessionGroupID =  $this->feesessiongroup_model->addGroup($data1); 
                        //     }

                        //     $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->getByFeeSessionGroupID($ArrearFeeGroupID,$ArrearFeeTypeID,$ArrearFeeSessionGroupID); 
                        //     if($getArrearFeeGroupFeeTypeInfo){
                        //         $data2['id'] = $getArrearFeeGroupFeeTypeInfo['id'];
                        //         $data2['amount'] =  $voucher_adjustment_amount;
                        //         $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                        //         $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                        //         $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo['id'];
                        //     }
                        //     else{
                        //         $data2['fee_session_group_id'] = $ArrearFeeSessionGroupID;
                        //         $data2['fee_groups_id'] =  $ArrearFeeGroupID;
                        //         $data2['feetype_id'] =  $ArrearFeeTypeID;
                        //         $data2['session_id'] =  $session;
                        //         $data2['amount'] =  $voucher_adjustment_amount;
                        //         $data2['fine_type'] =  'none';
                        //         $ArrearFeeGroupFeeTypeID =  $this->feegrouptype_model->add( $data2); 
                        //         $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->get( $ArrearFeeGroupFeeTypeID); 
                        //         $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo->fee_session_group_id;
                        //         $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo->id;
                        //     }   
                        //     // print_r( $stored_fee_session_group_id .'---'.$stored_fee_groups_feetype_id);
                        //     // exit;  
                        //     $fee_group_amount =    $voucher_adjustment_amount;  
                        //      $TOTAL = $nextUnpaidVoucherOriginalAmount+$fee_group_amount;
                        //     $fine_type = $this->sch_setting_detail->fine_type;
                        //     $fine_value = $this->sch_setting_detail->fine_value;
                        //     if( $fine_type &&  $fine_value){
                        //         if($fine_type == "Absolute"){
                        //             $temp_net_fine = $fine_value;
                        //             $net_fine = number_format($temp_net_fine, 2, '.', '');
                        //         }
                        //         else{
                        //             $temp_1 = $fine_value/100;
                        //             $temp_net_fine =  $TOTAL * $temp_1;
                        //             $net_fine = number_format($temp_net_fine, 2, '.', '');
                        //         }
                        //    }
                        //    else{
                        //     $fine_type = "Percentage";
                        //     $fine_value = 1;
                        //     $temp_1 = $fine_value/100;
                        //     $temp_net_fine =  $TOTAL * $temp_1;
                        //     $net_fine = number_format($temp_net_fine, 2, '.', '');
                        //    }
                         
                        //     $main_voucher_array = array(
                        //         'id' => $nextUnpaidVoucherID,
                        //         'student_session_id' => $student_session_id,
                        //         'total_amount' => $nextUnpaidVoucherOriginalAmount+$fee_group_amount,
                        //         'net_amount' => $nextUnpaidVoucherOriginalAmount+$fee_group_amount,
                        //         // 'total_amount' => $nextUnpaidVoucherOriginalAmount,
                        //         // 'net_amount' => $nextUnpaidVoucherOriginalAmount,
                        //         'has_previous_voucher_adjustment' => 1,
                        //         'has_previous_voucher_adjustment_amount' => $fee_group_amount,
                        //         // 'adjustment_amount' => $fee_group_amount,
                        //         'fine' => $net_fine,
                        //    );
                         
                        //    $formatted_time = date('Y-m-d h:i:s');
                        //    $processed_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
                     
                        // }  
                    }

                    redirect('studentfee/addvoucher/'.$student_session_id);
                }
                else{
                    redirect('studentfee/addvoucher/'.$student_session_id);
                  
                }
             
            }
            redirect('studentfee/addvoucher/'.$student_session_id);
           
          
        }





          ////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////
    public function addstudentfee()
    {
        // print_r($this->input->post()); exit;
        $this->form_validation->set_rules('student_fees_master_id', $this->lang->line('fee_master'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('student'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean|callback_check_deposit');
        $this->form_validation->set_rules('receipt_no', "Receipt Number", 'required|trim|xss_clean');
        // $this->form_validation->set_rules('amount_discount', $this->lang->line('discount'), 'required|trim|xss_clean|callback_check_deposit');
        $this->form_validation->set_rules('amount_fine', $this->lang->line('fine'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('payment_mode', $this->lang->line('payment_mode'), 'required|trim|xss_clean');
     
        if ($this->form_validation->run() == false) {
          
            $data = array(
                'amount'                 => form_error('amount'),
                'receipt_no'             => form_error('receipt_no'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
                'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
                'amount_discount'        => form_error('amount_discount'),
                'amount_fine'            => form_error('amount_fine'),
                'payment_mode'           => form_error('payment_mode'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
         
            $staff_record = $this->staff_model->get($this->customlib->getStaffID());

            $collected_by             = " Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
            $student_fees_discount_id = $this->input->post('student_fees_discount_id');
            $json_array               = array(
                'amount'          => $this->input->post('amount'),
                'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
                'amount_discount' => $this->input->post('amount_discount'),
                'amount_fine'     => $this->input->post('amount_fine'),
                'description'     => $this->input->post('description') . $collected_by,
                'payment_mode'    => $this->input->post('payment_mode'),
                'total_amount'    => $this->input->post('total_amount'),
                'receipt_no'      => $this->input->post('receipt_no'),
                'fee_finalize'    => 0,
            );
            $data = array(
                'student_fees_master_id' => $this->input->post('student_fees_master_id'),
                'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id'),
                'amount_detail'          => $json_array,
                'receipt_no'            => $this->input->post('receipt_no'),
                /*'total_amount'          => $this->input->post('total_amount'),*/
            );

            // echo json_encode($data);
           
           $student_session_id= $this->input->post('student_session_id');
           $fee_session_group_id= $this->input->post('fee_session_group_id');
        //    print_r($fee_session_group_id."------".$student_session_id);
        //    exit;
        //   $getresult= $this->studentfeemaster_model->get(array('fee_session_group_id'=>$fee_session_group_id,'student_session_id'=>$student_session_id));
        //   $new_discount=$this->input->post('amount_discount');
        //   $new_discount += $getresult['amount'];
        //   if($this->studentfeemaster_model->ifStudentFeeExist($fee_session_group_id, $student_session_id))
        //     {
        //         // $this->studentfeemaster_model->deleteByStudentSession($_POST['student_session_id']);
        //         $id = $this->studentfeemaster_model->update(array('fee_session_group_id'=>$fee_session_group_id,'amount'=>$new_discount,'student_session_id'=>$student_session_id));
            
        //     } 
        //    var_dump( $new_discount);
        //    exit;
            $send_to        = $this->input->post('guardian_phone');
            $email          = $this->input->post('guardian_email');
            $parent_app_key = $this->input->post('parent_app_key');
            $inserted_id    = $this->studentfeemaster_model->fee_deposit($data, $send_to, $student_fees_discount_id);
            $mailsms_array  = $this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id'));
            $mailsms_array->invoice        = $inserted_id;
            $mailsms_array->contact_no     = $send_to;
            $mailsms_array->email          = $email;
            $mailsms_array->parent_app_key = $parent_app_key;

            $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);

            $array = array('status' => 'success', 'error' => '');
            echo json_encode($array);
        }
    }
    ///////////////////////////////////////////
    //////////////////////////////////////////

       
    public function edit_student_challan($student_session_id,$student_id,$voucher_id){
        if (!$this->rbac->hasPrivilege('add_fee', 'can_edit')) {
            access_denied();
        }
        $instalment_type = 'OneTime';
        $instalment_value = 1;
                $data['sch_setting']     = $this->sch_setting_detail;
        $data['title'] = 'Edit Fee Vocuher';
        $student         = $this->student_model->getByStudentSession($student_session_id);
        $voucher_instalment         = $this->studentsession_model->getVoucherInstalmentType($student_session_id);
        if(!empty( $voucher_instalment)){
            if($voucher_instalment['equal_one_time_instalment'] == 1){
             
                $instalment_type = 'OneTime';
                $instalment_value = 1;
            }
            else if($voucher_instalment['equal_monthly_instalment'] == 1){
              
                $instalment_type = 'Monthly';
                $instalment_value = 12;
            }
            else if($voucher_instalment['equal_quartely_instalment'] == 1){
             
                $instalment_type = 'Quartely';
                $instalment_value = 4;
            }
            else if($voucher_instalment['equal_biannual_instalment'] == 1){
         
                $instalment_type = 'BiAnnual';
                $instalment_value = 2;
            }
        }
        $data['instalment_type'] = $instalment_type;
        $data['voucher_id'] = $voucher_id;
        $data['instalment_value'] = $instalment_value;
        $data['student'] = $student;
        $data['new_student_id'] = $student_id;
      

        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id);
        $original_total_fees = $this->studentfee_model->getTotalAmountByVoucherID($voucher_id);
        $original_total_fees =  $original_total_fees['net_amount'];
        $original_total_fees = (int)$original_total_fees;
        $data['original_total_fees'] = $original_total_fees;
        // print_r($original_total_fees);exit;
    

        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student_session_id);

        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;
        $category                     = $this->category_model->get();
        $data['categorylist']         = $category;
        $class_section                = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]        = $class_section;
        $session                      = $this->setting_model->getCurrentSession();
        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;
        if(isset($student['type'])){
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup(null, 0,$student['type'],$student_session_id,'Yes');
        }
        else{
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup(null, 0,null,$student_session_id,'Yes');   
        }
      
      
       
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////    
        $data['feemasterList'] = $feegroup_result;
        $data['feemasterSingle'] = $feegroup_result[0];
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////



        // $resultlist = $resultlistarray = $this->studentfeemaster_model->searchAssignFeeByStudent($student_session_id);
        $resultlist = $resultlistarray = $this->studentfeemaster_model->searchAssignFeeByStudent2($student_session_id,$voucher_id);
     
        $resultlist = array_column($resultlist, 'fee_session_group_id');
        $resultlistinfo=array();
        foreach($resultlistarray as $key => $value)
        {
            $resultlistinfo[$value['fee_session_group_id']]=$value['amount'];
        }
        // print_r($data['feemasterList']); exit;
        $data['student_session_id'] = $student['student_session_id'];
     
       

/////////////////////////////////////////////////////////////////////////////////////////////////////////
        $data['resultlist'] = $resultlist;
/////////////////////////////////////////////////////////////////////////////////////////////////////
$custom_fields              = $this->customfield_model->getByBelong('students');
foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    // echo $custom_fields_value['name'];

        if(strtolower($custom_fields_value['name']) == strtolower("Package") || strtolower($custom_fields_value['name']) == strtolower("Package") ){
            // echo 'match';
            $custom_field_id = $custom_fields_value['id'];
        }
}
// exit;
$belong_table_id = $student['id'];
if($custom_field_id && $belong_table_id){
    $custom_field_detail= $this->customfield_model->get_custom_fields_value($belong_table_id,$custom_field_id);
}
if( $custom_field_detail){
    $data['Package'] = $custom_field_detail['field_value'];
}
// print_r($custom_field_detail['field_value']);
// exit;
////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $data['resultlistinfo'] = $resultlistinfo;
        /////////////////////////////////////////////////////////////////////////////////
        // print_r($data['resultlist']); exit;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/EditStudentFeeVoucher', $data);
        $this->load->view('layout/footer', $data);
    }








    public function edit_student_challan_2($student_session_id,$student_id,$voucher_id){
        if (!$this->rbac->hasPrivilege('add_fee', 'can_edit')) {
            access_denied();
        }
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['title'] = 'Edit Fee Vocuher';
        $instalment_type = 'OneTime';
        $instalment_value = 1;
        $student         = $this->student_model->getByStudentSession($student_session_id);
        $voucher_instalment         = $this->studentsession_model->getVoucherInstalmentType($student_session_id);
        if(!empty( $voucher_instalment)){
            if($voucher_instalment['equal_one_time_instalment'] == 1){
             
                $instalment_type = 'OneTime';
                $instalment_value = 1;
            }
            else if($voucher_instalment['equal_monthly_instalment'] == 1){
              
                $instalment_type = 'Monthly';
                $instalment_value = 12;
            }
            else if($voucher_instalment['equal_quartely_instalment'] == 1){
             
                $instalment_type = 'Quartely';
                $instalment_value = 4;
            }
            else if($voucher_instalment['equal_biannual_instalment'] == 1){
         
                $instalment_type = 'BiAnnual';
                $instalment_value = 2;
            }
        }

        $voucher_detail                   = $this->studentfee_model->getVoucherDetail($voucher_id);

        $data['instalment_type'] = $instalment_type;
        $data['voucher_id'] = $voucher_id;
        // $data['instalment_value'] = $instalment_value;
        $data['instalment_value'] =$voucher_detail['total_instalments'];
        $data['student'] = $student;
        $data['new_student_id'] = $student_id;
      

        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id);
        $original_total_fees = $this->studentfee_model->getTotalAmountByVoucherID($voucher_id);
        $original_total_fees =  $original_total_fees['net_amount'];
        $original_total_fees = (int)$original_total_fees;
        $data['original_total_fees'] = $original_total_fees;
        // print_r($original_total_fees);exit;
    

        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student_session_id);

        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;
        $category                     = $this->category_model->get();
        $data['categorylist']         = $category;
        $class_section                = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]        = $class_section;
        $session                      = $this->setting_model->getCurrentSession();
        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;
        if(isset($student['type'])){
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup(null, 0,$student['type'],$student_session_id,'Yes');
        }
        else{
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup(null, 0,null,$student_session_id,'Yes');   
        }
      
      
       
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////    
        $data['feemasterList'] = $feegroup_result;
        $data['feemasterSingle'] = $feegroup_result[0];
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////



        // $resultlist = $resultlistarray = $this->studentfeemaster_model->searchAssignFeeByStudent($student_session_id);
        $resultlist = $resultlistarray = $this->studentfeemaster_model->searchAssignFeeByStudent2($student_session_id,$voucher_id);
     
        $resultlist = array_column($resultlist, 'fee_session_group_id');
        $resultlistinfo=array();
        foreach($resultlistarray as $key => $value)
        {
            $resultlistinfo[$value['fee_session_group_id']]=$value['amount'];
        }
        // print_r($data['feemasterList']); exit;
        $data['student_session_id'] = $student['student_session_id'];
     
       

/////////////////////////////////////////////////////////////////////////////////////////////////////////
        $data['resultlist'] = $resultlist;
/////////////////////////////////////////////////////////////////////////////////////////////////////
$custom_fields              = $this->customfield_model->getByBelong('students');
foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    // echo $custom_fields_value['name'];

        if(strtolower($custom_fields_value['name']) == strtolower("Package") || strtolower($custom_fields_value['name']) == strtolower("Package") ){
            // echo 'match';
            $custom_field_id = $custom_fields_value['id'];
        }
}
// exit;
$belong_table_id = $student['id'];
if($custom_field_id && $belong_table_id){
    $custom_field_detail= $this->customfield_model->get_custom_fields_value($belong_table_id,$custom_field_id);
}
if( $custom_field_detail){
    $data['Package'] = $custom_field_detail['field_value'];
}
// print_r($custom_field_detail['field_value']);
// exit;
////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $data['resultlistinfo'] = $resultlistinfo;
        /////////////////////////////////////////////////////////////////////////////////
        // print_r($data['resultlist']); exit;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/EditStudentFeeVoucher2', $data);
        $this->load->view('layout/footer', $data);
    }



            //////////////////////////////////////////////
            public function update_student_voucher()
            {
            
                $insert_array= array();
               $fee_session_group_array = array();
               $student_type = $this->input->post('student_type');
               $instalment_value = $this->input->post('instalment_value');
               $voucher_id = $this->input->post('voucher_id');
          
                   $fine_type = $this->sch_setting_detail->fine_type;
                   $fine_value = $this->sch_setting_detail->fine_value;
               $student_session_id = $this->input->post('student_session_id');
               $new_student_id = $this->input->post('new_student_id');
               $current_date = date('m-Y');
               $current_date_2 = date('Y-m-d');
               $given_total_amount_calculated = $this->input->post('total_amount_calculated');
               $total_amount_calculated = $given_total_amount_calculated;          
               $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
               if( $fine_type &&  $fine_value){
                if($fine_type == "Absolute"){
                    $temp_net_fine = $fine_value;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
                else{
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = $total_amount_calculated * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
           }
           else{
            $fine_type == "Percentage";
            $fine_value = 1;
            $temp_1 = $fine_value/100;
            $temp_net_fine = $total_amount_calculated * $temp_1;
            $net_fine = number_format($temp_net_fine, 2, '.', '');
            // $net_fine = 0.00;
           }
           $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                
                $Flag = TRUE;
               if(isset($_POST['selected'])){
               
                $main_voucher_array = array(
                    'id' => $voucher_id,
                    'total_amount' => $formatted_total_amount,
                    'fine' => $net_fine,
                    'net_amount' => $formatted_total_amount,
               );
            //    print_r($main_voucher_array); exit;
               $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
              
                foreach($_POST['selected'] as $key => $value){
                    $fee_session_group_array[] = $value['fee_session_group_id'];
                    $fee_session_group_id = $value['fee_session_group_id'];
                    $fee_groups_feetype_id = $value['fee_groups_feetype_id'];
                    if($student_type == "schooling"){
                        $amount = $value['amount'];
                   }
                   else if($student_type == "college"){
                    if( $instalment_value){
                        $amount = $value['amount']/$instalment_value;
                    }
                    else{
                        $amount = $value['amount']; 
                    }
                   }
                    // $amount = $value['amount'];
                    $discount = 0.00;
                    $student_session_id = $value['student_session_id'];
                    // print_r( $fee_groups_feetype_id);
                    // exit;
                    $is_check = $this->studentfeemaster_model->check_voucher_entry( $fee_session_group_id,$voucher_id);
                    if(!empty( $is_check) || $is_check){
                        $old_student_fee_master_id = $is_check['id'];
                        continue;
                    }
                    else{
                        $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$amount,'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                    }
               
                        // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                        
                        $voucher_item_array = array(
                            'fee_voucher_id' => $created_voucher_id,
                            'fee_groups_feetype_id' => $fee_groups_feetype_id,
                            'fee_session_group_id' => $fee_session_group_id,
                            'amount' => $amount,
                            'discount' => 0.00,
                            'student_fees_master_id' => $student_fees_master_id,
                       );
                       $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
    
                }
            }
                    if($Flag){
                    // $this->studentfeemaster_model->delete_by_group($student_session_id, $fee_session_group_array);  
                    // $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                    // redirect('student/search');
                    $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
                    echo json_encode($array);
                    }
            }



            //////////////////////////////////////////////
            public function update_student_voucher_2()
            {
            
                $insert_array= array();
               $fee_session_group_array = array();
               $student_type = $this->input->post('student_type');
               $instalment_value = $this->input->post('instalment_value');
               $voucher_id = $this->input->post('voucher_id');
          
                   $fine_type = $this->sch_setting_detail->fine_type;
                   $fine_value = $this->sch_setting_detail->fine_value;
               $student_session_id = $this->input->post('student_session_id');
               $new_student_id = $this->input->post('new_student_id');
               $current_date = date('m-Y');
               $current_date_2 = date('Y-m-d');
               $given_total_amount_calculated = $this->input->post('total_amount_calculated');
               $given_total_new_amount_added = $this->input->post('total_new_amount_added');
               $total_amount_calculated = $given_total_amount_calculated;    
               
            //    $total_amount_calculated =  $total_amount_calculated- $given_total_new_amount_added;
               $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
             
             
               
               if( $fine_type &&  $fine_value){
                if($fine_type == "Absolute"){
                    $temp_net_fine = $fine_value;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
                else{
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = $total_amount_calculated * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                }
           }
           else{
            $fine_type == "Percentage";
            $fine_value = 1;
            $temp_1 = $fine_value/100;
            $temp_net_fine = $total_amount_calculated * $temp_1;
            $net_fine = number_format($temp_net_fine, 2, '.', '');
            // $net_fine = 0.00;
           }
  
        
           $check_voucher_entry = $this->studentfeemaster_model->getVoucherEntry($student_session_id);
           $CheckVoucherAdjustments=$this->studentfeemaster_model->getVoucherItemsWithoutAdjustment($voucher_id);
       
           if(!empty($CheckVoucherAdjustments)){
                $Item_ID = null;
                $Master_ID = null;
                foreach ($CheckVoucherAdjustments as $key => $value) {
                    $Item_ID = $value['id'];
                    $Master_ID = $value['student_fees_master_id'];
                }
                if($Item_ID && $Master_ID){
                    $it_data['id'] = $Item_ID;
                    $it_data['amount'] = $formatted_total_amount;
                    $it_data['actual_amount'] = $formatted_total_amount;
                    $upt_1=$this->student_model->CreateFeeVoucherItem($it_data);

                    $ms_data['id'] = $Master_ID;
                    $ms_data['amount'] = $formatted_total_amount;
                    $ms_data['actual_amount'] = $formatted_total_amount;
                    $upt_2=$this->student_model->CreateMasterItem($ms_data);
                }
           }
        //    else{
        //         AddVoucherSingleAdjustmentWithEdit($voucher_id,$formatted_total_amount,null,$student_session_id,null,null,null,null,null,null);
        //    }
          
         
           $old_fine = $check_voucher_entry['fine'];
    
           $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                
                $Flag = TRUE;

               if(isset($_POST['selected'])){
              
                // $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
                // if(!empty($getStudentVouchers)){
                //     foreach ($getStudentVouchers as $key => $vh) {
                //         $sr_data = array();
                //         $sr_data['id'] = $vh->id;
                //         if($vh->total_fine!= null){
                //             $sr_data['total_fine'] = $TotalFineUpdated;
                //         }
                //         else{
                //             $sr_data['total_fine'] = $TotalFineUpdated;
                //         }
                //         $sr_data['total_fine'] = number_format($sr_data['total_fine'],2,'.','');
                    
                //         $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                //     }
                  
                // }



                $get_student_vouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
                if(!empty($get_student_vouchers)){
                    foreach ($get_student_vouchers as $key => $st_voucher) {
                     
                        $sr_data = array();
                        $srdata['id'] = $st_voucher->id;
                        if($st_voucher->total_remaining_after_paid != null){
                            $srdata['total_remaining_after_paid'] = number_format($st_voucher->total_remaining_after_paid + $given_total_new_amount_added,2,'.','');
                        }
                        $srdata['total_actual_amount'] =number_format( $st_voucher->total_actual_amount + $given_total_new_amount_added,2,'.','');
                        $srdata['total_after_initial_payment '] =number_format(  $st_voucher->total_after_initial_payment + $given_total_new_amount_added,2,'.','');
                        
                        ///////TOTAL FINE
                        if( $fine_type &&  $fine_value){
                            if($fine_type == "Absolute"){
                                $temp_net_fine_2 = $fine_value;
                                $net_fine_2 = number_format($temp_net_fine_2, 2, '.', '');
                            }
                            else{
                                $temp_11 = $fine_value/100;
                                $temp_net_fine_2 = $srdata['total_after_initial_payment '] * $temp_11;
                                $net_fine_2 = number_format($temp_net_fine_2, 2, '.', '');
                            }
                       }
                       else{
                        $fine_type = "Percentage";
                        $fine_value = 1;
                        $temp_11 = $fine_value/100;
                        $temp_net_fine_2 = $srdata['total_after_initial_payment '] * $temp_11;
                        $net_fine_2 = number_format($temp_net_fine_2, 2, '.', '');
                        // $net_fine = 0.00;
                       }
                       $srdata['total_fine'] =number_format($net_fine_2,2,'.','');

                        // print_r($srdata);
                        // exit;

                     
                        $add = $this->studentfeemaster_model->update_voucher( $srdata);
                    
                      
                    }
                }
            
                $main_voucher_array = array(
                    'id' => $voucher_id,
                    'total_amount' => $formatted_total_amount,
                    'fine' => $net_fine,
                    'net_amount' => $formatted_total_amount,

                    'has_edit' => 1,
                    // 'net_amount' => $formatted_total_amount,
                    // 'has' => $net_fine,
               );
            //    print_r($main_voucher_array); exit;
               $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
              
                foreach($_POST['selected'] as $key => $value){
                    $fee_session_group_array[] = $value['fee_session_group_id'];
                    $fee_session_group_id = $value['fee_session_group_id'];
                    $fee_groups_feetype_id = $value['fee_groups_feetype_id'];
                    if($student_type == "schooling"){
                        $amount = $value['amount'];
                   }
                   else if($student_type == "college"){
                    $amount = $value['amount']; 
                   }
                    // $amount = $value['amount'];
                    $discount = 0.00;
                    $student_session_id = $value['student_session_id'];
                    // print_r( $fee_groups_feetype_id);
                    // exit;
                    $is_check = $this->studentfeemaster_model->check_voucher_entry( $fee_session_group_id,$voucher_id);
                    if(!empty( $is_check) || $is_check){
                        $old_student_fee_master_id = $is_check['id'];
                        continue;
                    }
                    else{
                        $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$amount,'student_session_id'=>$value['student_session_id'],'is_system'=>1,
                        'actual_amount' => $amount,  'has_edit' => 1,'voucher_id'=>$created_voucher_id));
                    }
               
                        // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                        
                        $voucher_item_array = array(
                            'fee_voucher_id' => $created_voucher_id,
                            'fee_groups_feetype_id' => $fee_groups_feetype_id,
                            'fee_session_group_id' => $fee_session_group_id,
                            'amount' => $amount,
                            'actual_amount' => $amount,
                            'discount' => 0.00,
                            'student_fees_master_id' => $student_fees_master_id,
                            'has_edit' => 1,
                       );
                       $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
    
                }
            }
                    if($Flag){
                    // $this->studentfeemaster_model->delete_by_group($student_session_id, $fee_session_group_array);  
                    // $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                    // redirect('student/search');
                    $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
                    echo json_encode($array);
                    }
            }




              //////////////////////////////////////////////
        public function addfeegroup_student_with_voucher2()
        {
        
          
            $insert_array= array();
           $fee_session_group_array = array();
      
    
           $student_type = $this->input->post('student_type');
           $equal_onetime = $this->input->post('equal_onetime');
           $equal_monthly = $this->input->post('equal_monthly');
           $equal_quartely = $this->input->post('equal_quartely');
           $equal_biannual = $this->input->post('equal_biannual');
           $fee_for_current_month = $this->input->post('for_current_month');
           $initial_payment = $this->input->post('initial_payment');
           $end_period = $this->input->post('end_period');
         
           
           
           if($student_type == "college"){
            if( $equal_onetime){
                $instalmentNum = 1;
            }
            else if($equal_monthly){
                $instalmentNum = 12;
           
            }
        
            else if($equal_quartely){
                $instalmentNum = 4;
             
            }
            else if($equal_biannual){
                $instalmentNum = 2;
           
            }
           }
         
       

         
           $fee_for_current_month = $this->input->post('for_current_month');
           $month_year = $this->input->post('month_year');
        
       
           if(isset($fee_for_current_month)){
            $fee_for_current_month = $this->input->post('for_current_month');
           }
           else{
            $fee_for_current_month = null;
           }
       
               $fine_type = $this->sch_setting_detail->fine_type;
               $fine_value = $this->sch_setting_detail->fine_value;
           $student_session_id = $this->input->post('student_session_id');
           $new_student_id = $this->input->post('new_student_id');

           $session  = $this->setting_model->getCurrentSession();
           $session_detail                   = $this->session_model->get($session);
           $session_from = $session_detail['from_date'];
           $session_to = $session_detail['to_date'];
        if($fee_for_current_month != null){
           if(!$fee_for_current_month){
            $current_date_2 = date('Y-m-d');
            $nMonths = 1;
            $month_date = $this->endCycle($current_date_2, $nMonths);
            $current_date_2 = $month_date;
            $current_date = date('m-Y',strtotime($current_date_2));
           }
           else{
            $current_date = date('m-Y');
            $current_date_2 = date('Y-m-d');
          
           }
           $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
        }
        else{
            $fee_for_current_month = 0;  
        }
    
     

        if(isset($month_year)){
            $current_date = $month_year;
            $date_parts = explode('-', $current_date);
            $month = $date_parts[0];
            $year = $date_parts[1];
            $last_day_timestamp = strtotime("last day of $year-$month");
            $last_day_formatted = date('Y-m-d', $last_day_timestamp);
            $last_date_of_month =  $last_day_formatted;
          
            // print_r($last_day_formatted);
            // exit; 
        }
        if($end_period){
            $feePeriodEndDate = date('Y-m-d', strtotime($end_period));
        }
        else{
            $session  = $this->setting_model->getCurrentSession();
            $session_detail                   = $this->session_model->get($session);
            $session_from = $session_detail['from_date'];
            $session_to = $session_detail['to_date'];
            $feePeriodEndDate = date('Y-m-d', strtotime($session_to));
        }
   

        // print_r($feePeriodEndDate);
        // exit;
        // if($student_type == "college"){
        //     if($fee_for_current_month != null){
        //         if(!$fee_for_current_month){
        //             if($instalment_value === 2){   //Biannual
        //                 $current_date_2 = date('Y-m-d');
        //                 $nMonths = 1;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $temp = $month_date;
        //                 $current_date = date('m-Y',strtotime($temp));
        //                 $nMonths = 1+6;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $current_date_2 = $month_date;
        //             }
        //             else if($instalment_value === 4){   //Quartely
        //                 $current_date_2 = date('Y-m-d');
        //                 $nMonths = 1;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $temp = $month_date;
        //                 $current_date = date('m-Y',strtotime($temp));
        //                 $nMonths = 1+3;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $current_date_2 = $month_date;
        //             }
        //             else if($instalment_value === 12){   //Monthly
        //                 $current_date_2 = date('Y-m-d');
        //                 $nMonths = 1;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $temp = $month_date;
        //                 $current_date = date('m-Y',strtotime($temp));
        //                 $nMonths = 1+1;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $current_date_2 = $month_date;
        //             }
        //         }
        //         else{
        //             if($instalment_value === 2){   //Biannual
        //                 $temp = date('Y-m-d');
        //                 $current_date_2 = date('Y-m-d');
        //                 $nMonths = 6;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $current_date_2 = $month_date;
        //                 $current_date = date('m-Y',strtotime($temp));
        //             }
        //             else if($instalment_value === 4){   //Quartely
        //                 $temp = date('Y-m-d');
        //                 $current_date_2 = date('Y-m-d');
        //                 $nMonths = 3;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $current_date_2 = $month_date;
        //                 $current_date = date('m-Y',strtotime($temp));
        //             }
        //             else if($instalment_value === 12){   //Monthly
        //                 $temp = date('Y-m-d');
        //                 $current_date_2 = date('Y-m-d');
        //                 $nMonths = 1;
        //                 $month_date = $this->endCycle($current_date_2, $nMonths);
        //                 $current_date_2 = $month_date;
        //                 $current_date = date('m-Y',strtotime($temp));
        //             }
              
        //         }
        //         $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
        //      }
        //      else{
        //          $fee_for_current_month = 0;  
        //      }
        // }
      

        $instalment_value = 0;
        $total_amount_calculated_updated = $this->input->post('total_amount_calculated');
            $temp = $this->input->post('total_amount_calculated');
           $given_total_amount_calculated = $this->input->post('total_amount_calculated');
           $given_total_amount_calculated = $given_total_amount_calculated - $initial_payment;
           $total_after_initial_payment = $temp - $initial_payment;
           if($given_total_amount_calculated === 0){
        // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
            $student_fees_master_id_3 = $this->studentfeemaster_model->addWithoutVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1));
           }
        
           if($student_type == "schooling"){
                $total_amount_calculated =  $total_amount_calculated_updated;
           }
           else if($student_type == "college"){
            $data_array = array();
            if( $equal_onetime){
                $instalment_value = 1;
                $total_amount_calculated = $given_total_amount_calculated/1;
                $data_array = [
                    'id'=>$student_session_id,
                    'equal_one_time_instalment'=>1,
                    'for_current_month'=>$fee_for_current_month,
                ];
             
            }
            else if($equal_monthly){
                $instalment_value = 12;
                $total_amount_calculated = $given_total_amount_calculated/12;
                $data_array = [
                    'id'=>$student_session_id,
                    'equal_monthly_instalment'=>1,
                    'for_current_month'=>$fee_for_current_month,
                ];
              
            }
        
            else if($equal_quartely){
                $instalment_value = 4;
                $total_amount_calculated = $given_total_amount_calculated/4;
                $data_array = [
                    'id'=>$student_session_id,
                    'equal_quartely_instalment'=>1,
                    'for_current_month'=>$fee_for_current_month,
                ];
            }
            else if($equal_biannual){
                $instalment_value = 2;
                $total_amount_calculated = $given_total_amount_calculated/2;
                $data_array = [
                    'id'=>$student_session_id,
                    'equal_biannual_instalment'=>1,
                    'for_current_month'=>$fee_for_current_month,
                ];
             
            }
            else{
                $total_amount_calculated = $given_total_amount_calculated;
            }
         
         

            if(!empty($data_array)){
                 $this->studentsession_model->updateStudentSession($data_array);
            }
           }
        
       
           $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
           $formatted_total_amount_updated = number_format($total_amount_calculated_updated, 2, '.', '');
           $formatted_total_after_initial = number_format($total_after_initial_payment, 2, '.', '');
           if( $fine_type &&  $fine_value){
            if($fine_type == "Absolute"){
                $temp_net_fine = $fine_value;
                $net_fine = number_format($temp_net_fine, 2, '.', '');
            }
            else{
                $temp_1 = $fine_value/100;
                $temp_net_fine = $total_amount_calculated * $temp_1;
                $net_fine = number_format($temp_net_fine, 2, '.', '');
            }
       }
       else{
        $fine_type = "Percentage";
        $fine_value = 1;
        $temp_1 = $fine_value/100;
        $temp_net_fine = $total_amount_calculated * $temp_1;
        $net_fine = number_format($temp_net_fine, 2, '.', '');
        // $net_fine = 0.00;
       }
     
    
     
       $temp_serial_number = $this->generateRandomNumber(6);
       $serial_number = $this->checkRandomNumber($temp_serial_number);
       $current_session_value= $this->setting_model->getCurrentSession();
       $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($new_student_id,$current_session_value);
       $get_student_total_challan_count += 1;
       if($student_type == "college"){
        $voucherDescription = $get_student_total_challan_count.' out of '.$instalment_value.' instalment';
       }
       else{
        $voucherDescription = $get_student_total_challan_count.' out of 12';
       }
         
            $Flag = TRUE;
            $Name = '';
           if(isset($_POST['selected'])){
            $initial_payment_single = $initial_payment /count($_POST['selected']);
            $initial_payment_single= (int)round($initial_payment_single, 2);
            // print_r(count($_POST['selected']));
            // exit;
            $main_voucher_array = array(
                'student_session_id' => $student_session_id,
                'student_id' => $new_student_id,
                'month_year' => $current_date,
                'total_actual_amount' => $formatted_total_amount_updated,
                'initial_payment' => $initial_payment,
                'total_after_initial_payment' => $formatted_total_after_initial,
                'total_amount' => $formatted_total_amount,
                'discount' => 0.00,
                'fine' => $net_fine,
                'net_amount' => $formatted_total_amount,
                'serial_number' => $serial_number,
                'due_date' => $last_date_of_month,
                'fee_period_end_date' => $feePeriodEndDate,
                'current_session_id' => $current_session_value,
                'voucher_description' => $voucherDescription,
           );

       

       
         
           $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
          
            foreach($_POST['selected'] as $key => $value){
                $fee_session_group_array[] = $value['fee_session_group_id'];
                $fee_session_group_id = $value['fee_session_group_id'];
                $fee_groups_feetype_id = $value['fee_groups_feetype_id'];
                if($student_type == "schooling"){
                    $amount = $value['amount'];
               }
               else if($student_type == "college"){
                if( $equal_onetime){
                    $actual_amount = (int)round($value['amount'],2);
                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                    $amount =  (int)round($actual_after_initial/1,2);
                }
                else if($equal_monthly){
                    $actual_amount = (int)round($value['amount'],2);
                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                    $amount =  (int)round($actual_after_initial/12,2);
                }
                else if($equal_quartely){
                    $actual_amount = (int)round($value['amount'],2);
                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                    $amount =  (int)round($actual_after_initial/4,2);
                }
                else if($equal_biannual){
                 
                    $actual_amount = (int)round($value['amount'],2);
                        if($actual_amount < $initial_payment_single){
                            //  $actual_after_initial = $initial_payment_single-(int)round($value['amount'],2);
                            //  $amount =  (int)round($actual_after_initial/2,2);
                             $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                             $amount =  (int)round($actual_after_initial/2,2);  
                        }
                        else{
                            $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                            $amount =  (int)round($actual_after_initial/2,2);  
                        }
                    // print_r( $amount); 
                    // exit;
                    // exit;
                }
                else{
                    $actual_amount = (int)round($value['amount'],2);
                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                    $amount =  (int)round($actual_after_initial,2);
                }
               }
                // $amount = $value['amount'];
                $discount = 0.00;
                $student_session_id = $value['student_session_id'];
                // print_r( $fee_groups_feetype_id);
                // exit;
                // print_r($initial_payment_single);
                // exit(0);
                // dd(111);
                
                $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$value['fee_session_group_id'],   'actual_after_initial_payment' => $actual_after_initial,  'actual_amount' => $actual_amount,'amount'=>$actual_amount,'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                    // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                    $voucher_item_array = array(
                        'fee_voucher_id' => $created_voucher_id,
                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
                        'fee_session_group_id' => $fee_session_group_id,
                        'actual_amount' => $actual_amount,
                        'actual_after_initial_payment' => $actual_after_initial,
                        // 'amount' => $amount,
                        'amount' => $actual_amount,
                        'discount' => 0.00,
                        'student_fees_master_id' => $student_fees_master_id,
                   );
                   $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);

            }
            $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$created_voucher_id));
    

        }

      


                if($Flag){
                // $this->studentfeemaster_model->delete_by_group($student_session_id, $fee_session_group_array);  
                // $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                // redirect('student/search');
                $array = array('status' => 'success','student_id'=> $new_student_id, 'error' => '', 'message' => $this->lang->line('success_message'));
                echo json_encode($array);
                }
        }





                      //////////////////////////////////////////////
                      public function editfeegroup_student_with_voucher()
                      {
                        
                    

                            $insert_array= array();
                           $fee_session_group_array = array();
                      
                          $TotalFineUpdated = null;
                           $student_type = $this->input->post('student_type');
                           $equal_onetime = $this->input->post('equal_onetime');
                           $equal_monthly = $this->input->post('equal_monthly');
                           $equal_quartely = $this->input->post('equal_quartely');
                           $equal_biannual = $this->input->post('equal_biannual');
                           $fee_for_current_month = $this->input->post('for_current_month');
                           $initial_payment = $this->input->post('initial_payment');
                           $end_period = $this->input->post('end_period');
                           $fee_for_current_month = $this->input->post('for_current_month');
                           $month_year = $this->input->post('month_year');
                        
                       
                           if(isset($fee_for_current_month)){
                            $fee_for_current_month = $this->input->post('for_current_month');
                           }
                           else{
                            $fee_for_current_month = null;
                           }
                           $fine_type = $this->sch_setting_detail->fine_type;
                           $fine_value = $this->sch_setting_detail->fine_value;
                       $student_session_id = $this->input->post('student_session_id');
                       $new_student_id = $this->input->post('new_student_id');

///////////////////////////////////////////////////////////////////////////////////////
                       //Before Create Delete Previous
                    $updated_data_array = [
                        'id'=>$student_session_id,
                        'equal_monthly_instalment'=>0,
                        'equal_one_time_instalment'=>0,
                        'equal_quartely_instalment'=>0,
                        'equal_biannual_instalment'=>0,
                        'for_current_month'=>0,
                    ];
                       $this->studentsession_model->updateStudentSession($updated_data_array);
                       $getVoucherIds =  $this->studentfeemaster_model->getStudentVouchers($student_session_id);
                       if(!empty($getVoucherIds)){
                            $voucherIDs = array();
                            foreach ($getVoucherIds as $key => $getVoucher) {
                                $voucherIDs[] = $getVoucher->id;
                            }
                       }
                       if(!empty($voucherIDs)){
                            foreach ($voucherIDs as $key => $vID) {
                                $deleteVoucherItems = $this->studentfeemaster_model->deleteStudentVoucherItemsByVoucherID($vID);
                                $deleteStudentMasterVoucherItems = $this->studentfeemaster_model->deleteStudentMasterVoucherItemsByVoucherID($vID);
                                $deleteVoucher = $this->studentfeemaster_model->deleteStudentVoucherByID($vID);
                            }
                       }
/////////////////////////////////////////////////////////////////////////////////////////                 


                  if($student_type == "college"){
                      if($end_period){
                          $feePeriodEndDate = date('Y-m-d', strtotime($end_period));
                      }
                      else{
                          $session  = $this->setting_model->getCurrentSession();
                          $session_detail                   = $this->session_model->get($session);
                          $session_from = $session_detail['from_date'];
                          $session_to = $session_detail['to_date'];
                          $feePeriodEndDate = date('Y-m-d', strtotime($session_to));
                      }
  
                            if( $equal_onetime){
                                $instalmentNum = 1;
                                $examp =  null;
                            }
                            else if($equal_monthly){
                                $instalmentNum = 12;
                                $examp =  1;
                           
                            }
                            else if($equal_quartely){
                                $instalmentNum = 4;
                                $examp =  3;
                             
                            }
                            else if($equal_biannual){
                                $instalmentNum = 2;
                                $examp =  null;
                            }

/////////////////////////////////////////////////////////////////////
                            if($examp != null){
                                if($fee_for_current_month != null){
                                    if(!$fee_for_current_month){
                                        $Extra = 0;
                                    }
                                    else{
                                        $Extra = 1;   
                                    }
                                 }
                                 else{
                                    $Extra = 1;   
                                 }
                            $current_date_set = date('Y-m-d');
                            $fee_period_set = $feePeriodEndDate;
                            $current_date_1 = new DateTime( $current_date_set);
                            $end_date_1 = new DateTime($fee_period_set);
                            $interval = $current_date_1->diff($end_date_1);
                            $months_difference = ($interval->y * 12) + $interval->m;
                            if($months_difference == 0){
                                $months_difference = 1;
                            }
                            $months_difference += $Extra;
                            // if ($interval->d > 0 || $interval->m > 0 || $interval->y > 0) {
                            //     ++$months_difference;
                            // }
                       
                            $days_difference = $interval->days;
                            $net_diff = $months_difference/$examp;
                            $net_diff = ceil($net_diff);
                                if($net_diff == 0){
                                    $net_diff = 1;
                                }
                                $instalmentNum = $net_diff;
                            }
                         
/////////////////////////////////////////////////////////////////////////////////
                          
                         
                            ////////////////////////////////////////
                            $total_amount_calculated_updated = $this->input->post('total_amount_calculated');
                            $tafter = $total_amount_calculated_updated - $initial_payment;
                            // $tafter1 = round($tafter/$instalmentNum);
                            $tafter1 = (int)($tafter/$instalmentNum);
                            $tafter2 =   $tafter1 * $instalmentNum;
                            if($tafter2 != $tafter){
                                if($tafter2 < $tafter){
                                   $resultAddedLast =  $tafter-$tafter2;
                                }
                                else{
                                   
                                    $resultAddedLast =  $tafter-$tafter2;
                                }
                            }
                            else{
                                $resultAddedLast = 0;
                            }
                          ////////////////////////////////////

                            // print_r($resultAddedLast);
                            // exit;
                            $total_after_initial_payment_updated = 0;
                            $total_after_initial_payment = 0;
                            $current_session_value= $this->setting_model->getCurrentSession();
                    
                        for ($i=1; $i <= $instalmentNum ; $i++) { 
                          
                          if(isset($month_year)){
                              $current_date = $month_year;
                              $date_parts = explode('-', $current_date);
                              $month = $date_parts[0];
                              $year = $date_parts[1];
                              $last_day_timestamp = strtotime("last day of $year-$month");
                              $last_day_formatted = date('Y-m-d', $last_day_timestamp);
                              $last_date_of_month =  $last_day_formatted;    
                          }
                     
                          $instalment_value = 0;
                          $total_amount_calculated_updated = $this->input->post('total_amount_calculated');
                              $temp = $this->input->post('total_amount_calculated');
                             $given_total_amount_calculated = $this->input->post('total_amount_calculated');
                             $given_total_amount_calculated = $given_total_amount_calculated - $initial_payment;
                             $total_after_initial_payment = $temp - $initial_payment;
                           
                             $data_array = array();
                             if( $equal_onetime){
                                 $instalment_value = 1;
                                 $total_amount_calculated = $given_total_amount_calculated/1;
                                 $data_array = [
                                     'id'=>$student_session_id,
                                     'equal_one_time_instalment'=>1,
                                     'for_current_month'=>$fee_for_current_month,
                                 ];
                              
                             }
                             else if($equal_monthly){
                                //  $instalment_value = 12;
                                //  $total_amount_calculated = $given_total_amount_calculated/12;
                                 $instalment_value = $instalmentNum;
                                 $total_amount_calculated = $given_total_amount_calculated/$instalmentNum;
                                 $data_array = [
                                     'id'=>$student_session_id,
                                     'equal_monthly_instalment'=>1,
                                     'for_current_month'=>$fee_for_current_month,
                                 ];
                             
                             }
                         
                             else if($equal_quartely){
                                //  $instalment_value = 4;
                                //  $total_amount_calculated = $given_total_amount_calculated/4;
                                 $instalment_value = $instalmentNum;
                                 $total_amount_calculated = $given_total_amount_calculated/$instalmentNum;

                                 $data_array = [
                                     'id'=>$student_session_id,
                                     'equal_quartely_instalment'=>1,
                                     'for_current_month'=>$fee_for_current_month,
                                 ];
                             }
                             else if($equal_biannual){
                                 $instalment_value = 2;
                                 $total_amount_calculated = $given_total_amount_calculated/2;
                                 $data_array = [
                                     'id'=>$student_session_id,
                                     'equal_biannual_instalment'=>1,
                                     'for_current_month'=>$fee_for_current_month,
                                 ];
                              
                             }
                             else{
                                 $total_amount_calculated = $given_total_amount_calculated;
                             }

                             if($i == $instalmentNum){    //LAST INSTALMENT
                                if($given_total_amount_calculated === 0){
                                    $student_fees_master_id_3 = $this->studentfeemaster_model->addWithoutVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1));
                                    $array = array('status' => 'success','student_id'=> $new_student_id, 'error' => '', 'message' => $this->lang->line('success_message'));
                                    echo json_encode($array);
                                    break;
                                }
                                if(!empty($data_array)){
                                    $this->studentsession_model->updateStudentSession($data_array);
                                }
                                if($equal_onetime){ //OneTimeFirstInstalment
                                    $current_date_2 = $feePeriodEndDate;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    // $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                    $last_date_of_month = date($current_date_2);
                                }
                                elseif($equal_biannual){
                                    $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                                    $lastDueDate = $get_last_due_date['due_date'];
                                    $current_date_2 = $lastDueDate;
                                    $nMonths = 6;
                                    $month_date = $this->endCycle($current_date_2, $nMonths);
                                    $current_date_2 = $month_date;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                }
                                elseif($equal_quartely){
                                    $current_date_2 = $feePeriodEndDate;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    // $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                    $last_date_of_month = date($current_date_2);
                                }
                                elseif($equal_monthly){
                                    $current_date_2 = $feePeriodEndDate;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    // $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                    $last_date_of_month = date($current_date_2);
                                }
                             }
                             else if($i == 1){  //FIRST ITERATION OF ALL
                                if($given_total_amount_calculated === 0){
                                    $student_fees_master_id_3 = $this->studentfeemaster_model->addWithoutVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1));
                                    $array = array('status' => 'success','student_id'=> $new_student_id, 'error' => '', 'message' => $this->lang->line('success_message'));
                                    echo json_encode($array);
                                    break;
                                }
                                if(!empty($data_array)){
                                    $this->studentsession_model->updateStudentSession($data_array);
                                }
                                if($equal_onetime){ //OneTimeFirstInstalment
                                    $current_date_2 = $feePeriodEndDate;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    $last_date_of_month = date($current_date_2);
                                }
                                else{
                                    if($fee_for_current_month != null){
                                        if(!$fee_for_current_month){
                                         $current_date_2 = date('Y-m-d');
                                         $nMonths = 1;
                                         $month_date = $this->endCycle($current_date_2, $nMonths);
                                         $current_date_2 = $month_date;
                                         $current_date = date('m-Y',strtotime($current_date_2));
                                        }
                                        else{
                                         $current_date = date('m-Y');
                                         $current_date_2 = date('Y-m-d');
                                       
                                        }
                                        $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                     }
                                     else{
                                         $fee_for_current_month = 0;  
                                     }
                                }
                             }
                             else{
                                if($equal_onetime){ //OneTimeFirstInstalment
                                    $current_date_2 = $feePeriodEndDate;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    $last_date_of_month = date($current_date_2);
                                }
                                else if($equal_biannual){ //BiAnnual Second Instalment
                                    $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                                    $lastDueDate = $get_last_due_date['due_date'];
                                    $current_date_2 = $lastDueDate;
                                    $nMonths = 6;
                                    $month_date = $this->endCycle($current_date_2, $nMonths);
                                    $current_date_2 = $month_date;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                }
                                else if($equal_monthly){ //Monthly Second Instalment
                                    $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                                
                                    $lastDueDate = $get_last_due_date['due_date'];
                                    $current_date_2 = $lastDueDate;
                                    $nMonths = 1;
                                    $month_date = $this->endCycle($current_date_2, $nMonths);
                                    $current_date_2 = $month_date;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                } 
                                else if($equal_quartely){ //Quartely Third Instalment
                                    $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                                    $lastDueDate = $get_last_due_date['due_date'];
                                    $current_date_2 = $lastDueDate;
                                    $nMonths = 3;
                                    $month_date = $this->endCycle($current_date_2, $nMonths);
                                    $current_date_2 = $month_date;
                                    $current_date = date('m-Y',strtotime($current_date_2));
                                    $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                }
                             }
                    
                    
                            
                             $total_amount_calculated = (int)$total_amount_calculated;
                             $total_after_initial_payment_updated += $total_amount_calculated;
                            
                             $total_amount_calculated_updated = (int)$total_amount_calculated_updated;
                          //    $total_after_initial_payment = (int)$total_after_initial_payment;
                             $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
                       
                             $formatted_total_amount_updated = number_format($total_amount_calculated_updated, 2, '.', '');
                             $formatted_total_after_initial = number_format($total_after_initial_payment, 2, '.', '');
                         
                             if( $fine_type &&  $fine_value){
                              if($fine_type == "Absolute"){
                                  $temp_net_fine = (int)$fine_value;
                                  $net_fine = number_format($temp_net_fine, 2, '.', '');
                              }
                              else{
                                  $temp_1 = $fine_value/100;
                                  $temp_net_fine = (int)$total_amount_calculated * $temp_1;
                                  $net_fine = number_format($temp_net_fine, 2, '.', '');
                              }
                         }
                         else{
                          $fine_type = "Percentage";
                          $fine_value = 1;
                          $temp_1 = $fine_value/100;
                          $temp_net_fine = (int)$total_amount_calculated * $temp_1;
                          $net_fine = number_format($temp_net_fine, 2, '.', '');
                          // $net_fine = 0.00;
                         }
                      //    $net_fine = (int)number_format($net_fine, 2, '.', '');
                      
                         $temp_serial_number = $this->generateRandomNumber(6);
                         $serial_number = $this->checkRandomNumber($temp_serial_number);
                         $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($new_student_id,$current_session_value);
                         $get_student_total_challan_count += 1;
                         $voucherDescription = $get_student_total_challan_count.' out of '.$instalment_value.' instalment';
                         $instalmentNumber = $i;
                         $totalInstalments = $instalmentNum;
  
                         $Flag = TRUE;
                         $Name = '';
  
                      if(isset($_POST['selected'])){
                          $initial_payment_single = $initial_payment /count($_POST['selected']);
                          $initial_payment_single= (int)round($initial_payment_single, 2);
                          $get_student_fine = $this->studentfee_model->getStudentFine($new_student_id,$current_session_value);
                          if($get_student_fine){
                              $oldFineVal = $get_student_fine['total_fine'];
                              $totalFine = $oldFineVal+ $net_fine;
                              $TotalFineUpdated = $totalFine;
                          }
                          else{
                              $totalFine = $net_fine;
                              $TotalFineUpdated = $totalFine;
                          }
                          $totalFine = number_format($totalFine, 2, '.', '');

                          if($i == $instalmentNum){
                            $NET_AMOUNT = $total_amount_calculated + $resultAddedLast;
                            $NET_AMOUNT = number_format($total_amount_calculated + $resultAddedLast,2,'.','');
                          }
                          else{
                            $NET_AMOUNT = number_format($total_amount_calculated,2,'.','');
                          }
                        
                          $main_voucher_array = array(
                              'student_session_id' => $student_session_id,
                              'student_id' => $new_student_id,
                              'month_year' => $current_date,
                              'total_actual_amount' => $formatted_total_amount_updated,
                              'initial_payment' => $initial_payment,
                              'total_after_initial_payment' => $formatted_total_after_initial,
                              // 'total_after_initial_payment' => $total_after_initial_payment_updated,
                            //   'total_amount' => $formatted_total_amount,
                              'total_amount' => $NET_AMOUNT,
                              'discount' => 0.00,
                              'total_discount' => 0.00,
                              'fine' => $net_fine,
                              'total_fine' => $totalFine,
                            //   'net_amount' => $formatted_total_amount,
                              'net_amount' => $NET_AMOUNT,
                              'serial_number' => $serial_number,
                              'due_date' => $last_date_of_month,
                              'fee_period_end_date' => $feePeriodEndDate,
                              'current_session_id' => $current_session_value,
                              'instalment_number' => $instalmentNumber,
                              'total_instalments' => $totalInstalments,
                              'voucher_description' => $voucherDescription,
                         );
                      
                         $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
                        //  print_r($main_voucher_array);
                        //  exit;
                      foreach($_POST['selected'] as $key => $value){
                          $fee_session_group_array[] = $value['fee_session_group_id'];
                          $fee_session_group_id = $value['fee_session_group_id'];
                          $fee_groups_feetype_id = $value['fee_groups_feetype_id'];
                          if( $equal_onetime){
                              $actual_amount = (int)round($value['amount'],2);
                              $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                              $amount =  (int)round($actual_after_initial/1,2);
                          }
                          else if($equal_monthly){
                              $actual_amount = (int)round($value['amount'],2);
                              $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                              $amount =  (int)round($actual_after_initial/12,2);
                          }
                          else if($equal_quartely){
                              $actual_amount = (int)round($value['amount'],2);
                              $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                              $amount =  (int)round($actual_after_initial/4,2);
                          }
                          else if($equal_biannual){
                              $actual_amount = (int)round($value['amount'],2);
                                  if($actual_amount < $initial_payment_single){
                                    
                                       $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                       $amount =  (int)round($actual_after_initial/2,2);  
                                  }
                                  else{
                                      $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                      $amount =  (int)round($actual_after_initial/2,2);  
                                  }
                    
                          }
                          else{
                              $actual_amount = (int)round($value['amount'],2);
                              $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                              $amount =  (int)round($actual_after_initial,2);
                          }
                          $discount = 0.00;
                          $student_session_id = $value['student_session_id'];
          
                          $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$value['fee_session_group_id'],   'actual_after_initial_payment' => $actual_after_initial,  'actual_amount' => $actual_amount,'amount'=>$actual_amount,'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                              // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                              $voucher_item_array = array(
                                  'fee_voucher_id' => $created_voucher_id,
                                  'fee_groups_feetype_id' => $fee_groups_feetype_id,
                                  'fee_session_group_id' => $fee_session_group_id,
                                  'actual_amount' => $actual_amount,
                                  'actual_after_initial_payment' => $actual_after_initial,
                                  // 'amount' => $amount,
                                  'amount' => $actual_amount,
                                  'discount' => 0.00,
                                  'student_fees_master_id' => $student_fees_master_id,
                             );
                             $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
          
                      }
  
                      if($i == 1){
                      $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$created_voucher_id));
                      }
                      }
                         
                        }
                     
                        if( $fine_type &&  $fine_value){
                            if($fine_type == "Absolute"){
                                $temp_net_fine = (int)$fine_value;
                                $TotalFineUpdated = number_format($temp_net_fine, 2, '.', '');
                            }
                            else{
                                $temp_1 = $fine_value/100;
                                $temp_net_fine = (int)$total_after_initial_payment * $temp_1;
                                $TotalFineUpdated = number_format($temp_net_fine, 2, '.', '');
                            }
                       }
                       else{
                        $fine_type = "Percentage";
                        $fine_value = 1;
                        $temp_1 = $fine_value/100;
                        $temp_net_fine = (int)$total_after_initial_payment * $temp_1;
                        $TotalFineUpdated = number_format($temp_net_fine, 2, '.', '');
                        // $net_fine = 0.00;
                       }

                        $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
                        if(!empty($getStudentVouchers)){
                            foreach ($getStudentVouchers as $key => $vh) {
                                $sr_data = array();
                                $sr_data['id'] = $vh->id;
                                if($vh->total_fine!= null){
                                    $sr_data['total_fine'] = $TotalFineUpdated;
                                    // $sr_data['total_after_initial_payment'] = $total_after_initial_payment_updated;
                                    $sr_data['total_after_initial_payment'] = $total_after_initial_payment;
                                }
                                else{
                                    $sr_data['total_fine'] = $TotalFineUpdated;
                                    // $sr_data['total_after_initial_payment'] = $total_after_initial_payment_updated;
                                    $sr_data['total_after_initial_payment'] = $total_after_initial_payment;
                                }
                                $sr_data['total_fine'] = number_format($sr_data['total_fine'],2,'.','');
                                $sr_data['total_after_initial_payment'] = number_format($sr_data['total_after_initial_payment'],2,'.','');
                            
                                $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                            }
                          
                        }
                        // print_r("14");
                        // exit;
                  }
                  else{   // SCHOOL TYPE STUDENT
                      if($fee_for_current_month != null){
                          if(!$fee_for_current_month){
                           $current_date_2 = date('Y-m-d');
                           $nMonths = 1;
                           $month_date = $this->endCycle($current_date_2, $nMonths);
                           $current_date_2 = $month_date;
                           $current_date = date('m-Y',strtotime($current_date_2));
                          }
                          else{
                           $current_date = date('m-Y');
                           $current_date_2 = date('Y-m-d');
                         
                          }
                          $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                       }
                       else{
                           $fee_for_current_month = 0;  
                       }
  
  
                       if(isset($month_year)){
                          $current_date = $month_year;
                          $date_parts = explode('-', $current_date);
                          $month = $date_parts[0];
                          $year = $date_parts[1];
                          $last_day_timestamp = strtotime("last day of $year-$month");
                          $last_day_formatted = date('Y-m-d', $last_day_timestamp);
                          $last_date_of_month =  $last_day_formatted;
                        
                       
                      }
  
  
  
  
                      $instalment_value = 0;
                      $total_amount_calculated_updated = $this->input->post('total_amount_calculated');
                          $temp = $this->input->post('total_amount_calculated');
                         $given_total_amount_calculated = $this->input->post('total_amount_calculated');
                         $given_total_amount_calculated = $given_total_amount_calculated - $initial_payment;
                         $total_after_initial_payment = $temp - $initial_payment;
                         if($given_total_amount_calculated === 0){
                      // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                          $student_fees_master_id_3 = $this->studentfeemaster_model->addWithoutVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1));
                         }
                      
                         if($student_type == "schooling"){
                              $total_amount_calculated =  $total_amount_calculated_updated;
                         }
                         else if($student_type == "college"){
                          $data_array = array();
                          if( $equal_onetime){
                              $instalment_value = 1;
                              $total_amount_calculated = $given_total_amount_calculated/1;
                              $data_array = [
                                  'id'=>$student_session_id,
                                  'equal_one_time_instalment'=>1,
                                  'for_current_month'=>$fee_for_current_month,
                              ];
                           
                          }
                          else if($equal_monthly){
                              $instalment_value = 12;
                              $total_amount_calculated = $given_total_amount_calculated/12;
                              $data_array = [
                                  'id'=>$student_session_id,
                                  'equal_monthly_instalment'=>1,
                                  'for_current_month'=>$fee_for_current_month,
                              ];
                            
                          }
                      
                          else if($equal_quartely){
                              $instalment_value = 4;
                              $total_amount_calculated = $given_total_amount_calculated/4;
                              $data_array = [
                                  'id'=>$student_session_id,
                                  'equal_quartely_instalment'=>1,
                                  'for_current_month'=>$fee_for_current_month,
                              ];
                          }
                          else if($equal_biannual){
                              $instalment_value = 2;
                              $total_amount_calculated = $given_total_amount_calculated/2;
                              $data_array = [
                                  'id'=>$student_session_id,
                                  'equal_biannual_instalment'=>1,
                                  'for_current_month'=>$fee_for_current_month,
                              ];
                           
                          }
                          else{
                              $total_amount_calculated = $given_total_amount_calculated;
                          }
                       
                       
              
                          if(!empty($data_array)){
                               $this->studentsession_model->updateStudentSession($data_array);
                          }
                         }
                      
  
                         $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
                         $formatted_total_amount_updated = number_format($total_amount_calculated_updated, 2, '.', '');
                         $formatted_total_after_initial = number_format($total_after_initial_payment, 2, '.', '');
                         if( $fine_type &&  $fine_value){
                          if($fine_type == "Absolute"){
                              $temp_net_fine = $fine_value;
                              $net_fine = number_format($temp_net_fine, 2, '.', '');
                          }
                          else{
                              $temp_1 = $fine_value/100;
                              $temp_net_fine = $total_amount_calculated * $temp_1;
                              $net_fine = number_format($temp_net_fine, 2, '.', '');
                          }
                     }
                     else{
                      $fine_type = "Percentage";
                      $fine_value = 1;
                      $temp_1 = $fine_value/100;
                      $temp_net_fine = $total_amount_calculated * $temp_1;
                      $net_fine = number_format($temp_net_fine, 2, '.', '');
                      // $net_fine = 0.00;
                     }
                   
  
                     $temp_serial_number = $this->generateRandomNumber(6);
                     $serial_number = $this->checkRandomNumber($temp_serial_number);
                     $current_session_value= $this->setting_model->getCurrentSession();
                     $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($new_student_id,$current_session_value);
                     $get_student_total_challan_count += 1;
                     if($student_type == "college"){
                      $voucherDescription = $get_student_total_challan_count.' out of '.$instalment_value.' instalment';
                     }
                     else{
                      $voucherDescription = $get_student_total_challan_count.' out of 12';
                     }
                       
                          $Flag = TRUE;
                          $Name = '';
  
  
                          if(isset($_POST['selected'])){
                              $initial_payment_single = $initial_payment /count($_POST['selected']);
                              $initial_payment_single= (int)round($initial_payment_single, 2);
                              // print_r(count($_POST['selected']));
                              // exit;
                              $main_voucher_array = array(
                                  'student_session_id' => $student_session_id,
                                  'student_id' => $new_student_id,
                                  'month_year' => $current_date,
                                  'total_actual_amount' => $formatted_total_amount_updated,
                                  'initial_payment' => $initial_payment,
                                  'total_after_initial_payment' => $formatted_total_after_initial,
                                  'total_amount' => $formatted_total_amount,
                                  'discount' => 0.00,
                                  'fine' => $net_fine,
                                  'net_amount' => $formatted_total_amount,
                                  'serial_number' => $serial_number,
                                  'due_date' => $last_date_of_month,
                                  'fee_period_end_date' => $feePeriodEndDate,
                                  'current_session_id' => $current_session_value,
                                  'voucher_description' => $voucherDescription,
                             );
                  
                             $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
                            
                              foreach($_POST['selected'] as $key => $value){
                                  $fee_session_group_array[] = $value['fee_session_group_id'];
                                  $fee_session_group_id = $value['fee_session_group_id'];
                                  $fee_groups_feetype_id = $value['fee_groups_feetype_id'];
                                  if($student_type == "schooling"){
                                      $amount = $value['amount'];
                                 }
                                 else if($student_type == "college"){
                                  if( $equal_onetime){
                                      $actual_amount = (int)round($value['amount'],2);
                                      $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                      $amount =  (int)round($actual_after_initial/1,2);
                                  }
                                  else if($equal_monthly){
                                      $actual_amount = (int)round($value['amount'],2);
                                      $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                      $amount =  (int)round($actual_after_initial/12,2);
                                  }
                                  else if($equal_quartely){
                                      $actual_amount = (int)round($value['amount'],2);
                                      $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                      $amount =  (int)round($actual_after_initial/4,2);
                                  }
                                  else if($equal_biannual){
                                   
                                      $actual_amount = (int)round($value['amount'],2);
                                          if($actual_amount < $initial_payment_single){
                                              //  $actual_after_initial = $initial_payment_single-(int)round($value['amount'],2);
                                              //  $amount =  (int)round($actual_after_initial/2,2);
                                               $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                               $amount =  (int)round($actual_after_initial/2,2);  
                                          }
                                          else{
                                              $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                              $amount =  (int)round($actual_after_initial/2,2);  
                                          }
                            
                                  }
                                  else{
                                      $actual_amount = (int)round($value['amount'],2);
                                      $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                      $amount =  (int)round($actual_after_initial,2);
                                  }
                                 }
                                  // $amount = $value['amount'];
                                  $discount = 0.00;
                                  $student_session_id = $value['student_session_id'];
                      
                                  
                                  $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$value['fee_session_group_id'],   'actual_after_initial_payment' => $actual_after_initial,  'actual_amount' => $actual_amount,'amount'=>$actual_amount,'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                                      // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                                      $voucher_item_array = array(
                                          'fee_voucher_id' => $created_voucher_id,
                                          'fee_groups_feetype_id' => $fee_groups_feetype_id,
                                          'fee_session_group_id' => $fee_session_group_id,
                                          'actual_amount' => $actual_amount,
                                          'actual_after_initial_payment' => $actual_after_initial,
                                          // 'amount' => $amount,
                                          'amount' => $actual_amount,
                                          'discount' => 0.00,
                                          'student_fees_master_id' => $student_fees_master_id,
                                     );
                                     $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                  
                              }
                           
                          }
                          
                  }
              
                
                                if($Flag){
                             
                                $array = array('status' => 'success','student_id'=> $new_student_id,'student_session_id' => $student_session_id, 'error' => '', 'message' => $this->lang->line('success_message'));
                                echo json_encode($array);
                                }
                        }




                      //////////////////////////////////////////////
        public function addfeegroup_student_with_voucher3()
                    {
                      
                        
                          $insert_array= array();
                         $fee_session_group_array = array();
                    
                        $TotalFineUpdated = null;
                         $student_type = $this->input->post('student_type');
                         $equal_onetime = $this->input->post('equal_onetime');
                         $equal_monthly = $this->input->post('equal_monthly');
                         $equal_quartely = $this->input->post('equal_quartely');
                         $equal_biannual = $this->input->post('equal_biannual');
                         $fee_for_current_month = $this->input->post('for_current_month');
                         $initial_payment = $this->input->post('initial_payment');
                         $end_period = $this->input->post('end_period');
                         $fee_for_current_month = $this->input->post('for_current_month');
                         $month_year = $this->input->post('month_year');
                      
                     
                         if(isset($fee_for_current_month)){
                          $fee_for_current_month = $this->input->post('for_current_month');
                         }
                         else{
                          $fee_for_current_month = null;
                         }
                         $fine_type = $this->sch_setting_detail->fine_type;
                         $fine_value = $this->sch_setting_detail->fine_value;
                     $student_session_id = $this->input->post('student_session_id');
                     $new_student_id = $this->input->post('new_student_id');
                
                if($student_type == "college"){
                    if($end_period){
                        $feePeriodEndDate = date('Y-m-d', strtotime($end_period));
                    }
                    else{
                        $session  = $this->setting_model->getCurrentSession();
                        $session_detail                   = $this->session_model->get($session);
                        $session_from = $session_detail['from_date'];
                        $session_to = $session_detail['to_date'];
                        $feePeriodEndDate = date('Y-m-d', strtotime($session_to));
                    }

                          if( $equal_onetime){
                              $instalmentNum = 1;
                              $examp = null;
                          }
                          else if($equal_monthly){
                              $instalmentNum = 12;
                              $examp = 1;
                         
                          }
                          else if($equal_quartely){
                              $instalmentNum = 4;
                              $examp = 3;
                           
                          }
                          else if($equal_biannual){
                              $instalmentNum = 2;
                              $examp = null;
                         
                          }
                       

/////////////////////////////////////////////////////////////////////
if($examp != null){
    if($fee_for_current_month != null){
        if(!$fee_for_current_month){
            $Extra = 0;
        }
        else{
            $Extra = 1;   
        }
     }
     else{
        $Extra = 1;   
     }
$current_date_set = date('Y-m-d');
$fee_period_set = $feePeriodEndDate;
$current_date_1 = new DateTime( $current_date_set);
$end_date_1 = new DateTime($fee_period_set);
$interval = $current_date_1->diff($end_date_1);
$months_difference = ($interval->y * 12) + $interval->m;
if($months_difference == 0){
    $months_difference = 1;
}
$months_difference += $Extra;

$days_difference = $interval->days;
$net_diff = $months_difference/$examp;
$net_diff = ceil($net_diff);
    if($net_diff == 0){
        $net_diff = 1;
    }
    $instalmentNum = $net_diff;
}

/////////////////////////////////////////////////////////////////////////////////

                            ////////////////////////////////////////
                            $total_amount_calculated_updated = $this->input->post('total_amount_calculated');
                            $tafter = $total_amount_calculated_updated - $initial_payment;
                            $tafter1 = (int)($tafter/$instalmentNum);
                            $tafter2 =   $tafter1 * $instalmentNum;
                            if($tafter2 != $tafter){
                                if($tafter2 < $tafter){
                                   $resultAddedLast =  $tafter-$tafter2;
                                }
                                else{
                                   
                                    $resultAddedLast =  $tafter2-$tafter;
                                }
                            }
                            else{
                                $resultAddedLast = 0;
                            }
                          ////////////////////////////////////


                          
                          $total_after_initial_payment_updated = 0;
                          $total_after_initial_payment = 0;
                          $current_session_value= $this->setting_model->getCurrentSession();
                      for ($i=1; $i <= $instalmentNum ; $i++) { 
                        if(isset($month_year)){
                            $current_date = $month_year;
                            $date_parts = explode('-', $current_date);
                            $month = $date_parts[0];
                            $year = $date_parts[1];
                            $last_day_timestamp = strtotime("last day of $year-$month");
                            $last_day_formatted = date('Y-m-d', $last_day_timestamp);
                            $last_date_of_month =  $last_day_formatted;    
                        }
                   
                    
                        

                        $instalment_value = 0;
                        $total_amount_calculated_updated = $this->input->post('total_amount_calculated');
                            $temp = $this->input->post('total_amount_calculated');
                           $given_total_amount_calculated = $this->input->post('total_amount_calculated');
                           $given_total_amount_calculated = $given_total_amount_calculated - $initial_payment;
                           $total_after_initial_payment = $temp - $initial_payment;
                         
                           $data_array = array();
                           if( $equal_onetime){
                               $instalment_value = 1;
                               $total_amount_calculated = $given_total_amount_calculated/1;
                               $data_array = [
                                   'id'=>$student_session_id,
                                   'equal_one_time_instalment'=>1,
                                   'for_current_month'=>$fee_for_current_month,
                               ];
                            
                           }
                           else if($equal_monthly){
                            //    $instalment_value = 12;
                            //    $total_amount_calculated = $given_total_amount_calculated/12;
                               $instalment_value = $instalmentNum;
                               $total_amount_calculated = $given_total_amount_calculated/$instalmentNum;
                               $data_array = [
                                   'id'=>$student_session_id,
                                   'equal_monthly_instalment'=>1,
                                   'for_current_month'=>$fee_for_current_month,
                               ];
                             
                           }
                       
                           else if($equal_quartely){
                            //    $instalment_value = 4;
                            //    $total_amount_calculated = $given_total_amount_calculated/4;
                               $instalment_value = $instalmentNum;
                               $total_amount_calculated = $given_total_amount_calculated/$instalmentNum;
                               $data_array = [
                                   'id'=>$student_session_id,
                                   'equal_quartely_instalment'=>1,
                                   'for_current_month'=>$fee_for_current_month,
                               ];
                           }
                           else if($equal_biannual){
                               $instalment_value = 2;
                               $total_amount_calculated = $given_total_amount_calculated/2;
                               $data_array = [
                                   'id'=>$student_session_id,
                                   'equal_biannual_instalment'=>1,
                                   'for_current_month'=>$fee_for_current_month,
                               ];
                            
                           }
                           else{
                               $total_amount_calculated = $given_total_amount_calculated;
                           }
                        
                           if($i == $instalmentNum){    //LAST INSTALMENT
                            if($given_total_amount_calculated === 0){
                                $student_fees_master_id_3 = $this->studentfeemaster_model->addWithoutVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1));
                                $array = array('status' => 'success','student_id'=> $new_student_id, 'error' => '', 'message' => $this->lang->line('success_message'));
                                echo json_encode($array);
                                break;
                            }
                            if(!empty($data_array)){
                                $this->studentsession_model->updateStudentSession($data_array);
                            }
                            if($equal_onetime){ //OneTimeFirstInstalment
                                $current_date_2 = $feePeriodEndDate;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                // $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                $last_date_of_month = date($current_date_2);
                            }
                            elseif($equal_biannual){
                                $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                                $lastDueDate = $get_last_due_date['due_date'];
                                $current_date_2 = $lastDueDate;
                                $nMonths = 6;
                                $month_date = $this->endCycle($current_date_2, $nMonths);
                                $current_date_2 = $month_date;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                            }
                            elseif($equal_quartely){
                                $current_date_2 = $feePeriodEndDate;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                // $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                $last_date_of_month = date($current_date_2);
                            }
                            elseif($equal_monthly){
                                $current_date_2 = $feePeriodEndDate;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                // $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                $last_date_of_month = date($current_date_2);
                            }
                         }
                         else if($i == 1){  //FIRST ITERATION OF ALL
                            if($given_total_amount_calculated === 0){
                                $student_fees_master_id_3 = $this->studentfeemaster_model->addWithoutVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1));
                                $array = array('status' => 'success','student_id'=> $new_student_id, 'error' => '', 'message' => $this->lang->line('success_message'));
                                echo json_encode($array);
                                break;
                            }
                            if(!empty($data_array)){
                                $this->studentsession_model->updateStudentSession($data_array);
                            }
                            if($equal_onetime){ //OneTimeFirstInstalment
                                $current_date_2 = $feePeriodEndDate;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                $last_date_of_month = date($current_date_2);
                            }
                            else{
                                if($fee_for_current_month != null){
                                    if(!$fee_for_current_month){
                                     $current_date_2 = date('Y-m-d');
                                     $nMonths = 1;
                                     $month_date = $this->endCycle($current_date_2, $nMonths);
                                     $current_date_2 = $month_date;
                                     $current_date = date('m-Y',strtotime($current_date_2));
                                    }
                                    else{
                                     $current_date = date('m-Y');
                                     $current_date_2 = date('Y-m-d');
                                   
                                    }
                                    $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                                 }
                                 else{
                                     $fee_for_current_month = 0;  
                                 }
                            }
                         }
                         else{
                            if($equal_onetime){ //OneTimeFirstInstalment
                                $current_date_2 = $feePeriodEndDate;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                $last_date_of_month = date($current_date_2);
                            }
                            else if($equal_biannual){ //BiAnnual Second Instalment
                                $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                                $lastDueDate = $get_last_due_date['due_date'];
                                $current_date_2 = $lastDueDate;
                                $nMonths = 6;
                                $month_date = $this->endCycle($current_date_2, $nMonths);
                                $current_date_2 = $month_date;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                            }
                            else if($equal_monthly){ //Monthly Second Instalment
                                $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                            
                                $lastDueDate = $get_last_due_date['due_date'];
                                $current_date_2 = $lastDueDate;
                                $nMonths = 1;
                                $month_date = $this->endCycle($current_date_2, $nMonths);
                                $current_date_2 = $month_date;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                            } 
                            else if($equal_quartely){ //Quartely Third Instalment
                                $get_last_due_date = $this->studentfee_model->getLastVoucherDate($new_student_id,$current_session_value);
                                $lastDueDate = $get_last_due_date['due_date'];
                                $current_date_2 = $lastDueDate;
                                $nMonths = 3;
                                $month_date = $this->endCycle($current_date_2, $nMonths);
                                $current_date_2 = $month_date;
                                $current_date = date('m-Y',strtotime($current_date_2));
                                $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                            }
                         }
 
                           $total_amount_calculated = (int)$total_amount_calculated;
                           $total_after_initial_payment_updated += $total_amount_calculated;
                           $total_amount_calculated_updated = (int)$total_amount_calculated_updated;
                        //    $total_after_initial_payment = (int)$total_after_initial_payment;
                           $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
                           $formatted_total_amount_updated = number_format($total_amount_calculated_updated, 2, '.', '');
                           $formatted_total_after_initial = number_format($total_after_initial_payment, 2, '.', '');
                        //    print_r($formatted_total_after_initial);
                        //    exit;
                           if( $fine_type &&  $fine_value){
                            if($fine_type == "Absolute"){
                                $temp_net_fine = (int)$fine_value;
                                $net_fine = number_format($temp_net_fine, 2, '.', '');
                            }
                            else{
                                $temp_1 = $fine_value/100;
                                $temp_net_fine = (int)$total_amount_calculated * $temp_1;
                                $net_fine = number_format($temp_net_fine, 2, '.', '');
                            }
                       }
                       else{
                        $fine_type = "Percentage";
                        $fine_value = 1;
                        $temp_1 = $fine_value/100;
                        $temp_net_fine = (int)$total_amount_calculated * $temp_1;
                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                        // $net_fine = 0.00;
                       }
                    //    $net_fine = (int)number_format($net_fine, 2, '.', '');
                    
                       $temp_serial_number = $this->generateRandomNumber(6);
                       $serial_number = $this->checkRandomNumber($temp_serial_number);
                       $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($new_student_id,$current_session_value);
                       $get_student_total_challan_count += 1;
                       $voucherDescription = $get_student_total_challan_count.' out of '.$instalment_value.' instalment';
                       $instalmentNumber = $i;
                       $totalInstalments = $instalmentNum;

                       $Flag = TRUE;
                       $Name = '';

                    if(isset($_POST['selected'])){
                    if($initial_payment != 0){
                        $initial_payment_single = $initial_payment /count($_POST['selected']);
                        $initial_payment_single= (int)round($initial_payment_single, 2);
                    }
                    else{
                        $initial_payment_single = 0; 
                    }
                        $get_student_fine = $this->studentfee_model->getStudentFine($new_student_id,$current_session_value);
                        if($get_student_fine){
                            $oldFineVal = $get_student_fine['total_fine'];
                            $totalFine = $oldFineVal+ $net_fine;
                            $TotalFineUpdated = $totalFine;
                        }
                        else{
                            $totalFine = $net_fine;
                            $TotalFineUpdated = $totalFine;
                        }
                        $totalFine = number_format($totalFine, 2, '.', '');

                        if($i == $instalmentNum){
                            $NET_AMOUNT = $total_amount_calculated + $resultAddedLast;
                            $NET_AMOUNT = number_format($total_amount_calculated + $resultAddedLast,2,'.','');
                          }
                          else{
                            $NET_AMOUNT = number_format($total_amount_calculated,2,'.','');
                          }

                        $main_voucher_array = array(
                            'student_session_id' => $student_session_id,
                            'student_id' => $new_student_id,
                            'month_year' => $current_date,
                            'total_actual_amount' => $formatted_total_amount_updated,
                            'initial_payment' => $initial_payment,
                            'total_after_initial_payment' => $formatted_total_after_initial,
                            // 'total_after_initial_payment' => $total_after_initial_payment_updated,
                            // 'total_amount' => $formatted_total_amount,
                            'total_amount' => $NET_AMOUNT,
                            'discount' => 0.00,
                            'total_discount' => 0.00,
                            'fine' => $net_fine,
                            'total_fine' => $totalFine,
                            // 'net_amount' => $formatted_total_amount,
                            'net_amount' => $NET_AMOUNT,
                            'serial_number' => $serial_number,
                            'due_date' => $last_date_of_month,
                            'fee_period_end_date' => $feePeriodEndDate,
                            'current_session_id' => $current_session_value,
                            'instalment_number' => $instalmentNumber,
                            'total_instalments' => $totalInstalments,
                            'voucher_description' => $voucherDescription,
                       );
                
                       $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

                    foreach($_POST['selected'] as $key => $value){
                        $fee_session_group_array[] = $value['fee_session_group_id'];
                        $fee_session_group_id = $value['fee_session_group_id'];
                        $fee_groups_feetype_id = $value['fee_groups_feetype_id'];
                        if( $equal_onetime){
                            $actual_amount = (int)round($value['amount'],2);
                            $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                            $amount =  (int)round($actual_after_initial/1,2);
                        }
                        else if($equal_monthly){
                            $actual_amount = (int)round($value['amount'],2);
                            $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                            $amount =  (int)round($actual_after_initial/12,2);
                        }
                        else if($equal_quartely){
                            $actual_amount = (int)round($value['amount'],2);
                            $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                            $amount =  (int)round($actual_after_initial/4,2);
                        }
                        else if($equal_biannual){
                            $actual_amount = (int)round($value['amount'],2);
                                if($actual_amount < $initial_payment_single){
                                  
                                     $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                     $amount =  (int)round($actual_after_initial/2,2);  
                                }
                                else{
                                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                    $amount =  (int)round($actual_after_initial/2,2);  
                                }
                  
                        }
                        else{
                            $actual_amount = (int)round($value['amount'],2);
                            $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                            $amount =  (int)round($actual_after_initial,2);
                        }
                        $discount = 0.00;
                        $student_session_id = $value['student_session_id'];
        
                        $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$value['fee_session_group_id'],   'actual_after_initial_payment' => $actual_after_initial,  'actual_amount' => $actual_amount,'amount'=>$actual_amount,'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                            // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                            $voucher_item_array = array(
                                'fee_voucher_id' => $created_voucher_id,
                                'fee_groups_feetype_id' => $fee_groups_feetype_id,
                                'fee_session_group_id' => $fee_session_group_id,
                                'actual_amount' => $actual_amount,
                                'actual_after_initial_payment' => $actual_after_initial,
                                // 'amount' => $amount,
                                'amount' => $actual_amount,
                                'discount' => 0.00,
                                'student_fees_master_id' => $student_fees_master_id,
                           );
                           $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
        
                    }

                    if($i == 1){
                        if($initial_payment != 0){
                    $student_fees_master_id_2 = $this->studentfeemaster_model->addWithVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$created_voucher_id));
                        }
                }
                    }
                       
                      }

                      if( $fine_type &&  $fine_value){
                        if($fine_type == "Absolute"){
                            $temp_net_fine = (int)$fine_value;
                            $TotalFineUpdated = number_format($temp_net_fine, 2, '.', '');
                        }
                        else{
                            $temp_1 = $fine_value/100;
                            $temp_net_fine = (int)$total_after_initial_payment * $temp_1;
                            $TotalFineUpdated = number_format($temp_net_fine, 2, '.', '');
                        }
                   }
                   else{
                    $fine_type = "Percentage";
                    $fine_value = 1;
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = (int)$total_after_initial_payment * $temp_1;
                    $TotalFineUpdated = number_format($temp_net_fine, 2, '.', '');
                    // $net_fine = 0.00;
                   }

                      $getStudentVouchers = $this->studentfeemaster_model->getStudentVouchers($student_session_id);
                      if(!empty($getStudentVouchers)){
                          foreach ($getStudentVouchers as $key => $vh) {
                              $sr_data = array();
                              $sr_data['id'] = $vh->id;
                              if($vh->total_fine!= null){
                                  $sr_data['total_fine'] = $TotalFineUpdated;
                                  $sr_data['total_after_initial_payment'] = $total_after_initial_payment;
                              }
                              else{
                                  $sr_data['total_fine'] = $TotalFineUpdated;
                                  $sr_data['total_after_initial_payment'] = $total_after_initial_payment;
                              }
                              $sr_data['total_fine'] = number_format($sr_data['total_fine'],2,'.','');
                              $sr_data['total_after_initial_payment'] = number_format($sr_data['total_after_initial_payment'],2,'.','');
                          
                              $update = $this->studentfeemaster_model->update_voucher( $sr_data);
                          }
                        
                      }

                }
                else{   // SCHOOL TYPE STUDENT
                    if($fee_for_current_month != null){
                        if(!$fee_for_current_month){
                         $current_date_2 = date('Y-m-d');
                         $nMonths = 1;
                         $month_date = $this->endCycle($current_date_2, $nMonths);
                         $current_date_2 = $month_date;
                         $current_date = date('m-Y',strtotime($current_date_2));
                        }
                        else{
                         $current_date = date('m-Y');
                         $current_date_2 = date('Y-m-d');
                       
                        }
                        $last_date_of_month = date('Y-m-t', strtotime($current_date_2));
                     }
                     else{
                         $fee_for_current_month = 0;  
                     }


                     if(isset($month_year)){
                        $current_date = $month_year;
                        $date_parts = explode('-', $current_date);
                        $month = $date_parts[0];
                        $year = $date_parts[1];
                        $last_day_timestamp = strtotime("last day of $year-$month");
                        $last_day_formatted = date('Y-m-d', $last_day_timestamp);
                        $last_date_of_month =  $last_day_formatted;
                      
                     
                    }




                    $instalment_value = 0;
                    $total_amount_calculated_updated = $this->input->post('total_amount_calculated');
                        $temp = $this->input->post('total_amount_calculated');
                       $given_total_amount_calculated = $this->input->post('total_amount_calculated');
                       $given_total_amount_calculated = $given_total_amount_calculated - $initial_payment;
                       $total_after_initial_payment = $temp - $initial_payment;
                       if($given_total_amount_calculated === 0){
                    // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                        $student_fees_master_id_3 = $this->studentfeemaster_model->addWithoutVoucherID(array('amount'=>$initial_payment,'student_session_id'=>$student_session_id,'is_system'=>1));
                       }
                    
                       if($student_type == "schooling"){
                            $total_amount_calculated =  $total_amount_calculated_updated;
                       }
                       else if($student_type == "college"){
                        $data_array = array();
                        if( $equal_onetime){
                            $instalment_value = 1;
                            $total_amount_calculated = $given_total_amount_calculated/1;
                            $data_array = [
                                'id'=>$student_session_id,
                                'equal_one_time_instalment'=>1,
                                'for_current_month'=>$fee_for_current_month,
                            ];
                         
                        }
                        else if($equal_monthly){
                            $instalment_value = 12;
                            $total_amount_calculated = $given_total_amount_calculated/12;
                            $data_array = [
                                'id'=>$student_session_id,
                                'equal_monthly_instalment'=>1,
                                'for_current_month'=>$fee_for_current_month,
                            ];
                          
                        }
                    
                        else if($equal_quartely){
                            $instalment_value = 4;
                            $total_amount_calculated = $given_total_amount_calculated/4;
                            $data_array = [
                                'id'=>$student_session_id,
                                'equal_quartely_instalment'=>1,
                                'for_current_month'=>$fee_for_current_month,
                            ];
                        }
                        else if($equal_biannual){
                            $instalment_value = 2;
                            $total_amount_calculated = $given_total_amount_calculated/2;
                            $data_array = [
                                'id'=>$student_session_id,
                                'equal_biannual_instalment'=>1,
                                'for_current_month'=>$fee_for_current_month,
                            ];
                         
                        }
                        else{
                            $total_amount_calculated = $given_total_amount_calculated;
                        }
                     
                     
            
                        if(!empty($data_array)){
                             $this->studentsession_model->updateStudentSession($data_array);
                        }
                       }
                    

                       $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
                       $formatted_total_amount_updated = number_format($total_amount_calculated_updated, 2, '.', '');
                       $formatted_total_after_initial = number_format($total_after_initial_payment, 2, '.', '');
                       if( $fine_type &&  $fine_value){
                        if($fine_type == "Absolute"){
                            $temp_net_fine = $fine_value;
                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                        }
                        else{
                            $temp_1 = $fine_value/100;
                            $temp_net_fine = $total_amount_calculated * $temp_1;
                            $net_fine = number_format($temp_net_fine, 2, '.', '');
                        }
                   }
                   else{
                    $fine_type = "Percentage";
                    $fine_value = 1;
                    $temp_1 = $fine_value/100;
                    $temp_net_fine = $total_amount_calculated * $temp_1;
                    $net_fine = number_format($temp_net_fine, 2, '.', '');
                    // $net_fine = 0.00;
                   }
                 

                   $temp_serial_number = $this->generateRandomNumber(6);
                   $serial_number = $this->checkRandomNumber($temp_serial_number);
                   $current_session_value= $this->setting_model->getCurrentSession();
                   $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($new_student_id,$current_session_value);
                   $get_student_total_challan_count += 1;
                   if($student_type == "college"){
                    $voucherDescription = $get_student_total_challan_count.' out of '.$instalment_value.' instalment';
                   }
                   else{
                    $voucherDescription = $get_student_total_challan_count.' out of 12';
                   }
                     
                        $Flag = TRUE;
                        $Name = '';


                        if(isset($_POST['selected'])){
                            if($initial_payment != 0){
                            $initial_payment_single = $initial_payment /count($_POST['selected']);
                            $initial_payment_single= (int)round($initial_payment_single, 2);
                            }
                            else{
                                $initial_payment_single = 0 ;
                            }
                            // print_r(count($_POST['selected']));
                            // exit;
                            $main_voucher_array = array(
                                'student_session_id' => $student_session_id,
                                'student_id' => $new_student_id,
                                'month_year' => $current_date,
                                'total_actual_amount' => $formatted_total_amount_updated,
                                'initial_payment' => $initial_payment,
                                'total_after_initial_payment' => $formatted_total_after_initial,
                                'total_amount' => $formatted_total_amount,
                                'discount' => 0.00,
                                'fine' => $net_fine,
                                'net_amount' => $formatted_total_amount,
                                'serial_number' => $serial_number,
                                'due_date' => $last_date_of_month,
                                'fee_period_end_date' => $feePeriodEndDate,
                                'current_session_id' => $current_session_value,
                                'voucher_description' => $voucherDescription,
                           );
                
                           $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);
                          
                            foreach($_POST['selected'] as $key => $value){
                                $fee_session_group_array[] = $value['fee_session_group_id'];
                                $fee_session_group_id = $value['fee_session_group_id'];
                                $fee_groups_feetype_id = $value['fee_groups_feetype_id'];
                                if($student_type == "schooling"){
                                    $amount = $value['amount'];
                               }
                               else if($student_type == "college"){
                                if( $equal_onetime){
                                    $actual_amount = (int)round($value['amount'],2);
                                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                    $amount =  (int)round($actual_after_initial/1,2);
                                }
                                else if($equal_monthly){
                                    $actual_amount = (int)round($value['amount'],2);
                                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                    $amount =  (int)round($actual_after_initial/12,2);
                                }
                                else if($equal_quartely){
                                    $actual_amount = (int)round($value['amount'],2);
                                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                    $amount =  (int)round($actual_after_initial/4,2);
                                }
                                else if($equal_biannual){
                                 
                                    $actual_amount = (int)round($value['amount'],2);
                                        if($actual_amount < $initial_payment_single){
                                            //  $actual_after_initial = $initial_payment_single-(int)round($value['amount'],2);
                                            //  $amount =  (int)round($actual_after_initial/2,2);
                                             $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                             $amount =  (int)round($actual_after_initial/2,2);  
                                        }
                                        else{
                                            $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                            $amount =  (int)round($actual_after_initial/2,2);  
                                        }
                          
                                }
                                else{
                                    $actual_amount = (int)round($value['amount'],2);
                                    $actual_after_initial = (int)round($value['amount']-$initial_payment_single,2);
                                    $amount =  (int)round($actual_after_initial,2);
                                }
                               }
                                // $amount = $value['amount'];
                                $discount = 0.00;
                                $student_session_id = $value['student_session_id'];
                    
                                
                                $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$value['fee_session_group_id'],   'actual_after_initial_payment' => $actual_after_initial,  'actual_amount' => $actual_amount,'amount'=>$actual_amount,'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                                    // $student_fees_master_id = $this->studentfeemaster_model->add(array('fee_session_group_id'=>$value['fee_session_group_id'],'amount'=>$value['amount'],'student_session_id'=>$value['student_session_id'],'is_system'=>1,'voucher_id'=>$created_voucher_id));
                                    $voucher_item_array = array(
                                        'fee_voucher_id' => $created_voucher_id,
                                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
                                        'fee_session_group_id' => $fee_session_group_id,
                                        'actual_amount' => $actual_amount,
                                        'actual_after_initial_payment' => $actual_after_initial,
                                        // 'amount' => $amount,
                                        'amount' => $actual_amount,
                                        'discount' => 0.00,
                                        'student_fees_master_id' => $student_fees_master_id,
                                   );
                                   $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                
                            }
                         
                        }
                        
                }
            
              
                              if($Flag){
                           
                              $array = array('status' => 'success','student_id'=> $new_student_id,'student_session_id'=>$student_session_id, 'error' => '', 'message' => $this->lang->line('success_message'));
                              echo json_encode($array);
                              }
                      }





            public function automatic_challan_generate(){
                $fine_type = $this->sch_setting_detail->fine_type;
                $fine_value = $this->sch_setting_detail->fine_value;
               
                $student_ids = array();
                $get_all_challan_students = $this->studentfee_model->getAllVouchersStudent();
                if(!empty($get_all_challan_students)){
                    foreach ($get_all_challan_students as $key => $value) {
                        $student_ids[] = $value['student_id'];
                    }
                }
                $student_ids = array_unique($student_ids);
                if(!empty($student_ids)){
                    foreach ($student_ids as $key => $student_id) {
                        $getStudentType = $this->studentfee_model->getStudentTypeByID($student_id);
                        $getStudentLatestSessionID = $this->studentfee_model->getStudentLatestSessionID($student_id);
                        $studentLatestSessionID = $getStudentLatestSessionID['id'];
                        $studentLatestID = $getStudentLatestSessionID['student_id'];
                     
                        $studentType = $getStudentType['type'];
                        if($studentType == "schooling"){
                            $get_student_latest_challan = $this->studentfee_model->getStudentLatestChallan($student_id);
                            $latest_challan_due_date = $get_student_latest_challan['due_date'];
                            $current_date_today = date('Y-m-d');
                            $date1 = new DateTime( $current_date_today);
                            $date2 = new DateTime($latest_challan_due_date);
                            if($date1 > $date2){ // check whether today date is greater than due date for last challan generated
                                $fee_session_group_ids = array();
                                $fee_groups_feetype_ids = array();
                                $fee_groups_amount = array();
                                $stored_fee_session_group_id = 0;
                                $stored_fee_groups_feetype_id = 0;
                                $current_date_month = date('m-Y');  
                                $last_date_of_month = date('Y-m-t');
                                $net_amount_total = 0;
                                $total_amount_calculated = 0;
                                $latest_challan_is_paid = $get_student_latest_challan['is_paid'];
                                if(!$latest_challan_is_paid){
                                    $is_arrear_fine = $this->sch_setting_detail->arrears_fine;
                                    if(!$is_arrear_fine){
                                        $latest_challan_net_amount_without_fine = $get_student_latest_challan['net_amount'];
                                        $net_amount_total = $latest_challan_net_amount_without_fine;
                                    }
                                    else{
                                        $latest_challan_net_amount_without_fine = $get_student_latest_challan['net_amount'];
                                        $latest_challan_fine = $get_student_latest_challan['fine'];
                                        $net_amount_total = number_format($latest_challan_net_amount_without_fine +  $latest_challan_fine, 2, '.', '');
                                    }
                                    $getArrearFeeGroupID =  $this->feegroup_model->getArrearFeeGroupID(); 
                                    $ArrearFeeGroupID = $getArrearFeeGroupID['id'];
                                    $getArrearFeeTypeID =  $this->feetype_model->getArrearFeeTypeID(); 
                                    $ArrearFeeTypeID = $getArrearFeeTypeID['id'];
                                    $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->getArrearFeeGroupFeeTypeInfo($ArrearFeeGroupID,$ArrearFeeTypeID); 
                                    $fee_groups_amount[] =   $net_amount_total;   
                                    $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                                    $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo['id'];
                                    $fee_session_group_ids[] = $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                                    $fee_groups_feetype_ids[] = $getArrearFeeGroupFeeTypeInfo['id'];   
                                }
        
                                $current_session_value= $this->setting_model->getCurrentSession();
                                $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($student_id,$current_session_value);
                                if($get_student_total_challan_count == 12){ // means students all instalments per sessions are paid
                                    continue;
                                }

                                $latest_challan_id = $get_student_latest_challan['id'];
                                $fullMonthName1 = date('F');
                                $fullMonthName2 = strtoupper($fullMonthName1);
                                $fullMonthName1 .= " Fee";
                                $fullMonthName2 .= " FEE";
                                $fullMonthName3 .= "  Fee";
                                $fullMonthName4 .= "  FEE";
                                $getCurrentMonthFeeGroupID = $this->feegroup_model->getCurrentMonthFeeGroupID( $fullMonthName1, $fullMonthName2,$fullMonthName3,$fullMonthName4);
                                $CurrentMonthFeeGroupID = $getCurrentMonthFeeGroupID['id'];
                                $getCurrentMonthFeeTypeID = $this->feetype_model->getCurrentMonthFeeTypeID( $fullMonthName1, $fullMonthName2,$fullMonthName3,$fullMonthName4);
                                $CurrentMonthFeeTypeID = $getCurrentMonthFeeTypeID['id'];
                                $getCurrentMonthFeeGroupFeeTypeInfo =  $this->feegrouptype_model->getCurrentMonthFeeGroupFeeTypeInfo($CurrentMonthFeeGroupID, $CurrentMonthFeeTypeID); 
                                $fee_session_group_ids[] = $getCurrentMonthFeeGroupFeeTypeInfo['fee_session_group_id'];
                                $fee_groups_feetype_ids[] = $getCurrentMonthFeeGroupFeeTypeInfo['id'];
                                $fee_groups_amount[] = $getCurrentMonthFeeGroupFeeTypeInfo['amount'];
                                $total_amount_calculated +=$getCurrentMonthFeeGroupFeeTypeInfo['amount'];
                              
                
                                $total_amount_calculated += $net_amount_total;
                                $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
                                // print_r($fee_groups_amount);
                                // exit;
                                if( $fine_type &&  $fine_value){
                                    if($fine_type == "Absolute"){
                                        $temp_net_fine = $fine_value;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                                    else{
                                        $temp_1 = $fine_value/100;
                                        $temp_net_fine = $total_amount_calculated * $temp_1;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                               }
                               else{
                                $fine_type = "Percentage";
                                $fine_value = 1;
                                $temp_1 = $fine_value/100;
                                $temp_net_fine = $total_amount_calculated * $temp_1;
                                $net_fine = number_format($temp_net_fine, 2, '.', '');
                               }

                               $temp_serial_number = $this->generateRandomNumber(6);
                               $serial_number = $this->checkRandomNumber($temp_serial_number);
                               $get_student_total_challan_count += 1;
                               $voucherDescription = $get_student_total_challan_count.' out of 12';
                               $main_voucher_array = array(
                                'student_session_id' => $studentLatestSessionID,
                                'student_id' => $studentLatestID,
                                'month_year' => $current_date_month,
                                'total_amount' => $formatted_total_amount,
                                'discount' => 0.00,
                                'fine' => $net_fine,
                                'net_amount' => $formatted_total_amount,
                                'serial_number' => $serial_number,
                                'due_date' => $last_date_of_month,
                                'current_session_id' => $current_session_value,
                                'voucher_description' => $voucherDescription,
                           );
                           $updated_voucher_array = [
                                'id'=>$latest_challan_id,
                                'is_payable'=>0
                           ];
                           $updated_voucher_id = $this->student_model->CreateFeeVoucher($updated_voucher_array);
                           $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

                           if(!empty($fee_session_group_ids)){
                            foreach ($fee_session_group_ids as $key => $value) {
                                $arrearInfo = null;
                                $fee_session_group_id = $value;
                                $fee_groups_feetype_id = $fee_groups_feetype_ids[$key];
                                if($value == $stored_fee_session_group_id && $fee_groups_feetype_id == $stored_fee_groups_feetype_id){
                                    $arrearInfo = "ARREARS - ".$latest_challan_id;
                                }
                                $feeAmount = $fee_groups_amount[$key];
                                $discount = 0.00;
                                $student_session_id = $studentLatestSessionID;
                                $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$fee_session_group_id,'amount'=>$feeAmount,'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$created_voucher_id,'arrear_info'=>$arrearInfo));
                                    $voucher_item_array = array(
                                        'fee_voucher_id' => $created_voucher_id,
                                        'fee_groups_feetype_id' => $fee_groups_feetype_id,
                                        'fee_session_group_id' => $fee_session_group_id,
                                        'amount' => $feeAmount,
                                        'discount' => 0.00,
                                        'student_fees_master_id' => $student_fees_master_id,
                                        'arrear_info' => $arrearInfo,
                                   );
                                   $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                            }
                        } 
                            }    
                        }
                        else if($studentType == "college"){
                            $instalment_type = null;
                            $instalment_value = null;
                            $data_array = array();
                            $get_student_session_detail = $this->studentfee_model->getStudentSessionDetail($student_id);
                            $fee_for_current_month=$get_student_session_detail['for_current_month'];
                            if($get_student_session_detail['equal_one_time_instalment']){
                                $instalment_type = 'OneTime';
                                $instalment_value = 1;
                                $data_array = [
                                    'id'=>$studentLatestSessionID,
                                    'equal_one_time_instalment'=>1,
                                    'for_current_month'=>$fee_for_current_month,
                                ];
                            }
                            else if($get_student_session_detail['equal_monthly_instalment']){
                                $instalment_type = 'Monthly';
                                $instalment_value = 12;
                                $data_array = [
                                    'id'=>$studentLatestSessionID,
                                    'equal_monthly_instalment'=>1,
                                    'for_current_month'=>$fee_for_current_month,
                                ];
                            }
                            else if($get_student_session_detail['equal_quartely_instalment']){
                                $instalment_type = 'Quartely';
                                $instalment_value = 4;
                                $data_array = [
                                    'id'=>$studentLatestSessionID,
                                    'equal_quartely_instalment'=>1,
                                    'for_current_month'=>$fee_for_current_month,
                                ];
                            }
                            else if($get_student_session_detail['equal_biannual_instalment']){
                                $instalment_type = 'BiAnnual';
                                $instalment_value = 2;
                                $data_array = [
                                    'id'=>$studentLatestSessionID,
                                    'equal_biannual_instalment'=>1,
                                    'for_current_month'=>$fee_for_current_month,
                                ];
                            }
                       
                            if(!empty($data_array)){
                                $this->studentsession_model->updateStudentSession($data_array);
                           }
                           $current_session_value= $this->setting_model->getCurrentSession();
                            $get_student_total_challan_count = $this->studentfee_model->getStudentTotalChallanCount($student_id,$current_session_value);
                            if($get_student_total_challan_count == $instalment_value){ // means students all instalments per sessions are paid
                                continue;
                            }

                            $get_student_latest_challan = $this->studentfee_model->getStudentLatestChallan($student_id);
                            $latest_challan_due_date = $get_student_latest_challan['due_date'];
                      
                            $session  = $this->setting_model->getCurrentSession();
                            $session_detail  = $this->session_model->get($session);
                            $session_from = $session_detail['from_date'];
                            $session_to = $session_detail['to_date'];
                            if($instalment_type == "OneTime"){
                                continue;
                            }
                            else if($instalment_type == "Monthly"){
                                $current_date_today = date('Y-m-d');
                                $date1 = new DateTime( $current_date_today); 
                                $date2 = new DateTime($latest_challan_due_date);
                            }
                            else if($instalment_type == "Quartely"){
                                $current_date_today = date('Y-m-d');
                                $nMonths = 3;
                                $month_date = $this->endCycle($latest_challan_due_date, $nMonths);
                                $updated_date = $month_date;
                                $date1 = new DateTime( $current_date_today); 
                                $date2 = new DateTime($updated_date);
                            }
                            else if($instalment_type == "BiAnnual"){
                                $current_date_today = date('Y-m-d');
                                $nMonths = 5;
                                $month_date = $this->endCycle($latest_challan_due_date, $nMonths);
                            
                                $updated_date = $month_date;
                                $date1 = new DateTime( $current_date_today); 
                                $date2 = new DateTime($updated_date);
                            }
                        
                            if($date1 > $date2){
                                $fee_session_group_ids = array();
                                $fee_groups_feetype_ids = array();
                                $fee_groups_amount = array();
                                $stored_fee_session_group_id = 0;
                                $stored_fee_groups_feetype_id = 0;
                                $current_date_month = date('m-Y');  
                                $last_date_of_month = date('Y-m-t');
                                $latest_challan_is_paid = $get_student_latest_challan['is_paid'];
                                $previous_net_amount_total = 0;
                                if(!$latest_challan_is_paid){
                                    $is_arrear_fine = $this->sch_setting_detail->arrears_fine;
                                    if(!$is_arrear_fine){
                                        $latest_challan_net_amount_without_fine = $get_student_latest_challan['net_amount'];
                                        $previous_net_amount_total = $latest_challan_net_amount_without_fine;
                                    }
                                    else{
                                        $latest_challan_net_amount_without_fine = $get_student_latest_challan['net_amount'];
                                        $latest_challan_fine = $get_student_latest_challan['fine'];
                                        $previous_net_amount_total = number_format($latest_challan_net_amount_without_fine +  $latest_challan_fine, 2, '.', '');
                                    }
                                    $getArrearFeeGroupID =  $this->feegroup_model->getArrearFeeGroupID(); 
                                    $ArrearFeeGroupID = $getArrearFeeGroupID['id'];
                                    $getArrearFeeTypeID =  $this->feetype_model->getArrearFeeTypeID(); 
                                    $ArrearFeeTypeID = $getArrearFeeTypeID['id'];
                                    $getArrearFeeGroupFeeTypeInfo =  $this->feegrouptype_model->getArrearFeeGroupFeeTypeInfo($ArrearFeeGroupID,$ArrearFeeTypeID); 
                                    $fee_groups_amount[] =   $previous_net_amount_total;   
                                    $stored_fee_session_group_id =  $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                                    $stored_fee_groups_feetype_id =  $getArrearFeeGroupFeeTypeInfo['id'];
                                    $fee_session_group_ids[] = $getArrearFeeGroupFeeTypeInfo['fee_session_group_id'];
                                    $fee_groups_feetype_ids[] = $getArrearFeeGroupFeeTypeInfo['id'];    
                                }
                                $latest_challan_id = $get_student_latest_challan['id'];
                                $get_latest_challan_items = $this->studentfee_model->getLatestChallanItems($latest_challan_id);
                             
                                $total_amount_calculated = 0;
                                if(!empty($get_latest_challan_items)){
                                    foreach ($get_latest_challan_items as $key => $value) {
                                        $fee_session_group_ids[] = $value['fee_session_group_id'];
                                        $fee_groups_feetype_ids[] = $value['fee_groups_feetype_id'];
                                        $fee_groups_amount[] = $value['amount'];
                                        $total_amount_calculated += $value['amount'];
                                    }
                                 
                                }  
                                $total_amount_calculated += $previous_net_amount_total;
                                $formatted_total_amount = number_format($total_amount_calculated, 2, '.', '');
                             
                                if( $fine_type &&  $fine_value){
                                    if($fine_type == "Absolute"){
                                        $temp_net_fine = $fine_value;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                                    else{
                                        $temp_1 = $fine_value/100;
                                        $temp_net_fine = $total_amount_calculated * $temp_1;
                                        $net_fine = number_format($temp_net_fine, 2, '.', '');
                                    }
                               }
                               else{
                                $fine_type = "Percentage";
                                $fine_value = 1;
                                $temp_1 = $fine_value/100;
                                $temp_net_fine = $total_amount_calculated * $temp_1;
                                $net_fine = number_format($temp_net_fine, 2, '.', '');
                                // $net_fine = 0.00;
                               }
                            
                               $temp_serial_number = $this->generateRandomNumber(6);
                               $serial_number = $this->checkRandomNumber($temp_serial_number);
                               $get_student_total_challan_count += 1;
                               $voucherDescription = $get_student_total_challan_count.' out of '.$instalment_value.' instalment';
                               $main_voucher_array = array(
                                'student_session_id' => $studentLatestSessionID,
                                'student_id' => $studentLatestID,
                                'month_year' => $current_date_month,
                                'total_amount' => $formatted_total_amount,
                                'discount' => 0.00,
                                'fine' => $net_fine,
                                'net_amount' => $formatted_total_amount,
                                'serial_number' => $serial_number,
                                'due_date' => $last_date_of_month,
                                'current_session_id' => $current_session_value,
                                'voucher_description' => $voucherDescription,
                           );
                           $updated_voucher_array = [
                                'id'=>$latest_challan_id,
                                'is_payable'=>0
                           ];
                           $updated_voucher_id = $this->student_model->CreateFeeVoucher($updated_voucher_array);
                           $created_voucher_id = $this->student_model->CreateFeeVoucher($main_voucher_array);

                                if(!empty($fee_session_group_ids)){
                                    foreach ($fee_session_group_ids as $key => $value) {
                                        $arrearInfo = null;
                                        $fee_session_group_id = $value;
                                        $fee_groups_feetype_id = $fee_groups_feetype_ids[$key];
                                        if($value == $stored_fee_session_group_id && $fee_groups_feetype_id == $stored_fee_groups_feetype_id){
                                            $arrearInfo = "ARREARS - ".$latest_challan_id;
                                        }
                                        $feeAmount = $fee_groups_amount[$key];
                                        $discount = 0.00;
                                        $student_session_id = $studentLatestSessionID;
                                        $student_fees_master_id = $this->studentfeemaster_model->addWithVoucherID(array('fee_session_group_id'=>$fee_session_group_id,'amount'=>$feeAmount,'student_session_id'=>$student_session_id,'is_system'=>1,'voucher_id'=>$created_voucher_id,'arrear_info'=>$arrearInfo));
                                            $voucher_item_array = array(
                                                'fee_voucher_id' => $created_voucher_id,
                                                'fee_groups_feetype_id' => $fee_groups_feetype_id,
                                                'fee_session_group_id' => $fee_session_group_id,
                                                'amount' => $feeAmount,
                                                'discount' => 0.00,
                                                'student_fees_master_id' => $student_fees_master_id,
                                                'arrear_info' => $arrearInfo,
                                           );
                                           $response = $this->student_model->CreateFeeVoucherItem($voucher_item_array);
                                    }
                                }
                            }
                            // print_r("112");
                            // exit;
                         
                         
                        }
                      
                    }
                }
           
            }


            public function add_fee_voucher_manually(){
                if (!$this->rbac->hasPrivilege('fee_voucher', 'can_add')) {
                    access_denied();
                }
                $remaining_month_years = array();
                $current_session_id                      = $this->setting_model->getCurrentSession();
                $session_detail  = $this->session_model->get($current_session_id);
                $session_from = $session_detail['from_date'];
                $session_to = $session_detail['to_date'];
                $current_date = date('Y-m-d');
                if(!$session_from && !$session_to){
                    $session_from = date('Y-01-01',strtotime($current_date));
                    $session_to = date('Y-12-31',strtotime($current_date));
                }
                $datetime1 = new DateTime($session_to);
                $datetime2 = new DateTime($current_date);
                        while ($datetime2 < $datetime1) {
                            $given_month = $datetime2->format('m-Y');
                            $remaining_month_years[] =  $given_month;
                            $datetime2->modify('+1 month');
                            // break;
                        }
                  
                $data['title']           = 'Add Fee Voucher';
                $voucher_student_ids = array();
                $voucher_students                   = $this->studentfee_model->getStudentsWithVoucher($current_session_id);
                if(!empty($voucher_students)){
                    foreach ($voucher_students as $key => $value) {
                        $voucher_student_ids[] = $value['student_id'];
                    }
                }
                if(!empty($voucher_student_ids)){
                    $voucher_student_ids = array_unique($voucher_student_ids);
                }
                $remaining_students                   = $this->student_model->getStudentsWithoutVoucher($voucher_student_ids);
            //   print_r( $datetime2);
            //   exit;
            $class             = $this->class_model->get();
            $data['classlist'] = $class;
                $session                   = $this->session_model->get();
                $data['studentlist']       = $remaining_students;
                $data['monthslist']       = $remaining_month_years;
                $button                  = $this->input->post('search');
                $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
                $data['sch_setting']     = $this->sch_setting_detail;
            
                if ($this->input->server('REQUEST_METHOD') == "GET") {
                
                    // $resultlist         = $this->studentfee_model->getAllFeeVouchers();
                    // $data['resultlist'] = $resultlist;
                    $this->load->view('layout/header', $data);
                    $this->load->view('studentfee/addStudentFeeVoucher', $data);
                    $this->load->view('layout/footer', $data);
                } else {
                   
                    $student       = $this->input->post('student_id');
                    $month_year       = $this->input->post('month_year');
                    $month_year = date('m-Y',strtotime($month_year));
                    $search      = $this->input->post('search');
                    if (isset($search)) {
                        if ($search == 'search_filter') {
                            $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');
                            $this->form_validation->set_rules('month_year', "Month/Year", 'trim|required|xss_clean');
                            if ($this->form_validation->run() == false) {
                                $this->load->view('layout/header', $data);
                                $this->load->view('studentfee/addStudentFeeVoucher', $data);
                                $this->load->view('layout/footer', $data);
                            } else {
                                $getStudentSessionFromID = $this->studentfee_model->getStudentLatestSessionID($student,$current_session_id);
                                $student_session_id = $getStudentSessionFromID['id'];
                                $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                                redirect('student/student_addfee_with_voucher/'.$student_session_id.'/'.$student.'/'.$month_year);
                            }
                        }
                      
                    }
                }
            }

}
