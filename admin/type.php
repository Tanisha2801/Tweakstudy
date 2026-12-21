<?php
include("header.php");

$userid = ($_SESSION["userid"] ?? '');




if (($_REQUEST["btnsubmit"] ?? '') <> "") {
    extract($_REQUEST);
    $type = ($_REQUEST["type"] ?? '');
    $mode = ($_REQUEST["mode"] ?? '');
    if ($mode == 'insert') {
         $str = "insert into `type` values(NULL,'" .htmlentities($type) ."')";

        if ($db->insert($str)) {
            header("location:type.php?msg= Type Added successfully");
        } else {
            header("location:type.php?msg1=Data Already Exist..");
        }

    } else if ($mode == 'update') {

        $str = "update type set `type`='" . htmlentities($type) . "' where id='" . ($_REQUEST["Areaid"] ?? '') . "'";

        if ($db->update($str)) {
            header("location:type.php?msg= Type Updated successfully");
        } else {
            header("location:type.php?msg1=Type Already Exist..");
        }

    }

}

if (($_REQUEST["btnupdate"] ?? '') <> "") {
    $type = ($_REQUEST["type"] ?? '');

    $str = "update type set `type`='" . htmlentities($type) . "' where id='" . ($_REQUEST["Areaid"] ?? '') . "'";

    if ($db->update($str)) {
        header("location:type.php?msg= Type Updated successfully");
    } else {
        header("location:type.php?msg1=Data Already Exist..");
    }

}
if (($_REQUEST["flg"] ?? '') == "del") {
    extract($_REQUEST);

    $str = "delete from `type` where id ='" . ($_REQUEST["c_id"] ?? '') . "'";

    $res = $db->delete($str);
    if ($res == 1) {
        header("location:type.php?msg=Area Deleted successfully");
    } else {
        header("location:type.php?msg1=You Can't Delete This Area");
    }

}

?>


    <script type="text/javascript">

        function deletedata(a_id) {

            if (confirm("Are you sure to delete data?")) {
                var loc = "type.php?flg=del&c_id=" + a_id;

                window.location = loc;
            }

        }

        function editdata(a_id, a_type) {
            $('#Areaid').val(a_id);
            $('#type').val(a_type.replace("*", "'"));
            $('#mode').val('update');

            //	$(".select2-chosen").text(stname);

            $('#btnsubmit').addClass('hidden');
            $('#btnupdate').removeClass('hidden');
            $('#Area_name').focus();

        }


        function resetdata() {

            window.location = "type.php";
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
            Area
        </h3>
        <!--<span class="sub-title">Welcome to Static Table</span>-->


    </div>

    <div class="wrapper">

        <div class="row">
            <div class="col-lg-12">
                <section class="panel">

                    <div class="panel-body">
                        <div class=" form">
                            <form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action="">

                                <div class="form-group ">
                                    <label for="cname" class="control-label col-lg-2">Type*</label>
                                    <div class="col-lg-9 col-md-8">
                                        <input class=" form-control" id="type" name="type" type="text" required/>
                                        <input type="hidden" id="Areaid" name="Areaid" value="">
                                        <input type="hidden" id="mode" name="mode" value="insert">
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
                                    Type
                                </th>
                                <th>
                                    Edit
                                </th>
                                <th>
                                    Delete
                                </th>

                            </tr>
                            </thead>
                            <tbody>
                            <?php

                            $qr = "select ty.id,ty.type from type as ty";
                            $result = $db->select($qr);
                            $i = 1;
                            while ($row = mysqli_fetch_array($result)) {

                                ?>

                                <tr>
                                    <td>
                                        <?php echo $i ?>
                                    </td>
                                    <td>
                                        <?php echo $row[1] ?>
                                    </td>

                                    <td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[1] ?>')">Edit</a>
                                    </td>
                                    <td><a href="javascript: deletedata('<?php echo $row[0] ?>')">Delete</a></td>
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