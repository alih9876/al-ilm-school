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
                    <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?><small><?php echo $this->lang->line('student_fee'); ?></small></h1>
            </section>
        </div>
        <div>
            <a id="sidebarCollapse" class="studentsideopen"><i class="fa fa-navicon"></i></a>
            <aside class="studentsidebar">
                <div class="stutop" id="">
                    <!-- Create the tabs -->
                    <div class="studentsidetopfixed">
                        <p class="classtap"><?php echo $student["class"]; ?> <a href="#" data-toggle="control-sidebar" class="studentsideclose"><i class="fa fa-times"></i></a></p>
                        <ul class="nav nav-justified studenttaps">
                            <?php foreach ($class_section as $skey => $svalue) {
                                ?>
                                <li <?php
                                if ($student["section_id"] == $svalue["section_id"]) {
                                    echo "class='active'";
                                }
                                ?> ><a href="#section<?php echo $svalue["section_id"] ?>" data-toggle="tab"><?php print_r($svalue["section"]); ?></a></li>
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
                                            <a class="" href="<?php echo base_url() . "studentfee/addfee/" . $stvalue["id"] ?>">
                                                <div class="icon"><img src="<?php echo base_url() . $stvalue["image"]; ?>" alt="User Image"></div>
                                                <div class="student-tittle"><?php echo $stvalue["firstname"] . " " . $stvalue["lastname"]; ?></div></a>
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
        </div></div>

    <!-- /.control-sidebar -->
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-4">
                                <h3 class="box-title"><?php echo $this->lang->line('student_fees'); ?></h3>
                            </div>
                            <div class="col-md-8">
                                <div class="btn-group pull-right">
                                    <a href="<?php echo base_url() ?>studentfee" type="button" class="btn btn-primary btn-xs">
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
                                                        <th><?php echo $this->lang->line('father_name'); ?></th>
                                                        <td><?php echo $student['father_name']; ?></td>
                                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                        <td><?php echo $student['admission_no']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('type'); ?></th>
                                                        <input id="student_type" name="student_type" type="hidden" value="<?php echo $student['type']; ?>">
                                                        <input id="new_student_id" name="new_student_id" type="hidden" value="<?php echo $new_student_id; ?>">
                                                        <!-- <input id="total_amount_calculated" name="total_amount_calculated" type="hidden" value="0"> -->
                                                        <input id="total_amount_calculated" name="total_amount_calculated" type="hidden" value="<?php echo $studentPackageAmount; ?>">
                                                        <input id="initial_hidden" name="initial_hidden" type="hidden" value="0">
                                                        <td><?php echo $student['type']; ?></td>
                                                        <?php 
                                if ($sch_setting->rte) { ?> 
                                                        <th><?php echo $this->lang->line('rte'); ?></th>
                                                        <td><b class="text-danger"> <?php echo $student['rte']; ?> </b>
                                                        </td>
                                                    <?php } ?>
                                                    </tr>
                                                  
                                                 <input type="hidden" name="instalmentValue" id="instalmentValue" value="<?php echo $instalment_value ?>">
                                                 <input type="hidden" name="studentPackageAmount" id="studentPackageAmount" value="<?php echo $studentPackageAmount; ?>">
                                                     <tr id="frequency_box">
                                                        <th><?php echo "Equal One Time Instalment"; ?></th>
                                                        <td>
                                                            <input <?php if($instalment_value == 1){ echo "checked";} ?> class="clicked" type="checkbox" onclick='handleClickOneTime(this);' name="equal_onetime" id="equal_onetime" value="0">
                                                        </td>
                                                        <th><?php echo "Equal Monthly Instalment"; ?></th>
                                                        <td>
                                                            <input <?php if($instalment_value == 12){ echo "checked";} ?> class="clicked" type="checkbox" onclick='handleClickMonthly(this);' name="equal_monthly" id="equal_monthly" value="0">
                                                        </td>
                                                        <th><?php echo "Equal Quartely Instalment"; ?></th>
                                                        <td>
                                                            <input <?php if($instalment_value == 4){ echo "checked";} ?> class="clicked" type="checkbox" onclick='handleClickQuartely(this);' name="equal_quartely" id="equal_quartely" value="0">
                                                        </td>
                                                        <th><?php echo "Equal Bi_Annual Instalment"; ?></th>
                                                        <td>
                                                            <input <?php if($instalment_value == 2){ echo "checked";} ?>  class="clicked" type="checkbox" onclick='handleClickBiAnnual(this);' name="equal_biannual" id="equal_biannual" value="0">
                                                        </td>
                                                    </tr>
                                                

                                                    <tr>
                                                        <!-- <th><?php echo $this->lang->line('package'); ?></th> -->
                                                        <th><?php echo "Package"; ?></th>
                                                        <td><div id="total_amount_package"></div></td>
                                                    <?php if($student['type'] === 'college'){ ?>
                                                        <th><?php echo "Initial Payment"; ?></th>
                                                        <td> <input class="clicked" type="number" name="initial_payment" id="initial_payment" value="<?php echo $initialAmount; ?>"></div></td>
                                                        <?php } ?>


                                                        <?php if($student['type'] === 'college'){ ?>
                                                        <th><?php echo "Fee Period End Date"; ?></th>
                                                        <td><input id="end_period" name="end_period" placeholder="" type="text" class="form-control date"  value="<?php echo date('d.m.Y',strtotime($studentFeeEndDate)); ?>" /></div></td>
                                                        <?php } ?>

                                                    </tr>

                                               

                                                    <tr>
                                                        <!-- <th><?php echo $this->lang->line('package'); ?></th> -->
                                                        <th><?php echo "Fee For Current Month?"; ?></th>
                                                        <td>
                                                            <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label class="radio-inline">
                                                    <input type="radio" id="yes" name="for_current_month" value="1"><?php echo $this->lang->line('yes'); ?>
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" id="no" name="for_current_month" value="0" checked><?php echo $this->lang->line('no') ?>
                                                </label>

                                            </div>
                                        </div>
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
                 
                        <div class="row">
                        <div class="col-md-12">
                            <!-- Horizontal Form -->
                            <div class="box box-primary">
                                <div class="box-header ptbnull">


                                    <h3 class="box-title titlefix"><?php echo $this->lang->line('fees_master_list') . " : " . $this->setting_model->getCurrentSessionName(); ?></h3>
                                    <button type="button" class="btn btn-sm btn-warning collectSelected pull-right"  id="collect_fees" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.." autocomplete="off"><i class="fa fa-money"></i> Assign Fee</button>

                                    <input type="hidden" id="student_session_id" name="student_session_id" value="<?php echo $student_session_id; ?>">
                     
                                </div><!-- /.box-header -->

                                <!-- <div class="box-header ptbnull">
                                <?php if (in_array($feemasterSingle->id, $resultlist, TRUE)){ ?>
    <span>Rs.  </span><input type="number" name="amountSingle" id="" value="<?php echo $feemasterSingle->student_amount->amount; ?>">
<?php } else{ ?>

    <span>Rs.  </span><input type="number" name="amountSingle" id="" value="<?php echo $feegroup_result[0]->feetypes[0]->amount; ?>">

    <?php  }?>

    <span>Rs.  </span><input type="number" name="amountSingle" id="" value=""> -->
                                </div>
                                <div class="box-body">
                                    <div class="download_label"><?php echo $this->lang->line('fees_master_list') . " : " . $this->setting_model->getCurrentSessionName(); ?></div>
                                    <div class="mailbox-messages">
                                    <div class="table-responsive">  
                                        <table class="table table-striped table-bordered table-hover example" id="input_table">
                                            
                                        <thead>
                                                <tr>
                                                    <th>
                                                        <div class="checkbox mb0 mt0">
                                                            <label class="labelbold"><input type="checkbox" id="select_all"/> <?php echo $this->lang->line('all'); ?></label>
                                                        </div>
                                                    </th>

                                                    <th><?php echo $this->lang->line('fees_group'); ?></th>

                                                    <th><?php echo $this->lang->line('fees_code'); ?></th>

                                                    <th><?php echo "Actual Fees"; ?></th>

                                                    <th class="text-right"><?php echo $this->lang->line('action'); ?></th>

                                                    <!-- <th >Discount</th> -->
                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php
                                                // print_r($feemasterList); exit;
                                                foreach ($feemasterList as $key=> $feegroup) {
                                                    if($feegroup->group_name == 'ARREARS' || $feegroup->group_name == 'Installment Fee' || $feegroup->group_name == 'Adjustment Fee'){
                                                        continue;
                                                    }
                                                    ?>
                                                   
                                                    <tr class="<?php if (in_array($feegroup->id, $resultlist, TRUE)){echo "selected";} ?>">
                                                  

                                                 
                                                        <td>
                                                            <input class="clicked" type="checkbox" onclick='handleClick(this);' name="feegroup_id[]" id="" data-fee_session_group_id="<?php echo $feegroup->id; ?>" value="<?php echo $feegroup->feetypes[0]->id; ?>" <?php if (in_array($feegroup->id, $resultlist)){echo "checked";} ?>>
                                                          
                                                        </td>

                                                        
                                                        <td class="mailbox-name">
                                                            <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup->group_name; ?></a>
                                                        </td>




                                                        <td class="mailbox-name">
                                                            <!-- <?php echo $feegroup->fee_groups_feetype_id; ?> -->
                                                            <ul class="liststyle1">
                                                                <?php
                                                                foreach ($feegroup->feetypes as $feetype_key => $feetype_value) {
                                                                    ?>
                                                                    <li> <i class="fa fa-money"></i>
                                                                        <?php echo $feetype_value->code ?> &nbsp;&nbsp;

                                                                    </li>

                                                                    <?php
                                                                }
                                                                ?>
                                                            </ul>
                                                        </td>


                                                        <?php
                                                    if($feegroup->student_amount){
                                                    
                                                        if($feegroup->student_amount->amount){
                                                            if($feegroup->student_amount->amount != '0.00'){
                                                             
                                                                ?>
                                                        <td>
                                                        <span>Rs.  </span><span class="amound_td"><?php echo $feegroup->student_amount->amount; ?></span>
                                                        </td>
                                                        <?php } else { ?>
                                                        <td><span>Rs.  </span><span class="amound_td"><?php echo $feegroup->feetypes[0]->fee_type_amount; ?></span></td>
                                                            <?php } ?>
                                                        <?php 
                                                        }
                                                    }
                                                         else if ($feegroup->feetypes[0]->fee_type_amount && $feegroup->feetypes[0]->fee_type_amount != '0.00'){
                                                          
                                                            ?>
                                                            <td>
                                                        <span>Rs.  </span><span class="amound_td"><?php echo $feegroup->feetypes[0]->fee_type_amount; ?></span>
                                                        </td>
                                                            <?php } else{
                                                               
                                                                ?>
                                                                <td> <span>Rs.  </span><span class="amound_td"><?php echo "0.00"; ?></span>  </td>
                                                                <?php } ?>
                                                        <td>
                                                            <button data-diff="<?php echo $key+1; ?>" type = "button" class="diff <?php echo $key; ?>" title="<?php echo $this->lang->line('different'); ?>"><i class="fa fa-file"></i></button>
                                                            
                                                            <?php
                                                        if($feegroup->student_amount){
                                                            if($feegroup->student_amount->amount){
                                                                if($feegroup->student_amount->amount != '0.00'){?>
                                                            
                                                            <span id="amountindividual_<?php echo $key+1; ?>"><span>Rs.  </span><input type="number" name="amount" id="" value="<?php if (in_array($feegroup->id, $resultlist, TRUE)){ echo $resultlistInfo[$feegroup->id];} else{ echo   $feegroup->student_amount->amount;} ?>"></span>
                                                            <?php } elseif($feegroup->feetypes[0]->fee_type_amount && $feegroup->feetypes[0]->fee_type_amount != '0.00'){ ?>
                                                                <span id="amountindividual_<?php echo $key+1; ?>" class = "ss-none"><span>Rs.  </span><input type="number" name="amount" id="" value="<?php if (in_array($feegroup->id, $resultlist, TRUE)){ echo $resultlistInfo[$feegroup->id];} else{ echo     $feegroup->feetypes[0]->fee_type_amount;} ?>"></span>
                                                                <?php } else{ ?>
                                                                    <span id="amountindividual_<?php echo $key+1; ?>" class = "ss-none"><span>Rs.  </span><input type="number" name="amount" id="" value="<?php if (in_array($feegroup->id, $resultlist, TRUE)){ echo $resultlistInfo[$feegroup->id];} else{ echo     $feegroup->feetypes[0]->fee_type_amount;} ?>"></span>
                                                                    <?php } ?>
                                                            <?php }
                                                        }
                                                            elseif($feegroup->feetypes[0]->fee_type_amount && $feegroup->feetypes[0]->fee_type_amount != '0.00'){ ?>
                                                                    <span id="amountindividual_<?php echo $key+1; ?>" class = "ss-none"><span>Rs.  </span><input type="number" name="amount" id="" value="<?php if (in_array($feegroup->id, $resultlist, TRUE)){ echo $resultlistInfo[$feegroup->id];} else{ echo     $feegroup->feetypes[0]->fee_type_amount;} ?>"></span>
                                                               <?php }else{
                                                                  ?>
                                                            <span id="amountindividual_<?php echo $key+1; ?>" class = "ss-none"><span>Rs.  </span><input type="number" name="amount" id="" value="<?php if (in_array($feegroup->id, $resultlist, TRUE)){ echo $resultlistInfo[$feegroup->id];} else{ echo     $feegroup->feetypes[0]->fee_type_amount;} ?>"></span>
                                                                <?php } ?>

                                                                <?php
                                                            if($feegroup->student_amount){
                                                                if($feegroup->student_amount->amount){
                                                                    if($feegroup->student_amount->amount != '0.00'){?>
                                                                    <input type="hidden" name="amountCheck" id="amountCheck_<?php echo $key+1; ?>" value="1">
                                                                    <?php } elseif($feegroup->feetypes[0]->fee_type_amount && $feegroup->feetypes[0]->fee_type_amount != '0.00'){ ?>
                                                                        <input type="hidden" name="amountCheck" id="amountCheck_<?php echo $key+1; ?>" value="0">
                                                                        <?php } else{ ?>
                                                                            <input type="hidden" name="amountCheck" id="amountCheck_<?php echo $key+1; ?>" value="0">
                                                                            <?php } ?>
                                                            <?php }
                                                            }
                                                            elseif($feegroup->feetypes[0]->fee_type_amount && $feegroup->feetypes[0]->fee_type_amount != '0.00'){?>
                                                                <input type="hidden" name="amountCheck" id="amountCheck_<?php echo $key+1; ?>" value="0">
                                                                <?php }else{ ?>
                                                            <input type="hidden" name="amountCheck" id="amountCheck_<?php echo $key+1; ?>" value="0">
                                                                <?php } ?>
                                                        </td>
                                                        <!-- <?php if (in_array($feegroup->id, $resultlist, TRUE)){ ?>

                                                        <td class="pull-right">
                                                       
                                                            <span>Rs.  </span><input type="number" name="amount" id="" value="<?php echo $feegroup->student_amount->amount; ?>">
                                                        </td>

                                                        <?php } else{ ?>

                                                            <td class="pull-right">
                                                         
                                                            <span>Rs.  </span><input type="number" name="amount" id="" value="<?php echo $feetype_value->amount; ?>">
                                                        </td>

                                                            <?php  }?> -->


                                                        
                                                        <!-- <td> 
                                                            <span>Rs.  </span><input readonly type="number" class="amount_discount" name="amount_discount" id="amount_discount_<?php echo $feegroup->feetypes[0]->id; ?>" value="<?php echo  (isset($resultlistinfo[$feegroup->id]))?$resultlistinfo[$feegroup->id]:0; ?>" min="0" data-max="<?php echo  $feetype_value->amount; ?>" max="<?php echo  $feetype_value->amount; ?>">
                                                        </td> -->
                                                    </tr>
                                                    <?php
                                                }
                                                ?>

                                            </tbody>
                                        </table><!-- /.table -->
                                    </div>  
                                    </div><!-- /.mail-box-messages -->
                                </div><!-- /.box-body -->


                                </form>
                            </div>

                        </div>
                        </div>

                    </div>
                    <!-- /.box-body -->
                </div>


            </div>
            <!--/.col (left) -->

        </div>

    </section>

</div>


<script type="text/javascript">
     var studentPackageAmount=$("#studentPackageAmount").val();
    var amount_count = studentPackageAmount;
    var college_frequency = null;
    amount_count = parseFloat(amount_count)
    // alert(amount_count)
    amount_count = parseFloat(amount_count.toFixed(2));
    $("#total_amount_package").html(amount_count);
  
    var InstalmentValue=$("#instalmentValue").val();
    if(InstalmentValue == 1){
        $('#equal_monthly').prop('disabled',true);
        $('#equal_quartely').prop('disabled',true)
        $('#equal_biannual').prop('disabled',true);
        college_frequency = 1;
        $('#equal_onetime').val(1);
    }
    else if(InstalmentValue == 12){
            $('#equal_onetime').prop('disabled',true);
            $('#equal_quartely').prop('disabled',true)
            $('#equal_biannual').prop('disabled',true);
            college_frequency = 12;
         
            $('#equal_monthly').val(1);
    }
    else if(InstalmentValue == 4){
            $('#equal_onetime').prop('disabled',true);
            $('#equal_monthly').prop('disabled',true)
            $('#equal_biannual').prop('disabled',true);
            college_frequency = 4;
         
            $('#equal_quartely').val(1);
    }
    else if(InstalmentValue == 2){
            $('#equal_onetime').prop('disabled',true);
            $('#equal_monthly').prop('disabled',true)
            $('#equal_quartely').prop('disabled',true);
          
            college_frequency = 2;
        
            $('#equal_biannual').val(1);
          
    }
    // alert(InstalmentValue)
    var stu_type=$("#student_type").val();
    if( stu_type == "college"){
        $("#frequency_box").show();
    }
    else{
        $("#frequency_box").hide(); 
    }

        function handleClickOneTime(cb) {
            var value = null;
        if(cb.checked){
            $('#equal_monthly').prop('disabled',true);
            $('#equal_quartely').prop('disabled',true)
            $('#equal_biannual').prop('disabled',true);
            college_frequency = 1;
            value= cb.value;
            $('#equal_onetime').val(1);
        }
        else{
            $('#equal_monthly').prop('disabled',false);
            $('#equal_quartely').prop('disabled',false)
            $('#equal_biannual').prop('disabled',false);
            college_frequency = null;
            value= cb.value;
            $('#equal_onetime').val(0);
        }
      
    }



    function handleClickMonthly(cb) {
            var value = null;
        if(cb.checked){
            $('#equal_onetime').prop('disabled',true);
            $('#equal_quartely').prop('disabled',true)
            $('#equal_biannual').prop('disabled',true);
            college_frequency = 12;
            value= cb.value;
            $('#equal_monthly').val(1);
        }
        else{
            $('#equal_onetime').prop('disabled',false);
            $('#equal_quartely').prop('disabled',false)
            $('#equal_biannual').prop('disabled',false);
            college_frequency = null;
            value= cb.value;
            $('#equal_monthly').val(0);
        }
      
    }




    function handleClickQuartely(cb) {
            var value = null;
        if(cb.checked){
            $('#equal_onetime').prop('disabled',true);
            $('#equal_monthly').prop('disabled',true)
            $('#equal_biannual').prop('disabled',true);
            college_frequency = 4;
            value= cb.value;
            $('#equal_quartely').val(1);
        }
        else{
            $('#equal_onetime').prop('disabled',false);
            $('#equal_monthly').prop('disabled',false)
            $('#equal_biannual').prop('disabled',false);
            college_frequency = null;
            value= cb.value;
            $('#equal_quartely').val(0);
        }
      
    }







    function handleClickBiAnnual(cb) {
            var value = null;
        if(cb.checked){
            $('#equal_onetime').prop('disabled',true);
            $('#equal_monthly').prop('disabled',true)
            $('#equal_quartely').prop('disabled',true);
            college_frequency = 2;
            value= cb.value;
            $('#equal_biannual').val(1);
        }
        else{
            $('#equal_onetime').prop('disabled',false);
            $('#equal_monthly').prop('disabled',false)
            $('#equal_quartely').prop('disabled',false);
            college_frequency = null;
            value= cb.value;
            $('#equal_biannual').val(0);
        }
      
    }







    
    $(document).ready(function () {
        var check = $("input[name='feegroup_id[]']:checked").length;
            if(check == 0){
                $('#collect_fees').html('Save Changes');
        }
        else if(check != 0){
            $('#collect_fees').html('Assign Fee');
        }
        
        var indexes = -1;
        // $("table#input_table tr").each(function(event) {
        //     // alert($(this).val());  
        //     ++indexes;  
        //             var amountCheck = $(this).find('input[name="amountCheck"]').val();  
        //             if(amountCheck == '1'){
        //                 $('#amountindividual_'+indexes).removeClass('ss-none');
        //             }
        //             else{
                      
        //                 $('#amountindividual_'+indexes).addClass('ss-none');
        //             }
        //         });

    $(".date_fee").datepicker({
                        format: date_format,
                        autoclose: true,
                        language: '<?php echo $language_name; ?>',
                        endDate: '+0d',
                        todayHighlight: true
                    });

        $(document).on('click', '.printDoc', function () {
            var main_invoice = $(this).data('main_invoice');
            var sub_invoice = $(this).data('sub_invoice');
            var student_session_id = '<?php echo $student['student_session_id'] ?>';
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByName") ?>',
                type: 'post',
                data: {'student_session_id': student_session_id, 'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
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
                data: {'fee_groups_feetype_id': fee_groups_feetype_id, 'fee_master_id': fee_master_id, 'fee_session_group_id': fee_session_group_id},
                success: function (response) {
                    Popup(response);
                }
            });
        });
    });
</script>


<script type="text/javascript">

var indexing =0;
$(document).on('click', '.diff', function () {
    var diff_id = $(this).data('diff');
    //   alert(diff_id);
    var amountCheck =   $('#amountCheck_'+diff_id).val();
    if(amountCheck == '0'){
      $('#amountindividual_'+diff_id).removeClass('ss-none');
      $('#amountCheck_'+diff_id).val('1');
    }
    else{
     $('#amountindividual_'+diff_id).addClass('ss-none');   
     $('#amountCheck_'+diff_id).val('0');
    }
});





        ///////////////////////////////////////////////////////////////////////////
        ///////////////////////////////////////////////////////////////////////
        $(document).on('click', '#collect_fees', function (e)
        {   
            var $this = $(this);
            $(this).prop('disabled', true);
            // var confirm=confirm('Are You Sure?');
            var check = $("input[name='feegroup_id[]']:checked").length;
            // if(check == 0){
            //     alert("Please check at least one fee group!!")
            //     return;
            // }
            // else{
            if (confirm('Are you sure ?')) {
                var selected =[];
                var student_session_id = $('#student_session_id').val();
                // var amount = $('input[name="amountSingle"]').val();
                var amount = 0;
                var total_amount_calculated = $('input[name="total_amount_calculated"]').val();
                    var equal_onetime = $('input[name="equal_onetime"]').val();
                    var equal_monthly = $('input[name="equal_monthly"]').val();
                    var equal_quartely = $('input[name="equal_quartely"]').val();
                    var equal_biannual = $('input[name="equal_biannual"]').val();
                    // alert(equal_biannual);
                    var for_current_month = $('input[name="for_current_month"]:checked').val();
                    var initial_payment = $('input[name="initial_payment"]').val();
                    // parseFloat(amount_count.toFixed(2));
                    // initial_payment = parseFloat(initial_payment).toFixed(2);
                    // total_amount_calculated = parseFloat(total_amount_calculated).toFixed(2);
                    var end_period = $('input[name="end_period"]').val();
                 
               
            
                    var student_type = $('input[name="student_type"]').val();
                if(student_type == "college"){
               
                    if(equal_onetime == 0 && equal_monthly == 0 && equal_quartely == 0 && equal_biannual == 0){
                              alert("Please check atleast one instalment type!");
                              $(this).prop('disabled', false);
                                return;
                    }
                    if(initial_payment){
                        // if(initial_payment == 0){
                        //     alert("Initial Payment Must Be Greater Than Zero!");
                        //     $(this).prop('disabled', false);
                        //     return;
                        // }
                        if(parseFloat(initial_payment) > parseFloat(total_amount_calculated)){
                        alert("Initial Payment Must Be Less Than Total Payment!");
                        $(this).prop('disabled', false);
                                return;
                        }
                  }
                  else{
                            alert("Initial Payment Is Required!");
                            $(this).prop('disabled', false);
                            return;
                  }

                  if(end_period){
                    var dateParts = end_period.split('.');
                    var currentDate = new Date(dateParts[2], dateParts[1] - 1, dateParts[0]);
                    var today = new Date();
                    var thirtyDaysLater = new Date();
                    thirtyDaysLater.setDate(thirtyDaysLater.getDate() + 30);
                    if (currentDate < thirtyDaysLater) {
                                alert("End Period Date Must Be Greater Than One Month From Today!");
                                $(this).prop('disabled', false);
                                return;
                    }
                  }
                  else{
                            alert("Fee Period End Date Is Required!");
                            $(this).prop('disabled', false);
                            return;
                  }
                }
           
                    var new_student_id = $('input[name="new_student_id"]').val();
                // if(amount == ''){
                //     alert("Please enter amount");
                //     return;
                // }
           
                $("table#input_table tr.selected").each(function(event) {
                    var amountCheck = $(this).find('input[name="amountCheck"]').val();
                    if(amountCheck == '1'){
                        var amount = $(this).find('input[name="amount"]').val();
                        if(amount == ''){
                        // alert("Please enter amount");
                        // event.preventDefault();
                        // return;
                          amount = 0;
                    }
                    }
                    else if(amountCheck == '0'){
                      
                       var amount2 = $(this).find('input[name="amount"]').val();
                        if(amount2 != ''){
                            amount = amount2;
                        }else{
                            amount = 0;
                        //     alert("Please enter amount");
                        // event.preventDefault();
                        // return;
                        }
                    
                    }
                    var fee_groups_feetype_id = $(this).find('input[name="feegroup_id[]"]').val();
                    var fee_session_group_id = $(this).find('input[name="feegroup_id[]"]').data("fee_session_group_id");
                    var amount_discount = $(this).find('input[name="amount_discount"]').val();
                
                    // alert(equal_onetime+'--'+equal_monthly+'--'+equal_quartely+'--'+equal_biannual)
                    // alert(student_type)
                    // exit(1);
                    selected.push({fee_session_group_id:fee_session_group_id, fee_groups_feetype_id:fee_groups_feetype_id, amount:amount,student_session_id:student_session_id,amount_discount:amount_discount });
                   
                });
            
          
                //     exit("2");
                // console.log(selected);
                if (selected.length === 0) {
                    $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/addfeegroup_student_with_voucher3'); ?>",
                    data: {initial_payment:initial_payment,end_period:end_period,for_current_month:for_current_month,new_student_id:new_student_id,student_type:student_type,equal_biannual:equal_biannual,equal_quartely:equal_quartely,equal_monthly:equal_monthly,equal_onetime:equal_onetime,total_amount_calculated:total_amount_calculated,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                            // var message = "";
                         
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                        } else {
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + data.student_session_id;
                            }
                            // window.location.href = "<?php echo site_url('student/view/'); ?>" + data.student_id;
                        
                        }
                      
                      
                    }
                });
} else {
  
    $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: "<?php echo site_url('studentfee/addfeegroup_student_with_voucher3'); ?>",
                    data: {initial_payment:initial_payment,end_period:end_period,for_current_month:for_current_month,new_student_id:new_student_id,student_type:student_type,equal_biannual:equal_biannual,equal_quartely:equal_quartely,equal_monthly:equal_monthly,equal_onetime:equal_onetime,total_amount_calculated:total_amount_calculated,selected,student_session_id:student_session_id}, // serializes the form's elements.
                    success: function (data)
                    {
                        if (data.status == "fail") {
                            // var message = "";
                          
                            errorMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                        } else {
                            if(data.message){
                            successMsg(data.message);
                            $this.button('reset');
                            $(this).prop('disabled', false);
                            // window.location.href = "<?php echo site_url('student/view/'); ?>" + data.student_id;
                            window.location.href = "<?php echo site_url('studentfee/addvoucher/'); ?>" + data.student_session_id;
                            }
                        }
                      
                    }
                });
}
              
            }
        // }
    });



    $(document).on('click', '.save_button', function (e) {
        var $this = $(this);
        $this.button('loading');
        var form = $(this).attr('frm');
        var feetype = $('#feetype_').val();
        var date = $('#date').val();
        var amount = $('#amount').val();
        var receipt_no = $('#receipt_no').val();

        var amount_discount = $('#amount_discount').val();
        var amount_fine = $('#amount_fine').val();
        var description = $('#description').val();
        var parent_app_key = $('#parent_app_key').val();
        var guardian_phone = $('#guardian_phone').val();
        var guardian_email = $('#guardian_email').val();
        var student_fees_master_id = $('#student_fees_master_id').val();
        var fee_groups_feetype_id = $('#fee_groups_feetype_id').val();
        var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
        var student_fees_discount_id = $('#discount_group').val();
        $.ajax({
            url: '<?php echo site_url("studentfee/addstudentfee") ?>',
            type: 'post',
            data: {date: date, type: feetype, amount: amount, amount_discount: amount_discount, amount_fine: amount_fine, description: description, student_fees_master_id: student_fees_master_id, fee_groups_feetype_id: fee_groups_feetype_id, payment_mode: payment_mode, guardian_phone: guardian_phone, guardian_email: guardian_email, student_fees_discount_id: student_fees_discount_id,parent_app_key:parent_app_key,receipt_no:receipt_no},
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
    function Popup(data)
    {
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


    //////////////////////////////////////////////////////////////////
    $(document).on('keyup', '.amount_discount', function (e) {
        if(parseInt($(this).val()) > parseInt($(this).data("max"))){
            $(this).val($(this).data("max"));
            Popup("Discount value can't exceed Actual Fee");
        }
    });
    ///////////////////////////////////////////////////////////////////////
    $(document).ready(function () {

        const maxDate = new Date();
  maxDate.setDate(maxDate.getDate() + 30);
  const maxDateFormatted = maxDate.toISOString().split('T');
  const dateInput = document.getElementById('end_period');
  dateInput.setAttribute('min', maxDateFormatted);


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

            $('.invoice_no', this).text($(e.relatedTarget).data('invoiceno'));
            $('#main_invoice', this).val($(e.relatedTarget).data('main_invoice'));
            $('#sub_invoice', this).val($(e.relatedTarget).data('sub_invoice'));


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

            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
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

            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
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
            data: {'fee_groups_feetype_id': fee_groups_feetype_id,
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


                    $.each(data.discount_not_applied, function (i, obj)
                    {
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

</script>

<script type="text/javascript">
    $(document).ready(function () {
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

    //////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////
    $("#select_all").change(function () {  //"select all" change 
        $('input:checkbox').not(this).prop('checked', this.checked);
        // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    });






    function handleClick(cb) {
        // display("Clicked, new value = " + cb.checked);
        // alert('hiiii');
        var check = $("input[name='feegroup_id[]']:checked").length;
            if(check == 0){
                $('#collect_fees').html('Save Changes');
        }
        else if(check != 0){
            $('#collect_fees').html('Assign Fee');
        }

        $(cb).closest('tr').find('input[type="number"]').prop('required', true);
        // var amount=$(cb).closest('tr').find('.amound_td').text();
     
        // if(stu_type == "college"){
        //     amount_count = amount_count/college_frequency;
        // }
        if($(cb).is(':checked'))
        {
            $(cb).closest('tr').addClass("selected");
            // $(cb).closest('tr').find('.diff').prop('disabled', true);
            // $(cb).closest('tr').find('input[name="amount"]').prop('readonly', true);

            var amount=$(cb).closest('tr').find('input[name="amount"]').val();


            var Total_Amount =getCheckedNumberValues();
            // Total_Amount  =  Total_Amount + parseInt(amount);

            // amount_count  =  amount_count + parseFloat(amount);
            $('#total_amount_package').html(Total_Amount);
            $('#total_amount_calculated').val(Total_Amount);
        }
        else
        {
            $(cb).closest('tr').removeClass("selected");
            $(cb).closest('tr').find('.diff').prop('disabled', false);
            $(cb).closest('tr').find('input[name="amount"]').prop('readonly', false);

            var amount=$(cb).closest('tr').find('input[name="amount"]').val();


           var Total_Amount =getCheckedNumberValues();
            // Total_Amount  =  Total_Amount - parseInt(amount);

            // amount_count  =  amount_count - parseFloat(amount);
            $('#total_amount_package').html( Total_Amount);
            $('#total_amount_calculated').val( Total_Amount);

        }
    }




    function getCheckedNumberValues() {
            var values = 0;

            $('#input_table tr').each(function() {
                const checkbox = $(this).find('.clicked');
                const numberInput = $(this).find('input[name="amount"]');

                if (checkbox.is(':checked')) {
                    // values.push(numberInput.val());
                    values += parseInt(numberInput.val());
                }
            });
            return values;
    }

    $(document).ready(function() {
        $('#input_table .clicked').change(function() {
                const numberInput = $(this).closest('tr').find('input[name="amount"]');

                if ($(this).is(':checked')) {
                    numberInput.on('keyup', handleKeyUp);
                } else {
                    numberInput.off('keyup', handleKeyUp);
                }
        });

        $('#input_table .clicked:checked').each(function() {
                $(this).closest('tr').find('input[name="amount"]').on('keyup', handleKeyUp);
        });
    }); 


    function handleKeyUp(event) {
        // alert('Key up event on checked input:', $(event.target).val());
        //     console.log('Key up event on checked input:', $(event.target).val());
        var value = $(event.target).val();
        var Total =getCheckedNumberValues();
        $('#total_amount_package').html(Total);
        $('#total_amount_calculated').val(Total);
    }


</script>