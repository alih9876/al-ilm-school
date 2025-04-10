<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper" style="min-height: 946px;">   
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div id="printContent2" class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <div class="row">
                                    <form id="printForm" role="form" action="<?php echo site_url('studentfee/printClassVouchers') ?>" method="post" class="">
                                        <?php echo $this->customlib->getCSRF(); ?>

                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('class'); ?></label><small class="req">  *</small>
                                                <select autofocus="" id="class_id" name="class_id" class="form-control"  requqired>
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
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('section'); ?></label>
                                                <select  id="section_id" name="section_id" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                            </div> 
                                        </div>


                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label><?php echo "Month/Year"; ?></label>
                                                <input class="form-control" type="month" id="date_month" name="date_month" required>
                                                <span class="text-danger"><?php echo form_error('date_month'); ?></span>
                                            </div> 
                                        </div>

                                     

                                        <div class="col-sm-12">  
                                            <div class="form-group">
                                                <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-print"></i> <?php echo "Print Vouchers"; ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>  
                            </div>
                            
                        </div>
                    </div>
                

            </div>

        </div> 
        <div id="print-content" style="display:none;"></div>
    </section>
</div>

<script type="text/javascript">
    $("#printForm").submit(function (e) {
	e.preventDefault();
$.ajax({
    type: "post",
	url: $(this).attr("action"),
	data: $(this).serialize(),
	// dataType: "json",
    success: function (response) {
        if(response){
         
        $('#print-content').html(response);
        var prtContent =  $('#print-content').html();

        setTimeout(function () {
            var restorepage = document.body.innerHTML;
    var printcontent = prtContent;
    document.body.innerHTML = printcontent;
    window.print();
    document.body.innerHTML = restorepage;
location.reload();
      }, 3000);
	
      
//         var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
// WinPrint.document.write(prtContent);
// WinPrint.document.close();
// WinPrint.focus();
// WinPrint.close();
// WinPrint.print();
         console.log(prtContent)
        }
        else{
          
            var prtContent =  $('#printContent2').html();
    document.body.innerHTML = prtContent;
    window.print();
    document.body.innerHTML = prtContent;
location.reload(); 
        }
      
   
    }
});
});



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