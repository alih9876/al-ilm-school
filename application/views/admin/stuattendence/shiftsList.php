<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('attendance'); ?>     </h1>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="row">
                <?php
                if ($this->rbac->hasPrivilege('class', 'can_add')) {
                    ?>  
                    <div class="col-md-4">
                        <!-- Horizontal Form -->
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title"><?php //echo $title;       ?><?php echo 'Add Shift' ?></h3>
                            </div><!-- /.box-header -->
                            <form id="form1" action="<?php echo base_url(); ?>wadmin/stuattendence/shifts"  method="post" accept-charset="utf-8">
                                <div class="box-body">
                                    <?php if ($this->session->flashdata('msg')) { ?>
                                        <?php echo $this->session->flashdata('msg') ?>
                                    <?php } ?>
                                    <?php
                                    if (isset($error_message)) {
                                        echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                    }
                                    $shif_name = '';
                                        $shift_start = '';
                                        $shift_end = '';
                                        $mark_late = '';
                                        $mark_absent = '';
                                        $checkout_start = '';
                                    if(isset($shift)){
                                        $shif_name = $shift['name'];
                                        $shift_start = $shift['shift_start'];
                                        $shift_end = $shift['shift_end'];
                                        $mark_late = $shift['mark_late'];
                                        $mark_absent = $shift['mark_absent'];
                                        $checkout_start = $shift['checkout_start'];
                                        ?>
                                        <input type="hidden" name="shift_id" value="<?php echo $shift['id'];?>">
                                        <?php
                                    }
                                    ?>
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo 'Shift'; ?></label><small class="req"> *</small>
                                        <input autofocus="" id="name" name="name" placeholder="" type="text" class="form-control"  value="<?php echo $shif_name; ?>" />
                                        <span class="text-danger"><?php echo form_error('name'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Start Time</label>
                                        <input type="time" name="shift_start" id="shift_start" class="form-control" value="<?php echo $shift_start; ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">End Time</label>
                                        <input type="time" name="shift_end" id="shift_end" class="form-control" value="<?php echo $shift_end; ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Checkout Start</label>
                                        <input type="time" name="checkout_start" id="checkout_start" class="form-control" value="<?php echo $checkout_start; ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Mark Absent After (Mins)</label>
                                        <input type="number" name="mark_absent" id="mark_absent" class="form-control" value="<?php echo $mark_absent; ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Mark Late After (Mins)</label>
                                        <input type="number" name="mark_late" id="mark_late" class="form-control" value="<?php echo $mark_late; ?>" >
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php 'Classes' ?></label><small class="req"> *</small>


                                        <?php
                                        foreach ($classes as $class) {
                                            // print_r($shift_classes);
                                            ?>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="classes[]" <?php if(isset($shift_classes) && in_array($class['id'], $shift_classes) ) echo 'checked';?> value="<?php echo $class['id'] ?>" ><?php echo $class['class']; ?>
                                                </label>
                                            </div>
                                            <?php
                                        }
                                        ?>

                                        <span class="text-danger"><?php echo form_error('sections[]'); ?></span>
                                    </div>

                                </div><!-- /.box-body -->

                                <div class="box-footer">
                                    <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                                </div>
                            </form>
                        </div>

                    </div><!--/.col (right) -->
                    <!-- left column -->
                <?php } ?>
                <div class="col-md-<?php
                if ($this->rbac->hasPrivilege('class', 'can_add')) {
                    echo "8";
                    } else {
                        echo "12";
                    }
                    ?>">
                    <!-- general form elements -->
                    <div class="box box-primary">
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><?php echo 'Shifts List'; ?></h3>
                            <div class="box-tools pull-right">
                            </div><!-- /.box-tools -->
                        </div><!-- /.box-header -->
                        <div class="box-body">
                            <div class="table-responsive mailbox-messages">
                                <div class="download_label"><?php echo 'Shifts List'; ?></div>
                                <table class="table table-striped table-bordered table-hover example">
                                    <thead>
                                        <tr>

                                            <th><?php echo 'Shift'; ?>
                                        </th>
                                        <th><?php echo 'Start'; ?></th>
                                        <th><?php echo 'End'; ?></th>
                                        <!-- <th><?php echo 'Classes'; ?></th> -->

                                    <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($shifts as $shift) {
                                    ?>
                                    <tr>
                                        <td class="mailbox-name">
                                            <?php echo $shift->name; ?>
                                        </td>
                                        <td class="mailbox-name">
                                            <?php echo $shift->shift_start; ?>
                                        </td>
                                        <td class="mailbox-name">
                                            <?php echo $shift->shift_end; ?>
                                        </td>

                                        <td class="mailbox-date pull-right">
                                            <?php
                                            if ($this->rbac->hasPrivilege('class', 'can_edit')) {
                                                ?>  
                                                <a data-placement="left" href="<?php echo base_url(); ?>wadmin/stuattendence/shifts/<?php echo $shift->id; ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <?php
                                            }
                                            if ($this->rbac->hasPrivilege('class', 'can_delete')) {
                                                ?>  
                                                <a data-placement="left" href="<?php echo base_url(); ?>wadmin/stuattendence/delete_shift/<?php echo $shift->id; ?>"class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                    <i class="fa fa-remove"></i>
                                                </a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php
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

