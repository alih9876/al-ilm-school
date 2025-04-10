<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper" style="min-height: 946px;">   
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo "Add Fee Vocuher"; ?> </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo "Select Student And Month"; ?></h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <div class="row">
                                    <form role="form" action="<?php echo site_url('studentfee/add_fee_voucher_manually') ?>" method="post" class="">
                                        <?php echo $this->customlib->getCSRF(); ?>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('class'); ?></label><small class="req">  *</small>
                                                <select autofocus="" id="class_id" name="class_id" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($classlist as $class) {
                                                        ?>
                                                        <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                            </div> 
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('section'); ?></label><small class="req">  *</small>
                                                <select  id="section_id" name="section_id" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                            </div> 
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('student'); ?></label><small class="req">  *</small>
                                                <select id="student_id" name="student_id" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <!-- <?php
                                                    foreach ($studentlist as $student) {
                                                        ?>
                                                        <option value="<?php echo $student['id'] ?>" <?php if (set_value('student_id') == $student['id']) echo "selected=selected" ?>><?php echo $student['firstname'].' '.$student['lastname'] ?></option>
                                                        <?php
                                                    }
                                                    ?> -->
                                                </select>
                                                <span class="text-danger"><?php echo form_error('student_id'); ?></span>
                                            </div> 
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label><?php echo "Month/Year"; ?></label><small class="req"> *</small>
                                                <input class="form-control" type="month" id="month_year" name="month_year" required>
                                                <!-- <select autofocus="" id="month_year" name="month_year" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    if(!empty($monthslist))
                                                    foreach ($monthslist as $month) {
                                                        ?>
                                                        <option value="<?php echo $month ?>" <?php if (set_value('month_year') == $month) echo "selected=selected" ?>><?php echo $month ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select> -->
                                                <span class="text-danger"><?php echo form_error('month_year'); ?></span>
                                            </div> 
                                        </div>

                                        <div class="col-sm-12">  
                                            <div class="form-group">
                                                <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-plus"></i> <?php echo $this->lang->line('add') ." Challan"; ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>  
                            </div>
                            
                        </div>
                    </div>
                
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
                                        <th><?php echo $this->lang->line('session'); ?></th>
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
                                            <td><?php echo $student['session']; ?></td>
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


        <?php if($student['is_paid'] == 0 && $student['is_payable']){ ?>
        <a  href="<?php echo base_url(); ?>studentfee/generateVoucherPDF/<?php echo $student['id'] ?>" class="btn-xs" data-toggle="tooltip" title="Download Voucher" data-original-title="">
        <i class="fa fa-download" aria-hidden="true"></i>
                                                    </a>
                <!-- <a  href="<?php echo base_url(); ?>studentfee/add_student_challan/<?php echo $student['id']; ?>/<?php echo $student['student_session_id']; ?>" class="btn-xs" data-toggle="tooltip" title="Mark As Paid" data-original-title=""  onclick="return confirm('<?php echo 'Are You Sure?'; ?>');">
                <i class="fa fa-money"></i></a> -->
                <a data-toggle="modal" data-target="#challan_modal_<?php echo $student['id'] ?>"  href="#" class="btn-xs" title="Mark As Paid"   onclick="return confirm('<?php echo 'Are You Sure?'; ?>');">
                <i class="fa fa-money"></i></a>
                                                    <a  href="<?php echo base_url(); ?>studentfee/edit_student_challan/<?php echo $student['student_session_id']; ?>/<?php echo $student['student_id']; ?>/<?php echo $student['id']; ?>" class="btn-xs" data-toggle="tooltip" title="Edit Challan" data-original-title="">
                <i class="fa fa-edit"></i>
                </a>


                <div class="modal fade" id="challan_modal_<?php echo $student['id'] ?>" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 align="left" class="modal-title">Challan Payment Date</h4>
            </div>
            <div align="left" class="modal-body">
                <!-- Your form goes here -->
                <form id="myForm_<?php echo $student['id'] ?>" action="<?php echo base_url(); ?>studentfee/add_student_challan" method="post">
                    <input type="hidden" name="fee_voucher_id" id="fee_voucher_id" value="<?php echo $student['id']; ?>">
                    <input type="hidden" name="voucher_student_session_id" id="voucher_student_session_id" value="<?php echo $student['student_session_id']; ?>">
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
    function getStudentByClassSection(class_id, section_id,student_id) {
        if (class_id != "" && section_id != "" && student_id != "") {
            $('#student_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "student/getByClassSection",
                data: {'class_id': class_id,
                    'section_id': section_id
                },
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (student_id == obj.student_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#student_id').append(div_data);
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


        var class_id = $('#class_id').val();
        var section_id = $('#section_id').val();
        var student_id = '<?php echo set_value('student_id') ?>';
        getStudentByClassSection(class_id, section_id,student_id);
        $(document).on('change', '#section_id', function (e) {
            $('#student_id').html("");
            var class_id = $('#class_id').val();
            var section_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                // url: base_url + "sections/getByClass",
                url: base_url + "student/getByClassSection",
                data: {'class_id': class_id,
                    'section_id':section_id
                },
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    $('#student_id').append(div_data);
                }
            });
        });


    });
</script>