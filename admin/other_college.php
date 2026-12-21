<?php
include("header.php");


if (($_REQUEST["btnsubmit"] ?? '') <> "") {
    $cnt = ($_REQUEST["Coun"] ?? '');
    $college = ($_REQUEST["college"] ?? '');

    for ($i = 0; $i <= $cnt; $i++) {


        $confirm = $_REQUEST[$i . "_confirmed"];
        $StudID = $_REQUEST[$i . "_id"];
        $uname = $_REQUEST[$i . "_uname"];
        $cname = $_REQUEST[$i . "_cname"];

        if ($confirm != "") {
            $UpdateQuery = "Update reg set `clg_name` = '" . $college . "' where `userid`='" . $uname . "'";
            $DeleteQuery = "delete from other_college where `id`='" . $StudID . "' ";

            $db->update($UpdateQuery);
            $db->delete($DeleteQuery);
        }

    }
    header("location:other_college.php?msg=College information updated Successfully...!");

}


?>
<div class="wrapper">

    <div class="row">
        <div class="col-lg-12">
            <section class="panel">

                <div class="panel-body">
                    <div class=" form">
                        <form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action="">

                            <div class="form-group ">
                                <label for="cname" class="control-label col-lg-2">College name*</label>
                                <div class="col-lg-9 col-md-8">
                                    <select name="college" id="college" class="form-control" required>
                                        <option value="">Select College</option>
                                        <?php
                                        $qr = "select * from college";
                                        $res = $db->select($qr);
                                        while ($row = mysqli_fetch_row($res)) {
                                            ?>
                                            <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>

                                            <?php

                                        }

                                        ?>


                                        <!-- </optgroup>-->
                                    </select>
                                    <input type="hidden" id="Areaid" name="Areaid" value="">
                                    <input type="hidden" id="mode" name="mode" value="insert">
                                </div>
                            </div>

                            <div class="row">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <section class="panel">
                                            <!--  <header class="panel-heading ">
                                                  Convertable Data Table
                                                  <span class="tools pull-right">
                                                      <a class="fa fa-repeat box-refresh" href="javascript:;"></a>
                                                      <a class="t-close fa fa-times" href="javascript:;"></a>
                                                  </span>
                                              </header>-->
                                            <table class="table convert-data-table data-table">
                                                <thead>
                                                <tr>
                                                    <th>
                                                        Select student
                                                    </th>
                                                    <th>Id</th>
                                                    <th>
                                                        username
                                                    </th>
                                                    <th>
                                                        College Name
                                                    </th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                $qr = "select sa.id,sa.userid,sa.cname from  other_college as sa";
                                                $result = $db->select($qr);
                                                $i = 1;
                                                while ($row = mysqli_fetch_array($result)) {

                                                    ?>

                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" checked
                                                                   name="<?php echo $i . "_confirmed" ?>"
                                                                   id="<?php echo $i . "_confirmed" ?>"
                                                                   value="confirm"/>
                                                        </td>
                                                        <td>
                                                            <?php echo $row[0] ?>
                                                            <input type="hidden" name="<?php echo $i . "_id" ?>"
                                                                   id="<?php echo $i . "_id" ?>"
                                                                   value="<?php echo $row[0] ?>">
                                                        </td>
                                                        <td>
                                                            <?php echo str_replace('*', '\'', $row[1]) ?>
                                                            <input type="hidden" name="<?php echo $i . "_uname" ?>"
                                                                   id="<?php echo $i . "_uname" ?>"
                                                                   value="<?php echo $row[1] ?>">
                                                        </td>
                                                        <td>
                                                            <?php echo str_replace('*', '\'', $row[2]) ?>
                                                            <input type="hidden" name="<?php echo $i . "_cname" ?>"
                                                                   id="<?php echo $i . "_cname" ?>"
                                                                   value="<?php echo $row[2] ?>">
                                                        </td>


                                                    </tr>
                                                    <?php
                                                    $i++;
                                                }
                                                ?>

                                                </tbody>
                                            </table>
                                            <input id='Coun' name='Coun' value="<?php echo $i ?>" type='hidden'/>
                                    </div>

                                </div>
            </section>
        </div>
    </div>

    <div class="form-group">
        <div class="col-lg-offset-2 col-lg-10">
            <button class="btn btn-success" value="submit" id="btnsubmit" name="btnsubmit" type="submit"> Save</button>

            <button class="btn btn-default" type="button" onclick="resetdata()">Cancel</button>
        </div>
    </div>
    </form>
</div>

</div>
</section>
</div>
</div>

<?php
include("footer.php")
?>
 