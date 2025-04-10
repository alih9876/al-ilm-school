<style>
    .parent-div {
        border: 1px solid #dadada;
        height: auto;
        width: 100%;
        margin-top: 1vw;
        padding: 0.5vw;
    }

    .main-div {
        border: 1px solid #dadada;
        height: auto;
        width: 100%;
        padding: 0.5vw;
    }

    .sec-div {
        border: 1px solid #dadada;
        height: auto;
        width: 100%;
    }

    .paid {
        border: 1px solid #dadada;
        height: 8vw;
        width: 99%;
        background: green;
        margin: 2vw 0.5% 0.5% 0.5%;
    }

    .flex-item{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    .flex-item-2{
        display: block;
        justify-content: center;
        align-items: center;
        /* flex-wrap: wrap; */
    }

    .month {
        font-size: 1.4vw;
        color: white;
        font-weight: 500;
        margin: 0.6vw auto;
    }

    .reload {
        width: 1.4vw;
        height: 1.4vw;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .reload img{
        width: 1vw;
        height: 1vw;
    }

    .plus {
        width: 1.4vw;
        height: 1.4vw;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .plus img{
        width: 1.6vw;
        height: 1.6vw;
    }

    .table-div{
        width: 100%;
        border-collapse: collapse;
    }

    .table-div td,
    .table-div th{
        text-align: center;
        border: 1px solid #dadada;
        position: relative;
    }

    .table-div th{
        padding: 0.6vw;
    }

    .table-div td {
        background: rgba(201, 201, 201, 0.2);
        padding: 0.4vw;
    }

    .table-div td .edit,
    .table-div th .edit{
        display: inline-block;
        color: grey;
        border: none;
        padding-top: 0.3vw;
    }

    .table-div td .editable{
        top: -0.1vw;
        position: relative;
    }

    .table-div td .online{
        background: green;
        color: white;
        padding: 0 0.6vw;
        font-size: 1vw;
        border-radius: 0.2vw;
    }

    .table-div td .action,
    .table-div th .action{
        display: inline-block;
        background: white;
        border-radius: 0.2vw;
        padding: 0.2vw 0.6vw;
        border: none;
    }

    .table-div td .action img,
    .table-div th .action img{
        width: 1vw;
        height: 1vw;
    }

    .payable{
        border: 1px solid #dadada;
        height: 6vw;
        width: 99%;
        background: #000052;
        margin: 2vw 0.5% 0.5% 0.5%;
    }

    .payable-options{
        width: 100%;
        color: white;
        font-size: 1vw;
        display: flex;
    }

    .payable-item{
        border: 1px solid white;
        padding: 0.4vw 0.6vw;
    }

    .grid{
        display: grid;
        grid-template-columns: 2fr 2fr;
    }

    .grid-item{
        font-size: 1.4vw;
        text-align: center;
        background: green;
        border: 0.2px solid white;
        font-weight: 500;
        color: white;
        padding: 0.6vw;
    }

    .two-col{
        grid-column: 1 / span 2;
    }

</style>

<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$language = $this->customlib->getLanguage();
$language_name = $language["short_code"];
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12">
            <section class="content-header">
                <h1>
                    <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?>
                    <small><?php echo $this->lang->line('student_fee'); ?></small></h1>
            </section>
        </div>

        <div>
            <a id="sidebarCollapse" class="studentsideopen"><i class="fa fa-navicon"></i></a>
            <aside class="studentsidebar">
                <div class="stutop" id="">
                    <!-- Create the tabs -->
                    <div class="studentsidetopfixed">
                        <p class="classtap"><?php echo $student["class"]; ?> <a href="#" data-toggle="control-sidebar"
                                                                                class="studentsideclose"><i
                                        class="fa fa-times"></i></a></p>
                        <ul class="nav nav-justified studenttaps">
                            <?php foreach ($class_section as $skey => $svalue) {
                                ?>
                                <li <?php
                                if ($student["section_id"] == $svalue["section_id"]) {
                                    echo "class='active'";
                                }
                                ?> ><a href="#section<?php echo $svalue["section_id"] ?>"
                                       data-toggle="tab"><?php print_r($svalue["section"]); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <?php foreach ($class_section as $skey => $snvalue) {
                            ?>
                            <div class="tab-pane <?php
                            if ($student["section_id"] == $snvalue["section_id"]) {
                                echo "active";
                            }
                            ?>" id="section<?php echo $snvalue["section_id"]; ?>">
                                <?php
                                foreach ($studentlistbysection as $stkey => $stvalue) {
                                    if ($stvalue['section_id'] == $snvalue["section_id"]) {
                                        ?>
                                        <div class="studentname">
                                            <a class=""
                                               href="<?php echo base_url() . "studentfee/addfee/" . $stvalue["id"] ?>">
                                                <div class="icon"><img
                                                            src="<?php echo base_url() . $stvalue["image"]; ?>"
                                                            alt="User Image"></div>
                                                <div class="student-tittle"><?php echo $stvalue["firstname"] . " " . $stvalue["lastname"]; ?></div>
                                            </a>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        <?php } ?>
                        <div class="tab-pane" id="sectionB">
                            <h3 class="control-sidebar-heading">Recent Activity 2</h3>
                        </div>

                        <div class="tab-pane" id="sectionC">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <div class="tab-pane" id="sectionD">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <!-- /.tab-pane -->
                    </div>
                </div>
            </aside>
        </div>
    </div>
    <!-- /.control-sidebar -->
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-4">
                                <h3 class="box-title"><?php echo "Student Installments"; ?></h3>
                            </div>
                            <div class="col-md-8">
                                <div class="btn-group pull-right">
                                    <a href="<?php echo base_url() ?>studentfee" type="button"
                                       class="btn btn-primary btn-xs">
                                        <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('back'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div><!--./box-header-->
                    <div class="box-body" style="padding-top:0;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="sfborder">
                                    <div class="col-md-2">
                                        <img width="115" height="115" class="round5" src="<?php
                                        if (!empty($student['image'])) {
                                            echo base_url() . $student['image'];
                                        } else {
                                            echo base_url() . "uploads/student_images/no_image.png";
                                        }
                                        ?>" alt="No Image">
                                    </div>

                                    <div class="col-md-10">
                                        <div class="row">
                                            <table class="table table-striped mb0 font13">
                                                <tbody>
                                                <tr>
                                                    <th class="bozero"><?php echo $this->lang->line('name'); ?></th>
                                                    <td class="bozero"><?php echo $student['firstname'] . " " . $student['lastname'] ?></td>

                                                    <th class="bozero"><?php echo $this->lang->line('class_section'); ?></th>
                                                    <td class="bozero"><?php echo $student['class'] . " (" . $student['section'] . ")" ?> </td>
                                                </tr>
                                                <tr>
                                                    <th><?php echo "Father/Guardian Name"; ?></th>
                                                    <td><?php echo $student['guardian_name']; ?></td>
                                                    <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                    <td><?php echo $student['admission_no']; ?></td>
                                                </tr>
                                                <tr>
                                                    <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                                    <td><?php echo $student['mobileno']; ?></td>
                                                    <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                    <td> <?php echo $student['roll_no']; ?>
                                                    </td>
                                                </tr>
                                               

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="col-md-12">
                                <div style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;"></div>
                            </div>
                        </div>
                        <?php if ($this->rbac->hasPrivilege('student_instalment_plan', 'can_edit')) { 
                              if ($isPaidCount == 0) {
                            ?>
                                        <a href="<?php echo base_url(); ?>student/student_editfee_with_voucher/<?php echo $student['student_session_id'] ?>/<?php echo $student['id'] ?>"
                                       class="btn btn-success btn-sm  pull-right" data-toggle="tooltip"
                                       title="Edit Instalment Plan" data-original-title="">
                                        Edit Instalment Plan
                                    </a>
                                    <?php  } }?>
                        <div class="row no-print">
                            <div class="col-md-12 mDMb10">
                                <!-- <a href="#" class="btn btn-sm btn-info printSelected"><i
                                            class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?>
                                </a>

                                <button type="button" class="btn btn-sm btn-warning collectSelected" id="load"
                                        data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><i
                                            class="fa fa-money"></i> <?php echo $this->lang->line('collect') . " " . $this->lang->line('selected') ?>
                                </button> -->
                              

                                <span class="pull-right"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <div class="download_label"><?php echo $this->lang->line('student_fees') . ": " . $student['firstname'] . " " . $student['lastname'] ?> </div>

                            <?php
                              

                                if (!empty($student_all_vouchers)) {
                                    $grand_total = 0;
                                    $total_paid = 0;
                                    $remaining = 0;
                                    $package = 0;
                                    $initialPayment = 0;
                                  
                                    ?>
    <div class="parent-div">

    
    <div id="flashMessage">
    <?php if ($this->session->flashdata('msg')) { ?> <?php echo $this->session->flashdata('msg') ?>  <?php } ?>
    </div>   
                        <?php  foreach ($student_all_vouchers as $key => $voucher) {
                         
                            $grand_total = $voucher->total_after_initial_payment;
                            $package = $voucher->total_actual_amount;
                            $initialPayment = $voucher->initial_payment;
                            $remaining = $grand_total-$total_paid;
                            $total_paid = $voucher->total_paid_payment;
                              // echo $remaining;
                            // echo $grand_total;
                            // echo $total_paid;
                            ?>
                          <?php if($key == 0){ ?>

                            <div class="sec-div">
                            <div class="paid">
                                <div class="flex-item month"><?php echo "Fee Group Details"; ?>
            
                                </div>
                            </div>
                            <table class="table-div">
                                <tr>
                                    <th>Fee Group</th>
                                    <!-- <th>Fee Code</th> -->
                                    <th>Amount (Rs.)</th>
                                    <!-- <th>Action</th> -->
                                </tr>
                                <?php foreach ($voucher->voucherDetail as $detail_key => $voucher_item) {
                                    if($voucher_item->has_adjustment){
                                        continue;
                                    }
                                        $Amount = $voucher_item->amount == 0 ? $voucher_item->fee_group_fee_type_amount : $voucher_item->amount;
                                    ?>
                                    <tr>
                                    <td><?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_name = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_name = $voucher_item->name;
                                }
                                ?>

                                <?php
                                echo $fee_value_name;
                                ?></td>
                                    <!-- <td> <?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_code = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_code = $voucher_item->code;
                                }
                                ?>

                                <?php echo $fee_value_code; ?></td> -->
                                    <td>
                                        <span class="editable"><?php echo ceil($Amount) ?></span>
                                        <!-- <button class="edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                            </svg>
                                        </button> -->
                                    </td>
                                 
                       
                                </tr>
                                    <?php } ?>

                            </table>
                        </div>
                    </div>

                    <?php } ?>

                          <?php  if(!$voucher->is_paid && $voucher->is_payable){

                            //UNPAID_PAYMENTS
                                
                           
                            ?>
                                                                <div class="main-div"><div class="sec-div">
                                        <div class="payable">
                                            <?php
                                            $Balance = 0 ;
                                          
                                            if($voucher->has_adjustment){
                                                if($voucher->has_adjustment_paid){
                                                    $Balance += $voucher->net_amount;
                                                }
                                                else{
                                                    $Balance += $voucher->net_amount + $voucher->adjustment_amount; 
                                                }
                                            }
                                            else{
                                                $Balance =  $voucher->net_amount;
                                            }

                                         

                                         
                                                ?>
                                         
                                           
                                            <div class="flex-item month"><?php echo date('F Y',strtotime(($voucher->due_date))); ?> - Balance: <?php echo ceil(number_format($Balance,2,'.','')) ?></div>
                                            <div class="flex-item payable-options">

                                            
                        <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) { 
                               if($key == $last_key  && $voucher->has_adjustment){
                                    if($voucher->has_adjustment_paid){
                                        if($unpaidID != null && $unpaidID==$voucher->id){
                            ?>
                                                <div class="flex-item payable-item">
                                                    
                                                    Collect Fee &nbsp;
                                                    <a data-toggle="modal" data-target="#collect_fee_modal_<?php echo $voucher->id ?>"  href="#" class="btn-xs" title="Collect Fee">
                <i class="fa fa-plus"></i></a>



                <div class="modal fade" id="collect_fee_modal_<?php echo $voucher->id ?>" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="center" class="modal-title"><?php echo "Collect Voucher: ".date('F Y',strtotime(($voucher->due_date))); ?></h4>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                <form id="myCollectForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/collect_student_voucher" method="post">
                    <div class="box-body">
                    <input type="hidden" name="collect_fee_voucher_id" id="collect_fee_voucher_id" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_adjustment_paid" id="voucher_adjustment_paid" value="<?php echo $voucher->has_adjustment_paid; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount_2" id="voucher_net_amount_2" value="<?php echo $voucher->net_amount; ?>">
                    <input type="hidden" name="collect_fee_voucher_serial_number" id="collect_fee_voucher_serial_number" value="<?php echo $voucher->serial_number; ?>">
                    <input type="hidden" name="collect_voucher_student_session_id" id="collect_voucher_student_session_id" value="<?php echo $voucher->student_session_id; ?>">
                        <!-- <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/> -->
                        <div class="form-group">
                            <label style="color:black" for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="collect_date" name="collect_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small class="req"> </small></label>
                            <div class="col-sm-9">

                                <input type="number" autofocus="" class="form-control modal_amount" id="collect_receipt_no" name="collect_receipt_no" value="">

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> </small></label>
                            <div class="col-sm-9">
                                <?php if($voucher->has_adjustment){
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                else{
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                ?>
                                <input readonly type="text" autofocus="" class="form-control modal_amount" id="collect_amount" name="collect_amount" value="<?php echo $netTotalAmount ?>"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                     




                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="collect_description" name="collect_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn cfees"  id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?></button>
                    <!-- <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button> -->
               
            </div>
            </form>
        </div>

    </div>
</div>

                                                </div>

                                                <?php }}}

                                                else {
                                                    if($unpaidID != null && $unpaidID==$voucher->id){
                                                    ?>
                                                    <div class="flex-item payable-item">
                                                    
                                                    Collect Fee &nbsp;
                                                    <a data-toggle="modal" data-target="#collect_fee_modal_2_<?php echo $voucher->id ?>"  href="#" class="btn-xs" title="Collect Fee">
                                                    <i class="fa fa-plus"></i></a>


                                                    
                <div class="modal fade" id="collect_fee_modal_2_<?php echo $voucher->id ?>" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="center" class="modal-title"><?php echo "Collect Voucher: ".date('F Y',strtotime(($voucher->due_date))); ?></h4>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                <form id="myCollectForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/collect_student_voucher" method="post">
                    <div class="box-body">
                    <input type="hidden" name="collect_fee_voucher_id" id="collect_fee_voucher_id_4" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment_4" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_adjustment_paid" id="voucher_adjustment_paid_4" value="<?php echo $voucher->has_adjustment_paid; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount_4" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount_2" id="voucher_net_amount_4" value="<?php echo $voucher->net_amount; ?>">
                    <input type="hidden" name="collect_fee_voucher_serial_number" id="collect_fee_voucher_serial_number_4" value="<?php echo $voucher->serial_number; ?>">
                    <input type="hidden" name="collect_voucher_student_session_id" id="collect_voucher_student_session_id_4" value="<?php echo $voucher->student_session_id; ?>">
                        <!-- <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/> -->
                        <div class="form-group">
                            <label style="color:black" for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="collect_date_4" name="collect_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small class="req"> </small></label>
                            <div class="col-sm-9">

                                <input type="number" autofocus="" class="form-control modal_amount" id="collect_receipt_no_4" name="collect_receipt_no" value="">

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> </small></label>
                            <div class="col-sm-9">
                                <?php if($voucher->has_adjustment){
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                else{
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                ?>
                                <input readonly type="text" autofocus="" class="form-control modal_amount" id="collect_amount_4" name="collect_amount" value="<?php echo $netTotalAmount ?>"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                     




                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="collect_description_4" name="collect_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn cfees"  id="load4" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?></button>
                    <!-- <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button> -->
               
            </div>
            </form>
        </div>

    </div>
</div>
                                                </div>
                                         <?php       }}?>


                                       <?php  if($key == $last_key  && $voucher->has_adjustment){
                                                     if($voucher->has_adjustment_paid){
                                                        if($unpaidID != null && $unpaidID==$voucher->id){  ?>
                                                <div class="flex-item payable-item">
                                                    Mark As Paid &nbsp;
                                                    <a data-toggle="modal" data-target="#challan_modal_<?php echo $voucher->id ?>"  href="#" class="btn-xs" title="Mark As Paid">
                <i class="fa fa-money"></i></a>
                                                </div>

                                                <div class="modal fade" id="challan_modal_<?php echo $voucher->id ?>" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="left" class="modal-title">Voucher Payment Date</h4>
            </div>
            <div align="left" class="modal-body">
                <!-- Your form goes here -->
               
                <form id="myForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/add_student_voucher" method="post">
                    <input type="hidden" name="fee_voucher_id" id="fee_voucher_id" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="voucher_student_session_id" id="voucher_student_session_id" value="<?php echo $voucher->student_session_id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_adjustment_paid" id="voucher_adjustment_paid_2" value="<?php echo $voucher->has_adjustment_paid; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount" id="voucher_net_amount" value="<?php echo $voucher->net_amount; ?>">
                    <label align="left" for="inputField">Payment Date:</label>
                    <input id="payment_date" name="payment_date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('payment_date'); ?>" />
                        <span class="text-danger"><?php echo form_error('payment_date'); ?></span>
                    <br>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
 <?php }}} else{
     if($unpaidID != null && $unpaidID==$voucher->id){
    ?>
                                                <div class="flex-item payable-item">
                                                Mark As Paid &nbsp;
                                                <a data-toggle="modal" data-target="#challan_modal_2_<?php echo $voucher->id ?>"  href="#" class="btn-xs" title="Mark As Paid">
            <i class="fa fa-money"></i></a>
                                            </div>

                                            <div class="modal fade" id="challan_modal_2_<?php echo $voucher->id ?>" role="dialog">
<div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 style="color:black" align="left" class="modal-title">Voucher Payment Date</h4>
        </div>
        <div align="left" class="modal-body">
            <!-- Your form goes here -->
           
            <form id="myForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/add_student_voucher" method="post">
                <input type="hidden" name="fee_voucher_id" id="fee_voucher_id_5" value="<?php echo $voucher->id; ?>">
                <input type="hidden" name="voucher_student_session_id" id="voucher_student_session_id_5" value="<?php echo $voucher->student_session_id; ?>">
                <input type="hidden" name="voucher_adjustment" id="voucher_adjustment_5" value="<?php echo $voucher->has_adjustment; ?>">
                <input type="hidden" name="voucher_adjustment_paid" id="voucher_adjustment_paid_5" value="<?php echo $voucher->has_adjustment_paid; ?>">
                <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount_5" value="<?php echo $voucher->adjustment_amount; ?>">
                <input type="hidden" name="voucher_net_amount" id="voucher_net_amount_5" value="<?php echo $voucher->net_amount; ?>">
                <label align="left" for="inputField">Payment Date:</label>
                <input id="payment_date_5" name="payment_date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('payment_date'); ?>" />
                    <span class="text-danger"><?php echo form_error('payment_date'); ?></span>
                <br>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>
</div>

 <?php }} ?>



<?php  }  ?>
                                                <div class="flex-item payable-item">
                                                    Print Voucher &nbsp;
                                                    <a style="color:white;" href="<?php echo base_url(); ?>studentfee/generateVoucherPDF/<?php echo $voucher->id ?>"
                                                    >
                                                    <img  src="<?php echo base_url(); ?>backend/usertemplate/assets/img/printer.svg" alt="">
                                    </a>
                                                 
                                                </div>
                                             
                                                
                                                <?php if(!$voucher->has_adjustment){ ?>
                                                <?php if ($this->rbac->hasPrivilege('voucher_adjustment', 'can_add')) {
                                                      if($unpaidID != null && $unpaidID==$voucher->id){ ?>
                                                  
                                            <div class="flex-item payable-item">
                                                    Adjustment &nbsp;
                                                    <a data-toggle="modal" data-target="#adjustment_modal_<?php echo $voucher->id ?>"  href="#" class="btn-xs" title="Add Adjustment">
                <i class="fa fa-edit"></i></a>
                                                </div>

                                                <div class="modal fade" id="adjustment_modal_<?php echo $voucher->id ?>" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="left" class="modal-title">Voucher Adjustment Amount</h4>
            </div>
            <div align="left" class="modal-body">
                <!-- Your form goes here -->
                <form id="myForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/add_voucher_adjustment" method="post">
                    <input type="hidden" name="fee_voucher_id" id="fee_voucher_id" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="hidden_check" id="hidden_check" value="0">
                    <input type="hidden" name="voucher_student_session_id" id="voucher_student_session_id" value="<?php echo $voucher->student_session_id; ?>">
                    <input type="hidden" name="voucher_original_amount" id="voucher_original_amount" value="<?php echo  $voucher->net_amount; ?>">
                    <input type="hidden" name="voucher_instalments" id="voucher_instalments" value="<?php echo  $voucher->total_instalments; ?>">
                    <label align="left" for="inputField">Amount:</label>
                    <input required id="payment_amount" name="payment_amount" placeholder="Enter Amount" type="number" class="form-control"  value="<?php echo set_value('payment_amount'); ?>" />
                    <div style="display:none" id="HiddenInputs">
                        <br>
                        <input  id="collect_date_adjustment" name="collect_date_adjustment" placeholder="Select Date" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                        <span class="text-danger"><?php echo form_error('payment_amount'); ?></span>
                        <br>
                    <input required id="receipt_no_adjustment" name="receipt_no_adjustment" placeholder="Enter Receipt No" type="number" class="form-control"  value="<?php echo set_value('receipt_no_adjustment'); ?>" />
                        <br>
                        <div class="form-group">
                          
                            <div class="col-sm-12">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee_adjustment" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee_adjustment" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee_adjustment" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee_adjustment" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee_adjustment" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee_adjustment" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                </div>    
                   
                    <br>
                    <br>
                    <button type="button" id="voucherupdate" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
    </div>
                                                    <?php  } }}  ?>
                                              

                                                <!-- <div class="flex-item payable-item">
                                                    Add School Fine &nbsp;
                                                    <button class="plus">
                                                        <img src="<?php echo base_url(); ?>backend/usertemplate/assets/img/plus.svg" alt="">
                                                    </button>
                                                </div>
                                                <div class="flex-item payable-item">
                                                    Adjustment &nbsp;
                                                    <button class="plus">
                                                        <img src="<?php echo base_url(); ?>backend/usertemplate/assets/img/plus.svg" alt="">
                                                    </button>
                                                </div> -->
                                                <div class="flex-item payable-item">
                                                    Due Date: <?php echo date('d-m-Y',strtotime(($voucher->due_date))); ?> &nbsp;
                                                    <button class="reload">
                                                        <img src="<?php echo base_url(); ?>backend/usertemplate/assets/img/calendar.svg" alt="">
                                                    </button>
                                                </div>
                                            
                                                <div class="flex-item payable-item">
                                                <a  href="<?php echo base_url(); ?>studentfee/edit_student_challan_2/<?php echo $voucher->student_session_id; ?>/<?php echo $voucher->student_id; ?>/<?php echo $voucher->id; ?>" class="btn-xs" data-toggle="tooltip" title="Edit Voucher" data-original-title="">
                <i class="fa fa-edit"></i>
                </a>
                </div>
                   <?php  if(!$voucher->has_adjustment){  ?>
                                                <?php } ?>
                                            </div>
                                        </div>

                                    </div></div>


                                    <!-- if($voucher->has_adjustment){ -->
                                    <?php if($voucher->has_adjustment && $voucher->adjustment_amount != 0.00){

                                      
                                        $CountCheck = 0;
                                        $StudentSessionID = $voucher->student_session_id;
                                        $AdjustmentAmount = $voucher->adjustment_amount;
                                        $AmountOri = $voucher->total_amount;
                                        $HasAdjustPaid = $voucher->has_adjustment_paid;
                                       
                                        ?>
                            <table class="table-div">
                                <tr>
                                    <th>Fee Group</th>
                                    <!-- <th>Fee Code</th> -->
                                    <th>Amount (Rs.)</th>
                                    <th>Status</th>
                                    <th>Receipt No</th>
                                    <th>Payment Detail</th>
                                    <th>Action</th>
                                </tr>
                                <?php foreach ($voucher->voucherDetail as $detail_key => $voucher_item) {
                                        if(!$voucher_item->has_adjustment){
                                            continue;
                                        }
                                        $CountCheck += 1;
                                        $Amount = $voucher_item->amount == 0 ? $voucher_item->fee_group_fee_type_amount : $voucher_item->amount;
                                    ?>
                                    <tr>
                                    <td><?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_name = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_name = $voucher_item->name;
                                }
                                ?>

                                <?php
                                echo $fee_value_name;
                                ?></td>
                                    <!-- <td> <?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_code = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_code = $voucher_item->code;
                                }
                                ?>

                                <?php echo $fee_value_code; ?></td> -->
                                    <td>
                                        <span class="editable"><?php echo (int)($Amount) ?></span>
                                      
                                    </td>
                                    <td>
                                        <?php if($voucher_item->has_paid){
                                         
                                            ?>
                                            <span class="label label-success"><?php echo $this->lang->line('paid'); ?></span>
                                        <?php  }
                                        else {  ?>
                                            <span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span>  
                                   <?php   }
                                        ?>
                                      
                                    </td>
                                    <td>
                                    <?php echo $voucher_item->payment_receipt_no; ?>
                                    </td>
                                    <td>
                                    <?php echo $voucher_item->payment_detail ?>
                                    </td>
                                <td> 


                                <?php
                                   if($unpaidID != null && $unpaidID==$voucher->id){
                                       if($CountCheck == 2){
                                        if(!$voucher_item->has_paid){
                                    ?>
                                    
                                    <a data-toggle="modal" data-target="#collect_adjustment_modal_12<?php echo $voucher_item->id ?>"  href="#" class="edit" title="Collect Adjustment">
                                    <i class="fa fa-plus"></i></a>

                                    <div class="modal fade" id="collect_adjustment_modal_12<?php echo $voucher_item->id ?>" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="center" class="modal-title"><?php echo "Collect Adjustment: ".date('F Y',strtotime(($voucher->due_date))); ?></h4>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                <form id="myCollectForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/collect_student_voucher_adjustment" method="post">
                    <div class="box-body">
                    <input type="hidden" name="collect_fee_voucher_id" id="collect_fee_voucher_id_12" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_id" id="collect_fee_voucher_item_id_12" value="<?php echo $voucher_item->id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_adjustment_id" id="collect_fee_voucher_item_adjustment_id_12" value="<?php echo $voucher_item->adjustment_id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_student_fee_master_id" id="collect_fee_voucher_item_student_fee_master_id_12" value="<?php echo $voucher_item->student_fees_master_id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment_12" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount_12" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount_2" id="voucher_net_amount_13" value="<?php echo $voucher->net_amount; ?>">
                    <input type="hidden" name="collect_fee_voucher_serial_number" id="collect_fee_voucher_serial_number_12" value="<?php echo $voucher->serial_number; ?>">
                    <input type="hidden" name="collect_voucher_student_session_id" id="collect_voucher_student_session_id_12" value="<?php echo $voucher->student_session_id; ?>">
                        <!-- <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/> -->
                        <div class="form-group">
                            <label style="color:black" for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="collect_date_12" name="collect_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small class="req"> </small></label>
                            <div class="col-sm-9">

                                <input type="number" autofocus="" class="form-control modal_amount" id="collect_receipt_no_2" name="collect_receipt_no" value="">

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> </small></label>
                            <div class="col-sm-9">
                                <?php if($voucher_item->has_adjustment){
                                    $netTotalAmount = (int)$voucher_item->actual_amount;
                                }
                                else{
                                    $netTotalAmount = (int)$voucher_item->actual_amount;
                                }
                                ?>
                                <input readonly type="text" autofocus="" class="form-control modal_amount" id="collect_amount_12" name="collect_amount" value="<?php echo $netTotalAmount ?>"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                     




                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="collect_description_12" name="collect_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn cfees"  id="load_12" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?></button>
                    <!-- <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button> -->
               
            </div>
            </form>
        </div>

    </div>
</div>

                                <?php  }else{
                                    if($voucher->adjustment_amount > 0){
                                    ?>
                                    <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                        data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                        data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                        data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                        data-voucher_item_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                        data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucherAdjustment12" class="edit">
                       <i class="fa fa-undo"></i>
                    </button>    


                          <?php      }else{ ?>
                            <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                        data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                        data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                        data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                        data-voucher_item_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                        data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucherAdjustmentNegative2" class="edit">
                       <i class="fa fa-undo"></i>
                    </button>    
                    <?php      }}} else{
                              if($key == $last_key  && $voucher->has_adjustment){
                                if($voucher->has_adjustment_paid){ 
                                
                                      ?>

<a data-toggle="modal" data-target="#collect_fee_modal_16_<?php echo $voucher->id ?>"  href="#" class="edit" title="Collect Fee">
                                    <i class="fa fa-plus"></i></a>

                                    <div class="modal fade" id="collect_fee_modal_16_<?php echo $voucher->id ?>" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="center" class="modal-title"><?php echo "Collect Voucher: ".date('F Y',strtotime(($voucher->due_date))); ?></h4>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                <form id="myCollectForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/collect_student_voucher" method="post">
                    <div class="box-body">
                    <input type="hidden" name="collect_fee_voucher_id" id="collect_fee_voucher_id_16" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment_16" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_adjustment_paid" id="voucher_adjustment_paid_16" value="<?php echo $voucher->has_adjustment_paid; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount_16" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount_2" id="voucher_net_amount_16" value="<?php echo $voucher->net_amount; ?>">
                    <input type="hidden" name="collect_fee_voucher_serial_number" id="collect_fee_voucher_serial_number_16" value="<?php echo $voucher->serial_number; ?>">
                    <input type="hidden" name="collect_voucher_student_session_id" id="collect_voucher_student_session_id_16" value="<?php echo $voucher->student_session_id; ?>">
                        <!-- <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/> -->
                        <div class="form-group">
                            <label style="color:black" for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="collect_date_16" name="collect_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small class="req"> </small></label>
                            <div class="col-sm-9">

                                <input type="number" autofocus="" class="form-control modal_amount" id="collect_receipt_no_16" name="collect_receipt_no" value="">

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> </small></label>
                            <div class="col-sm-9">
                                <?php if($voucher->has_adjustment){
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                else{
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                ?>
                                <input readonly type="text" autofocus="" class="form-control modal_amount" id="collect_amount_16" name="collect_amount" value="<?php echo $netTotalAmount ?>"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                     




                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="collect_description_16" name="collect_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn cfees"  id="load16" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?></button>
                    <!-- <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button> -->
               
            </div>
            </form>
        </div>

    </div>
</div>

                      <?php    } ?>






                     <?php  }else{ 
                        ?>   

                         
                        
    <a data-toggle="modal" data-target="#collect_fee_modal_17_<?php echo $voucher->id ?>"  href="#" class="edit" title="Collect Fee">
                                    <i class="fa fa-plus"></i></a>

                                    <div class="modal fade" id="collect_fee_modal_17_<?php echo $voucher->id ?>" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="center" class="modal-title"><?php echo "Collect Voucher: ".date('F Y',strtotime(($voucher->due_date))); ?></h4>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                <form id="myCollectForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/collect_student_voucher" method="post">
                    <div class="box-body">
                    <input type="hidden" name="collect_fee_voucher_id" id="collect_fee_voucher_id_17" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment_17" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_adjustment_paid" id="voucher_adjustment_paid_17" value="<?php echo $voucher->has_adjustment_paid; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount_17" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount_2" id="voucher_net_amount_17" value="<?php echo $voucher->net_amount; ?>">
                    <input type="hidden" name="collect_fee_voucher_serial_number" id="collect_fee_voucher_serial_number_17" value="<?php echo $voucher->serial_number; ?>">
                    <input type="hidden" name="collect_voucher_student_session_id" id="collect_voucher_student_session_id_17" value="<?php echo $voucher->student_session_id; ?>">
                        <!-- <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/> -->
                        <div class="form-group">
                            <label style="color:black" for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="collect_date_17" name="collect_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small class="req"> </small></label>
                            <div class="col-sm-9">

                                <input type="number" autofocus="" class="form-control modal_amount" id="collect_receipt_no_17" name="collect_receipt_no" value="">

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> </small></label>
                            <div class="col-sm-9">
                                <?php if($voucher->has_adjustment){
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                else{
                                    $netTotalAmount = (int)$voucher->net_amount;
                                }
                                ?>
                                <input readonly type="text" autofocus="" class="form-control modal_amount" id="collect_amount_17" name="collect_amount" value="<?php echo $netTotalAmount ?>"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                     




                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="collect_description_17" name="collect_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn cfees"  id="load17" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?></button>
                    <!-- <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button> -->
               
            </div>
            </form>
        </div>

    </div>
</div>

                


              <?php    }}}     ?> 



                           <?php       ?>
                                        <?php 
                                            ?>
                                          <?php 
                                             if($unpaidID != null && $unpaidID==$voucher->id){
                                         if($CountCheck == 2){
                                            if(!$voucher_item->has_paid){
                                        ?>
                                          <button title="Delete Adjustment" data-voucher_id="<?php echo $voucher_item->fee_voucher_id; ?>"
                                            data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                                            data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                                            data-voucher_adjustment_amount="<?php echo $AdjustmentAmount; ?>"
                                            data-voucher_amount="<?php echo $AmountOri; ?>"
                                            data-has_voucher_adjustment_paid="<?php echo $HasAdjustPaid; ?>"
                                            data-student_session_id="<?php echo $StudentSessionID; ?>" id="deleteAdjustment2" class="edit">
                                           <i class="fa fa-trash"></i>
                                        </button>
                                        <?php }}} ?>
                                        <?php }  ?>
                                    </td>
                                </tr>
                                   
                                        
                                
                            </table>
                        </div>
                    </div>

                        <?php if($voucher->has_edit){
                               $StudentSessionID3 = $voucher->student_session_id;
                               $AmountOri3 = $voucher->total_amount;
                            ?>

                            <table class="table-div">
                                <tr>
                                    <th>New Fee Group</th>
                                    <th>Amount (Rs.)</th>
                                    <th>Action</th>
                                </tr>
                                <tr>
                                <?php foreach ($voucher->voucherDetail as $detail_key => $voucher_item) {
                                        if(!$voucher_item->has_edit && $voucher_item->arrear_info == null){
                                            continue;
                                        }
                                        // $CountCheck += 1;
                                        $Amount = $voucher_item->amount == 0 ? $voucher_item->fee_group_fee_type_amount : $voucher_item->amount;
                                    ?>
                                    <tr>
                                    <td><?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_name = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_name = $voucher_item->name;
                                }
                                ?>

                                <?php
                                echo $fee_value_name;
                                ?></td>
                                
                                    <td>
                                        <span class="editable"><?php echo ceil($Amount) ?></span>
                                      
                                    </td>
                                 
                              
                                
                                 

                                   <td>
                                <?php 
                                   if($unpaidID != null && $unpaidID==$voucher->id){
                                   if(!$voucher_item->has_edit){
                                       ?>
<?php } else{  ?>

    <button title="Delete Edit Group" data-voucher_id="<?php echo $voucher_item->fee_voucher_id; ?>"
                                            data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                                            data-voucher_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                                            data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                                            data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                                            data-voucher_adjustment_amount="<?php echo $AdjustmentAmount; ?>"
                                            data-voucher_amount="<?php echo $AmountOri3; ?>"
                                            data-has_voucher_adjustment_paid="<?php echo $HasAdjustPaid; ?>"
                                            data-student_session_id="<?php echo $StudentSessionID3; ?>" id="deleteEdit2" class="edit">
                                           <i class="fa fa-trash"></i>
                                        </button>
 <?php       }}  ?>

                                   </td>

                                </tr>
                                    <?php } ?>
                                </tr>
                            </table>
                        <?php } ?>
                    <?php }else{
                    
                    $StudentSessionID2 = $voucher->student_session_id;
                    $AmountOri2 = $voucher->total_amount;
              
                        // if($voucher->has_edit){
                        ?>
                            
                        <table class="table-div">
                                <tr>
                                    <th>Fee Group</th>
                                    <!-- <th>Fee Code</th> -->
                                    <th>Amount (Rs.)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                <?php foreach ($voucher->voucherDetail as $detail_key => $voucher_item) {
                                        if(!$voucher_item->has_edit && $voucher_item->arrear_info == null){
                                            continue;
                                        }
                                        // $CountCheck += 1;
                                        $Amount = $voucher_item->amount == 0 ? $voucher_item->fee_group_fee_type_amount : $voucher_item->amount;
                                    ?>
                                    <tr>
                                    <td><?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_name = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_name = $voucher_item->name;
                                }
                                ?>

                                <?php
                                echo $fee_value_name;
                                ?></td>
                                    <!-- <td> <?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_code = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_code = $voucher_item->code;
                                }
                                ?>

                                <?php echo $fee_value_code; ?></td> -->
                                    <td>
                                        <span class="editable"><?php echo ceil($Amount) ?></span>
                                      
                                    </td>
                                 
                              
                                    <!-- <td>
                                        <?php if($voucher_item->has_paid){
                                         
                                            ?>
                                            <span class="label label-success"><?php echo $this->lang->line('paid'); ?></span>
                                        <?php  }
                                        else {  ?>
                                            <span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span>  
                                   <?php   }
                                        ?>
                                      
                                    </td>
                                     <td>
                                        
                                     </td> -->
                                    <td>
                                        <?php 
                                        if(!$voucher_item->has_edit){
                                        if($voucher_item->has_paid){
                                            ?>
                                            <span class="label label-success"><?php echo $this->lang->line('paid'); ?></span>
                                        <?php  }
                                        else {
                                            if($voucher_item->amount > 0.00){
                                            ?>
                                            <span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span>  
                                   <?php   } else { ?>
                                            <span class="label label-success"><?php echo $this->lang->line('paid'); ?></span>
                            <?php       }
                                } }
                                        ?>
                                      
                                    </td>

                                   <td>
                                <?php 
                                   if($unpaidID != null && $unpaidID==$voucher->id){
                                   if(!$voucher_item->has_edit){
                                        if(!$voucher_item->has_paid){ ?>
                                   <a data-toggle="modal" data-target="#collect_adjustment_modal_3_<?php echo $voucher_item->id ?>"  href="#" class="edit" title="Collect Adjustment">
                                    <i class="fa fa-plus"></i></a>

                                    <div class="modal fade" id="collect_adjustment_modal_3_<?php echo $voucher_item->id ?>" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="center" class="modal-title"><?php echo "Collect Adjustment(ONE-TIME): ".date('F Y',strtotime(($voucher->due_date))); ?></h4>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                <form id="myCollectForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/collect_student_voucher_adjustment_onetime" method="post">
                    <div class="box-body">
                    <input type="hidden" name="collect_fee_voucher_id" id="collect_fee_voucher_id_4" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_id" id="collect_fee_voucher_item_id_4" value="<?php echo $voucher_item->id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_adjustment_id" id="collect_fee_voucher_item_adjustment_id_4" value="<?php echo $voucher_item->adjustment_id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_student_fee_master_id" id="collect_fee_voucher_item_student_fee_master_id_4" value="<?php echo $voucher_item->student_fees_master_id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment_4" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_previous_adjustment" id="voucher_previous_adjustment_4" value="<?php echo $voucher->has_previous_voucher_adjustment; ?>">
                    <input type="hidden" name="voucher_previous_adjustment_amount" id="voucher_previous_adjustment_amount_4" value="<?php echo $voucher->has_previous_voucher_adjustment_amount; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount_4" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount_2" id="voucher_net_amount_4" value="<?php echo $voucher->net_amount; ?>">
                    <input type="hidden" name="collect_fee_voucher_serial_number" id="collect_fee_voucher_serial_number_4" value="<?php echo $voucher->serial_number; ?>">
                    <input type="hidden" name="collect_voucher_student_session_id" id="collect_voucher_student_session_id_4" value="<?php echo $voucher->student_session_id; ?>">
                        <!-- <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/> -->
                        <div class="form-group">
                            <label style="color:black" for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="collect_date_4" name="collect_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small class="req"> </small></label>
                            <div class="col-sm-9">

                                <input type="number" autofocus="" class="form-control modal_amount" id="collect_receipt_no_4" name="collect_receipt_no" value="">

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> </small></label>
                            <div class="col-sm-9">
                                <?php if($voucher_item->has_adjustment){
                                    $netTotalAmount = (int)$voucher_item->actual_amount;
                                }
                                else{
                                    $netTotalAmount = (int)$voucher_item->actual_amount;
                                }
                                ?>
                                <input readonly type="text" autofocus="" class="form-control modal_amount" id="collect_amount_4" name="collect_amount" value="<?php echo $netTotalAmount ?>"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                     




                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="collect_description_4" name="collect_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn cfees"  id="load_4" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?></button>
                    <!-- <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button> -->
               
            </div>
            </form>
        </div>

    </div>
</div>

<?php } else{   ?>

    <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                data-voucher_is_paid="<?php echo $voucher->is_paid; ?>"
                        data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                        data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                        data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                        data-voucher_item_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                        data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucherAdjustmentOneTime" class="edit">
                       <i class="fa fa-undo"></i>
                    </button>    


<?php }} else{  ?>

    <button title="Delete Edit Group" data-voucher_id="<?php echo $voucher_item->fee_voucher_id; ?>"
                                            data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                                            data-voucher_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                                            data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                                            data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                                            data-voucher_adjustment_amount="<?php echo $AdjustmentAmount; ?>"
                                            data-voucher_amount="<?php echo $AmountOri2; ?>"
                                            data-has_voucher_adjustment_paid="<?php echo $HasAdjustPaid; ?>"
                                            data-student_session_id="<?php echo $StudentSessionID2; ?>" id="deleteEdit" class="edit">
                                           <i class="fa fa-trash"></i>
                                        </button>
 <?php       }}  ?>

                                   </td>

                                </tr>
                                    <?php } ?>
                            </table>


               <?php      ?>

                            <?php  } }
                            else {
                                //PAID_PAYMENTS
                                // $total_paid += $voucher->net_amount;
                                $remaining = $grand_total - $total_paid;
                                ?>
 <div class="main-div">


                              


                                    <div class="sec-div">
                                        <?php
                                        $CountCheck2 = 0;
                                        if($voucher->has_adjustment){
                                            if(!$voucher->has_adjustment_forwarded){
                                                if($voucher->has_adjustment_paid){
                                                    $class = "paid";
                                                    $Balance = 0;
                                                }
                                                else{
                                                    $class = "payable"; 
                                                    $Balance = $voucher->adjustment_amount; 
                                                }
                                            }
                                            else{
                                                $class = "paid";
                                                $Balance = 0;
                                            }
                                        }
                                        else{
                                            $class = "paid";
                                            $Balance = 0;
                                        }
                                        ?>
                                        <div class="<?php echo $class; ?>">
                                            <div align="center" class="flex-item-2 month">
                                                <?php echo date('F Y',strtotime(($voucher->due_date))); ?> - Balance: <?php echo ceil($Balance); ?>
                                        
                                            Paid: 
                                            <?php if($voucher->has_adjustment){
                                                if($voucher->has_adjustment_paid){
                                                    if($voucher->adjustment_amount < 0){
                                                        $AD_Amount = -($voucher->adjustment_amount);
                                                        if($AD_Amount == $voucher->net_amount){
                                                            $PAID = $AD_Amount;
                                                        }
                                                        else{
                                                            $PAID = $voucher->net_amount;
                                                        }
                                                    }
                                                    else{
                                                        $PAID = $voucher->net_amount+ $voucher->adjustment_amount;  
                                                    }
                                                ?>
                                                <?php echo ceil(number_format( $PAID,2,'.','')) ?>
                                            <?php }else{  ?>
                                                <?php echo ceil(number_format($voucher->net_amount,2,'.','')) ?>
                                       <?php     }} else { ?>
                                                <?php echo ceil($voucher->net_amount) ?>
                                            <?php } ?>

                                            <!-- <?php echo  $voucher->net_amount?> -->
                                                        <br>
                                                        <?php echo "Paid Date: " .date('d-m-Y',strtotime($voucher->payment_date)); ?>
                                                     
                                                      
                                                <?php
                                        
                                                if($paidID != null && $paidID==$voucher->id){
                                                  
                                                    if(!$voucher->has_adjustment){
                                                    ?>
                                             
                                             <br>
                                                          <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                            data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucher" class="edit">
                                           <i class="fa fa-undo"></i>
                                        </button>
                                            <?php }
                                        else if($voucher->linked_adjustment_id != null){  ?>
                                        <br>
                                            <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                            data-linked_adjustment_id="<?php echo $voucher->linked_adjustment_id; ?>"
                                            data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucherWithGreatAdjustment" class="edit">
                                           <i class="fa fa-undo"></i>
                                        </button>
                                   <?php     } }     ?>
                                        
                                              
                                            </div>
                                        </div>
                                        <table class="table-div">
                                <tr>
                                    <th>Fee Group</th>
                                    <!-- <th>Fee Code</th> -->
                                    <th>Amount (Rs.)</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Receipt_No</th>
                                    <th>Payment Details</th>
                                    <th>Action</th>
                                </tr>
                                <?php foreach ($voucher->voucherDetail as $detail_key => $voucher_item) {
                                        if((!$voucher_item->has_edit && $voucher_item->arrear_info == null) && (!$voucher_item->has_adjustment)){
                                            continue;
                                        }
                                        else if($voucher_item->has_edit){
                                            continue;
                                        }
                                        else if($voucher_item->arrear_info != null){
                                            continue;
                                        }
                                    

                                        $CountCheck2 += 1;
                                        $Amount = $voucher_item->amount == 0 ? $voucher_item->fee_group_fee_type_amount : $voucher_item->amount;
                                    ?>
                                    <tr>
                                    <td><?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_name = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_name = $voucher_item->name;
                                }
                                ?>

                                <?php
                                echo $fee_value_name;
                                ?></td>
                                    <!-- <td> <?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_code = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_code = $voucher_item->code;
                                }
                                ?>

                                <?php echo $fee_value_code; ?></td> -->
                                    <td>
                                        <span class="editable"><?php echo ceil($Amount) ?></span>
                                      
                                    </td>
                                    <td>
                                        <?php if($voucher_item->has_paid){
                                         
                                            ?>
                                            <span class="label label-success"><?php echo $this->lang->line('paid'); ?></span>
                                        <?php  }
                                        else {  ?>
                                            <span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span>  
                                   <?php   }
                                        ?>
                                      
                                    </td>
                                    <td>
                                        <span class="editable"><?php echo date('d-m-Y h:i:s A',strtotime($voucher_item->payment_time)); ?></span>
                                      
                                    </td>

                                    <td>
                                        <span class="editable"><?php echo $voucher_item->payment_receipt_no; ?></span>
                                      
                                    </td>
                                

                                    <td>
                                    <?php echo $voucher_item->payment_detail ?>
                                    </td>
                                    <td>
                                        <?php
                                        if($paidID != null && $paidID==$voucher->id){
                                          
                                            if($CountCheck2 == 1){        // MEANS INSTALMENT ENTRY
                                                    if($voucher->has_adjustment){
                                                        if($voucher->linked_adjustment_id == null){
                                                if($voucher->adjustment_amount > 0){
                                                // echo $CountCheck2;
                                            ?>
                                             <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                            data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucher2" class="edit">
                                           <i class="fa fa-undo"></i>
                                        </button>
                                        <?php   } else{
                                                  $postive = -($voucher->adjustment_amount);
                                                  if($voucher->net_amount > $postive){
                                             ?>
                                            <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                            data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucher3" class="edit">
                                           <i class="fa fa-undo"></i>
                                        </button>

                                    <?php    }} }}} else{
                                            // echo $CountCheck2;
                                                if($voucher->has_adjustment && $voucher->has_adjustment_paid && !$voucher->has_adjustment_forwarded){
                                                    if($voucher->adjustment_amount > 0){
                                            ?>

                                            <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                data-voucher_is_paid="<?php echo $voucher->is_paid; ?>"
                        data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                        data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                        data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                        data-voucher_item_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                        data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucherAdjustment2" class="edit">
                       <i class="fa fa-undo"></i>
                    </button>    

                                 <?php  } else{ 
                                      $postive2 = -($voucher->adjustment_amount);
                                      if($voucher->net_amount > $postive2 && !$voucher->is_paid){
                                    ?>
                                    <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                data-voucher_is_paid="<?php echo $voucher->is_paid; ?>"
                        data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                        data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                        data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                        data-voucher_item_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                        data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucherAdjustmentNegative" class="edit">
                       <i class="fa fa-undo"></i>
                    </button>    

                             <?php    }elseif($voucher->net_amount <= $postive2 && $voucher->is_paid){ ?>
                                
                                <button title="Revert" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                data-voucher_is_paid="<?php echo $voucher->is_paid; ?>"
                        data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                        data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                        data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                        data-voucher_item_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                        data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="revertVoucherAdjustmentNegative3" class="edit">
                       <i class="fa fa-undo"></i>
                    </button>    

                        <?php     }}} else{ 
                                if($voucher->is_paid && !$voucher->has_adjustment_paid){  ?>
                                    <button title="Forward Adjustment" style="color:black"  data-voucher_id="<?php echo $voucher->id; ?>"
                                data-voucher_is_paid="<?php echo $voucher->is_paid; ?>"
                                data-voucher_has_adjustment_paid="<?php echo $voucher->has_adjustment_paid; ?>"
                        data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                        data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                        data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                        data-voucher_item_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                        data-student_session_id="<?php echo $voucher->student_session_id; ?>" id="forwardAdjustment" class="edit">
                       <i class="fa fa-arrow-right"></i>
                    </button>    
                    <br>

                                
                        <?php  }   ?>
                                    <a data-toggle="modal" data-target="#collect_adjustment_modal_2_<?php echo $voucher_item->id ?>"  href="#" class="edit" title="Collect Adjustment">
                                    <i class="fa fa-plus"></i></a>

                                    <div class="modal fade" id="collect_adjustment_modal_2_<?php echo $voucher_item->id ?>" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="color:black" align="center" class="modal-title"><?php echo "Collect Adjustment: ".date('F Y',strtotime(($voucher->due_date))); ?></h4>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                <form id="myCollectForm_<?php echo $voucher->id ?>" action="<?php echo base_url(); ?>studentfee/collect_student_voucher_adjustment_2" method="post">
                    <div class="box-body">
                    <input type="hidden" name="collect_fee_voucher_id" id="collect_fee_voucher_id_3" value="<?php echo $voucher->id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_id" id="collect_fee_voucher_item_id_3" value="<?php echo $voucher_item->id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_adjustment_id" id="collect_fee_voucher_item_adjustment_id_2" value="<?php echo $voucher_item->adjustment_id; ?>">
                    <input type="hidden" name="collect_fee_voucher_item_student_fee_master_id" id="collect_fee_voucher_item_student_fee_master_id_3" value="<?php echo $voucher_item->student_fees_master_id; ?>">
                    <input type="hidden" name="voucher_adjustment" id="voucher_adjustment_3" value="<?php echo $voucher->has_adjustment; ?>">
                    <input type="hidden" name="voucher_adjustment_amount" id="voucher_adjustment_amount_3" value="<?php echo $voucher->adjustment_amount; ?>">
                    <input type="hidden" name="voucher_net_amount_2" id="voucher_net_amount_3" value="<?php echo $voucher->net_amount; ?>">
                    <input type="hidden" name="collect_fee_voucher_serial_number" id="collect_fee_voucher_serial_number_3" value="<?php echo $voucher->serial_number; ?>">
                    <input type="hidden" name="collect_voucher_student_session_id" id="collect_voucher_student_session_id_3" value="<?php echo $voucher->student_session_id; ?>">
                        <!-- <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/> -->
                        <div class="form-group">
                            <label style="color:black" for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="collect_date_3" name="collect_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small class="req"> </small></label>
                            <div class="col-sm-9">

                                <input type="number" autofocus="" class="form-control modal_amount" id="collect_receipt_no_3" name="collect_receipt_no" value="">

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> </small></label>
                            <div class="col-sm-9">
                                <?php if($voucher_item->has_adjustment){
                                    $netTotalAmount = (int)$voucher_item->actual_amount;
                                }
                                else{
                                    $netTotalAmount = (int)$voucher_item->actual_amount;
                                }
                                ?>
                                <input readonly type="text" autofocus="" class="form-control modal_amount" id="collect_amount_3" name="collect_amount" value="<?php echo $netTotalAmount ?>"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                     




                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cash" autocomplete="off" checked><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                  <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                 <label style="color:black" class="radio-inline">
                                    <input type="radio" name="collect_payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="color:black" for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="collect_description_3" name="collect_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn cfees"  id="load_3" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?></button>
                    <!-- <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button> -->
               
            </div>
            </form>
        </div>

    </div>
</div>


                          <?php       }} } ?>
                                        </td>

                                </tr>
                                    <?php } ?>

                                     
                                </table>


                                <?php if($voucher->has_edit){
                               $StudentSessionID4 = $voucher->student_session_id;
                               $AmountOri4 = $voucher->total_amount;
                            ?>

                            <table class="table-div">
                                <tr>
                                    <th>New Fee Group</th>
                                    <th>Amount (Rs.)</th>
                                    <!-- <th>Action</th> -->
                                </tr>
                                <tr>
                                <?php foreach ($voucher->voucherDetail as $detail_key => $voucher_item) {
                                        if(!$voucher_item->has_edit && $voucher_item->arrear_info == null){
                                            continue;
                                        }
                                        // $CountCheck += 1;
                                        $Amount = $voucher_item->amount == 0 ? $voucher_item->fee_group_fee_type_amount : $voucher_item->amount;
                                    ?>
                                    <tr>
                                    <td><?php
                                if ($voucher_item->arrear_info != null) {
                                    $fee_value_name = $voucher_item->arrear_info;
                                } else {
                                    $fee_value_name = $voucher_item->name;
                                }
                                ?>

                                <?php
                                echo $fee_value_name;
                                ?></td>
                                
                                    <td>
                                        <span class="editable"><?php echo ceil($Amount) ?></span>
                                      
                                    </td>
                                 
                              
                                
                                 

                                   <!-- <td>
                                <?php 
                                   if($unpaidID != null && $unpaidID==$voucher->id){
                                   if(!$voucher_item->has_edit){
                                       ?>
<?php } else{  ?>

    <button title="Delete Edit Group" data-voucher_id="<?php echo $voucher_item->fee_voucher_id; ?>"
                                            data-voucher_item_id="<?php echo $voucher_item->id; ?>"
                                            data-voucher_master_id="<?php echo $voucher_item->student_fees_master_id; ?>"
                                            data-voucher_item_amount="<?php echo $voucher_item->amount; ?>"
                                            data-voucher_item_adjustment_id="<?php echo $voucher_item->adjustment_id; ?>"
                                            data-voucher_adjustment_amount="<?php echo $AdjustmentAmount; ?>"
                                            data-voucher_amount="<?php echo $AmountOri3; ?>"
                                            data-has_voucher_adjustment_paid="<?php echo $HasAdjustPaid; ?>"
                                            data-student_session_id="<?php echo $StudentSessionID3; ?>" id="deleteEdit2" class="edit">
                                           <i class="fa fa-trash"></i>
                                        </button>
 <?php       }}  ?>

                                   </td> -->

                                </tr>
                                    <?php } ?>
                                </tr>
                            </table>
                        <?php } ?>
                                    </div>
                                </div>
                            
                  <?php      } } ?>
                               





                                <div class="main-div"><div class="sec-div">
                                        <div class="grid">
                                            <div class="grid-item">
                                                Package: Rs <?php echo ceil(number_format($package,2, '.', '')); ?>
                                            </div>
                                            <div class="grid-item">
                                                Initial Payment: Rs <?php echo ceil(number_format($initialPayment,2, '.', '')); ?>
                                            </div>
                                            <div class="grid-item two-col">
                                                Payable: Rs <?php echo ceil(number_format($grand_total,2, '.', '')); ?>
                                            </div>
                                            <div class="grid-item">
                                                Paid: Rs <?php echo ceil(number_format($total_paid,2, '.', '')); ?>
                                            </div>
                                            <div class="grid-item">
                                                Balance: Rs <?php echo ceil(number_format($remaining,2, '.', '')); ?>
                                            </div>
                                            <!-- <div class="grid-item">
                                                Discount: Rs 0.00
                                            </div> -->
                                            <!-- <div class="grid-item">
                                                &nbsp;
                                            </div> -->
                                        </div>
                                    </div></div>
                            </div>
                                    <?php  }  ?>
                        

                          
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>


            </div>
            <!--/.col (left) -->

        </div>

    </section>

</div>


<div class="modal fade" id="myFeeseditModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                    <div class="box-body">
                        <input type="hidden" class="form-control" id="edit_parent_app_key"
                               value="<?php echo $student['parent_app_key'] ?>" readonly="readonly"/>
                        <input type="hidden" class="form-control" id="edit_guardian_phone"
                               value="<?php echo $student['guardian_phone'] ?>" readonly="readonly"/>
                        <input type="hidden" class="form-control" id="edit_guardian_email"
                               value="<?php echo $student['guardian_email'] ?>" readonly="readonly"/>
                        <input type="hidden" class="form-control" id="edit_student_session_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="edit_fee_session_group_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="edit_student_fees_master_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="edit_fee_groups_feetype_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" name="deposite_id" class="form-control" id="deposite_id" value=""
                               readonly="readonly"/>
                        <input type="hidden" name="total_amount" class="form-control" id="edit_total_amount" value=""
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="edit_balance_remaining" value=""
                               readonly="readonly"/>

                        <input type="hidden" name="inv_no" class="form-control" id="inv_no" value=""
                               readonly="readonly"/>
                        <!-- <?php
                        echo $this->lang->line(strtolower($fee_deposits_value->payment_mode)); ?> -->
                        <div class="form-group">
                            <label for="inputEmail3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input id="edit_date" name="admission_date" placeholder="" type="text"
                                       class="form-control date_fee"
                                       value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"
                                       readonly="readonly"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small
                                        class="req"> *</small></label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="edit_receipt_no"
                                       name="edit_receipt_no" value="0" required>

                                <span class="text-danger" id="edit_receipt_no_error"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small
                                        class="req"> *</small></label>
                            <div class="col-sm-9">
                                <input type="text" autofocus="" class="form-control modal_amount" id="edit_amount"
                                       value="0.00" required>

                                <span class="text-danger" id="edit_amount_error"></span>
                            </div>
                        </div>

                        <?php if ($this->rbac->hasPrivilege('discount', 'can_edit')) { ?>
                            <div class="form-group">
                                <label for="inputPassword3"
                                       class="col-sm-3 control-label"> <?php echo $this->lang->line('discount'); ?><?php echo $this->lang->line('group'); ?></label>
                                <div class="col-sm-9">
                                    <select class="form-control modal_discount_group" id="edit_discount_group">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>

                                    <span class="text-danger" id="edit_discount_group_error"></span>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="form-group">
                            <?php if ($this->rbac->hasPrivilege('discount', 'can_edit')) { ?>
                                <label for="inputPassword3"
                                       class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?><small
                                            class="req"> *</small></label>
                            <?php } ?>
                            <div class="col-sm-9">
                                <div class="row">
                                    <?php if ($this->rbac->hasPrivilege('discount', 'can_edit')) { ?>
                                        <div class="col-md-5 col-sm-5">
                                            <div class="">
                                                <input type="text" class="form-control" id="edit_amount_discount"
                                                       value="0.00">

                                                <span class="text-danger" id="edit_amount_discount_error"></span></div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-2 col-sm-2 ltextright">

                                        <label for="inputPassword3"
                                               class="control-label"><?php echo $this->lang->line('fine'); ?><small
                                                    class="req">*</small></label>
                                    </div>
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" class="form-control" id="edit_amount_fine" value="0.00">

                                            <span class="text-danger" id="edit_amount_fine_error"></span>
                                        </div>
                                    </div>
                                </div>
                            </div><!--./col-sm-9-->
                        </div>


                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?><?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label class="radio-inline">

                                    <!-- $a = $fee_deposits_value->payment_mode; -->

                                    <input type="radio" name="edit_payment_mode_fee"
                                           value="Cash"><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="edit_payment_mode_fee" value="Cheque"
                                    ><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="edit_payment_mode_fee" value="DD"
                                    ><?php echo $this->lang->line('dd'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="edit_payment_mode_fee" value="bank_transfer"
                                    ><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="edit_payment_mode_fee" value="upi"
                                    ><?php echo $this->lang->line('upi'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="edit_payment_mode_fee" value="card"
                                    ><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="edit_payment_mode_error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="edit_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-default pull-left"
                        data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <button type="button" class="btn cfees edit_button" id="load"
                        data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('edit'); ?> </button>

            </div>
        </div>

    </div>
</div>


<div class="modal fade" id="myFeesModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                    <div class="box-body">
                        <!-- <?php echo $fee_value->amount; ?> -->
                        <input type="hidden" class="form-control" id="parent_app_key"
                               value="<?php echo $student['parent_app_key'] ?>" readonly="readonly"/>
                        <input type="hidden" class="form-control" id="guardian_phone"
                               value="<?php echo $student['guardian_phone'] ?>" readonly="readonly"/>
                        <input type="hidden" class="form-control" id="guardian_email"
                               value="<?php echo $student['guardian_email'] ?>" readonly="readonly"/>
                        <input type="hidden" class="form-control" id="student_fees_master_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="fee_groups_feetype_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="student_session_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="fee_session_group_id" value="0"
                               readonly="readonly"/>
                        <input type="hidden" class="form-control" id="total_amount" value="" readonly="readonly"/>
                        <input type="hidden" class="form-control" id="balance_remaining" value="" readonly="readonly"/>
                        <div class="form-group">
                            <label for="inputEmail3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input id="date" name="admission_date" placeholder="" type="text"
                                       class="form-control date_fee"
                                       value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>"
                                       readonly="readonly"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label">Receipt Number.<small
                                        class="req"> *</small></label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="receipt_no"
                                       value="0" required>

                                <span class="text-danger" id="receipt_no_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small
                                        class="req"> *</small></label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="amount" value="0"
                                       required>

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>


                        <?php if ($this->rbac->hasPrivilege('discount', 'can_add')) { ?>
                            <div class="form-group">
                                <label for="inputPassword3"
                                       class="col-sm-3 control-label"> <?php echo $this->lang->line('discount'); ?><?php echo $this->lang->line('group'); ?></label>
                                <div class="col-sm-9">
                                    <select class="form-control modal_discount_group" id="discount_group">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>

                                    <span class="text-danger" id="discount_group_error"></span>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="form-group">
                            <?php if ($this->rbac->hasPrivilege('discount', 'can_add')) { ?>
                                <label for="inputPassword3"
                                       class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?><small
                                            class="req"> *</small></label>
                            <?php } ?>
                            <div class="col-sm-9">
                                <div class="row">
                                    <?php if ($this->rbac->hasPrivilege('discount', 'can_add')) { ?>
                                        <div class="col-md-5 col-sm-5">
                                            <div class="">
                                                <input type="text" class="form-control" id="amount_discount" value="0">

                                                <span class="text-danger" id="amount_discount_error"></span></div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-2 col-sm-2 ltextright">

                                        <label for="inputPassword3"
                                               class="control-label"><?php echo $this->lang->line('fine'); ?><small
                                                    class="req">*</small></label>
                                    </div>
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" class="form-control" id="amount_fine" value="0">

                                            <span class="text-danger" id="amount_fine_error"></span>
                                        </div>
                                    </div>
                                </div>
                            </div><!--./col-sm-9-->
                        </div>


                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?><?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cash"
                                           checked="checked"><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee"
                                           value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee"
                                           value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee"
                                           value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee"
                                           value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee"
                                           value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-default pull-left"
                        data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <button type="button" class="btn cfees save_button" id="load"
                        data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?><?php echo $this->lang->line('colct_fees'); ?> </button>

            </div>
        </div>

    </div>
</div>


<div class="modal fade" id="myDisApplyModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center discount_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal">
                    <div class="box-body">
                        <input type="hidden" class="form-control" id="student_fees_discount_id" value=""/>
                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('payment_id'); ?> <small
                                        class="req">*</small></label>
                            <div class="col-sm-9">

                                <input type="text" class="form-control" id="discount_payment_id">

                                <span class="text-danger" id="discount_payment_id_error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3"
                                   class="col-sm-3 control-label"><?php echo $this->lang->line('description'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="dis_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left"
                        data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <button type="button" class="btn cfees dis_apply_button" id="load"
                        data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('apply_discount'); ?></button>
            </div>
        </div>

    </div>
</div>


<div class="delmodal modal fade" id="confirm-discountdelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p>Are you sure want to revert <b class="discount_title"></b> discount, this action is irreversible.</p>
                <p>Do you want to proceed?</p>
                <p class="debug-url"></p>
                <input type="hidden" name="discount_id" id="discount_id" value="">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                        data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-discountdel"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p>Are you sure want to delete <b class="invoice_no"></b> invoice, this action is irreversible.</p>
                <p>Do you want to proceed?</p>
                <p class="debug-url"></p>
                <input type="hidden" name="main_invoice" id="main_invoice" value="">
                <input type="hidden" name="sub_invoice" id="sub_invoice" value="">
                <input type="hidden" name="student_session_id" id="delete_student_session_id" value="">
                <input type="hidden" name="fee_session_group_id" id="delete_fee_session_group_id" value="">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                        data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-ok"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>


<div class="norecord modal fade" id="confirm-norecord" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">


                <p>No Record Found --r</p>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                        data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>

            </div>
        </div>
    </div>
</div>


<div id="listCollectionModal" class="modal fade">
    <div class="modal-dialog">
        <form action="<?php echo site_url('studentfee/addfeegrp'); ?>" method="POST" id="collect_fee_group">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo $this->lang->line('collect') . " " . $this->lang->line('fees'); ?></h4>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary payment_collect"
                            data-loading-text="<i class='fa fa-spinner fa-spin '></i> Processing"><i
                                class="fa fa-money"></i> <?php echo $this->lang->line('pay'); ?></button>
                </div>
            </div>
        </form>
    </div>
</div>


<script type="text/javascript">
    $(document).ready(function () {
        setTimeout(() => {
            $('#flashMessage').css('display','none');
        }, 4000);
     
       
        $('#payment_amount').on('keyup', function(event) {
            var inputValue = $(this).val();
           
            // var VoucherAmount =  $('#voucher_original_amount').val();
            var VoucherAmount =   parseInt($('input[name="voucher_original_amount"]').val());
            if(inputValue >= VoucherAmount){  
                $('#hidden_check').val(1);
                $('#HiddenInputs').css('display','block');
            }
            else{
                $('#hidden_check').val(0);
                $('#HiddenInputs').css('display','none');
            }
            // alert(VoucherAmount)
        });



        $(document).on('click', '#voucherupdate', function (e)
        {   
            var $this = $(this);
            $(this).prop('disabled', true);
            var student_session_id = $('#voucher_student_session_id').val();
            var voucher_id = $('#fee_voucher_id').val();
            var original_amount = parseInt($('#voucher_original_amount').val());
            var voucher_instalments = $('#voucher_instalments').val();
            var payment_amount = $('#payment_amount').val();
            var hiddenCheck = $('#hidden_check').val();
            var collectDateAdjustment = $('#collect_date_adjustment').val();
            var receiptnoAdjustment = $('#receipt_no_adjustment').val();
            let paymentModeAdjustment = $('input[name="collect_payment_mode_fee_adjustment"]:checked').val();
            var url  = '<?php echo base_url(); ?>studentfee/add_voucher_adjustment';

            if(payment_amount == 0 || payment_amount == null){  
                         alert("Please Enter Adjustment Amount Greater Than Zero!");
                         $(this).prop('disabled', false);
                           return;
            }
            if(hiddenCheck == 1){
                if(receiptnoAdjustment == null || receiptnoAdjustment == 0){
                    alert("Please Type Adjustment Receipt Number Greater Than Zero!");
                         $(this).prop('disabled', false);
                           return;
                }
            }
            $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/add_voucher_adjustment'); ?>",
                    data: {paymentModeAdjustment:paymentModeAdjustment,receiptnoAdjustment:receiptnoAdjustment,collectDateAdjustment:collectDateAdjustment,hiddenCheck:hiddenCheck,fee_voucher_id:voucher_id,voucher_student_session_id:student_session_id,voucher_original_amount:original_amount
                        ,voucher_instalments:voucher_instalments,payment_amount:payment_amount}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                            // var message = ""; 
                            // alert(data.message)
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                        } else {
                            // alert(data.message)
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
         

        });
        $(document).on('click', '#deleteAdjustment', function (e)
        {   
            if (confirm('Are you sure you want to delete the adjustment for given voucher?')) {
            var $this = $(this);
            $(this).prop('disabled', true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_amount = $(this).data('voucher_amount');
            var voucher_adjustment_amount = $(this).data('voucher_adjustment_amount');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/delete_voucher_adjustment'); ?>",
                    data: {voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,voucher_item_id:voucher_item_id,student_session_id:student_session_id,voucher_adjustment_amount:voucher_adjustment_amount,voucher_amount:voucher_amount}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                        } else {
                          
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                        }
                      
                      
                    }
                });
            }
        });
        
        


        $(document).on('click', '#deleteAdjustment2', function (e)
        {   
            if (confirm('Are you sure you want to delete the adjustment for given voucher?')) {
            var $this = $(this);
            $(this).prop('disabled', true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_amount = $(this).data('voucher_amount');
            var voucher_adjustment_amount = $(this).data('voucher_adjustment_amount');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/delete_voucher_adjustment'); ?>",
                    data: {voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,voucher_item_id:voucher_item_id,student_session_id:student_session_id,voucher_adjustment_amount:voucher_adjustment_amount,voucher_amount:voucher_amount}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                        } else {
                          
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                        }
                      
                      
                    }
                });
            }
        }); 






          $(document).on('click', '#deleteEdit', function (e)
        {   
            if (confirm('Are you sure you want to delete the edited feegroup for given voucher?')) {
            var $this = $(this);
            $(this).prop('disabled', true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_amount = $(this).data('voucher_amount');
            // alert(voucher_amount)
            var voucher_adjustment_amount = $(this).data('voucher_adjustment_amount');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_master_id = $(this).data('voucher_master_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/delete_voucher_edit_group'); ?>",
                    data: {voucher_master_id:voucher_master_id,voucher_item_amount:voucher_item_amount,voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,voucher_item_id:voucher_item_id,student_session_id:student_session_id,voucher_adjustment_amount:voucher_adjustment_amount,voucher_amount:voucher_amount}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                        } else {
                          
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                        }
                      
                      
                    }
                });
            }
        });
        
        



        $(document).on('click', '#deleteEdit2', function (e)
        {   
            if (confirm('Are you sure you want to delete the edited feegroup for given voucher?')) {
            var $this = $(this);
            $(this).prop('disabled', true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_amount = $(this).data('voucher_amount');
            // alert(voucher_amount)
            var voucher_adjustment_amount = $(this).data('voucher_adjustment_amount');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_master_id = $(this).data('voucher_master_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/delete_voucher_edit_group'); ?>",
                    data: {voucher_master_id:voucher_master_id,voucher_item_amount:voucher_item_amount,voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,voucher_item_id:voucher_item_id,student_session_id:student_session_id,voucher_adjustment_amount:voucher_adjustment_amount,voucher_amount:voucher_amount}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                        } else {
                          
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                        }
                      
                      
                    }
                });
            }
        }); 
   

        
        $(document).on('click', '#revertVoucherWithGreatAdjustment', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');

            if (confirm('Are you sure want to delete payments for voucher: '+voucher_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var adjustment_id = $(this).data('linked_adjustment_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_voucher_payment_great_adjustment'); ?>",
                    data: {fee_voucher_id:voucher_id,adjustment_id:adjustment_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });


        
        $(document).on('click', '#revertVoucher', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');

            if (confirm('Are you sure want to delete payments for voucher: '+voucher_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_voucher_payment'); ?>",
                    data: {fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });
        
        $(document).on('click', '#revertVoucher2', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');

            if (confirm('Are you sure want to delete payments for voucher: '+voucher_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_voucher_payment_2'); ?>",
                    data: {fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });




        $(document).on('click', '#revertVoucher3', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');

            if (confirm('Are you sure want to delete payments for voucher: '+voucher_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_voucher_payment_2'); ?>",
                    data: {fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });
        
        


        $(document).on('click', '#revertVoucherAdjustment', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment'); ?>",
                    data: {fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });






        
        $(document).on('click', '#revertVoucherAdjustment12', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment'); ?>",
                    data: {fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });

        
        





        $(document).on('click', '#revertVoucherAdjustment2', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_is_paid = $(this).data('voucher_is_paid');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment_2'); ?>",
                    data: {fee_voucher_is_paid:voucher_is_paid,fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });









        
        $(document).on('click', '#revertVoucherAdjustmentNegative', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_is_paid = $(this).data('voucher_is_paid');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment_negative'); ?>",
                    data: {fee_voucher_is_paid:voucher_is_paid,fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });




        


        
        $(document).on('click', '#revertVoucherAdjustmentNegative2', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_is_paid = $(this).data('voucher_is_paid');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment_negative'); ?>",
                    data: {fee_voucher_is_paid:voucher_is_paid,fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });





        


        
        $(document).on('click', '#revertVoucherAdjustmentNegative3', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_is_paid = $(this).data('voucher_is_paid');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment_negative'); ?>",
                    data: {fee_voucher_is_paid:voucher_is_paid,fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });
        
        


        $(document).on('click', '#revertVoucherAdjustmentOneTime', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_is_paid = $(this).data('voucher_is_paid');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment_onetime'); ?>",
                    data: {fee_voucher_is_paid:voucher_is_paid,fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });
        
        





        
        $(document).on('click', '#revertVoucherAdjustmentOneTime2', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_is_paid = $(this).data('voucher_is_paid');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to delete payment for Adjustment: '+voucher_item_adjustment_id+', this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/revert_adjustment_payment_onetime'); ?>",
                    data: {fee_voucher_is_paid:voucher_is_paid,fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        }); 





        $(document).on('click', '#forwardAdjustment', function (e)
        {   
            $(this).prop('disabled',true);
            var voucher_id = $(this).data('voucher_id');
            var voucher_is_paid = $(this).data('voucher_is_paid');
            var voucher_has_adjustment_paid = $(this).data('voucher_has_adjustment_paid');
            var voucher_item_id = $(this).data('voucher_item_id');
            var voucher_item_amount = $(this).data('voucher_item_amount');
            var voucher_item_adjustment_id = $(this).data('voucher_item_adjustment_id');
            var voucher_item_master_id = $(this).data('voucher_item_master_id');

            if (confirm('Are you sure want to forward This Adjustment: '+voucher_item_adjustment_id+' To Next Voucher? Once Forwarded, this action is irreversible. Do you want to proceed?')) {
            var $this = $(this);
            var voucher_id = $(this).data('voucher_id');
            var student_session_id = $(this).data('student_session_id');
            $.ajax({
             
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/forward_adjustment'); ?>",
                    data: {voucher_has_adjustment_paid:voucher_has_adjustment_paid,fee_voucher_is_paid:voucher_is_paid,fee_voucher_item_id:voucher_item_id,fee_voucher_item_amount:voucher_item_amount,fee_voucher_item_master_id:voucher_item_master_id,fee_voucher_item_adjustment_id:voucher_item_adjustment_id,fee_voucher_id:voucher_id,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                        } else {
                          
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled',false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + student_session_id;
                            }
                        }
                      
                      
                    }
                });
            }
            else{
                $(this).prop('disabled',false);
            }
        });


        
        $(".date_fee").datepicker({
            format: date_format,
            autoclose: true,
            language: '<?php echo $language_name; ?>',
            endDate: '+0d',
            todayHighlight: true
        });


        $(document).on('click', '.addfee', function () {
            var student_fees_master_id = $(this).data('student_fees_master_id');

            var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
            var student_session_id = $(this).data('student_session_id');
            var fee_session_group_id = $(this).data('fee_session_group_id');

            // alert(fee_groups_feetype_id);

            // var deposite_id = $(this).data('deposite_id');
            // var inv_no = $(this).data('inv_no');
            // var receipt_no = $(this).data('receipt_no');
            // var amount = $(this).data('amount');
            var total_amount = $(this).data('total_amount');
            var balance = $(this).data('balance');
            // var total_amount=$(this).data('total_amount');
            //  console.dir(total_amount);
            // var amount_discount = $(this).data('amount_discount');
            // var amount_fine = $(this).data('amount_fine');
            // var student_session_id =$(this).data('student_session_id');
            // var payment_mode =$(this).data('payment_mode');
            $.ajax({
                url: '<?php echo site_url("studentfee/getdata1") ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    'student_session_id': student_session_id,
                    'fee_session_group_id': fee_session_group_id,
                    'balance': balance,
                    'total_amount': total_amount,
                    'fee_groups_feetype_id': fee_groups_feetype_id,
                    'student_fees_master_id': student_fees_master_id
                },
                success: function (data) {
                    // alert(data.balance);
                    // exit("2");
                    $("#student_fees_master_id").val(data.student_fees_master_id);
                    $("#fee_groups_feetype_id").val(data.fee_groups_feetype_id);
                    $("#student_session_id").val(data.student_session_id);
                    $("#fee_session_group_id").val(data.fee_session_group_id);
                    // $("#deposite_id").val(data.deposite_id);
                    $("#total_amount").val(data.total_amount);
                    $("#amount").val(data.balance);
                    $("#balance_remaining").val(data.balance);
                    // $("#inv_no").val(data.inv_no);
                    // $("#edit_receipt_no").val(data.receipt_no);
                    // $("#edit_amount").val(data.amount);
                    // $("#edit_amount_discount").val(data.amount_discount);
                    // $("#edit_amount_fine").val(data.amount_fine);
                    // $("#edit_payment_mode").val(data.student_fees_master_id);
                    $('#myFeesModal').modal('show');
                }
            });
        });


        $(document).on('click', '.editfee', function () {
            var student_fees_master_id = $(this).data('student_fees_master_id');
            var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
            var student_session_id = $(this).data('student_session_id');
            var fee_session_group_id = $(this).data('fee_session_group_id');
            var deposite_id = $(this).data('deposite_id');
            var date = $(this).data('date');
            var inv_no = $(this).data('inv_no');
            var receipt_no = $(this).data('receipt_no');
            var amount = $(this).data('amount');
            var total_amount = $(this).data('total_amount');
            var balance = $(this).data('balance');
            // alert(balance);
            // var total_amount=$(this).data('total_amount');
            //  console.dir(total_amount);
            var amount_discount = $(this).data('amount_discount');
            var amount_fine = $(this).data('amount_fine');
            var student_session_id = $(this).data('student_session_id');
            var payment_mode = $(this).data('payment_mode');
            $.ajax({
                url: '<?php echo site_url("studentfee/getdata") ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    'student_session_id': student_session_id,
                    'fee_session_group_id': fee_session_group_id,
                    'date': date,
                    'balance': balance,
                    'total_amount': total_amount,
                    'payment_mode': payment_mode,
                    'amount_fine': amount_fine,
                    'amount_discount': amount_discount,
                    'amount': amount,
                    'receipt_no': receipt_no,
                    'fee_groups_feetype_id': fee_groups_feetype_id,
                    'student_fees_master_id': student_fees_master_id,
                    'student_session_id': student_session_id,
                    'deposite_id': deposite_id,
                    'inv_no': inv_no
                },
                success: function (data) {
                    $("#edit_student_fees_master_id").val(data.student_fees_master_id);
                    $("#edit_fee_groups_feetype_id").val(data.fee_groups_feetype_id);
                    $("#edit_student_session_id").val(data.student_session_id);
                    $("#edit_fee_session_group_id").val(data.fee_session_group_id);
                    $("#deposite_id").val(data.deposite_id);
                    $("#edit_total_amount").val(data.total_amount);
                    $("#edit_balance_remaining").val(data.balance);
                    $("#inv_no").val(data.inv_no);
                    $("#edit_date").val(data.date);
                    $("#edit_receipt_no").val(data.receipt_no);
                    $("#edit_amount").val(data.amount);
                    $("#edit_amount_discount").val(data.amount_discount);
                    $("#edit_amount_fine").val(data.amount_fine);
                    if (payment_mode == "Cash") {

                        $('input:radio[name="edit_payment_mode_fee"][value="Cash"]').prop('checked', true);
                    }
                    if (payment_mode == "Cheque") {
                        $('input:radio[name="edit_payment_mode_fee"][value="Cheque"]').prop('checked', true);
                    }

                    if (payment_mode == "DD") {
                        $('input:radio[name="edit_payment_mode_fee"][value="DD"]').prop('checked', true);
                    }

                    if (payment_mode == "bank_transfer") {
                        $('input:radio[name="edit_payment_mode_fee"][value="bank_transfer"]').prop('checked', true);
                    }

                    if (payment_mode == "upi") {
                        $('input:radio[name="edit_payment_mode_fee"][value="upi"]').prop('checked', true);
                    }

                    if (payment_mode == "card") {
                        $('input:radio[name="edit_payment_mode_fee"][value="card"]').prop('checked', true);
                    }

                    // $("#edit_payment_mode").val(data.student_fees_master_id);
                    $('#myFeeseditModal').modal('show');
                }
            });
        });


        $(document).on('click', '.printDoc', function () {
            var main_invoice = $(this).data('main_invoice');
            var sub_invoice = $(this).data('sub_invoice');
            var student_session_id = '<?php echo $student['student_session_id'] ?>';
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByName") ?>',
                type: 'post',
                data: {
                    'student_session_id': student_session_id,
                    'main_invoice': main_invoice,
                    'sub_invoice': sub_invoice
                },
                success: function (response) {
                    Popup(response);
                }
            });
        });
        $(document).on('click', '.printInv', function () {
            var fee_master_id = $(this).data('fee_master_id');
            var fee_session_group_id = $(this).data('fee_session_group_id');
            var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByGroup") ?>',
                type: 'post',
                data: {
                    'fee_groups_feetype_id': fee_groups_feetype_id,
                    'fee_master_id': fee_master_id,
                    'fee_session_group_id': fee_session_group_id
                },
                success: function (response) {
                    Popup(response);
                }
            });
        });
    });
</script>


<script type="text/javascript">
    //////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////

    $(document).on('click', '.edit_button', function (e) {
        var $this = $(this);
        $this.button('loading');
        var form = $(this).attr('frm');
        var feetype = $('#feetype_').val();
        var date = $('#edit_date').val();
        // var total_amount = $('#edit_total_amount').val();
        var amount = $('#edit_amount').val();
        var total_amount = $('#edit_total_amount').val();
        // alert(total_amount);
        // return;
        var receipt_no = $('#edit_receipt_no').val();
        var deposite_id = $('#deposite_id').val();
        var inv_no = $('#inv_no').val();
        var amount_discount = $('#edit_amount_discount').val();
        var amount_fine = $('#edit_amount_fine').val();
        var description = $('#edit_description').val();
        var parent_app_key = $('#edit_parent_app_key').val();
        var guardian_phone = $('#edit_guardian_phone').val();
        var guardian_email = $('#edit_guardian_email').val();
        var student_fees_master_id = $('#edit_student_fees_master_id').val();
        var student_session_id = $('#edit_student_session_id').val();
        var fee_session_group_id = $('#edit_fee_session_group_id').val();
        // console.log(student_fees_master_id);
        var fee_groups_feetype_id = $('#edit_fee_groups_feetype_id').val();
        // console.log(fee_groups_feetype_id);
        var payment_mode = $('input[name="edit_payment_mode_fee"]:checked').val();
        //   console.log(payment_mode);
        var student_fees_discount_id = $('#edit_discount_group').val();
        $.ajax({
            url: '<?php echo site_url("studentfee/editstudentfee") ?>',
            type: 'post',
            data: {
                student_session_id: student_session_id,
                fee_session_group_id: fee_session_group_id,
                total_amount: total_amount,
                inv_no: inv_no,
                deposite_id: deposite_id,
                date: date,
                type: feetype,
                amount: amount,
                amount_discount: amount_discount,
                amount_fine: amount_fine,
                description: description,
                student_fees_master_id: student_fees_master_id,
                fee_groups_feetype_id: fee_groups_feetype_id,
                payment_mode: payment_mode,
                guardian_phone: guardian_phone,
                guardian_email: guardian_email,
                student_fees_discount_id: student_fees_discount_id,
                parent_app_key: parent_app_key,
                receipt_no: receipt_no
            },
            dataType: 'json',
            success: function (response) {
                // console.log(response);
                $this.button('reset');
                if (response.status === "success") {
                    location.reload(true);
                } else if (response.status === "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });


    $(document).on('click', '.save_button', function (e) {
        var $this = $(this);
        $this.button('loading');
        var form = $(this).attr('frm');
        var feetype = $('#feetype_').val();
        var date = $('#date').val();
        var amount = $('#amount').val();
        var balance_remain = $('#balance_remaining').val();
        var total_amount = $('#total_amount').val();
        var receipt_no = $('#receipt_no').val();
        var amount_discount = $('#amount_discount').val();
        var amount_fine = $('#amount_fine').val();
        var net = parseInt(amount) + parseInt(amount_discount);
        if (net > balance_remain) {
            alert("Amount Entered exceeds that of remaining balance!!!");
            $this.button('reset');
            return;
        }

        var description = $('#description').val();
        var parent_app_key = $('#parent_app_key').val();
        var guardian_phone = $('#guardian_phone').val();
        var guardian_email = $('#guardian_email').val();
        var student_fees_master_id = $('#student_fees_master_id').val();
        var fee_groups_feetype_id = $('#fee_groups_feetype_id').val();
        var student_session_id = $('#student_session_id').val();
        var fee_session_group_id = $('#fee_session_group_id').val();
        var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
        var student_fees_discount_id = $('#discount_group').val();

        // alert(student_session_id);
        // exit("1");
        $.ajax({
            url: '<?php echo site_url("studentfee/addstudentfee") ?>',
            type: 'post',
            data: {
                student_session_id: student_session_id,
                fee_session_group_id: fee_session_group_id,
                total_amount: total_amount,
                date: date,
                type: feetype,
                amount: amount,
                amount_discount: amount_discount,
                amount_fine: amount_fine,
                description: description,
                student_fees_master_id: student_fees_master_id,
                fee_groups_feetype_id: fee_groups_feetype_id,
                payment_mode: payment_mode,
                guardian_phone: guardian_phone,
                guardian_email: guardian_email,
                student_fees_discount_id: student_fees_discount_id,
                parent_app_key: parent_app_key,
                receipt_no: receipt_no
            },
            dataType: 'json',
            success: function (response) {
                // console.log(response);
                $this.button('reset');
                if (response.status === "success") {
                    location.reload(true);
                } else if (response.status === "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });
</script>


<script>
    var base_url = '<?php echo base_url() ?>';

    function Popup(data) {
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({"position": "absolute", "top": "-1000000px"});
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/bootstrap/css/bootstrap.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/font-awesome.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/ionicons.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/AdminLTE.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/skins/_all-skins.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/iCheck/flat/blue.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/morris/morris.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/datepicker/datepicker3.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/daterangepicker/daterangepicker-bs3.css">');
        frameDoc.document.write('</head>');
        frameDoc.document.write('<body>');
        frameDoc.document.write(data);
        frameDoc.document.write('</body>');
        frameDoc.document.write('</html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);


        return true;
    }

    $(document).ready(function () {
        $('.delmodal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });
        $('#listCollectionModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });

        $('#confirm-delete').on('show.bs.modal', function (e) {
            $('.invoice_no', this).text("");
            $('#main_invoice', this).val("");
            $('#sub_invoice', this).val("");
            $('#delete_student_session_id', this).val("");
            $('#delete_fee_session_group_id', this).val("");

            // alert($(e.relatedTarget).data('fee_session_group_id'));
            // exit("1");
            $('.invoice_no', this).text($(e.relatedTarget).data('invoiceno'));
            $('#main_invoice', this).val($(e.relatedTarget).data('main_invoice'));
            $('#sub_invoice', this).val($(e.relatedTarget).data('sub_invoice'));
            $('#delete_student_session_id', this).val($(e.relatedTarget).data('student_session_id'));
            $('#delete_fee_session_group_id', this).val($(e.relatedTarget).data('fee_session_group_id'));


        });

        $('#confirm-discountdelete').on('show.bs.modal', function (e) {
            $('.discount_title', this).text("");
            $('#discount_id', this).val("");
            $('.discount_title', this).text($(e.relatedTarget).data('discounttitle'));
            $('#discount_id', this).val($(e.relatedTarget).data('discountid'));
        });

        $('#confirm-delete').on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var main_invoice = $('#main_invoice').val();
            var sub_invoice = $('#sub_invoice').val();
            var student_session_id = $('#delete_student_session_id').val();
            var fee_session_group_id = $('#delete_fee_session_group_id').val();


            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {
                    'student_session_id': student_session_id,
                    'fee_session_group_id': fee_session_group_id,
                    'main_invoice': main_invoice,
                    'sub_invoice': sub_invoice
                },
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });

        $('#confirm-discountdelete').on('click', '.btn-discountdel', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var discount_id = $('#discount_id').val();


            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteStudentDiscount") ?>',
                dataType: 'JSON',
                data: {'discount_id': discount_id},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });


        $(document).on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var main_invoice = $('#main_invoice').val();
            var sub_invoice = $('#sub_invoice').val();
            var student_session_id = $('#delete_student_session_id').val();
            var fee_session_group_id = $('#delete_fee_session_group_id').val();

            //     alert(student_session_id);
            // exit("2");

            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {
                    'student_session_id': student_session_id,
                    'fee_session_group_id': fee_session_group_id,
                    'main_invoice': main_invoice,
                    'sub_invoice': sub_invoice
                },
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });
        $('.detail_popover').popover({
            placement: 'right',
            title: '',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });
    var fee_amount = 0;
    var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';

</script>
<script type="text/javascript">
    $("#myFeesModal").on('shown.bs.modal', function (e) {
        e.stopPropagation();
        var discount_group_dropdown = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        var data = $(e.relatedTarget).data();
        var modal = $(this);
        var type = data.type;
        var amount = data.amount;
        var group = data.group;
        var fee_groups_feetype_id = data.fee_groups_feetype_id;
        var student_fees_master_id = data.student_fees_master_id;
        var student_session_id = data.student_session_id;

        $('.fees_title').html("");
        $('.fees_title').html("<b>" + group + ":</b> " + type);
        $('#fee_groups_feetype_id').val(fee_groups_feetype_id);
        $('#student_fees_master_id').val(student_fees_master_id);


        $.ajax({
            type: "post",
            url: '<?php echo site_url("studentfee/geBalanceFee") ?>',
            dataType: 'JSON',
            data: {
                'fee_groups_feetype_id': fee_groups_feetype_id,
                'student_fees_master_id': student_fees_master_id,
                'student_session_id': student_session_id
            },
            beforeSend: function () {
                $('#discount_group').html("");
                $("span[id$='_error']").html("");
                $('#amount').val("");
                $('#amount_discount').val("0");
                $('#amount_fine').val("0");
                modal.addClass('modal_loading');
            },
            success: function (data) {

                if (data.status === "success") {
                    fee_amount = data.balance;

                    $('#amount').val(data.balance);
                    $('#amount_fine').val(data.remain_amount_fine);


                    $.each(data.discount_not_applied, function (i, obj) {
                        discount_group_dropdown += "<option value=" + obj.student_fees_discount_id + " data-disamount=" + obj.amount + ">" + obj.code + "</option>";
                    });
                    $('#discount_group').append(discount_group_dropdown);


                }
            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");

            },
            complete: function () {
                modal.removeClass('modal_loading');
            }
        });


    });

</script>

<script type="text/javascript">
    $(document).ready(function () {
        $.extend($.fn.dataTable.defaults, {
            searching: false,
            ordering: false,
            paging: false,
            bSort: false,
            info: false
        });
    });
    $(document).ready(function () {
        $('.table-fixed-header').fixedHeader();
    });

    //  $(window).on('resize', function () {
    //    $('.header-copy').width($('.table-fixed-header').width())
    //});

    (function ($) {

        $.fn.fixedHeader = function (options) {
            var config = {
                topOffset: 50
                //bgColor: 'white'
            };
            if (options) {
                $.extend(config, options);
            }

            return this.each(function () {
                var o = $(this);

                var $win = $(window);
                var $head = $('thead.header', o);
                var isFixed = 0;
                var headTop = $head.length && $head.offset().top - config.topOffset;

                function processScroll() {
                    if (!o.is(':visible')) {
                        return;
                    }
                    if ($('thead.header-copy').size()) {
                        $('thead.header-copy').width($('thead.header').width());
                    }
                    var i;
                    var scrollTop = $win.scrollTop();
                    var t = $head.length && $head.offset().top - config.topOffset;
                    if (!isFixed && headTop !== t) {
                        headTop = t;
                    }
                    if (scrollTop >= headTop && !isFixed) {
                        isFixed = 1;
                    } else if (scrollTop <= headTop && isFixed) {
                        isFixed = 0;
                    }
                    isFixed ? $('thead.header-copy', o).offset({
                        left: $head.offset().left
                    }).removeClass('hide') : $('thead.header-copy', o).addClass('hide');
                }

                $win.on('scroll', processScroll);

                // hack sad times - holdover until rewrite for 2.1
                $head.on('click', function () {
                    if (!isFixed) {
                        setTimeout(function () {
                            $win.scrollTop($win.scrollTop() - 47);
                        }, 10);
                    }
                });

                $head.clone().removeClass('header').addClass('header-copy header-fixed').appendTo(o);
                var header_width = $head.width();
                o.find('thead.header-copy').width(header_width);
                o.find('thead.header > tr:first > th').each(function (i, h) {
                    var w = $(h).width();
                    o.find('thead.header-copy> tr > th:eq(' + i + ')').width(w);
                });
                $head.css({
                    margin: '0 auto',
                    width: o.width(),
                    'background-color': config.bgColor
                });
                processScroll();
            });
        };

    })(jQuery);


    //////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////
    $(".applydiscount").click(function () {
        $("span[id$='_error']").html("");
        $('.discount_title').html("");
        $('#student_fees_discount_id').val("");
        var student_fees_discount_id = $(this).data("student_fees_discount_id");
        var modal_title = $(this).data("modal_title");


        $('.discount_title').html("<b>" + modal_title + "</b>");

        $('#student_fees_discount_id').val(student_fees_discount_id);
        $('#myDisApplyModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });


    //////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////
    $(document).on('click', '.dis_apply_button', function (e) {
        var $this = $(this);
        $this.button('loading');

        var discount_payment_id = $('#discount_payment_id').val();
        var student_fees_discount_id = $('#student_fees_discount_id').val();
        var dis_description = $('#dis_description').val();

        $.ajax({
            url: '<?php echo site_url("wadmin/feediscount/applydiscount") ?>',
            type: 'post',
            data: {
                discount_payment_id: discount_payment_id,
                student_fees_discount_id: student_fees_discount_id,
                dis_description: dis_description
            },
            dataType: 'json',
            success: function (response) {
                $this.button('reset');
                if (response.status === "success") {
                    location.reload(true);
                } else if (response.status === "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });
    //////////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////////////

</script>

<script type="text/javascript">
    $(document).ready(function () {
        /////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        //////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        //////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        //////////////////////////////////////////////////////////
        $(document).on('click', '.printSelected', function () {
            var array_to_print = [];
            $.each($("input[name='fee_checkbox']:checked"), function () {
                var fee_session_group_id = $(this).data('fee_session_group_id');
                var fee_master_id = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
                item = {};
                item ["fee_session_group_id"] = fee_session_group_id;
                item ["fee_master_id"] = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;

                array_to_print.push(item);
            });
            if (array_to_print.length === 0) {
                alert("<?php echo $this->lang->line('no_record_selected');?>");
            } else {
                $.ajax({
                    url: '<?php echo site_url("studentfee/printFeesByGroupArray") ?>',
                    type: 'post',
                    data: {'data': JSON.stringify(array_to_print)},
                    success: function (response) {
                        Popup(response);
                    }
                });
            }
        });
        /////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        //////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        //////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////
        //////////////////////////////////////////////////////////

        $(document).on('click', '.collectSelected', function () {
            var $this = $(this);
            var array_to_collect_fees = [];
            $.each($("input[name='fee_checkbox']:checked"), function () {
                var fee_session_group_id = $(this).data('fee_session_group_id');
                var fee_master_id = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
                item = {};
                item ["fee_session_group_id"] = fee_session_group_id;
                item ["fee_master_id"] = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;

                array_to_collect_fees.push(item);
            });

            $.ajax({
                type: 'POST',
                url: base_url + "studentfee/getcollectfee",
                data: {'data': JSON.stringify(array_to_collect_fees)},
                dataType: "JSON",
                beforeSend: function () {
                    $this.button('loading');
                },
                success: function (data) {

                    $("#listCollectionModal .modal-body").html(data.view);
                    $(".date").datepicker({
                        format: date_format,
                        autoclose: true,
                        language: '<?php echo $language_name; ?>',
                        endDate: '+0d',
                        todayHighlight: true
                    });
                    $("#listCollectionModal").modal('show');
                    $this.button('reset');
                },
                error: function (xhr) { // if error occured
                    alert("Error occured.please try again");

                },
                complete: function () {
                    $this.button('reset');
                }
            });

        });

    });

    /////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////


    $(function () {
        $(document).on('change', "#discount_group", function () {
            var amount = $('option:selected', this).data('disamount');

            var balance_amount = (parseFloat(fee_amount) - parseFloat(amount)).toFixed(2);
            if (typeof amount !== typeof undefined && amount !== false) {
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', true).val(amount);
                $('div#myFeesModal').find('input#amount').val(balance_amount);

            } else {
                $('div#myFeesModal').find('input#amount').val(fee_amount);
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', false).val(0);
            }

        });
    });

    $("#collect_fee_group").submit(function (e) {
        var form = $(this);
        var url = form.attr('action');
        var smt_btn = $(this).find("button[type=submit]");
        $.ajax({
            type: "POST",
            url: url,
            dataType: 'JSON',
            data: form.serialize(), // serializes the form's elements.
            beforeSend: function () {
                smt_btn.button('loading');
            },
            success: function (response) {

                if (response.status === 1) {

                    location.reload(true);
                } else if (response.status === 0) {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#form_collection_' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            },
            error: function (xhr) { // if error occured

                alert("Error occured.please try again");

            },
            complete: function () {
                smt_btn.button('reset');
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });

    $("#select_all").change(function () {  //"select all" change 
        $('input:checkbox').not(this).prop('checked', this.checked);
        // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    });

</script>