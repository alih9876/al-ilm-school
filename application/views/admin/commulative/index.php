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
                    <form id="form1" action="<?php echo site_url('admin/CommulativeReport') ?>"  method="post" accept-charset="utf-8">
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
                                        <select autofocus="" id="session_id" name="session_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($sessionlist as $sessions) {
                                                ?>
                                                <option value="<?php echo $sessions['id'] ?>" <?php if (set_value('session_id') == $sessions['id']) echo "selected=selected" ?>><?php echo $sessions['session'] ?></option>
                                                <?php
                                                $count++;
                                            } 
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('session_id'); ?></span>
                                    </div>  
                                </div>
                                <div class="col-sm-3 col-md-3">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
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
                                        <label><?php echo $this->lang->line('section'); ?><small class="req"> *</small></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>  
                                </div>
                                <div class="col-sm-3 col-md-3">
                                    <div class="form-group">  
                                        <label><?php echo "Select Stage" ?><small class="req"> *</small></label>
                                        <select name="select_stage" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="1"><?php echo "Part 1"; ?></option>
                                            <option value="2"><?php echo "Part 2"; ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>  
                                </div>
                                <div class="col-sm-3 col-md-3">
                                <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_type'); ?></label><small class="req"> *</small>

                                            <select  id="feetype_id" name="feetype_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($feetypeListoption as $feetype) {
                                                    ?>
                                                    <option value="<?php echo $feetype['id'] ?>"<?php
                                                    if (set_value('feetype_id') == $feetype['id']) {
                                                        echo "selected =selected";
                                                    }
                                                    ?>><?php echo $feetype['type'] ?></option>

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
                                        <label><?php echo "Studying Status"; ?><small class="req"> *</small></label>
                                        <select  id="study_status" name="study_status" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="1"><?php echo "STUDYING"; ?></option>
                                            <option value="2"><?php echo "LEAVED"; ?></option>
                                            <option value="3"><?php echo "SHIFTED"; ?></option>
                                            <option value="4"><?php echo "PROMOTED"; ?></option>
                                            <option value="5"><?php echo "DEMOTE"; ?></option>
                                            <option value="5"><?php echo "STUCK OFF"; ?></option>
                                            <option value="6"><?php echo "PASSED"; ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>  
                                </div>
                                <div class="col-sm-3 col-md-3">
                                    <div class="form-group">  
                                        <label><?php echo "Fee Status"; ?><small class="req"> *</small></label>
                                        <select  id="fee_status" name="fee_status" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="1"><?php echo "PAID"; ?></option>
                                            <option value="2"><?php echo "UN-PAID"; ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>  
                                </div>
                                <div class="col-sm-3 col-md-3">
                                    <div class="form-group">  
                                        <label class="checkbox-inline"></label></br><input type="checkbox" name="single_entry" value="1" style="margin-top: 5px;margin-right: 2px;" <?php echo isset($_POST['single_entry'])? "checked" :"";  ?> > <?php echo "Single Entry Per Student"; ?>
                                    </div>  
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button type="submit" name="search" value="search" class="btn btn-primary btn-sm pull-right checkbox-toggle ml-2"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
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
                        <h3 class="box-title titlefix"><?php echo "Commulative Fee Detail" ?></h3>
                        <div class="box-tools pull-right">
                        <!-- <button onclick="finalize_selected();" class="btn btn-success btn-sm pull-right checkbox-toggle"><i class="fa fa-check"></i> <?php echo "Finalize Selected" ?></button> -->
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="download_label"><?php echo $this->lang->line('fees_type_list'); ?></div>
                        <div class="mailbox-messages table-responsive">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo "id"; ?></th>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th><?php echo "Father Name"; ?></th>
                                        <th><?php echo "Session"; ?></th>
                                        <th><?php echo "Class"; ?></th>
                                        <th><?php echo "Section"; ?></th>
                                        <th><?php echo "Stage"; ?></th>
                                        <th><?php echo "Admitted"; ?></th>
                                        <th><?php echo "Fee Type"; ?></th>
                                        <th><?php echo "Status"; ?></th>
                                        <th><?php echo "Discount"; ?></th>
                                        <th><?php echo "Fine"; ?></th>
                                        <th><?php echo "Total Paid"; ?></th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($feetypeList){
                                        $i=1;
                                        foreach ($feetypeList as $feetype) {
                                            //$a = json_decode($feetype['amount_detail']);
                                            foreach($feetype as $record){
                                            ?>
                                            <tr>
                                                <td class="mailbox-name">
                                                <?php //echo $feetype->id . "/" . $record->inv_no; 
                                                        echo $i;
                                                ?>
                                                </td>
                                                <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $record['firstname']." " .$record['lastname'] ?></a>
                                                    <?php //echo $feetype->class; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['father_name']; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['session']; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['class']; ?>
                                                    <!-- <?php //echo $feetype->receipt_no; ?> -->
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['section']; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    N/A
                                                </td>
                                                <td class="mailbox-date">
                                                    <?php echo $record['admission_date']; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['type']; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php 
                                                    if($record['fee_finalize']==0){
                                                        echo "<span class=\"label label-danger\">Not Finalized</span>";
                                                    }else{
                                                        echo "<span class=\"label label-success\">Finalized</span>";
                                                    }
                                                    ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['amount_discount']; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['amount_fine']; ?>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $record['amount']; ?>
                                                </td>
                                            </tr>
                                            <?php
                                            $i++;
;                                            }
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
	
	$(document).ready(function () {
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
    function change_fee_status(id){
    var result = confirm("<?php echo "Do you want to Finalize Fee?"; ?> ");
        if(result){
            $.ajax({
                url: "<?php echo base_url();?>admin/feefinalize/update_fee_status/"+id,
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