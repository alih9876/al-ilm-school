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
</style>
<div class="content-wrapper" style="min-height: 946px;">  
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            
            <div class="col-md-12">            
                <div class="box box-primary" id="sublist">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('subject_list'); ?></h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('subject_list'); ?></div>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('subject'); ?></th>
                                        <th><?php echo $this->lang->line('subject_code'); ?></th>
                                        <th><?php echo $this->lang->line('subject'); ?>
                                            <?php echo $this->lang->line('type'); ?>
                                        </th>
                                        <th class="text-right no-print"><?php echo 'Print Q\'s'; ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 1;
                                    foreach ($subjectlist as $subject) {
                                        ?>
                                        <tr>
                                            <td class="mailbox-name"> <?php echo $subject['name'] ?></td>
                                            <td class="mailbox-name"><?php echo $subject['code'] ?></td>
                                            <td class="mailbox-name"><?php echo ucfirst($subject['type']) ?></td>
                                            <td class="mailbox-date pull-right no-print">
                                                <?php
                                                if ($this->rbac->hasPrivilege('subject', 'can_edit')) {
                                                    ?>
                                                    <a data-recordn="<?php echo $subject['name']; ?>" data-recordid="<?php echo $subject['id']; ?>" data-toggle="modal" data-target="#generate_exam_modal"  data-placement="left" href="#" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo 'Print Questions'; ?>">
                                                        <i class="fa fa-paperclip"></i>
                                                    </a>
                                                    <?php
                                                }
                                                ?>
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


<div id="generate_exam_modal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                Print Questions
            </div>
            <div class="modal-body" style="max-height: 300px;overflow: auto;">

                <div class="row">
                    <form method="post" id="auto_exam_form" action="<?php echo base_url()?>wadmin/question/qprint">
                        <input type="hidden" name="subject_name" value="0" id="subject_name">
                        <input type="hidden" name="subject_id" value="0" id="subject_id">
                        <div class="col-md-12 col-sm-12">
                            <?php 
                            foreach ($subjectlist as $subject) {
                                ?>
                                <div class="form-group subj subj-<?php echo $subject['id']; ?>">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="subj<?php echo $subject['id']; ?>">
                                                <input type="checkbox" id="subj<?php echo $subject['id']; ?>" name="subjects[]" value="<?php echo $subject['id']; ?>"> <?php echo $subject['name']; ?>
                                            </label>
                                        </div>
                                        <!-- <div class="col-md-2">
                                            
                                        </div> -->
                                        <div class="col-sm-9">
                                            <?php 
                                            foreach (subject_chapters($subject['id']) as $chapter) {
                                              $chapter_questions = chapter_questions($chapter['id']);?>
                                              <input type="hidden" name="chapters[]" value="<?php echo $chapter['id']; ?>" >
                                              <input type="number" name="questions[]" placeholder="<?php echo $chapter['chapter']; ?>" >(<?php echo $chapter_questions;?>)
                                              <?php  
                                          }
                                          ?>
                                      </div>
                                  </div>
                              </div>
                              <?php
                          }
                          ?>


                      </div>
                      <input type="checkbox" name="correct" value="1"> Show Answer
                  </form>

              </div><!-- ./row -->
          </div>
          <div class="modal-footer">
            <div class="pull-right">
                <button class="btn btn-primary auto_exam_submit">Submit</button>
            </div>
        </div>

    </div>

</div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });
        $(".auto_exam_submit").click(function () {
            $("#auto_exam_form")[0].submit();
        });
        $('#generate_exam_modal').on('show.bs.modal', function (e) {

            //get data-id attribute of the clicked element
            var subject = $(e.relatedTarget).data('recordn');
            var subject_id = $(e.relatedTarget).data('recordid');
            $(".subj").hide();
            $('.subj-'+subject_id).show();
            $("#subject_name").val(subject);
            $("#subject_id").val(subject_id);
        });
    });
</script>

<script type="text/javascript">
    var base_url = '<?php echo base_url() ?>';
    function printDiv(elem) {
        Popup(jQuery(elem).html());
    }
    $(document).ready(function(){
    $(document).on("click", '.add-chapter', function(){
        var chapters = $(".chapters").length;
        var new_chapter = chapters+1;
        var input = '<input style="" id="chapter_'+new_chapter+'" data-count="" name="chapters[]" placeholder="" type="text" class="chapters form-control" value="" autocomplete="off">';
        $(".fg-chapters").append(input);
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