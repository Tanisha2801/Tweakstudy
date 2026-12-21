<?php
include("header.php");
$user_id = isset($_SESSION["user_id"]) ? ($_SESSION["user_id"] ?? '') : "";
$sid = isset($_REQUEST["sid"]) ? ($_REQUEST["sid"] ?? '') : "";
$pid = isset($_REQUEST["pid"]) ? ($_REQUEST["pid"] ?? '') : "";
$uni = isset($_REQUEST["uid"]) ? ($_REQUEST["uid"] ?? '') : "";
$bid = isset($_REQUEST["bid"]) ? ($_REQUEST["bid"] ?? '') : "";
$yid = isset($_REQUEST["yid"]) ? ($_REQUEST["yid"] ?? '') : "";
$type = isset($_REQUEST["type"]) ? ($_REQUEST["type"] ?? '') : "";
$urldata = isset($_SERVER["REQUEST_URI"])?$_SERVER["REQUEST_URI"]:"";
if ($type == "") {
    $type = "normal";
}

if ($yid != "") {
    $que_qry = "select q.*,ep.year from exm_paper ep,exm_paper_que as q,exm_paper_ans a,upload_paper up where ep.year='" . $yid . "' and q.paper_id=ep.id and a.que_id=q.id and q.paper_id='" . $pid . "' and ep.iscomplete='y' and q.paper_id=up.exm_paper_id and q.paper_id=ep.id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
} else {
    $que_qry = "select q.* from exm_paper_que as q,exm_paper_ans a ,upload_paper up,exm_paper ep where  a.que_id=q.id and q.paper_id='" . $pid . "' and ep.iscomplete='y' and q.paper_id=up.exm_paper_id and q.paper_id=ep.id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";

}


$res_que = $db->select($que_qry);

$cookie_name = "backurl";
$cookie_value = $urldata;
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");

function getmonth($mnth)
{
    $month = "";

    if ($mnth == "01") {
        $month = "Jan";
    } else if ($mnth == "02") {
        $month = "Feb";
    } else if ($mnth == "03") {
        $month = "March";
    } else if ($mnth == "04") {
        $month = "April";
    } else if ($mnth == "05") {
        $month = "May";
    } else if ($mnth == "06") {
        $month = "June";
    } else if ($mnth == "07") {
        $month = "July";
    } else if ($mnth == "08") {
        $month = "Aug";
    } else if ($mnth == "09") {
        $month = "Sep";
    } else if ($mnth == "10") {
        $month = "Oct";
    } else if ($mnth == "11") {
        $month = "Nov";
    } else if ($mnth == "12") {
        $month = "Dec";
    }
    return $month;
}
?>
    <style>
        .td1 {

            border-width: 0px;
        !important;
            font-family: Verdana, Geneva, sans-serif;
            font-size: 24px;
            padding: 5px;
        }

        .table1 {

            margin-bottom: 15px;
            border-collapse: collapse;
            border-spacing: 0;
            padding: 10px;
            text-align: center;
            border-color: rgba(0, 0, 0, 0.07);
            border-style: solid;
            background-color: transparent;
        }

        table tr:nth-child(2n+1) td {
            background: rgba(0, 0, 0, 0.02);
        }

    </style>
    <!-- BIG TITLE HERE -->
    <section class="title_container start-style">
        <div class="page-section-content overflow-hidden">
            <div class="container page-section ">
                <h2 class="uppercase text-start">Questions </h2>
                <div class=" dima-breadcrumbs breadcrumbs-end text-end">
              <span><a data-animated-link="fadeOut" href="index.php" class="trail-begin">Home</a>
              </span>
                    <span class="sep">\</span>
                    <span><a data-animated-link="fadeOut"
                             href="subjectpaper.php?sid=<?php echo $sid ?>&bid=<?php echo $bid ?>&uid=<?php echo $uni ?>">Papers</a>
              </span>
                    <span class="sep">\</span>
                    <span>
              <span class="trail-end">Questions</span>
              </span>
                </div>
            </div>
        </div>
    </section>
    <!-- BIG TITLE HERE -->
    <section class="section" id="features">
        <div class="page-section-content overflow-hidden boxed-blog blog-list">
            <div class="container blog">
                <div class="dima-container float-end">
                    <h4 class="uppercase">
                        <?php
                        $papqry = "select p1.*,s1.sem from exm_paper p1,semester s1 where p1.term=s1.id and p1.id='" . $pid . "' and p1.iscomplete='y'";
                        $res_pap = $db->select($papqry);
                        $pap = mysqli_fetch_array($res_pap) ?: array_fill(0, 12, '');
                        $mn1 = getmonth($pap[4]);
                        echo $pap[1] . "-" . $pap[9] . "-" . $mn1 . "-" . $pap[3];
                        ?>
                    </h4>
                    <div class="hr-start"><i class="di-separator-s"></i>
                    </div>
                    <table border="0" class="table1">
                        <tbody>

                        <?php
                        $i = 0;
                        $flag = 0;
                        $que_no = "";
                        $sub_que = "";
                        $opt = "";
                        $main_optional = "";
                        $marks = "";
                        $que_string = "";
                        $que_no1 = "";
                        $sub_que1 = "";
                        $opt1 = "";
                        $main_optional1 = "";
                        $marks1 = "";
                        $cnt = 0;
                        while ($question = mysqli_fetch_array($res_que)) {

                            $que_no = $question["que_no"];
                            $sub_que = $question["sub_que"];
                            $opt = $question["optional"];
                            $main_optional = $question["main_que_optional"];

                            if ($que_no == $que_no1 && $sub_que == $sub_que1 && $opt == $opt1 && $main_optional == $main_optional1) {
                                $que_string = "";
                                $marks = "";

                            } else {
                                if ($question["sub_que"] != "") {
                                    $que_string = "Q-" . $que_no . "(" . $sub_que . ") ";
                                } else {
                                    $que_string = "Q-" . $que_no . " ";
                                }
                                if ($question["optional"] == "true") {
                                    $que_string = "OR" . $que_string;
                                }
                                $marks = $question["marks"];
                            }

                            if ($que_no == $que_no1 && $question["main_que_optional"] == "true" && $cnt == 0) {

                                ?>
                                <tr>
                                    <td style="width:15%;text-align:left" class="td1"></td>
                                    <td style="width:75%;text-align:center" class="td1">
                                        <h5><?php echo "OR" ?></h5>
                                    </td>
                                    <td style="width:5%;text-align:left" class="td1"></td>
                                </tr>
                                <?php
                                $cnt++;
                            } else {
                                $cnt = 0;
                            }

                            ?>
                            <tr>
                                <td style="width:15%;text-align:left" class="td1">
                                    <h5><?php echo $que_string; ?> </h5>
                                </td>
                                <td style="width:75%;text-align:left" class="td1">
                                    <!--pid=<?php echo $paper[0] ?? '' ?>&sid=<?php echo $paper[2] ?? '' ?>&bid=<?php echo $bid ?>&uni=<?php echo $uni ?>&yid=<?php echo $yid ?>&typ=<?php echo $type ?> -->
                                    <a href="answer.php?qid=<?php echo $question[0] ?>&pid=<?php echo $pid ?>&cnt=<?php echo $i ?>&sid=<?php echo $pap[2] ?>&bid=<?php echo $bid ?>&uni=<?php echo $uni ?>&yid=<?php echo $yid ?>&typ=<?php echo $type ?>">
                                        <h5><?php echo $question["question"] ?></h5></a>
                                </td>
                                <td style="width:5%;text-align:left" class="td1">
                                    <?php
                                    if ($marks != "") {
                                        ?>
                                        <h5 style="font-style:italic"><?php echo "(" . $marks . ")" ?></h5>
                                        <?php
                                    }
                                    ?>

                                </td>
                            </tr>

                            <?php

                            $que_no1 = $question["que_no"];
                            $sub_que1 = $question["sub_que"];
                            $opt1 = $question["optional"];
                            $main_optional1 = $question["main_que_optional"];
                            $i++;
                        }
                        ?>
                        </tbody>
                    </table>


                    <div class="clear"></div>
                </div>
                <!-- SIDEBAR -->
                <aside class="dima-sidebar float-start hidden-xsd" role="complementary">
                    <!-- CATEGORIES WIDGET -->
                    <div class="widget">
                        <h5 class="widget-title uppercase">
                            <?php
                            $subjectqry = "select id,name from subject where id='" . $sid . "'";
                            $sub_res = $db->select($subjectqry);
                            $subject = mysqli_fetch_array($sub_res);
                            echo str_replace('_', '+', $subject[1]);
                            ?>

                        </h5>
                        <div class="widget-content">
                            <ul class="with-border categories-posts">
                                <?php

                                if ($type != "") {
                                    if ($type == "recent_year") {
                                        //$paperqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='".$sid."' and p1.year='".$yid."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC ";
                                        $paperqry = "select p1.*,sem1.sem,s1.image, u1.abv,  up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='" . $sid . "' and p1.year='" . $yid . "' and p1.id!='" . $pid . "'and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC ";
                                        //echo $subqry.$type;
                                        if ($yid != "" && $uni == "" && $bid == "") {
                                            $paperqry = "select p1.*,sem1.sem,s1.image, u1.abv,  up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='" . $sid . "' and p1.year='" . $yid . "' and p1.id!='" . $pid . "'and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC";

                                        }
                                        if ($yid != "" && $uni != "" && $bid == "") {
                                            $paperqry = "select p1.*,sem1.sem,s1.image, u1.abv,  up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='" . $sid . "' and p1.year='" . $yid . "' and p1.university='" . $uni . "' and p1.id!='" . $pid . "'andu1.id=p1.university and p1.iscomplete='y' and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC ";

                                        }
                                        if ($yid != "" && $uni == "" && $bid != "") {
                                            $paperqry = "select p1.*,sem1.sem,s1.image, u1.abv,  up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b where s1.b_id='" . $bid . "' and b.id=s1.b_id and p1.sub_id=s1.id and s1.id='" . $sid . "' and p1.year='" . $yid . "' and p1.iscomplete='y' and p1.id!='" . $pid . "'and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC ";

                                        }
                                        if ($yid != "" && $uni == "" && $bid == "") {
                                            $paperqry = "select p1.*,sem1.sem,s1.image, u1.abv,  up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b where s1.b_id='" . $bid . "' and b.id=s1.b_id and p1.sub_id=s1.id and s1.id='" . $sid . "' and p1.year='" . $yid . "' and p1.university='" . $uni . "' and u1.id=p1.university and p1.iscomplete='y' and p1.term = sem1.id and p1.id!='" . $pid . "'and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC ";
                                        }

                                    } else {


                                        if ($sid != "" && $uni == "" && $bid == "") {
                                            $paperqry = "select p1.*,sem1.sem,s1.image, u1.abv,up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='" . $sid . "' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id!='" . $pid . "'and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC ";


                                        } else if ($sid != "" && $uni != "" && $bid == "") {

                                            $paperqry = "select  p1.*,sem1.sem,s1.image, u1.abv,up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='" . $sid . "'  and u1.id='" . $uni . "' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id!='" . $pid . "'and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC ";

                                        } else if ($sid != "" && $uni != "" && $bid != "") {


                                            $paperqry = "select  p1.*,sem1.sem,s1.image, u1.abv,up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch br where s1.id='" . $sid . "'  and u1.id='" . $uni . "' and br.id='" . $bid . "' and p1.sub_id=s1.id and br.id=s1.b_id and br.uni_id=u1.id and p1.iscomplete='y' and p1.university = u1.id and p1.id!='" . $pid . "'and p1.term = sem1.id and p1.id=up.exm_paper_id   group by p1.id order by p1.year DESC ";


                                        } else if ($sid != "" && $uni == "" && $bid != "") {
                                            $paperqry = "select  p1.*,sem1.sem,s1.image, u1.abv,up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch br where p1.sub_id=s1.id and s1.id='" . $sid . "'  and br.id='" . $bid . "' and p1.iscomplete='y' and p1.term = sem1.id and p1.id=up.exm_paper_id and br.id=s1.b_id and p1.id!='" . $pid . "'and br.uni_id=u1.id group by p1.id order by p1.year DESC ";

                                        }


                                    }
                                } else {
                                    if ($sid != "" && $uni == "" && $bid == "") {
                                        $paperqry = "select p1.*,s1.sem from exm_paper p1,semester s1,upload_paper up where p1.term=s1.id and p1.sub_id='" . $sid . "' and p1.iscomplete='y' and p1.id=up.exm_paper_id and p1.id!='" . $pid . "'";

                                    } else if ($sid != "" && $uni != "" && $bid == "") {
                                        $paperqry = "select p1.*,s1.sem,u1.abv from exm_paper p1,semester s1,university u1,upload_paper up where p1.term=s1.id and p1.sub_id='" . $sid . "' and p1.iscomplete='y' and p1.university='" . $uni . "' and p1.university = u1.id and p1.id=up.exm_paper_id and p1.id!='" . $pid . "'";
                                    } else if ($sid != "" && $uni != "" && $bid != "") {
                                        $paperqry = "select p1.*,s1.sem,u1.abv,br.b_name from exm_paper p1,semester s1,university u1,upload_paper up,branch br,subject sub where p1.term=s1.id and p1.sub_id='" . $sid . "' and br.id='" . $bid . "' and p1.sub_id=sub.id and sub.b_id=br.id and p1.iscomplete='y' and p1.university='" . $uni . "' and p1.university = u1.id and p1.id=up.exm_paper_id and br.uni_id =u1.id and p1.id!='" . $pid . "'";


                                    } else if ($sid != "" && $uni == "" && $bid != "") {
                                        $paperqry = "select p1.*,s1.sem,br.b_name from exm_paper p1,semester s1,upload_paper up,branch br,subject sub where p1.term=s1.id and p1.sub_id='" . $sid . "' and br.id='" . $bid . "' and p1.sub_id=sub.id and sub.b_id=br.id and p1.iscomplete='y'and p1.id=up.exm_paper_id and p1.id!='" . $pid . "' ";
                                    }
                                }
                                //	echo $paperqry;
                                $paperres = $db->select($paperqry);
                                $i = 0;
                                while ($paper = mysqli_fetch_array($paperres)) {
                                    $mn = getmonth($paper[4]);
                                    if ($i % 7 == 0 && $i > 0) {
                                        ?>
                                        <li>


                                            <!--<script async
                                                    src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

                                            <ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                                (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->


                                        </li>
                                        <?php
                                    }


                                    ?>

                                    <li>

                                        <a data-animated-link="fadeOut"
                                           href="questions.php?pid=<?php echo $paper[0] ?>&sid=<?php echo $paper[2] ?>&bid=<?php echo $bid ?>&uid=<?php echo $uni ?>&yid=<?php echo $yid ?>&type=<?php echo $type ?>">

                                            <span class="float-start text-start"><?php echo $paper["name"] ?></span>
                                            <span class="float-end text-end"><?php echo $paper[9] . "-" . $mn . "-" . $paper[3] ?></span>
                                        </a>
                                    </li>
                                    <?php
                                    $i++;
                                }
                                ?>

                            </ul>
                        </div>
                    </div>

                </aside>
                <!--! SIDEBAR -->
            </div>
        </div>
    </section>
<?php
include("footer.php");
//rachna
?>