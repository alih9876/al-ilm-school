<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>

<script src="<?php echo base_url(); ?>backend/plugins/ckeditor/ckeditor.js"></script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?></h1>
        </section>
<?php
?>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <!-- <div class="box-header ptbnull"></div> -->
                    
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                        </div>
                        <form id="form1" action="<?php echo site_url('wadmin/feefinalize') ?>"  method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php
                                if ($this->session->flashdata('msg')) {
                                    echo $this->session->flashdata('msg');
                                }
                                ?>

                                <?php echo $this->customlib->getCSRF(); ?>
                                <div class="row">
                            <!-- <div class="col-sm-6 col-md-3">
                                <?php //print_r(isset($_POST['receipt_no'])?$_POST['receipt_no'] :""); exit; ?>
                                <div class="form-group">
                                    <label>Receipt No. From</label>
                                    <input name="receipt_no_from" placeholder="" type="integer" value="<?php echo isset($_POST['receipt_no_from'])?$_POST['receipt_no_from'] :"";  ?>" class="form-control">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <?php //print_r(isset($_POST['receipt_no'])?$_POST['receipt_no'] :""); exit; ?>
                                <div class="form-group">
                                    <label>Receipt No. To</label>
                                    <input name="receipt_no_to" placeholder="" type="integer" value="<?php echo isset($_POST['receipt_no_to'])?$_POST['receipt_no_to'] :"";  ?>" class="form-control">
                                    <span class="text-danger"></span>
                                </div>
                            </div> -->
                            <div class="col-sm-3 col-md-3">
                                        <div class="form-group"> 
                                            <label><?php echo $this->lang->line('session'); ?></label> <small class="req"> *</small> 
                                            <select autofocus="" id="session_id" name="session_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($sessionlist as $sessions) {
                                                    ?>
                                                    <option value="<?php echo $sessions['id'] ?>" 
                                                        <?php
                                                        if(!empty(set_value('session_id'))){
                                                            if(set_value('session_id') == $sessions['id'])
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
                                            <span class="text-danger"><?php echo form_error('session_id'); ?></span>
                                        </div>  
                                    </div>

                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Date From</label>
                                    <input name="date_from" id="date_from" placeholder="" type="text" value="<?php echo isset($_POST['date_from'])?$_POST['date_from'] :date('d.m.Y');  ?>" class="form-control date"  autocomplete="off">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Date To</label>
                                    <input name="date_to" id="date_to" placeholder="" type="text" value="<?php echo isset($_POST['date_to'])?$_POST['date_to'] :date('d.m.Y');  ?>" class="form-control date" >
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2">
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
                            </div>
                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Finalize Status</label>
                                    <select class="form-control" name="finalize_status" id="finalize_status">
                                        <option value="">Select</option>
                                        <option <?php echo (isset($_POST['finalize_status']) && $_POST['finalize_status']=='0'? "selected" :"");  ?> value="0">Not Finalized</option>
                                        <option <?php echo  (isset($_POST['finalize_status']) && $_POST['finalize_status']==1? "selected" :"");  ?> value="1">Finalized</option>
                                    </select>
                                    <span class="text-danger"></span>
                                </div>
                            </div>

                            <div class="col-sm-3 col-md-3">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('class'); ?></label>
                                            <select id="class_id" name="class_id" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($classlist as $class) {
                                                    ?>
                                                    <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                    <?php
                                                    // $count++;
                                                }
                                                ?>
                                            </select>
                                            <!-- <span class="text-danger"><?php echo form_error('class_id'); ?></span> -->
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
                                                    <option value="<?php echo $section['id']; ?>" <?php if (set_value('section_id') == $section['id']) echo "selected=selected" ?>><?php echo $section['section'] ?></option>
                                                    <?php
                                                    // $count++;
                                                }
                                                ?>
                                            </select>
                                            <!-- <span class="text-danger"><?php echo form_error('section_id'); ?></span> -->
                                        </div>  
                                    </div>

                                    <div class="col-sm-3 col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_type'); ?></label>

                                        <select  id="feetype_id" name="feetype_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($feetypeListoption as $feetype) {
                                                ?>
                                                <option value="<?php echo $feetype['id']; ?>"<?php
                                                if (set_value('feetype_id') == $feetype['id']) {
                                                    echo "selected =selected";
                                                }
                                            ?>><?php echo $feetype['type']; ?></option>

                                            <?php
                                            // $count++;
                                        }
                                        ?>
                                    </select>
                                    <!-- <span class="text-danger"><?php echo form_error('feetype_id'); ?></span> -->
                                </div>
                            </div>
                                <!-- 
                                    <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">
                                            <?php echo $this->lang->line('attendance'); ?>
                                            <?php echo $this->lang->line('date'); ?>
                                        </label>
                                        <input  name="date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="readonly"/>
                                        <span class="text-danger"><?php echo form_error('date'); ?></span>
                                    </div>
                                </div> -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button type="submit" name="search" value="search" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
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
                        <h3 class="box-title titlefix"><?php echo "Fee Finalize List" ?></h3>
                        <?php
                        if ($this->rbac->hasPrivilege('fee_finalize', 'can_edit')) {
                            ?>
                           <div class="box-tools pull-right">
                            <button onclick="finalize_selected();" class="btn btn-success btn-sm pull-right checkbox-toggle"><i class="fa fa-check"></i> <?php echo "Finalize Selected" ?></button>
                        </div><!-- /.box-tools -->
                            <?php
                        }
                       ?>
                
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="download_label"><?php echo $this->lang->line('fees_type_list'); ?></div>
                        <div class="mailbox-messages table-responsive">
                            <table class="table table-striped table-bordered table-hover ajaxFeeFinalize">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th><?php echo 'Receipt ID' ?></th>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th><?php echo 'Father Name'; ?></th>
                                        <th><?php echo "Class"; ?></th>
                                        <th><?php echo "Section"; ?></th>
                                        <th><?php echo "Voucher"; ?></th>
                                        <th><?php echo "Adjustment"; ?></th>
                                        <th><?php echo "Fee Type"; ?></th>
                                        <th><?php echo "Receipt No."; ?></th>
                                        <th><?php echo "Date"; ?></th>
                                        <th><?php echo "Collected By" ?></th>
                                        <th><?php echo "Fine"; ?></th>
                                        <th><?php echo "Discount"; ?></th>
                                        <th><?php echo "Amount"; ?></th>
                                        <th ><?php echo "Status" ?></th>

                                        <?php
                        if ($this->rbac->hasPrivilege('fee_finalize', 'can_edit') && $this->rbac->hasPrivilege('collect_fees', 'can_add')) {
                            ?>
                            <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                            <?php
                        }
                       ?>         
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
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
























































































<!-- <script src="<?php echo base_url(); ?>backend/dist/js/ss.custom.js" language="javascript" type="text/javascript"></script> -->
<script type="application/javascript">
	
	
    function change_fee_status(id){
        // alert(id); 
        var result = confirm("<?php echo "Do you want to Finalize Fee?"; ?> ");
        if(result){
            $.ajax({
                url: "<?php echo base_url();?>wadmin/feefinalize/update_fee_status/",
                type: "POST",
                data: {id:id},         
                success: function (res)
                { 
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
</script>
<script type="application/javascript">
	
	
    function finalize_selected(){
        var result = confirm("<?php echo "Do you want to Finalize All Selected?"; ?> ");
        let array = [];
        $("input:checkbox[name=finalize]:checked").each(function(){
            array.push($(this).val());
        });
        if(result){
            if(array.length == 0){
                errorMsg('<?php echo "Please Select Atleast One Record!!"; ?>');
                // window.location.href = window.location.origin+window.location.pathname;
            }
            else{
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
    }
</script>
<script type="text/javascript">
     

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
</script>
<script>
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
</script>