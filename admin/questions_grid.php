<?php
/**
 * Created by PhpStorm.
 * User: Jay
 * Date: 12/20/2019
 * Time: 10:36 AM
 */

include "header.php";


if(($_REQUEST["flg"] ?? '')=="del")
{
    extract($_REQUEST);
    $str="delete from exm_paper_que  where id='".($_REQUEST["t_id"] ?? '')."'";

    $res=$db->delete($str);
    if($res==1)
    {
        header("location:questions_grid.php?msg=del");
    }
    else
    {
        header("location:questions_grid.php?msg1=not");
    }
}


?>
<div class="wrapper">
<div class="row">
    <div class="row">
        <div class="col-sm-12">
            <section class="panel"  style="overflow:scroll !important">

                <table class="table convert-data-table data-table" >
                    <thead>
                    <tr>
                        <th >
                            Serial No.
                        </th>
                        <th >
                            Question Paper
                        </th>
                        <th >
                            Subject Name
                        </th>
                        <th >
                            Topic Name
                        </th>
                        <th >
                            Question_no
                        </th>
                        <th >
                            Question
                        </th>
                        <th >
                            Marks
                        </th>

                        <th >
                            Edit
                        </th>
                        <th >
                            Delete
                        </th>

                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $qr="select e1.id,p1.id,p1.name,s1.id,s1.name,t1.id,t1.topic_name,e1.question,e1.que_no,e1.sub_que,e1.optional,e1.marks,p1.university,e1.main_que_optional from exm_paper_que e1,subject s1,exm_paper p1,topic t1 where e1.paper_id=p1.id and e1.subject=s1.id and e1.topic=t1.id order by e1.id DESC";
                
                    $result=$db->select($qr);
                    $i=1;
                    while($row=mysqli_fetch_array($result))
                    {
                        ?>
                        <tr>
                            <td >
                                <?php echo $i ?>
                            </td>
                            <td >
                                <?php echo str_replace('*', '\'', $row[2]) ?>
                            </td>
                            <td >

                                <?php
                                echo str_replace('_', '+', str_replace('*', '\'', $row[4]));
                                //echo str_replace('*', '\'', $row[4]) ?>
                            </td>
                            <td >
                                <?php
                                $get_arra="SELECT GROUP_CONCAT(t2.topic_name) FROM exm_paper_que as q1 LEFT JOIN topic as t2 ON find_in_set(t2.id, q1.topic)where q1.id='".$row[0]."'  group by q1.id ";

                                $res_get_arra=$db->select($get_arra);
                                $topicnm=mysqli_fetch_array($res_get_arra);
                                echo $topicnm[0];
                                ?>
                            </td>
                            <td >
                                <?php
                                if($row[10]=='true')
                                {

                                    $a="OR";
                                }
                                else
                                {
                                    $a="";
                                }


                                if($row[13]=="true")
                                {
                                    echo $row[8].'OR('.$row[9].')'.$a;
                                }
                                else
                                {
                                    echo $row[8].'('.$row[9].')'.$a;
                                }
                                ?>
                            </td>
                            <td style="text-overflow: ellipsis !important;white-space: nowrap !important;overflow:hidden;width:100px;display:inline-block">
                                <?php echo str_replace('*', '\'', $row[7]) ?>
                            </td>
                            <td >

                                <?php  echo $row[11]?>
                            </td>

                            <td><a href="editque.php?qid=<?php echo $row[0]?>" >Edit</a></td>
                            <td ><a href="javascript: deletedata('<?php echo $row[0] ?>')" >Delete</a></td>
                        </tr>
                        <?php
                        $i++;
                    }
                    ?>
                    </tbody>
                </table>
            </section>
        </div>

    </div>

</div>
</div>
</div>



<script type="text/javascript">
    function deletedata(tid)
    {
        if(confirm("Are you sure to DELETE data?"))
        {	var loc="questions_grid.php?flg=del&t_id="+tid;
            window.location=loc;
        }
    }
    </script>

    <?php
include "footer.php";
?>
