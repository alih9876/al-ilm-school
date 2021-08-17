<?php

use Omnipay\Common\Issuer;

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feefinalize extends Admin_Controller {

    function __construct() {
        parent::__construct();
    }

    function index() {
        if (!$this->rbac->hasPrivilege('fees_type', 'can_view')) {
            access_denied();
        }
       
        $feegroup_result = $this->feetype_model->getFeeByInvoice();
        $data['feetypeList'] = $feegroup_result;
        // print("<pre>".print_r($data,true)."<pre>"); exit;
        // echo "<pre>";
        //print_r($_POST); exit;
        if(isset($_POST)){
            $data['post'] = $_POST;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/feefinalize/feefinalizeList', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id) {
        if (!$this->rbac->hasPrivilege('fees_type', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        $this->feetype_model->remove($id);
        redirect('admin/feetype/index');
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('fees_type', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feetype/index');
        $data['id'] = $id;
        $feetype = $this->feetype_model->get($id);
        $data['feetype'] = $feetype;
        $feegroup_result = $this->feetype_model->get();
        $data['feetypeList'] = $feegroup_result;
        $this->form_validation->set_rules(
                'name', $this->lang->line('name'), array(
            'required',
            array('check_exists', array($this->feetype_model, 'check_exists'))
                )
        );
        $this->form_validation->set_rules('code', $this->lang->line('code'), 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feetype/feetypeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'type' => $this->input->post('name'),
                'code' => $this->input->post('code'),
                'description' => $this->input->post('description'),
            );
            $this->feetype_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$this->lang->line('update_message').'</div>');
            redirect('admin/feetype/index');
        }
    }

    function update_fee_status() {
        if (!$this->rbac->hasPrivilege('fees_type', 'can_edit')) {
            access_denied();
        }
        //print_r($_POST); exit;
        $receipt = explode(".", $_POST['id']);
        $invoice_id        = $receipt[0];
        $receipt_no        = $receipt[1];
        if(empty($receipt_no)){
            return "No";
        }
        $feegroup_result = $this->feetype_model->update_fee_status($invoice_id,$receipt_no);
    }

    function update_fee_status_selected() {
        if (!$this->rbac->hasPrivilege('fees_type', 'can_edit')) {
            access_denied();
        }
        //print_r($_POST['id_array']); exit;
        foreach ($_POST["id_array"] as $receipt ){
            $receipt = explode(".", $receipt);
            $invoice_id        = $receipt[0];
            $receipt_no        = $receipt[1];
            if(empty($receipt_no)){
                continue;
            }
            $feegroup_result = $this->feetype_model->update_fee_status_selected($invoice_id,$receipt_no );
        }
    }
    // function update_all_json(){
    //     $feegroup_result = $this->feetype_model->update_all_json();
    // }
}

?>