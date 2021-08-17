<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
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
                    <form id='form1' action="<?php echo site_url('admin/feefinalize') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php
                            if ($this->session->flashdata('msg')) {
                                echo $this->session->flashdata('msg');
                            }
                            ?>

                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                            <div class="col-sm-6 col-md-3">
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
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="form-group">
                                    <label>Date From</label>
                                    <input name="date_from" placeholder="" type="text" value="<?php echo isset($_POST['date_from'])?$_POST['date_from'] :"";  ?>" class="form-control date"  autocomplete="off">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="form-group">
                                    <label>Date To</label>
                                    <input name="date_to" placeholder="" type="text" value="<?php echo isset($_POST['date_to'])?$_POST['date_to'] :"";  ?>" class="form-control date" >
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="form-group">
                                    <label>Finalize Status</label>
                                    <select class="form-control" name="finalize_status" id="">
                                    <option <?php echo $_POST['finalize_status']==2? "selected" :"";  ?> value="0">Not Finalized</option>
                                    <option <?php echo $_POST['finalize_status']==1? "selected" :"";  ?> value="1">Finalized</option>
                                    </select>
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                                <!-- <div class="col-md-6">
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
                        <div class="box-tools pull-right">
                        <button onclick="finalize_selected();" class="btn btn-success btn-sm pull-right checkbox-toggle"><i class="fa fa-check"></i> <?php echo "Finalize Selected" ?></button>
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="download_label"><?php echo $this->lang->line('fees_type_list'); ?></div>
                        <div class="mailbox-messages table-responsive">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo 'Receipt ID' ?></th>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th><?php echo "Class"; ?></th>
                                        <th><?php echo "Section"; ?></th>
                                        <th><?php echo "Fee Type"; ?></th>
                                        <th><?php echo "Receipt No."; ?></th>
                                        <th><?php echo "Date"; ?></th>
                                        <th><?php echo "Collected By" ?></th>
                                        <th><?php echo "Fine"; ?></th>
                                        <th><?php echo "Discount"; ?></th>
                                        <th><?php echo "Amount"; ?></th>
                                        <th ><?php echo "Status" ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($feetypeList){
                                        foreach ($feetypeList as $feetype) {
                                            //$amount_details = json_decode($feetype->amount_detail);
                                            // print_r($amount_detail); exit;
                                            foreach(json_decode($feetype->amount_detail) as $amount_detail){
                                                //print_r($amount_detail); exitt
                                                $fee_finalize=0;
                                                $receipt_no = $feetype->id.".".$amount_detail->receipt_no;
                                                if(isset($_POST['finalize_status']) && $_POST['finalize_status']==1){ $fee_finalize=1; }
                                                if($amount_detail->fee_finalize==$fee_finalize)
                                                {
                                            ?>
                                            <tr>
                                                <td class="mailbox-name">
                                                    <?php echo $feetype->id."/".$amount_detail->receipt_no; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feetype->firstname." " .$feetype->lastname ?></a>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $feetype->class; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $feetype->section; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $feetype->type; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo (empty($amount_detail->receipt_no)?'N/A': $amount_detail->receipt_no); ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $feetype->created_at; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo substr($amount_detail->description, strpos($amount_detail->description, ":") + 1); ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $amount_detail->amount_fine; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $amount_detail->amount_discount; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $amount_detail->amount; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php 
                                                    if($amount_detail->fee_finalize==0){
                                                        echo "<span class=\"label label-danger\">Not Finalized</span>";
                                                    }else{
                                                        echo "<span class=\"label label-success\">Finalized</span>";
                                                    }
                                                    ?>
                                                </td>

                                                <td class="mailbox-date pull-right">
                                                    <?php
                                                    if ($this->rbac->hasPrivilege('fees_type', 'can_edit')) {
                                                        ?>
                                                        <a data-placement="left" href="#" onclick="change_fee_status(<?php echo  $receipt_no; ?>);" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                    <?php } ?>
                                                    <?php
                                                    if ($this->rbac->hasPrivilege('fees_type', 'can_delete')) {
                                                        ?>
                                                        <input type="checkbox" class="finalize-selected" name="finalize" value="<?php echo $receipt_no; ?>">
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        }
                                        }
                                    }
                                    ?>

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

<script type="application/javascript">
	
	
    function change_fee_status(id){
        alert(id);
    var result = confirm("<?php echo "Do you want to Finalize Fee?"; ?> ");
        if(result){
            $.ajax({
                url: "<?php echo base_url();?>admin/feefinalize/update_fee_status/",
                type: "POST",
                data: {id:id},         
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
 </script>
 <script type="application/javascript">
	
	
    function finalize_selected(){
    var result = confirm("<?php echo "Do you want to Finalize All Selected?"; ?> ");
    let array = [];
    $("input:checkbox[name=finalize]:checked").each(function(){
        array.push($(this).val());
    });
        if(result){
            $.ajax({
                url: "<?php echo base_url();?>admin/feefinalize/update_fee_status_selected/",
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