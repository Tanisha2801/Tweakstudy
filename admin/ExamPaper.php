<?php
include("header.php");
require_once __DIR__ . '/../upload_check.php';


if (($_REQUEST["btnsubmit"] ?? '') <> "") {
    extract($_REQUEST);

    $name = str_replace('\'', '*', ($_REQUEST["question"] ?? ''));
    $subject = str_replace('\'', '*', ($_REQUEST["subject"] ?? ''));
    $my = str_replace('\'', '*', ($_REQUEST["my"] ?? ''));
    $str = explode("/", $my);
    $year = $str[1];
    $month = $str[0];
    $sem = ($_REQUEST["sem"] ?? '');
    $uni = ($_REQUEST["uniname"] ?? '');
    $term = ($_REQUEST["termname"] ?? '');
    $target_dir = "upload/papers/";
    $uploadOk = 1;
    $existOk = 0;
    $upld = 0;
    $filename = str_replace(' ', '', $_FILES["fileToUpload"]["name"]);
    $mode=($_REQUEST["mode"] ?? '');
    $filearray = explode(".", $filename);
    $filepath = $_FILES["fileToUpload"]["tmp_name"];
    $insrt = 0;

    $sub_query = "select * from subject where id='" . $subject . "'";
    $sub_exec = $db->select($sub_query);
    $sub_fetch = mysqli_fetch_array($sub_exec);

    $sub = $sub_fetch[0];
    $sub_name = $sub_fetch[1];
    $uni_query = "select * from university where id='" . $uni . "'";
    $uni_exec = $db->select($uni_query);
    $uni_fetch = mysqli_fetch_array($uni_exec);
    $univ = $uni_fetch[1];

    $term_query = "select * from semester where id='" . $term . "'";
    $term_exec =$db->select($term_query);
    $term_fetch = mysqli_fetch_array($term_exec);
    $term1 = $term_fetch[1];


    if ($mode == 'insert') {
        $str = "INSERT INTO `exm_paper` (`id`, `name`, `sub_id`, `year`, `month`,`semester`,`iscomplete`,`university`,`term`) VALUES (NULL, '" . htmlentities($name) . "', '" . $subject . "', '" . $year . "', '" . $month . "','" . $sem . "','n','" . $uni . "','" . $term . "')";

        if ($db->insert($str)) ;
        {
            $insrt = 1;
        }

        $id1 = mysqli_insert_id($db->con1);


        if (strtolower($filearray[1]) == "pdf" && ts_upload_is_pdf($filepath)) {


            if (!file_exists($target_dir . $sub)) {
                mkdir($target_dir . $sub, 0777, true);
            }
            $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $filearray[1];
            if (file_exists($target_dir . $sub . $filename)) {
                $i = 0;
                $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $i . "." . $filearray[1];

                while (file_exists($target_dir . $sub . $filename)) {                    $i++;

                    $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $i . "." . $filearray[1];
                }

                move_uploaded_file($filepath, $target_dir . $sub . "/" . $filename);

            } else {

                move_uploaded_file($filepath, $target_dir . $sub . "/" . $filename);
            }
            $pdf_qry = "insert into `upload_paper` (`id`,`exm_paper_id`,`link`) VALUES (NULL,'" . $id1 . "','" . $filename . "')";
             

           $db->insert($pdf_qry);
        }

        if ($insrt == 1) {
            header("location:ExamPaper.php?msg=in");
        } else {
            header("location:ExamPaper.php?msg1=already");
        }

    } else if ($mode == 'update') {
        $hid_pdf = ($_REQUEST["old_pdf1"] ?? '');
        //echo $hid_pdf;
        $hid_sid = ($_REQUEST["old_sid1"] ?? '');
        //echo $hid_sid;

        $sid_query = "select * from subject where id='" . $hid_sid . "'";
        $sid_exec =$db->select($sid_query);
        $sid_fetch = mysqli_fetch_array($sid_exec);
        $link_update = $sid_fetch[0];
        $sid_update = $sid_fetch[1];

        $str = "update exm_paper set name='" . htmlentities($name) . "', sub_id='" . $subject . "',year='" . $year . "',month='" . $month . "',semester='" . $sem . "',university='" . $uni . "',term='" . $term . "' where id='" . ($_REQUEST["paperId"] ?? '') . "'";


        if ($db->update($str)) ;
        {
            $updt = 1;
        }

        if (strtolower($filearray[1]) == "pdf" && ts_upload_is_pdf($filepath)) {

          
            unlink($target_dir . $link_update . "/" . $hid_pdf);

            if (!file_exists($target_dir . $sub)) {
                mkdir($target_dir . $sub, 0777, true);
            }
            $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $filearray[1];
            if (file_exists($target_dir . $sub . $filename)) {
                $i = 0;
                $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $i . "." . $filearray[1];

                while (file_exists($target_dir . $sub . $filename)) {
                    $i++;

                    $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $i . "." . $filearray[1];
                }

                move_uploaded_file($filepath, $target_dir . $sub . "/" . $filename);

            } else {

                move_uploaded_file($filepath, $target_dir . $sub . "/" . $filename);
            }

            $check_pdf = "select * from upload_paper where exm_paper_id = '" . ($_REQUEST["paperId"] ?? '') . "'";
            $exec_pdf = $db->select($check_pdf);
            $fetch_pdf = mysqli_fetch_array($exec_pdf);
            if (mysqli_num_rows($fetch_pdf) > 0) {
                $pdf_qry = "update `upload_paper` set link ='" . $filename . "' where exm_paper_id = '" . ($_REQUEST["paperId"] ?? '') . "'";


                $db->update($pdf_qry);
            } else {

                $pdf_qry = "insert into `upload_paper` (`id`,`exm_paper_id`,`link`) values (NULL,'" . ($_REQUEST["paperId"] ?? '') . "','" . $filename . "')";


                $db->insert($pdf_qry);

            }
        }
        if ($updt == 1) {
            header("location:ExamPaper.php?msg=up");
        } else {
            header("location:ExamPaper.php?msg1=already");
        }

    }

}

if (($_REQUEST["btnupdate"] ?? '') <> "") {

    $name = str_replace('\'', '*', ($_REQUEST["question"] ?? ''));
    $subject = str_replace('\'', '*', ($_REQUEST["subject"] ?? ''));
    $my = str_replace('\'', '*', ($_REQUEST["my"] ?? ''));
    $str = explode("/", $my);
    $year = $str[1];
    $month = $str[0];
    $sem = ($_REQUEST["sem"] ?? '');
    $uni = ($_REQUEST["uniname"] ?? '');
    $term = ($_REQUEST["termname"] ?? '');

    $target_dir = "upload/papers/";
    $uploadOk = 1;
    $existOk = 0;
    $upld = 0;
    $filename = str_replace(' ', '', $_FILES["fileToUpload"]["name"]);

    $filearray = explode(".", $filename);
    $filepath = $_FILES["fileToUpload"]["tmp_name"];
    $insrt = 0;

    $hid_pdf = ($_REQUEST["old_pdf1"] ?? '');
    //echo $hid_pdf;
    $hid_sid = ($_REQUEST["old_sid1"] ?? '');

    $sid_query = "select * from subject where id='" . $hid_sid . "'";

    $sid_exec = $db->select($sid_query);
    $sid_fetch = mysqli_fetch_array($sid_exec);
    $unlink_file = $sid_fetch[0];
    $sid_update = $sid_fetch[1];


    $sub_query = "select * from subject where id='" . $subject . "'";
    $sub_exec = $db->select($sub_query);
    $sub_fetch = mysqli_fetch_array($sub_exec);
    $sub = $sub_fetch[0];
    $sub_name = $sub_fetch[1];

    $uni_query = "select * from university where id='" . $uni . "'";
    $uni_exec = $db->select($uni_query);
    $uni_fetch = mysqli_fetch_array($uni_exec);
    $univ = $uni_fetch[1];

    $term_query = "select * from semester where id='" . $term . "'";
    $term_exec =$db->select($term_query);
    $term_fetch = mysqli_fetch_array($term_exec);
    $term1 = $term_fetch[1];


    $str = "update exm_paper set name='" . htmlentities($name) . "', sub_id='" . $subject . "',year='" . $year . "',month='" . $month . "',semester='" . $sem . "',university='" . $uni . "',term='" . $term . "' where id='" . ($_REQUEST["paperId"] ?? '') . "'";

    if ($db->update($str));
    {
        $updt = 1;
    }

    if (strtolower($filearray[1]) == "pdf" && ts_upload_is_pdf($filepath)) {
        unlink($target_dir . $unlink_file . "/" . $hid_pdf);
        if (!file_exists($target_dir . $sub)) {
            mkdir($target_dir . $sub, 0777, true);
        }
        $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $filearray[1];
        if (file_exists($target_dir . $sub . $filename)) {
            $i = 0;
            $filename = $sub_name . " " . $month . "-" . $year . ".Sem-" . $sem . " " . $univ . " " . $term1 . "." . $i . "." . $filearray[1];
            while (file_exists($target_dir . $sub . $filename)) {
                $i++;
                $filename = $sub_name . " " . $month . "-" . $year . " Sem-" . $sem . " " . $univ . " " . $term1 . "." . $i . "." . $filearray[1];
            }
            move_uploaded_file($filepath, $target_dir . $sub . "/" . $filename);

        } else {

            move_uploaded_file($filepath, $target_dir . $sub . "/" . $filename);
        }


        $check_pdf = "select * from upload_paper where exm_paper_id = '" . ($_REQUEST["paperId"] ?? '') . "'";
        $exec_pdf = $db->select($check_pdf);
        $fetch_pdf = mysqli_fetch_array($exec_pdf);
        if (mysqli_num_rows($fetch_pdf) > 0) {
            $pdf_qry = "update `upload_paper` set link ='" . $filename . "' where exm_paper_id = '" . ($_REQUEST["paperId"] ?? '') . "'";


            $db->update($pdf_qry);
        } else {

            $pdf_qry = "insert into `upload_paper` (`id`,`exm_paper_id`,`link`) values (NULL,'" . ($_REQUEST["paperId"] ?? '') . "','" . $filename . "')";

            $db->insert($pdf_qry);

        }

    }


    if ($updt == 1) {
        header("location:ExamPaper.php?msg=up");
    } else {
        header("location:ExamPaper.php?msg1=already");
    }

}
if (($_REQUEST["flg"] ?? '') == "del") {
    extract($_REQUEST);
    $str = "delete from exm_paper  where id='" . ($_REQUEST["pid"] ?? '') . "'";
    //echo $str;
    $res = $db->delete($str);
    $pdf_str = "delete from upload_paper where exm_paper_id='" . ($_REQUEST["pid"] ?? '') . "'";
    $pdf_res = $db->delete($pdf_str);
    if ($res == 1) {
        header("location:ExamPaper.php?msg=del");
    } else {
        header("location:ExamPaper.php?msg1=not");
    }
}

if (($_REQUEST["flg"] ?? '') == "del_paper") {

    $pid = ($_REQUEST["pid"] ?? '');
    echo $sel_que = "select * from exm_paper_que where paper_id='" . $pid . "'";

    $res_que = $db->delete($sel_que);
    if(mysqli_num_rows($res_que)>0)
    {
        while ($row_que = mysqli_fetch_array($res_que)) {
            $del_ans = "delete from exm_paper_ans where que_id='" . $row_que[0] . "'";
            if($db->delete($del_ans))
            $del_que = "delete from exm_paper_que where id='" . $row_que[0] . "'";
            if($db->delete($del_que))
            $del_paper = "delete from exm_paper where id='" . $pid . "'";
            $res_del=$db->delete($del_paper);
        }
    }
    else
    {
        $del_paper = "delete from exm_paper where id='" . $pid . "'";
        $res_del=$db->delete($del_paper);
    }

    if($res_del)
    {
        header("location:ExamPaper.php?msg=del");
    } else {
        header("location:ExamPaper.php?msg1=not");
    }

}
?>
    <script type="text/javascript">
        function deletedata(pid) {
            if (confirm("Are you sure to DELETE Question?")) {
                var loc = "ExamPaper.php?flg=del&pid=" + pid;
                window.location = loc;
            }
        }

        function deletepaper(pid) {
            if (confirm("Are you sure to DELETE Question?")) {
                var loc = "ExamPaper.php?flg=del_paper&pid=" + pid;
                window.location = loc;
            }
        }

        function get_branch(val) {

            $.ajax({

                type: "POST",
                url: "load.php?action=get_branch",
                data: "uni=" + val,

                success: function (resu) {

                    $("#branch").show();
                    $('#branchnm').html('');
                    $('#branchnm').html(resu);

                }
            });
        }

        function editdata(pid, name, sid, yr, mnt, sem, uni, term, paper) {

            $('#paperId').val(pid);
            $('#question').val(name.replace("*", "'"));
            $('#subject').val(sid);
            $('#sem').val(sem);
            $('#uniname').val(uni);
            $('#termname').val(term);
            $('#old_pdf').html(paper);
            $('#old_pdf1').val(paper);
            $('#old_pdf').show();
            $('#old_sid1').val(sid);
            $('#my').val(mnt + "/" + yr);
            $('#mode').val('update');
            $('#btnsubmit').addClass('hidden');
            $('#btnupdate').removeClass('hidden');
            edit_branch(uni, sid);
            $('#question').focus();
        }

        function resetdata() {
            window.location = "adcity.php";
        }

        function showimg(url) {
            document.getElementById("pimg").src = "uploads/" + url;
            document.getElementById('light').style.visibility = 'visible';
            document.getElementById('fade').style.visibility = 'visible';
        }

        function closeimg() {
            document.getElementById('light').style.visibility = 'hidden';
            document.getElementById('fade').style.visibility = 'hidden';
        }

        function clearfield() {
            document.getElementById('question').value = "";
            document.getElementById('my').value = "";
            document.getElementById('sem').value = "";
            //document.getElementById('old_pdf').hidden= "true";
            $('#old_pdf').hide();
        }

        function edit_branch(uni, subj) {

            $.ajax({


                type: "POST",
                url: "load.php?action=edit_branch",
                data: "uni=" + uni + "&subj=" + subj,

                success: function (resu) {

                    $("#branch").show();
                    $('#branchnm').html('');
                    $('#branchnm').html(resu);

                }
            });
        }

        function get_subjects(val) {

            $.ajax({


                type: "POST",
                url: "load.php?action=get_subjects",
                data: "branch=" + val,

                success: function (result) {


                    $('#subject').html('');
                    $('#subject').html(result);

                }
            });
        }
    </script>
    <div class="page-head">
        <h3 class="m-b-less">
            Exam Paper
        </h3>
        <!--<span class="sub-title">Welcome to Static Table</span>-->
    </div>
    <!-- page head end-->

    <!--body wrapper start-->
    <div class="wrapper">
        <div class="row">
            <div class="col-lg-12">
                <section class="panel">
                    <div class="panel-body">
                        <div class=" form">
                            <form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action=""
                                  enctype="multipart/form-data">


                                <div class="form-group ">
                                    <label for="subject" class="control-label col-lg-2"> University*</label>
                                    <div class="col-lg-9 col-md-8">
                                        <select name="uniname" id="uniname" class="form-control  " required
                                                onChange="get_branch(this.value)">
                                            <option value="">Please Select University</option>
                                            <?php
                                            $qr = "select * from university";
                                            $res = $db->select($qr);
                                            while ($row = mysqli_fetch_row($res)) {
                                                ?>
                                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group " style="display:none" id="branch">
                                    <label for="subject" class="control-label col-lg-2"> Branch*</label>
                                    <div class="col-lg-9 col-md-8">
                                        <select name="branchnm" id="branchnm" class="form-control" required
                                                onChange="get_subjects(this.value)">
                                            <option value="">Please Select Branch</option>
                                            <?php
                                            $qr = "select * from branch";
                                            $res =$db->select($qr);
                                            while ($row = mysqli_fetch_row($res)) {
                                                ?>
                                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label for="subject" class="control-label col-lg-2"> Term*</label>
                                    <div class="col-lg-9 col-md-8">
                                        <select name="termname" id="termname" class="form-control  " required>
                                            <option value="">Please Select Term</option>
                                            <?php
                                            $qr = "select * from semester";
                                            $res = $db->select($qr);
                                            while ($row = mysqli_fetch_row($res)) {
                                                ?>
                                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="form-group ">
                                    <label for="subject" class="control-label col-lg-2">Subject Name*</label>
                                    <div class="col-lg-9 col-md-8">
                                        <select name="subject" id="subject" class="form-control  "
                                                onChange="clearfield()" required>
                                            <option value="">Please Select Subject</option>
                                            <?php
                                            $qr = "select * from subject";
                                            $res = $db->select($qr);
                                            while ($row = mysqli_fetch_row($res)) {
                                                ?>
                                                <option value="<?php echo $row[0] ?>"><?php  echo str_replace('_', '+', str_replace('*', '\'', $row[1]));

                                                    ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <label for="question" class="control-label col-lg-2">Paper Name*</label>
                                    <div class="col-lg-9 col-md-8">
                                        <input class=" form-control" id="question" name="question" minlength="2"
                                               type="text" required/>
                                        <input type="hidden" id="paperId" name="paperId" value="">
                                        <input type="hidden" id="mode" name="mode" value="insert">
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <label for="month" class="control-label col-lg-2">Month/Year*</label>
                                    <div class="col-md-9 col-xs-11">
                                        <div data-date-minviewmode="months" data-date-viewmode="years"
                                             data-date-format="mm/yyyy" data-date="102/2012"
                                             class="input-append date dpMonths">
                                            <input type="text" readonly="" id="my" name="my" value="" size="16"
                                                   class="form-control">
                                            <span class="input-group-btn add-on">
                                            <button class="btn btn-primary" type="button"><i class="fa fa-calendar"></i></button>
                                          </span>
                                        </div>

                                    </div>
                                </div>


                                <div class="form-group ">
                                    <label for="subject" class="control-label col-lg-2">Semester*</label>
                                    <div class="col-lg-9 col-md-8">
                                        <select name="sem" id="sem" class="form-control  " required>
                                            <option value="">Please Select Semester</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <label for="image" class="control-label col-lg-2">Pdf</label>
                                    <div class="col-lg-10">
                                        <input id="fileToUpload" name="fileToUpload" accept="application/pdf"
                                               class="btn btn-success" type="file" multiple>
                                        <label id="old_pdf" name="old_pdf" value="" hidden="true"></label>
                                        <input type="hidden" id="old_pdf1" name="old_pdf1" value="">
                                        <input type="hidden" id="old_sid1" name="old_sid1" value="">

                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <button class="btn btn-success" value="submit" id="btnsubmit" name="btnsubmit"
                                                type="submit"> Save
                                        </button>
                                        <button class="btn btn-success hidden" value="update" id="btnupdate"
                                                name="btnupdate" type="submit">Update
                                        </button>
                                        <button class="btn btn-default" type="reset">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <div class="row">
            <div class="row">
                <div class="col-sm-12">
                    <section class="panel">

                        <table class="table convert-data-table data-table">
                            <thead>
                            <tr>
                                <th>
                                    Serial No.
                                </th>
                                <th>
                                    University
                                </th>
                                <th>
                                    Term
                                </th>
                                <th>
                                    Subject Name
                                </th>
                                <th>
                                    Paper Name
                                </th>

                                <th>
                                    Total Questions
                                </th>
                                <th>
                                    Total Answers
                                </th>

                                <th>
                                    Edit
                                </th>
                                <th>
                                    Delete
                                </th>
                                <th>
                                    Delete paper
                                </th>

                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            //	$qr="select t.id,s.id,s.name,t.name,t.month,t.year,t.semester,u.abv,sem1.sem,t.university,t.term from exm_paper as t,subject as s,university as u,semester as sem1 where s.id=t.sub_id and u.id=t.university and t.term=sem1.id order by t.id DESC";
                            $qr = "select t.id,s.id,s.name,t.name,t.month,t.year,t.semester,u.abv,sem1.sem,t.university,t.term,(select count(*) from exm_paper_que as question where question.paper_id=t.id) as questioncount,(select count(*) from exm_paper_ans as ans,exm_paper_que as que where ans.que_id=que.id and que.paper_id=t.id) as anscount from exm_paper as t,subject as s,university as u,semester as sem1
where s.id=t.sub_id and u.id=t.university and t.term=sem1.id 

order by t.id DESC ";

                            $result = $db->select($qr);
                            $i = 1;
                            while ($row = mysqli_fetch_array($result)) {
                                ?>
                                <tr>
                                    <td>
                                        <?php echo $i ?>
                                    </td>
                                    <td>
                                        <?php echo str_replace('*', '\'', $row[7]) ?>
                                    </td>
                                    <td>
                                        <?php echo str_replace('*', '\'', $row[8]) ?>
                                    </td>
                                    <td>
                                        <?php

                                        echo str_replace('_', '+', str_replace('*', '\'', $row[2]));
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo str_replace('*', '\'', $row[3]) . "-";
                                        switch ($row[4]) {
                                            case 01:
                                                echo "January";
                                                break;
                                            case 02:
                                                echo "February";
                                                break;

                                            case 03:
                                                echo "March";
                                                break;

                                            case 04:
                                                echo "April";
                                                break;

                                            case 05:
                                                echo "May";
                                                break;

                                            case 06:
                                                echo "June";
                                                break;

                                            case 07:
                                                echo "July";
                                                break;

                                            case "08":
                                                echo "August";
                                                break;

                                            case "09":
                                                echo "September";
                                                break;
                                            case 10:
                                                echo "October";
                                                break;

                                            case 11:
                                                echo "November";
                                                break;
                                            case 12:
                                                echo "December";
                                                break;
                                            default:
                                                echo $row[4];
                                                break;

                                        }
                                        echo "-" . $row[5];
                                        ?>
                                    </td>

                                    <td>
                                        <?php

                                        echo $row[11];


                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $row[12]; ?>
                                    </td>

                                    <?php $pdf_query = "select link from upload_paper where exm_paper_id='" . $row[0] . "'";

                                    $pdfresult = $db->select($pdf_query);
                                    $pdf_row = mysqli_fetch_array($pdfresult);
                                    ?>
                                    <td>
                                        <a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[3] ?>','<?php echo $row[1] ?>','<?php echo $row[5] ?>','<?php echo $row[4] ?>','<?php echo $row[6] ?>','<?php echo $row[9] ?>','<?php echo $row[10] ?>','<?php echo $pdf_row[0] ?? '' ?>')">Edit</a>
                                    </td>
                                    <td><a href="javascript: deletedata('<?php echo $row[0] ?>')">Delete</a></td>
                                    <td><a href="javascript: deletepaper('<?php echo $row[0] ?>')">Delete paper</a></td>
                                </tr>
                                <?php
                                $i++;
                            }
                            ?>
                            </tbody>
                        </table>
                </div>
            </div>
            </section>
        </div>
    </div>
    <script>


    </script>


<?php
include("footer.php");
?>