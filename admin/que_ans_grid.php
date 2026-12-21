<?php
include "header.php";
?>
<div class="wrapper">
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
                            Subject
                        </th>
                        <th>
                            Paper
                        </th>
                        <th>
                            Question No
                        </th>
                        <th>
                            Question
                        </th>

                        <th>
                            Month
                        </th>
                        <th>
                            Year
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
                    $qr="select ans.id,que.id,sub.name,paper.name,que.question,ans.ans,paper.month,paper.year,paper.id,sub.id,que.que_no,que.sub_que,que.optional from exm_paper_ans as ans,subject as sub,exm_paper as paper,exm_paper_que as que where ans.que_id=que.id and que.paper_id=paper.id and paper.sub_id=sub.id order by ans.id DESC";
                    //echo  $qr;
                    $result11=$db->select($qr);
                    $i=1;
                    while($row=mysqli_fetch_array($result11))
                    {
                        ?>
                        <tr>
                            <td>
                                <?php echo $i ?>
                            </td>
                            <td>
                                <?php
                                echo str_replace('_', '+', str_replace('*', '\'', $row[2]));
                                ?>
                            </td>
                            <td>
                                <?php echo str_replace('*', '\'', $row[3]) ?>
                            </td>
                            <td>
                                <?php
                                if($row[12]=="true")
                                {
                                    echo $row[10]."(".$row[11].")OR" ;
                                }
                                else
                                {
                                    echo $row[10]."(".$row[11].")" ;
                                }

                                ?>
                            </td>

                            <td style="text-overflow: ellipsis !important;white-space: nowrap !important;overflow:hidden;width:100px;display:inline-block">

                                <?php echo str_replace('*', '\'', $row[4]) ;?>
                            </td>

                            <td>
                                <?php echo $row[6] ?>
                            </td>
                            <td>
                                <?php echo $row[7] ?>
                            </td>

                            <td><a href="editans.php?aid=<?php echo $row[0]?>" >Edit</a></td>
                            <td ><a href="javascript: deletedata('<?php echo $row[0] ?>')" >Delete</a></td>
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
include "footer.php";
?>
