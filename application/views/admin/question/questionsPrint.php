<style type="text/css">
    @media print
    {
        .no-print, .no-print *
        {
            display: none !important;
        }
        .chapters{
        margin-top:5px;
    }
    td{
        text-align: left !important;
    }
    .questions td,td{
        display: inline-flex !important;;
    }
    .questions td input{
        margin-right: 5px;
    }
    .table.dataTable thead>tr>th{
        text-align: center !important;
    }
    }
    .chapters{
        margin-top:5px;
    }
    .table.dataTable thead>tr>th{
        text-align: center !important;
    }
    td{
        text-align: left !important;
    }
    .questions td,td{
        display: inline-flex !important;;
    }
    .questions td input{
        margin-right: 5px;
    }
</style>
<div class="content-wrapper" style="min-height: 946px;">  
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo 'Question Print'; ?></h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="row">

                <div class="col-md-12">            
                    <div class="box box-primary" id="sublist">
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><?php echo $subject; ?></h3>
                        </div>
                        <div class="box-body">
                            <div class="table-responsive mailbox-messages">
                                <div class="download_label"><?php echo $subject; ?></div>
                                <table class="table table-striped table-bordered table-hover example">
                                    <thead>
                                        <tr>
                                            <th align="center">
                                                
                                            </th>
                                        </tr>
                                        <tr align="center" style="text-align: center;">
                                            <th>
                                                <div><?php echo $sch_setting->name."\n";?></div><br>

                                                <?php echo 'Name:___________________________________'; ?>
                                            <?php echo 'Roll No.:______________'; ?>
                                            <?php echo 'Date:______________'; ?>
                                            <?php echo 'Marks:______________'; ?></th>
                                        </tr>
                                    </thead>
                                    <?php 
                                    foreach ($questions as $index=>$q) {        ?>
                                        <tr>
                                            <td  align="left" >
                                                <?php echo '<b>Q'.($index+1).'.</b> '. strip_tags($q['question']);?>
                                            </td>
                                        </tr>
                                        <tr class="questions">
                                         
                                             <td >
                                             <?php if($q['question_type'] === 'MCQs' || $q['question_type'] === null){ ?>
                                                <?php if(!empty($q['opt_a'])){?>
                                           
                                                A:&nbsp;&nbsp; <?php echo trim($q['opt_a']); ?>
                                            
                                        <?php } ?>
                                        <?php if(!empty($q['opt_b'])){?>
                                            
                                                <?php echo "\n";?>B:&nbsp;&nbsp; <?php echo trim($q['opt_b']); ?>&nbsp;&nbsp;&nbsp;&nbsp;
                                        <?php } ?>
                                        <?php if(!empty($q['opt_c'])){?>
                                            
                                                <?php echo "\n";?>C:&nbsp;&nbsp; <?php echo trim($q['opt_c']); ?>&nbsp;&nbsp;&nbsp;&nbsp;
                                            
                                        <?php } ?>
                                        <?php if(!empty($q['opt_d'])){?>
                                            
                                                <?php echo "\n";?>D:&nbsp;&nbsp; <?php echo trim($q['opt_d']); ?>&nbsp;&nbsp;&nbsp;&nbsp;
                                            
                                        <?php } ?>
                                        <?php if(!empty($q['opt_e'])){?>
                                            
                                                <?php echo "\n";?>E:&nbsp;&nbsp; <?php echo trim($q['opt_e']); ?>&nbsp;&nbsp;&nbsp;&nbsp;
                                            
                                        <?php } ?>
                                        <?php if(isset($correct)){?>
                                            
                                                <?php echo "\n";?><b>Answer:</b> <input type="checkbox" name="correct" value="correct" checked=""><?php echo $q[$q['correct']]; ?>
                                            
                                        <?php } ?>
                                        <?php } else if($q['question_type'] === 'Short'){  ?>
<?php echo "________________________________________________________________________________________________________________________________________________________
    <br><br>________________________________________________________________________________________________________________________________________________________
    <br><br>________________________________________________________________________________________________________________________________________________________";?>
                                     <?php   } else if(  ($q['question_type'] === 'Long')) { ?>
                             
<?php echo "________________________________________________________________________________________________________________________________________________________
    <br><br>________________________________________________________________________________________________________________________________________________________
    <br><br>________________________________________________________________________________________________________________________________________________________
    <br><br>________________________________________________________________________________________________________________________________________________________
    <br><br>________________________________________________________________________________________________________________________________________________________
    <br><br>________________________________________________________________________________________________________________________________________________________";?>
                                     <?php   } ?>
                                    </td>
                                        </tr>
                                    <?php  } ?>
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
                            <div class="col-md-12 col-sm-12">
                                <?php 
                                foreach ($subjectlist as $subject) {
                                    ?>
                                    <div class="form-group subj subj-<?php echo $subject['name']; ?>">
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
                  </form>

              </div><!-- ./row -->
          </div>
          <div class="modal-footer">
            <div class="pull-right">
                <button type="submit" class="btn btn-primary auto_exam_submit">Submit</button>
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
        $('#generate_exam_modal').on('show.bs.modal', function (e) {

            //get data-id attribute of the clicked element
            var subject = $(e.relatedTarget).data('recordid');
            $(".subj").hide();
            $('.subj-'+subject).show();
            $("#subject_name").val(subject);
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