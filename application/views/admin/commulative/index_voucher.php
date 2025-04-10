<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<script src="<?php echo base_url(); ?>backend/plugins/ckeditor/ckeditor.js"></script>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?></h1>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <!-- <div class="box-header ptbnull"></div> -->

                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                        </div>
                        <form id="form1" action="<?php echo site_url('wadmin/CommulativeReport/voucherCommulative') ?>"  method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php
                                if ($this->session->flashdata('msg')) {
                                    echo $this->session->flashdata('msg');
                                }
                                ?>

                                <?php echo $this->customlib->getCSRF(); ?>
                                <div class="row">
                                    <div class="col-sm-3 col-md-3">
                                        <div class="form-group"> 
                                            <label><?php echo $this->lang->line('session'); ?></label> <small class="req"> *</small> 
                                            <select autofocus="" id="session_id" name="sessionid" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($sessionlist as $sessions) {
                                                    ?>
                                                    <option value="<?php echo $sessions['id'] ?>" 
                                                        <?php
                                                        if(!empty(set_value('sessionid'))){
                                                            if(set_value('sessionid') == $sessions['id'])
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                        else
                                                        {
                                                            if ($sessions['active'] != 0)
                                                            {
                                                                echo "selected=selected";
                                                            }
                                                        }
                                                    ?>><?php echo $sessions['session'] ?></option>
                                                    <?php
                                                    $count++;
                                                } 
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('sessionid'); ?></span>
                                        </div>  
                                    </div>


                                    <div class="col-sm-3 col-md-3">
                                        <div class="form-group"> 
                                            <label><?php echo $this->lang->line('month'); ?></label>
                                            <select autofocus="" id="month" name="month" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                              
                                                    <option value="<?php echo 1 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 1)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'January' ?></option>

                                                     <option value="<?php echo 2 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 2)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'February' ?></option>

                                                     <option value="<?php echo 3 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 3)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'March' ?></option>

                                                     <option value="<?php echo 4 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 4)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'April' ?></option>

                                                     <option value="<?php echo 5 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 5)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'May' ?></option>

                                                     <option value="<?php echo 6 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 6)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'June' ?></option>

                                                     <option value="<?php echo 7 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 7)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'July' ?></option>

                                                     <option value="<?php echo 8 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 8)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'August' ?></option>

                                                     <option value="<?php echo 9 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 9)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'September' ?></option>

                                                     <option value="<?php echo 10 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 10)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'October' ?></option>

                                                     <option value="<?php echo 11 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 11)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'November' ?></option>

                                                     <option value="<?php echo 12 ?>" 
                                                        <?php
                                                        if(!empty(set_value('month'))){
                                                            if(set_value('month') == 12)
                                                            { 
                                                                echo "selected=selected"; 
                                                            }
                                                        }
                                                    ?>><?php echo 'December' ?></option>

                                                
                                            </select>
                                            <span class="text-danger"><?php echo form_error('month'); ?></span>
                                        </div>  
                                    </div>


                                    <div class="col-sm-3 col-md-3">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('class'); ?></label>
                                            <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($classlist as $class) {
                                                    ?>
                                                    <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                    <?php
                                                    $count++;
                                                }
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 col-md-3">
                                        <div class="form-group">  
                                            <label><?php echo $this->lang->line('section'); ?></label>
                                            <select  id="section_id" name="section_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($sectionListoption as $section) {
                                                    ?>
                                                    <option value="<?php echo $section['id'] ?>" <?php if (set_value('section_id') == $section['id']) echo "selected=selected" ?>><?php echo $section['section'] ?></option>
                                                    <?php
                                                    $count++;
                                                }
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                        </div>  
                                    </div>
                                <!-- <div class="col-sm-3 col-md-3">
                                    <div class="form-group">  
                                        <label><?php echo "Select Stage" ?></label>
                                        <select name="select_stage" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="1"><?php echo "Part 1"; ?></option>
                                            <option value="2"><?php echo "Part 2"; ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>  
                                </div> -->
                                <div class="col-sm-3 col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_type'); ?></label>

                                        <select multiple  id="feetype_id" name="feetype_id[]" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($feetypeListoption as $feetype) {
                                                ?>
                                                <option value="<?php echo $feetype['id'] ?>"<?php if(isset($feetypes_id)){if( in_array($feetype['id'], $feetypes_id)){ echo 'selected="selected"'; }} ?>><?php echo $feetype['type'] ?></option>

                                            <?php
                                            $count++;
                                        }
                                        ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('feetype_id'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3">
                                <div class="form-group">  
                                    <label><?php echo "Studying Status"; ?></label>
                                    <select  id="is_active" name="is_active" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <option <?php if (set_value('is_active') == 'yes') echo "selected=selected" ?> value="yes"><?php echo "Active"; ?></option>
                                        <option <?php if (set_value('is_active') == 'no') echo "selected=selected" ?> value="no"><?php echo "Disabled"; ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                </div>  
                            </div>
                                <!-- <div class="col-sm-3 col-md-3">
                                    <div class="form-group">  
                                        <label><?php echo "Fee Status"; ?><small class="req"> *</small></label>
                                        <select  id="fee_status" name="fee_status" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="1"><?php echo "PAID"; ?></option>
                                            <option value="2"><?php echo "UN-PAID"; ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>  
                                </div> -->
                                <!-- <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Receipt From</label>
                                    <input name="receipt_from" id="receipt_from" placeholder="" type="number" value="<?php echo isset($_POST['receipt_from'])?$_POST['receipt_from'] :"";  ?>" class="form-control " min="0"  autocomplete="off">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Receipt To</label>
                                    <input name="receipt_to" id="receipt_to" placeholder="" type="number" value="<?php echo isset($_POST['receipt_to'])?$_POST['receipt_to'] :"";  ?>" class="form-control " min="0" >
                                    <span class="text-danger"></span>
                                </div>
                            </div> -->
                            <!-- <div class="col-sm-3 col-md-3">
                                <div class="form-group">  
                                    <label class="checkbox-inline"></label></br><input type="checkbox" id="single_entry" name="single_entry" value="1" style="margin-top: 5px;margin-right: 2px;" <?php echo isset($_POST['single_entry'])? "checked" :"";  ?> > <?php echo "Single Entry Per Student"; ?>
                                </div>  
                            </div> -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button id="search_button" type="submit" name="search" value="search" class="btn btn-primary btn-sm pull-right checkbox-toggle ml-2"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    <a href="javascript:document.getElementById('form1').reset();" class="btn btn-danger btn-sm pull-right checkbox-toggle mr-2" style="margin-right: 10px;"><?php echo "Clear"; ?></a>
                                </div>  
                            </div>   
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header ptbnull">
                    <h3 class="box-title titlefix"><?php echo "Vouchers Commulative Fee Detail" ?></h3>
                    <div class="box-tools pull-right">
                        <!-- <button onclick="finalize_selected();" class="btn btn-success btn-sm pull-right checkbox-toggle"><i class="fa fa-check"></i> <?php echo "Finalize Selected" ?></button> -->
                    </div><!-- /.box-tools -->
                </div><!-- /.box-header -->
                <div class="box-body">
                    <div class="download_label"><?php echo $this->lang->line('fees_type_list'); ?></div>
                    <div class="mailbox-messages table-responsive">
                        <table class="table table-striped table-bordered table-hover ajaxCommulativeDataVoucher">
                        <thead style="display:contents;">
                                <tr class="bg-gray">
                                    <th><?php echo "Admission No"; ?></th>
                                    <th><?php echo $this->lang->line('name'); ?></th>
                                    <th><?php echo "Father Name"; ?></th>
                                    <th><?php echo "Session"; ?></th>                                        
                                    <th><?php echo "Guar. Phone"; ?></th>
                                    <th><?php echo "Std. Phone"; ?></th>
                                    <th><?php echo "Class"; ?></th>
                                    <th><?php echo "Section"; ?></th>
                                    <th><?php echo "Admitted"; ?></th>
                                    <!-- <th><?php echo "Fee Type"; ?></th> -->
                                    <th><?php echo "Total"; ?></th>
                                    <th><?php echo "Initial Paid Payment"; ?></th>
                                    <!-- <th><?php echo "Discount"; ?></th> -->
                                    <th><?php echo "Payable After Initial"; ?></th>
                                    <th><?php echo "Paid"; ?></th>
                                    <th><?php echo "Balance"; ?></th>

                                    <?php
                        if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) {
                            ?>
                            <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                            <?php
                        }
                       ?>         
                                    

                                </tr>
                            </thead>
                     
                           
                            <tbody>


                            </tbody>
                           
                            <tfoot style="display:contents;">
                              <tr class="bg-gray">
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <!-- <th></th> -->
                                <th></th>
                                <!-- <th></th> -->
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table><!-- /.table -->



                </div><!-- /.mail-box-messages -->
            </div><!-- /.box-body -->
        </div>
    </div><!--/.col (left) -->
    <!-- right column -->

</div>
<div class="row">
    <!-- left column -->

    <!-- right column -->
    <div class="col-md-12">

    </div><!--/.col (right) -->
</div>   <!-- /.row -->
</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<script type="application/javascript">

$(document).ready(function(){


$('#feetype_id').select2({
    width: '100%',
    // allowClear: true,
    placeholder: 'Select',
 
});

});

    $(document).ready(function () {

        function change_fee_status(id){
            var result = confirm("<?php echo "Do you want to Finalize Fee?"; ?> ");
            if(result){
                $.ajax({
                    url: "<?php echo base_url();?>wadmin/feefinalize/update_fee_status/"+id,
                    type: "POST",         
                    success: function (res)
                    { 
                        successMsg('<?php echo $this->lang->line("delete_message"); ?>');
                        
                        window.location.reload(true);

                    },
                error: function (xhr) { // if error occured
                    alert("Error occured.please try again");

                },
                complete: function () {

                }

            });
            }
        }
        function finalize_selected(){
            var result = confirm("<?php echo "Do you want to Finalize All Selected?"; ?> ");
            let array = [];
            $("input:checkbox[name=finalize]:checked").each(function(){
                array.push($(this).val());
            });
            if(result){
                $.ajax({
                    url: "<?php echo base_url();?>wadmin/feefinalize/update_fee_status_selected/",
                    type: "POST",     
                    data: {id_array: array},    
                    success: function (res)
                    { 
                    // return false;

                    successMsg('<?php echo "Successfully Finalized!"; ?>');

                        // window.location.reload(true);
                        window.location.href = window.location.origin+window.location.pathname;

                    },
                error: function (xhr) { // if error occured
                    alert("Error occured.please try again");

                },
                complete: function () {

                }

            });
            }
        }
        $(document).ready(function () {
            var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';

            $('#date').datepicker({
            //  format: "dd-mm-yyyy",
            format: date_format,
            autoclose: true
        });

            $("#btnreset").click(function () {
                $("#form1")[0].reset();
            });

        });
        $(document).ready(function () {
            $('.detail_popover').popover({
                placement: 'right',
                trigger: 'hover',
                container: 'body',
                html: true,
                content: function () {
                    return $(this).closest('td').find('.fee_detail_popover').html();
                }
            });
        });
    });
</script>
