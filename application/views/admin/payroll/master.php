<style type="text/css">
    @media print
    {
        .no-print, .no-print *
        {
            display: none !important;
        }
    }
    .chapters{
        margin-top:5px;
    }
    .chapters, .deducts{
        position: relative;
    }
    .remove-all,.remove-all-d{
     position: absolute;
     right: 9px;
     top: 7px;
     color: darkred;
     cursor: pointer;
 }
</style>
<div class="content-wrapper" style="min-height: 946px;">  
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?></h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <?php
                if ($this->rbac->hasPrivilege('staff_payroll', 'can_add')) {
                    ?>        
                    <div class="col-md-4">
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title"><?php echo 'Add Payroll'; ?></h3>
                            </div>
                            <form id="form1" action="<?php echo site_url('wadmin/payroll/add').'/'.$id; ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8">
                                <div class="box-body">
                                    <?php if ($this->session->flashdata('msg')) { ?>
                                        <?php echo $this->session->flashdata('msg') ?>
                                    <?php } ?>     
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo 'Payroll Title'; ?></label><small class="req"> *</small>
                                        <input autofocus="" id="category" name="title" placeholder="" type="text" class="form-control"  value="<?php echo $payroll['title']; ?>" />
                                        <span class="text-danger"><?php echo form_error('title'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo 'Basic Salary'; ?></label><small class="req"> *</small>
                                        <input autofocus="" id="basic_salary" name="basic_salary" placeholder="" type="text" class="form-control"  value="<?php echo $payroll['basic_salary']; ?>" />
                                        <span class="text-danger"><?php echo form_error('basic_salary'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo 'Pay Scale'; ?></label>
                                        <input autofocus="" id="pay_scale" name="pay_scale" placeholder="" type="text" class="form-control"  value="<?php echo $payroll['pay_scale']; ?>" />
                                        <span class="text-danger"><?php echo form_error('pay_scale'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo 'Grade'; ?></label>
                                        <input autofocus="" id="grade" name="grade" placeholder="" type="text" class="form-control"  value="<?php echo $payroll['grade']; ?>" />
                                        <span class="text-danger"><?php echo form_error('grade'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo 'Active'; ?></label>
                                        <input autofocus="" id="is_active" name="is_active" placeholder="" type="checkbox" <?php echo $payroll['is_active'] == 1 ? 'checked' : ''; ?> value="1" />
                                        
                                    </div>
                                    <div class="fg-chapters form-group">
                                        <h3>Allownces</h3><hr>
                                        <div class="form-group">
                                            <?php if($id == 0 || count($allownces) == 0 ):?>
                                            <div class="row chapters" id="allownce1">
                                                <div class="col-md-6">
                                                    <input placeholder="Allownce" type="text" class="allownce form-control" name="allownces[]">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="number" placeholder="Amount" class="allownce form-control" name="aamounts[]">
                                                </div>
                                            </div>
                                            <?php else: 
                                                foreach ($allownces as $i=>$allownce) {?>
                                                    <div class="row chapters" id="allownce<?php echo ($i+1);?>">
                                                <div class="col-md-6">
                                                    <input placeholder="Allownce" type="text" value="<?php echo $allownce['allowance']?>" class="allownce form-control" name="allownces[]">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="number" placeholder="Amount" value="<?php echo $allownce['amount']?>" class="allownce form-control" name="aamounts[]">
                                                </div>
                                                <i class="fa fa-times remove-all" data-id="<?php echo  ($i+1);?>"></i>
                                            </div>
                                                <?php }
                                                endif;?>
                                        </div>
                                    </div>
                                    <button type="button" class="add-chapter btn btn-default pull-right">
                                        <i class="fa fa-plus"></i>&nbsp;Add
                                    </button>
                                    <div class="fg-deducts form-group">
                                        <h3>Deductions</h3><hr>
                                        <div class="form-group">
                                            <?php if($id == 0 || count($deducts) == 0 ):?>
                                            <div class="row deducts" id="deduct1">
                                                <div class="col-md-6">
                                                    <input placeholder="Deduction" type="text" class="deduct form-control" name="deducts[]">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="number" placeholder="Amount" class="deduct form-control" name="damounts[]">
                                                </div>
                                            </div>
                                            <?php else: 
                                                foreach ($deducts as $i=>$deduct) {?>
                                                    <div class="row deducts" id="deduct<?php echo ($i+1);?>">
                                                <div class="col-md-6">
                                                    <input placeholder="Deduction" type="text" value="<?php echo $deduct['deduct']?>" class="deduct form-control" name="deducts[]">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="number" placeholder="Amount" value="<?php echo $deduct['amount']?>" class="deduct form-control" name="damounts[]">
                                                </div>
                                                <i class="fa fa-times remove-all-d" data-id="<?php echo  ($i+1);?>"></i>
                                            </div>
                                                <?php }
                                                endif;?>
                                        </div>
                                    </div>
                                    <button type="button" class="add-deduct btn btn-default pull-right"><i class="fa fa-plus"></i>Add</button><br>
                                </div>
                                <div class="box-footer">
                                    <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php } ?>
                <div class="col-md-<?php
                if ($this->rbac->hasPrivilege('staff_payroll', 'can_add')) {
                    echo "8";
                    } else {
                        echo "12";
                    }
                    ?>">            
                    <div class="box box-primary" id="sublist">
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><?php echo 'Payroll List'; ?></h3>
                        </div>
                        <div class="box-body">
                            <div class="table-responsive mailbox-messages">
                                <div class="download_label"><?php echo 'Payroll List'; ?></div>
                                <table class="table table-striped table-bordered table-hover example">
                                    <thead>
                                        <tr>
                                            <th><?php echo 'Title'; ?></th>
                                            <th><?php echo 'Basic'; ?></th>
                                            <th><?php echo 'Payscale'; ?></th>
                                            <th><?php echo 'Grade'; ?></th>
                                            <th><?php echo 'Active'; ?></th>
                                            <th class="text-right no-print"><?php echo $this->lang->line('action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $count = 1;
                                        if(count($paylist) > 0)
                                            foreach ($paylist as $pay) {
                                                ?>
                                                <tr>
                                                    <td class="mailbox-name"> <?php echo $pay['title'] ?></td>
                                                    <td class="mailbox-name"><?php echo $pay['basic_salary'] ?></td>
                                                    <td class="mailbox-name"><?php echo $pay['pay_scale'] ?></td>
                                                    <td class="mailbox-name"><?php echo $pay['grade'] ?></td>
                                                    <td class="mailbox-name"><?php echo $pay['is_active'] ?></td>
                                                    <td class="mailbox-date pull-right no-print">
                                                        <?php
                                                        if ($this->rbac->hasPrivilege('staff_payroll', 'can_edit')) {
                                                            ?>
                                                            <a data-placement="left" href="<?php echo base_url(); ?>wadmin/payroll/master/<?php echo $pay['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                            <?php
                                                        }
                                                        if ($this->rbac->hasPrivilege('staff_payroll', 'can_delete')) {
                                                            ?>
                                                            <a data-placement="left" href="<?php echo base_url(); ?>wadmin/payroll/delete/<?php echo $pay['id'] ?>"class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                                <i class="fa fa-remove"></i>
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
                                </div>
                            </div>
                        </div>
                    </div> 

                </div> 
            </section>
        </div>
        <script type="text/javascript">
            $(document).ready(function () {
                $("#btnreset").click(function () {
                    $("#form1")[0].reset();
                });
            });
        </script>

        <script type="text/javascript">
            var base_url = '<?php echo base_url() ?>';
            function printDiv(elem) {
                Popup(jQuery(elem).html());
            }
            $(document).ready(function(){
                $(document).on("click", '.remove-all', function(){
                    var id = $(this).data('id');
                    $("#allownce"+id).remove();
                });   
                $(document).on("click", '.remove-all-d', function(){
                    var id = $(this).data('id');
                    $("#deduct"+id).remove();
                });    
                $(document).on("click", '.add-chapter', function(){
                    var chapters = $(".chapters").length;
                    var new_chapter = chapters+1;
                    var input = '<div class="row chapters" id="allownce'+new_chapter+'"><div class="col-md-6"><input placeholder="Allownce" type="text" class="allownce form-control" name="allownces[]"></div><div class="col-md-6"><input type="number" placeholder="Amount" class="allownce form-control" name="aamounts[]"></div><i class="fa fa-times remove-all" data-id="'+new_chapter+'"></i></div>';
                    $(".fg-chapters").append(input);
                });

                $(document).on("click", '.add-deduct', function(){
                    var deducts = $(".deducts").length;
                    var new_deduct = deducts+1;
                    var input = '<div class="row deducts" id="deduct'+new_deduct+'"><div class="col-md-6"><input placeholder="Deduction" type="text" class="deduct form-control" name="deducts[]"></div><div class="col-md-6"><input type="number" placeholder="Amount" class="allownce form-control" name="damounts[]"></div><i class="fa fa-times remove-all-d" data-id="'+new_deduct+'"></i></div>';
                    $(".fg-deducts").append(input);
                });       
            });
            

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
</script>