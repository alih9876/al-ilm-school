<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper" style="min-height: 946px;">   
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo "Fee Vocuher Detail"; ?> </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                   
                   
                <?php
                if (isset($resultlist)) {
                    ?>
                    <div class="">
                       <div class="box-header ptbnull"></div> 
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo "Voucher Serial Number:- "; ?> <?php echo $voucher_serial_number; ?>
                                <?php echo form_error('student'); ?></h3>
                            <div class="box-tools pull-right"></div>
                        </div>
                        <div class="box-body table-responsive">

                            <div class="download_label"><?php echo "Voucher Serial Number:- "; ?>  <?php echo $voucher_serial_number; ?></div>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>

                                    <tr>
                                        <th><?php echo "No."; ?></th>
                                        <th><?php echo $this->lang->line('fee_group'); ?></th>
                                        <th><?php echo $this->lang->line('fee_type'); ?></th>
                                        <th><?php echo $this->lang->line('amount'); ?></th>
                                        <th><?php echo $this->lang->line('discount'); ?></th>
                                      
                                        <th><?php echo "Net Amount"; ?></th>
                                    
                                     
                                     
                                 
                                      
                                    
                                      

                                    </tr>
                                </thead>            
                                <tbody>    
                                    <?php
                                    $count = 0;
                                    foreach ($resultlist as $result) {
                                        ?>
                                        <tr>
                                            <td><?php echo ++$count; ?></td>
                                            <td>
                                                <?php
                                                if($result['arrear_info'] != null){
                                                    $fee_group_name = $result['arrear_info'];
                                                }
                                                else{
                                                    $fee_group_name = $result['fee_group_name'];
                                                }
                                                ?>
                                                <?php echo $fee_group_name; ?>
                                            </td>

                                            <td>
                                                <?php
                                                if($result['arrear_info'] != null){
                                                    $fee_type_name = $result['arrear_info'];
                                                }
                                                else{
                                                    $fee_type_name =$result['fee_type_name'];
                                                }
                                                ?>
                                                <?php echo $fee_type_name; ?>
                                            </td>

                                            <!-- <td><?php echo $result['fee_type_name']?></td> -->
                                            <td><?php echo $result['amount']; ?></td>
                                            <td><?php echo $result['discount']; ?></td>
                                         
                                            <td>
                                            <?php echo number_format($result['amount'] - $result['discount'] , 2, '.', ''); ?>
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