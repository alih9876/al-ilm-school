<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper" style="min-height: 946px;">   
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo "Collect Fee Vocuher"; ?> </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo "Enter Voucher Serial Number"; ?></h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <div class="row">
                                    <form role="form" action="<?php echo site_url('studentfee/collect_fee_voucher') ?>" method="post" class="">
                                        <?php echo $this->customlib->getCSRF(); ?>

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label><?php echo  "Serial Number"; ?></label><small class="req">  *</small>
                                                <input required type="text" value="" name="serial_number" id = "serial_number" class="form-control">
                                                <!-- <select autofocus="" id="student_id" name="student_id" class="form-control" >
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($studentlist as $student) {
                                                        ?>
                                                        <option value="<?php echo $student['id'] ?>" <?php if (set_value('student_id') == $student['id']) echo "selected=selected" ?>><?php echo $student['firstname'].' '.$student['lastname'] ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select> -->
                                                <!-- <span class="text-danger"><?php echo form_error('serial_number'); ?></span> -->
                                                <span class="text-danger"><?php echo $error_message; ?></span>
                                            </div> 
                                        </div>
                                        <div class="col-sm-12">  
                                            <div class="form-group">
                                                <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>  
                            </div>
                            



                        </div>
                    </div>
                





                    <?php if($items_exists){ ?>
                    <div class="box box-primary">
                            <div class="box-header">
                        <div class="row">
                            <div class="col-md-4">
                                <h3 class="box-title"><?php echo $this->lang->line('student_detail'); ?></h3>
                            </div>
                            <div class="col-md-8">
                                <!-- <div class="btn-group pull-right">
                                    <a href="<?php echo base_url() ?>studentfee" type="button" class="btn btn-primary btn-xs">
                                        <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('back'); ?></a>
                                </div> -->
                            </div>
                        </div>
                    </div><!--./box-header-->
                    <div class="box-body">
                        <div class = "row">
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
                                                        <!-- <td><?php echo $student['father_name']; ?></td> -->
                                                        <td><?php echo $student['guardian_name']; ?></td>
                                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                        <td><?php echo $student['admission_no']; ?></td>
                                                    </tr>
                                                    <tr>
                                                      
                                                       
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('type'); ?></th>
                                                        <td><?php echo $student['type']; ?></td>
                                                        <?php 
                            if ($sch_setting->rte) { ?> 
                                                        <th><?php echo $this->lang->line('rte'); ?></th>
                                                        <td><b class="text-danger"> <?php echo $student['rte']; ?> </b>
                                                        </td>
                                                    <?php } ?>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div></div>
                                </div>

                                <div class="row no-print">
                            <div class="col-md-12 mDMb10">
                                <?php
                              
                                ?>
                                <?php if($voucher_is_paid == 0 && $voucher_is_payable){ ?>
                                    <!-- <form action=""></form> -->
                                <!-- <a href="<?php echo base_url(); ?>studentfee/add_student_challan/<?php echo $voucher_id; ?>/<?php echo $student_session_id; ?>"class="btn btn-sm btn-info"  onclick="return confirm('<?php echo 'Are You Sure?'; ?>');"><i class="fa fa-money"></i> <?php echo "Mark As Paid"; ?> </a> -->
                                <a data-toggle="modal" data-target="#challan_modal_<?php echo $voucher_id; ?>"  href="#" class="btn btn-sm btn-info" title="Mark As Paid">
                <i class="fa fa-money"></i> <?php echo "Mark As Paid"; ?></a>
                
                                <div class="modal fade" id="challan_modal_<?php echo $voucher_id; ?>" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 align="left" class="modal-title">Challan Payment Date</h4>
            </div>
            <div align="left" class="modal-body">
                <!-- Your form goes here -->
                <form id="myForm_<?php echo $voucher_id; ?>" action="<?php echo base_url(); ?>studentfee/add_student_challan" method="post">
                    <input type="hidden" name="fee_voucher_id" id="fee_voucher_id" value="<?php echo $voucher_id; ?>">
                    <input type="hidden" name="voucher_student_session_id" id="voucher_student_session_id" value="<?php echo $student_session_id; ?>">
                    <label align="left" for="inputField">Payment Date:</label>
                    <input id="payment_date" name="payment_date" placeholder="" type="date" class="form-control date"  value="<?php echo set_value('payment_date'); ?>" />
                        <span class="text-danger"><?php echo form_error('payment_date'); ?></span>
                    <br>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>


                                <?php } else if($voucher_is_paid == 0 && !$voucher_is_payable){ ?>
    <button disabled    class="btn btn-sm btn-info"><i class="fa fa-money"></i> <?php echo "Can Not Be Paid"; ?> </button>
    <?php } else {  ?>
        <button disabled    class="btn btn-sm btn-info"><i class="fa fa-money"></i> <?php echo "Already Paid"; ?> </button>
        <?php } ?>
                                <!-- <button type="button" class="btn btn-sm btn-warning collectChallan" data-fine_type="<?php echo "" ?>" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><i class="fa fa-money"></i> <?php echo "Mark As Paid" ;?></button> -->

                                <span class="pull-right"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></span>
                            </div>
                        </div>



                        <div class="table-responsive">
                            <div class="download_label"><?php echo $this->lang->line('student_fees') . ": " . $student['firstname'] . " " . $student['lastname'] ?> </div>
                            <table class="table table-striped table-bordered table-hover example table-fixed-header">
                                <thead class="header">
                                    <tr>
                                        <!-- <th style="width: 10px"><input type="checkbox" id="select_all"/></th> -->
                                        <th align="left"><?php echo $this->lang->line('fees_group'); ?></th>
                                        <th align="left"><?php echo $this->lang->line('fees_code'); ?></th>
                                        <th align="left"><?php echo $this->lang->line('due_date'); ?></th>
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('status'); ?></th>
                                        <th class="text text-right"><?php echo $this->lang->line('amount') ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo "Voucher Id"; ?></th>
                                        <!-- <th class="text text-left"><?php echo $this->lang->line('payment_id'); ?></th> -->
                                        <th class="text text-left">Finalize</th>
                                        <!-- <th class="text text-left">Receipt No.</th> -->
                                        <!-- <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th> -->
                                        <!-- <th  class="text text-left"><?php echo $this->lang->line('date'); ?></th> -->
                                        <th class="text text-right" ><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('paid'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <!-- <th class="text text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th> -->
                                        <!-- <th class="text text-right"><?php echo $this->lang->line('action'); ?></th> -->
                                       
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php //print_r($student_due_fee); exit; ?>
                                    <?php
                                    $total_amount = 0;
                                    $total_deposite_amount = 0;
                                    $total_fine_amount = 0;
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
                                    $fee1=0;
                                  
                                    foreach ($student_due_fee as $key => $fee) {
                                        foreach ($fee->fees as $fee_key => $fee_value) {
                                            // $Amount = $fee_value->amount == 0 ? $fee_value->fee_group_fee_type_amount : $fee_value->amount;
                                            $Amount = $fee_value->actual_amount == 0 ? $fee_value->fee_group_fee_type_amount : $fee_value->actual_amount;
                                            $Fee_session_group_id = $fee_value->fee_session_group_id;
                                            $Student_session_id = $fee_value->student_session_id;
                                            $Fee_group_fee_type_id = $fee_value->fee_groups_feetype_id;
                                            // print_r($fee_value);
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;

                                            if (!empty($fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($fee_value->amount_detail));
                                              
                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                    
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                            }
                                            if ($fee_value->voucher_item_discount+$fee_paid>$Amount) {
                                                $Amount=$fee_value->voucher_item_discount+$fee_paid;
                                                $amount_check= $fee_value->amount == 0 ? 'Fee-Type-Amount' : 'Student-Master-Amount';
                                                if($amount_check == 'Student-Master-Amount'){
                                                    $data = [
                                                    'student_session_id' => $Student_session_id,
                                                    'fee_session_group_id' => $Fee_session_group_id,
                                                    'amount' => $Amount,
                                                    ];
                                                    // $this->studentfeemaster_model->update($data);
                                                }
                                                else{
                                                    $data = [
                                                        'id' => $Fee_group_fee_type_id,
                                                        'amount' => $Amount,
                                                        ];
                                                    // $this->feegrouptype_model->add($data);
                                                }
                                            }
                                            // $fee_value->amount=$fee1;
                                            // $total_amount = $total_amount +$fee_value->amount;
                                            if($fine_type == "Percentage"){
                                                $fine_per = $fine_value/100;
                                                $net_fine_amount = $Amount * $fine_per;
                                            }
                                            else{
                                                $fine_abs = $fine_value;  
                                                $net_fine_amount = $fine_abs;
                                            }
                                            $total_amount = $total_amount +$Amount;
                                            // $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_discount_amount = $total_discount_amount + $fee_value->voucher_item_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            // $total_fine_amount = $total_fine_amount + $fee_fine;
                                            // $total_fine_amount = $total_fine_amount + $net_fine_amount;

                                            // if ($fee_discount+$fee_paid>$fee_value->amount) {
                                            //     $fee_value->amount=$fee_discount+$fee_paid;
                                            // }
                                         
                                            // $feetype_balance = $Amount - ($fee_paid + $fee_discount);
                                            $feetype_balance = $Amount - ($fee_paid + $fee_value->voucher_item_discount);
                                            
                                            $total_balance_amount = $total_balance_amount + $feetype_balance; 
                                           

                                            ?>
                                            <?php
                                            if ($feetype_balance > 0 && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) {
                                                ?>
                                                <tr class="danger font12">
                                                    <?php
                                                } else {
                                                    ?>
                                                <tr class="dark-gray" >
                                                    <?php
                                                }
                                                ?>
                                                <!-- <td>
                                                    <?php if($fee_value->voucher_id == null){ ?>
                                                    <input class="checkbox" type="checkbox" name="fee_checkbox" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>">
                                                    <?php }?>
                                                </td> -->
                                                <td align="left">
                                                <?php
                                                if( $fee_value->arrear_info != null){
                                                    $fee_value_name = $fee_value->arrear_info;
                                                }
                                                else{
                                                    $fee_value_name = $fee_value->name;
                                                }
                                                ?>

                                                    <?php
                                                    echo $fee_value_name;
                                                    ?></td>
                                                <td align="left">
                                                <?php
                                                if( $fee_value->arrear_info != null){
                                                    $fee_value_code = $fee_value->arrear_info;
                                                }
                                                else{
                                                    $fee_value_code = $fee_value->code;
                                                }
                                                ?>

                                                    <?php echo $fee_value_code; ?>
                                                </td>
                                                <td align="left" class="text text-left">

                                                    <?php
                                                      echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($DUEDate));
                                                    ?>
                                                </td>
                                                
                                                <td align="left" class="text text-left width85">
                                                    <?php
                                                    if ($feetype_balance == 0) {
                                                       
                                                        ?><span class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                    } else if (!empty($fee_value->amount_detail)) {
                                                      
                                                        ?><span class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                    } else {
                                                        ?><span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                        }
                                                        ?>

                                                </td>
                                                <td class="text text-right"><?php
                                                // echo $fee_value->amount;
                                                echo $Amount;
                                                ?></td>
                                                     <td class="text text-right"><?php
                                                echo $fee_value->voucher_id;
                                                ?></td>
                                                <!-- <td class="text text-left"></td> -->
                                                <td class="text text-left"></td>
                                            
                                                <!-- <td class="text text-left"></td> -->
                                                <!-- <td class="text text-left"></td> -->
                                                <!-- <td class="text text-left"></td> -->
                                                <td class="text text-right"><?php 
                                                    // echo (number_format($fee_discount, 2, '.', ''));
                                                    echo (number_format($fee_value->voucher_item_discount, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    // echo (number_format($fee_fine, 2, '.', ''));
                                                    //    echo (number_format($net_fine_amount, 2, '.', ''));
                                                       echo (number_format(0, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_paid, 2, '.', ''));
                                                    ?></td>
                                                <!-- <td class="text text-right"><?php
                                                    $display_none = "ss-none";
                                                    if ($feetype_balance > 0) {
                                                        $display_none = "";

                                                        echo (number_format($feetype_balance, 2, '.', ''));
                                                    }
                                                    ?>
                                                </td> -->
                                                <td>
                                               
                                                    <div class="btn-group pull-right">

                                                    <!-- <?php if($fee_value->voucher_id == null){ ?>
                                                    <button  type="button" class="btn btn-default btn-xs myCollectFeeBtn addfee <?php echo $display_none; ?>" data-student_session_id="<?php echo $fee->student_session_id; ?>" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>" data-deposite_id="<?php echo $fee_value->student_fees_deposite_id ?>" data-inv_no="<?php echo $fee_deposits_value->inv_no ?>" title="<?php echo $this->lang->line('add_fees'); ?>"
                                                                data-fee_session_group_id="<?php echo $fee->fee_session_group_id; ?>"
                                                                data-receipt_no="<?php echo $fee_deposits_value->receipt_no; ?>"
                                                                data-group="<?php echo $fee_value->name; ?>"
                                                                data-type="<?php echo $fee_value->code; ?>"
                                                                data-balance="<?php
                                                    echo ($feetype_balance);
                                                    ?>"
                                                                data-payment_mode="<?php echo $fee_deposits_value->payment_mode;?>"
                                                                data-total_amount="<?php
                                                echo $fee_value->amount;
                                                ?>"
                                                                data-amount="<?php echo (number_format($fee_deposits_value->amount, 2, '.', ''));?>"
                                                                data-amount_discount="<?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?>"
                                                                data-amount_fine="<?php  if (isset($fee_deposits_value->amount_fine)) {echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); }else{echo "0.00"; } ?>"
                                                                data-group="<?php echo $fee_value->name; ?>"
                                                                data-type="<?php echo $fee_value->code; ?>"
                                                                
                                                                ><i class="fa fa-plus"> </i>
                                                                    </button>

                                                        <?php } ?> -->

<!-- 
                                                        <button type="button"  data-total_amount="<?php
                                                echo $fee_value->amount;
                                                ?>" data-student_session_id="<?php echo $fee->student_session_id; ?>" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"
                                                                data-group="<?php echo $fee_value->name; ?>"
                                                               
                                                                data-type="<?php echo $fee_value->code; ?>"
                                                                class="btn btn-xs btn-default myCollectFeeBtn <?php echo $display_none; ?>"
                                                                title="<?php echo $this->lang->line('add_fees'); ?>" data-toggle="modal" data-target="#myFeesModal"
                                                                ><i class="fa fa-plus"></i></button> --> 


                                                        <!-- <button  class="btn btn-xs btn-default printInv" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"
                                                                 title="<?php echo $this->lang->line('print'); ?>"
                                                                 ><i class="fa fa-print"></i> </button> -->

                                                    </div>
                                                </td>


                                            </tr>

                                            <?php
                                            if (!empty($fee_value->amount_detail)) {

                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    ?>
                                                    <tr class="white-td">
                                                        <td align="left"></td>
                                                        <!-- <td align="left"></td> -->
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <!-- <td align="left"></td> -->
                                                        <!-- <td class="text-right"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                                                        <td class="text text-left">


                                                            <a href="#" data-toggle="popover" class="detail_popover" > <?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></a>
                                                            <div class="fee_detail_popover" style="display: none">
                                                                <?php
                                                                if ($fee_deposits_value->description == "") {
                                                                    ?>
                                                                    <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <p class="text text-info"><?php echo $fee_deposits_value->description; ?></p>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </td> -->
                                                        <td align="left"></td>
                                                        <td class="text text-left">
                                                           <?php 
                                                            if (isset($fee_deposits_value->fee_finalize) && $fee_deposits_value->fee_finalize==0) {echo "<span class=\"label label-danger\">Not Finalized</span>"; }else if(isset($fee_deposits_value->fee_finalize) && $fee_deposits_value->fee_finalize==1){ echo "<span class=\"label label-success\">Finalized</span>";}else{echo ""; } ?></a>
                                                        </td>
                                                        <!-- <td class="text text-left">
                                                           <?php 
                                                            if (isset($fee_deposits_value->receipt_no)) {echo $fee_deposits_value->receipt_no; }else{echo ""; } ?></a>
                                                            <div class="fee_detail_popover" style="display: none">
                                                                <?php
                                                                if ($fee_deposits_value->description == "") {
                                                                    ?>
                                                                    <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <p class="text text-info"><?php echo $fee_deposits_value->description; ?></p>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </td> -->
                                                        <!-- <td class="text text-left"><?php 

                                                        echo $this->lang->line(strtolower($fee_deposits_value->payment_mode)); ?></td> -->
                                                        <!-- <td class="text text-left">

                                                            <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                                                        </td> -->
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?></td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); ?></td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?></td>
                                                        <!-- <td></td> -->
                                                        <!-- <td class="text text-right">
                                                            <div class="btn-group pull-right">

                                                                <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                    <button class="btn btn-default btn-xs"  data-student_session_id="<?php echo $fee->student_session_id; ?>"  data-fee_session_group_id="<?php echo $fee->fee_session_group_id; ?>" data-invoiceno="<?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?>" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>" data-toggle="modal" data-target="#confirm-delete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                        <i class="fa fa-undo"> </i>
                                                                    </button>
                                                                <?php } ?>




                                                                <?php echo $fee_deposits_value->receipt_no; ?>
                                                                <?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?>
                                                                 <?php  if (isset($fee_deposits_value->amount_fine)) {echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); }else{echo "0.00"; } ?> 
                                                                <?php echo $fee_value->amount; ?> 
                                                                <?php echo (number_format($fee_deposits_value->amount, 2, '.', ''));?>
                                                               <?php echo $fee_deposits_value->payment_mode;?>
                                                               <?php echo $fee_value->student_fees_deposite_id ?>
                                                               <?php echo $fee_deposits_value->inv_no ?>
                                                               <?php
                                                        echo $this->lang->line(strtolower($fee_deposits_value->payment_mode)); ?>
                                                        <?php echo $fee_value->amount; ?>
                                                       <?php echo $fee_deposits_value->date ?>
                                                        <?php echo
                                                    date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date));
                                                    ?> 

                                         
                                                     
                                               
                                                       <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                                                      
                                                      <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_edit')) { ?>
                                                                <button  type="button" class="btn btn-default btn-xs editfee" data-student_session_id="<?php echo $fee->student_session_id; ?>" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>" data-deposite_id="<?php echo $fee_value->student_fees_deposite_id ?>" data-inv_no="<?php echo $fee_deposits_value->inv_no ?>" title="<?php echo $this->lang->line('edit'); ?>"
                                                                data-fee_session_group_id="<?php echo $fee->fee_session_group_id; ?>"
                                                                data-receipt_no="<?php echo $fee_deposits_value->receipt_no; ?>"
                                                                data-payment_mode="<?php echo $fee_deposits_value->payment_mode;?>"
                                                                data-date=" <?php echo
                                                    date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date));
                                                    ?> "
                                                                data-total_amount="<?php
                                                echo $fee_value->amount;
                                                ?>"
                                                    data-balance="<?php
                                                    echo ($feetype_balance);
                                                    ?>"
                                                                data-amount="<?php echo (number_format($fee_deposits_value->amount, 2, '.', ''));?>"
                                                                data-amount_discount="<?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?>"
                                                                data-amount_fine="<?php  if (isset($fee_deposits_value->amount_fine)) {echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); }else{echo "0.00"; } ?>"
                                                                data-group="<?php echo $fee_value->name; ?>"
                                                                data-type="<?php echo $fee_value->code; ?>"
                                                                ><i class="fa fa-edit"> </i>
                                                                    </button>
                                                                    <?php } ?>
                                                                  

                                                               
                                                                   
                                                                <button  class="btn btn-xs btn-default printDoc" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>"  title="<?php echo $this->lang->line('print'); ?>"><i class="fa fa-print"></i> </button>
                                                            </div>
                                                        </td> -->
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <?php
                                        }
                                    }
                                    ?>
                                    <?php
                                    if (!empty($student_discount_fee)) {

                                        foreach ($student_discount_fee as $discount_key => $discount_value) {
                                            ?>
                                            <tr class="dark-light">
                                                <td></td>
                                                <td align="left"> <?php echo $this->lang->line('discount'); ?> </td>
                                                <td align="left">
                                                    <?php echo $discount_value['code']; ?>
                                                </td>
                                                <td align="left"></td>
                                                <td align="left" class="text text-left">
                                                    <?php
                                                    if ($discount_value['status'] == "applied") {
                                                        ?>
                                                        <a href="#" data-toggle="popover" class="detail_popover" >

                                                            <?php echo $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                        </a>
                                                        <div class="fee_detail_popover" style="display: none">
                                                            <?php
                                                            if ($discount_value['student_fees_discount_description'] == "") {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $discount_value['student_fees_discount_description'] ?></p>
                                                                <?php
                                                            }
                                                            ?>

                                                        </div>
                                                        <?php
                                                    } else {
                                                        echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
                                                    }
                                                    ?>

                                                </td>
                                                <td></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td  class="text text-right">
                                                    <?php
                                                    $alot_fee_discount = $alot_fee_discount;
                                                    ?>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    <div class="btn-group pull-right">
                                                        <?php
                                                        if ($discount_value['status'] == "applied") {
                                                            ?>

                                                            <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                <button data-student_session_id="<?php echo $fee->student_session_id; ?>"  data-fee_session_group_id="<?php echo $fee->fee_session_group_id; ?>" class="btn btn-default btn-xs" data-discounttitle="<?php echo $discount_value['code']; ?>" data-discountid="<?php echo $discount_value['id']; ?>" data-toggle="modal" data-target="#confirm-discountdelete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                    <i class="fa fa-undo"> </i>
                                                                </button>
                                                                <?php
                                                            }
                                                        }
                                                        ?>

                                                        <button data-student_session_id="<?php echo $fee->student_session_id; ?>"  data-fee_session_group_id="<?php echo $fee->fee_session_group_id; ?>" class="btn btn-default btn-xs" data-invoiceno="<?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?>" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>" data-toggle="modal" data-target="#confirm-delete" title="<?php echo $this->lang->line('edit'); ?>">
                                                                        <i class="fa fa-undo"> </i>
                                                         </button>
                                                        

                                                        <button type="button" data-modal_title="<?php echo $this->lang->line('discount') . " : " . $discount_value['code']; ?>" data-student_fees_discount_id="<?php echo $discount_value['id']; ?>"
                                                                class="btn btn-xs btn-default applydiscount"
                                                                title="<?php echo $this->lang->line('apply_discount'); ?>"
                                                                ><i class="fa fa-check"></i>
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>


                                    <tr class="box box-solid total-bg">
                                        <!-- <td align="left" ></td> -->
                                        <!-- <td align="left" ></td> -->
                                        <!-- <td align="left" ></td> -->
                                        <td align="left"></td>
                                        <td align="left"></td>
                                        
                                        <!-- <td align="left" ></td>
                                        <td align="left" ></td> -->
                                        <td align="left" ></td>
                                        <td align="left" class="text text-left" ><?php echo $this->lang->line('grand_total'); ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_amount, 2, '.', ''));
                                            ?></td>
                                        <!-- <td class="text text-left"></td> -->
                                        <td class="text text-left"></td>
                                        <!-- <td align="left" ></td> -->
                                        <td class="text text-left"></td>

                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                            ?></td>
                                        <!-- <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', ''));
                                            ?></td>  <td class="text text-right"></td>
                                    </tr> -->
                                </tbody>
                            </table>
                        </div>
                    </div>


                                </div>
                                </div>
                                <?php } ?>

                <?php
                if (isset($resultlist)) {
                    ?>
                    <div class="">
                       <div class="box-header ptbnull"></div> 
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo "Vouchers"; ?> <?php echo $this->lang->line('list'); ?>
                                <?php echo form_error('student'); ?></h3>
                            <div class="box-tools pull-right"></div>
                        </div>
                        <div class="box-body table-responsive">

                            <div class="download_label"><?php echo "Vouchers"; ?> <?php echo $this->lang->line('list'); ?></div>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>

                                    <tr>
                                        <th><?php echo "No."; ?></th>
                                        <th><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('name'); ?></th>
                                        <th><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('type'); ?></th>
                                        <th><?php echo "Month/Year"; ?></th>
                                        <th><?php echo "Original Amount"; ?></th>
                                        <th><?php echo $this->lang->line('discount'); ?></th>
                                        <th><?php echo "Net Amount(Before Due)"; ?></th>
                                        <th><?php echo $this->lang->line('fine'); ?></th>
                                        <th><?php echo "Net Amount(After Due)"; ?></th>
                                        <th><?php echo "Due Date"; ?></th>
                                        <th><?php echo $this->lang->line('status'); ?></th>
                                        <th><?php echo "Paid By"; ?></th>
                                        <th><?php echo "Payment Date"; ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>

                                    </tr>
                                </thead>            
                                <tbody>    
                                    <?php
                                    $count = 0;
                                    foreach ($resultlist as $student) {
                                        ?>
                                        <tr>
                                            <td><?php echo ++$count; ?></td>
                                            <td><?php echo $student['firstname'] . " " . $student['lastname']; ?></td>
											
                                            <td><?php echo $student['type']; ?></td>
                                            <td><?php echo $student['month_year']; ?></td>
                                            <td><?php echo $student['total_amount']; ?></td>
                                            <td><?php echo $student['discount']; ?></td>
                                            <td><?php echo $student['net_amount']; ?></td>
                                            <td><?php echo $student['fine']; ?></td>
                                            <td>
                                            <?php echo number_format($student['net_amount'] +$student['fine'] , 2, '.', ''); ?>
                                            </td>
                                            <td><?php echo date('d.m.Y',strtotime($student['due_date'])); ?></td>
                                            <td>
                                                <?php if($student['is_paid'] == 0){ ?>
                                                  <span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span>  
                                               <?php } else{ ?>
                                                <span class="label label-success"><?php echo $this->lang->line('paid'); ?></span>
                                                <?php } ?>
                                            </td>
                                            <td><?php echo $student['staff_name']; ?></td>
                                            <td><?php
                                                if($student['payment_date']){
                                             echo date('d.m.Y',strtotime($student['payment_date']));
                                                }
                                              ?></td>
                                            <td class="pull-right">
                                                    <?php if ($this->rbac->hasPrivilege('fee_voucher', 'can_view')) { ?>
                                                       
                                                    <a  href="<?php echo base_url(); ?>studentfee/view_voucher_detail/<?php echo $student['id'] ?>" class="btn-xs" data-toggle="tooltip" title="View Voucher Detail" data-original-title="">
                                                    <i class="fa fa-eye"> </i>
                                                    </a>
        <?php } ?>

        <?php if ($this->rbac->hasPrivilege('fee_voucher', 'can_delete')) { ?>
                                                       
                                                       <a  href="<?php echo base_url(); ?>studentfee/delete_voucher/<?php echo $student['id'] ?>" class="btn-xs" data-toggle="tooltip" title="Delete Voucher" data-original-title="" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                       <i class="fa fa-remove"> </i>
                                                       </a>
           <?php } ?>


        <?php if($student['is_paid'] == 0){ ?>
        <a  href="<?php echo base_url(); ?>studentfee/generateVoucherPDF/<?php echo $student['id'] ?>" class="btn-xs" data-toggle="tooltip" title="Download Voucher" data-original-title="">
        <i class="fa fa-download" aria-hidden="true"></i>
                                                    </a>
                                                    <?php } ?>
                                            </td>

                                        </tr>
                                        <?php
                                    }
                                    $count++;
                                    ?>
                                </tbody>
                            </table>
                        </div><!--./box-body-->
                    </div>
                  </div>  
                    <?php
                }
                ?>
            </div>

        </div> 

    </section>
</div>

<script type="text/javascript">
    function getSectionByClass(class_id, section_id) {
        if (class_id != "" && section_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        }
    }

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        });
    });
</script>