<div class="content-wrapper" style="min-height: 946px;">
<section class="content">



<div class="row">

             <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="topprograssstart">
                <p class="text-uppercase mt5 clearfix"><i class="fa fa-money ftlayer"></i><?php echo "Total SMS";?><span class="pull-right"><?php echo $a; ?></span>
               </p>
              <div class="progress-group">
                 <div class="progress progress-minibar">
                      <div class="progress-bar progress-bar-aqua" style="width: <?php echo $fessprogressbar;?>%"></div>
                    </div>
                  </div>
              </div><!--./topprograssstart-->
            </div><!--./col-md-3-->


            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="topprograssstart">
                <p class="text-uppercase mt5 clearfix"><i class="fa fa-money ftlayer"></i><?php echo "Total SMS SENT";?><span class="pull-right"><?php echo $b; ?></span>
               </p>
              <div class="progress-group">
                 <div class="progress progress-minibar">
                      <div class="progress-bar progress-bar-aqua" style="width: <?php echo $fessprogressbar;?>%"></div>
                    </div>
                  </div>
              </div><!--./topprograssstart-->
            </div><!--./col-md-3-->



            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="topprograssstart">
                <p class="text-uppercase mt5 clearfix"><i class="fa fa-money ftlayer"></i><?php echo "Total SMS hold";?><span class="pull-right"><?php echo $c; ?></span>
               </p>
              <div class="progress-group">
                 <div class="progress progress-minibar">
                      <div class="progress-bar progress-bar-aqua" style="width: <?php echo $fessprogressbar;?>%"></div>
                    </div>
                  </div>
              </div><!--./topprograssstart-->
            </div><!--./col-md-3-->


             <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="topprograssstart">
              <p class="text-uppercase mt5 clearfix"><i class="fa fa-money ftlayer"></i><?php echo "SMS_Hold";?><span class="pull-right"> <input type="checkbox" name="sms_hold" disabled value="<?php echo $result->sms_hold ?>" <?php
                                                    if ($result->sms_hold=='1') {
                                                        echo "checked";
                                                    }
                                                    ?> ></span>
               </p>
             
              <div class="progress-group">
                 <div class="progress progress-minibar">
                      <div class="progress-bar progress-bar-aqua" style="width: <?php echo $fessprogressbar;?>%"></div>
                    </div>
                  </div>
              </div>
            </div>

</div>




<div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <!-- <div class="box-header ptbnull"></div> -->
                    
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                        </div>
                        <form id="form1" action="<?php echo site_url('wadmin/mailsms/sms_dashboard') ?>"  method="post" accept-charset="utf-8">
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
                          

                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Date From</label>
                                    <input name="date_from" id="date_from" placeholder="" type="text" value="<?php echo isset($_POST['date_from'])?$_POST['date_from'] : date('d.m.Y');  ?>" class="form-control date"  autocomplete="off">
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
                                    <label>Hold SMS</label>
                                    <select class="form-control" name="hold_sms" id="hold_sms">
                                        <option value="">Select</option>
                                        <option <?php echo (isset($_POST['hold_sms']) && $_POST['hold_sms']=='0'? "selected" :"");  ?> value="0">Not Hold</option>
                                        <option <?php echo  (isset($_POST['hold_sms']) && $_POST['hold_sms']=='1'? "selected" :"");  ?> value="1">Hold</option>
                                    </select>
                                    <span class="text-danger"></span>
                                </div>
                            </div>


                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Sent SMS</label>
                                    <select class="form-control" name="sent_sms" id="sent_sms">
                                        <option value="">Select</option>
                                        <option <?php echo (isset($_POST['sent_sms']) && $_POST['sent_sms']=='0'? "selected" :"");  ?> value="0">Not Sent</option>
                                        <option <?php echo  (isset($_POST['sent_sms']) && $_POST['sent_sms']=='1'? "selected" :"");  ?> value="1">Sent</option>
                                    </select>
                                    <span class="text-danger"></span>
                                </div>
                            </div>


                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status" id="status">
                                        <option value="">Select</option>
                                        <option <?php echo (isset($_POST['status']) && $_POST['status']=='0'? "selected" :"");  ?> value="0">Sent</option>
                                        <option <?php echo  (isset($_POST['status']) && $_POST['status']=='1'? "selected" :"");  ?> value="1">Hold</option>
                                        <option <?php echo  (isset($_POST['status']) && $_POST['status']=='2'? "selected" :"");  ?> value="2">All</option>
                                    </select>
                                    <span class="text-danger"></span>
                                </div>
                            </div>

                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Mobile Number</label>
                                    <input name="phone" id="phone" placeholder="" type="text" value="<?php echo isset($_POST['phone'])?$_POST['phone'] : "";  ?>" class="form-control"  autocomplete="off">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                          

                            <div class="col-sm-2 col-md-2">
                                <div class="form-group">
                                    <label>Message</label>
                                    <input name="message" id="message" placeholder="" type="text" value="<?php echo isset($_POST['message'])?$_POST['message'] : "";  ?>" class="form-control"  autocomplete="off">
                                    <span class="text-danger"></span>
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
                    <h3 class="box-title titlefix"><?php echo $title ?></h3>
                    <div class="box-tools pull-right">
                        <!-- <button onclick="finalize_selected();" class="btn btn-success btn-sm pull-right checkbox-toggle"><i class="fa fa-check"></i> <?php echo "Finalize Selected" ?></button> -->
                    </div><!-- /.box-tools -->
                </div><!-- /.box-header -->
                <div class="box-body">
                    <div class="download_label"><?php echo $this->lang->line('fees_type_list'); ?></div>
                    <div class="mailbox-messages table-responsive">

                    <?php
                        if ($this->rbac->hasPrivilege('sms_dashboard', 'can_edit')) {
                            ?>
                        <a class="btn btn-success pull-right" href="javascript:void(0)" onclick="resend_all()">Resend</a>
                        <?php
                        }
                       ?>

<?php
                        if ($this->rbac->hasPrivilege('sms_dashboard', 'can_delete')) {
                            ?>
                        <a class="btn btn-danger pull-right" href="javascript:void(0)" onclick="delete_all()">Remove</a>
                        <?php
                        }
                       ?>

                     <form method="post" id="frm">
                        <table class="table table-striped table-bordered table-hover ajaxSMSData">
                        <thead style="display:contents;">
                                <tr class="bg-gray">
                                    <th><input type="checkbox" onclick="select_all()" id="delete"/></th>
                                    <th><?php echo "ID"; ?></th>
                                    <th><?php echo "Send_to"; ?></th>
                                    <th><?php echo "Send_text"; ?></th>
                                    <th><?php echo "Sent"; ?></th>                                        
                                    <th><?php echo "Hold"; ?></th>
                                    <th><?php echo "Sent_on"; ?></th>
                                    <!-- <th><?php echo "SMS_Type"; ?></th> -->
                                    <th><?php echo "Action"; ?></th>
                                   

                                    <!-- <?php
                        if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) {
                            ?>
                            <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                            <?php
                        }
                       ?>          -->
                                    

                                </tr>
                            </thead>
                     
                           
                            <tbody>
                             <tr id="box">


                             </tr>

                            </tbody>
                           
                            <!-- <tfoot style="display:contents;">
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
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot> -->
                    </table><!-- /.table -->
                    </form>


                </div><!-- /.mail-box-messages -->
            </div><!-- /.box-body -->
        </div>
    </div><!--/.col (left) -->
    <!-- right column -->

</div>
</div>


<script type="text/javascript">
     
function select_all(){
    if($('#delete').prop("checked")){
        $('input[type=checkbox]').each(function () { 
         
         $('#'+this.id).prop('checked',true);
         });
    }else{
        $('input[type=checkbox]').each(function () { 
         $('#'+this.id).prop('checked',false);
         });
    }
   
}
 
function delete_all(){
    var checkCount = $("input[name='sms[]']:checked").length;
        if(checkCount == 0)
{
   alert("<?php echo "Please select at least one option!!"; ?>");
}
else{
    if(confirm("<?php echo "Are you sure you want to delete!!"; ?>")){
    $.ajax({
        type: "post",
        url: "<?php echo base_url();?>wadmin/mailsms/delete2",
        data: $('#frm').serialize(),

        success: function (response) {
            $('input[type=checkbox]').each(function () { 
                if($('#'+this.id).prop("checked")){
                    $('#'+this.id).closest('tr').remove();
                    alert("Data deleted successfully!!");
                    location.reload();
                }
         });
        }
    });
}
}
}



function resend_all(){
    var checkCount = $("input[name='sms[]']:checked").length;
        if(checkCount == 0)
{
   alert("<?php echo "Please select at least one option!!"; ?>");
}
else{
    $.ajax({
        type: "post",
        url: "<?php echo base_url();?>wadmin/mailsms/resend",
        data: $('#frm').serialize(),

        success: function (response) {
            alert("Message resend successfully!!");
            location.reload();
        //     $('input[type=checkbox]').each(function () { 
        //         if($('#'+this.id).prop("checked")){
        //             $('#'+this.id).closest('tr').remove();   
        //         }
        //  });
        }
    });
}
}


    $(document).ready(function () {
      $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });
      });
</script>