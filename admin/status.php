<?php
include("header.php");

$userid = ($_SESSION["userid"] ?? '');


if (($_REQUEST["btnsubmit"] ?? '') <> "") {
    extract($_REQUEST);
    $type = ($_REQUEST["type"] ?? '');
    $scheme = ($_REQUEST["scheme"] ?? '');
    $mode = ($_REQUEST["mode"] ?? '');


    if ($mode == 'insert') {
        $str = "update exm_paper set status='" . $scheme . "' where id='" . $type . "'";

        if ($db->update($str)) {
            header("location:status.php?msg= Cost Added successfully");
        } else {
            header("location:status.php?msg1=Cost Already Exist..");
        }


    } else if ($mode == 'update') {

        $str = "update exm_paper set status='" . $scheme . "' where id='" . $type . "'";

        if ($db->update($str)) {
            header("location:status.php?msg= Scheme Updated successfully");
        } else {
            header("location:status.php?msg1=Data Already Exist..");
        }


    }

}

if (($_REQUEST["btnupdate"] ?? '') <> "") {

    $id = ($_REQUEST["Areaid"] ?? '');
    $type = ($_REQUEST["type"] ?? '');
    $price = ($_REQUEST["Area_code"] ?? '');
    $date = ($_REQUEST["b_date"] ?? '');

    $str = "update exm_paper set status='" . $scheme . "' where id='" . $type . "'";

    if ($db->update($str)) {
        header("location:status.php?msg= Scheme Updated successfully");
    } else {
        header("location:status.php?msg1=Scheme Already Exist..");
    }

}
if (($_REQUEST["flg"] ?? '') == "del") {
    extract($_REQUEST);

    $str = "delete from cost where id ='" . ($_REQUEST["c_id"] ?? '') . "'";

    $res = $db->delete($str);
    if ($res == 1) {
        header("location:cost.php?msg=Cost Deleted successfully");
    } else {
        header("location:cost.php?msg1=You Can't Delete This Cost");
    }


}

?>


    <script type="text/javascript">

        function deletedata(a_id) {

            if (confirm("Are you sure to delete data?")) {
                var loc = "cost.php?flg=del&c_id=" + a_id;

                window.location = loc;
            }

        }

        function editdata(a_id, a_status) {
            alert("edit");
            $('#Areaid').val(a_id);
            $('#type').val(a_id);
            $('#mode').val('update');
            $('#scheme').val(a_status);


            //	$(".select2-chosen").text(stname);

            $('#btnsubmit').addClass('hidden');
            $('#btnupdate').removeClass('hidden');
            $('#type').focus();

        }


        function resetdata() {

            window.location = "status.php";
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
    </script>

    <div class="page-head">
        <h3 class="m-b-less">
            Cost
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
                            <form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action="">


                                <div class="form-group">

                                    <label class="control-label col-lg-2">Paper*</label>

                                    <div class="col-lg-9 col-md-8">

                                        <select name="type" id="type" class="form-control" required>
                                            <option value="">Select Paper</option>
                                            <?php
                                            $qr = "select * from exm_paper";
                                            $res = $db->select($qr);
                                            while ($row = mysqli_fetch_row($res)) {
                                                ?>
                                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1] . " [" . $row[4] . "/" . $row[3] . "]") ?></option>

                                                <?php

                                            }

                                            ?>

                                            </optgroup>
                                        </select>

                                        <input type="hidden" id="Areaid" name="Areaid" value="">
                                        <input type="hidden" id="mode" name="mode" value="insert">
                                    </div>
                                </div>
                                <div class="form-group">

                                    <label class="control-label col-lg-2">Scheme*</label>

                                    <div class="col-lg-9 col-md-8">

                                        <select name="scheme" id="scheme" class="form-control" required>
                                            <option value="">Select Type</option>
                                            <option value="1">Free</option>
                                            <option value="0">Paid</option>

                                            </optgroup>
                                        </select>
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
                                        <button class="btn btn-default" type="button" onclick="resetdata()">Cancel
                                        </button>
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
                                    Paper[Month/Year]
                                </th>
                                <th>
                                    Subject[Code]
                                </th>
                                <th>
                                    Status
                                </th>

                                <th>
                                    Edit
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $qr = "select ex.id,ex.name,ex.sub_id,ex.year,ex.month,ex.status,sub.id,sub.name,sub.sub_code from exm_paper as ex,subject as sub where ex.sub_id=sub.id";
                            $result = $db->select($qr);
                            $i = 1;
                            while ($row = mysqli_fetch_array($result)) {

                                ?>

                                <tr>
                                    <td>
                                        <?php echo $i ?>
                                    </td>
                                    <td>
                                        <?php echo $row[1] . " [" . $row[4] . "/" . $row[3] . "]"; ?>
                                    </td>
                                    <td>
                                        <?php echo $row[7] . " [" . $row[8] . "]"; ?>
                                    </td>
                                    <td>
                                        <?php if ($row[5] == 1) {
                                            echo "Free";
                                        } else {
                                            echo "Paid";
                                        }

                                        ?>
                                    </td>

                                    <td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[5] ?>')">Edit</a>
                                    </td>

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


<?php
include("footer.php");
?>