<?php
include("header.php");
error_reporting(0);
$userid=($_SESSION["userid"] ?? '');

include("conn.php");
/*
session_start();
if(!isset($_SESSION["designation"]))
{
	header("location:index.php");
}
else
{
	$desig = ($_SESSION["designation"] ?? '');
	$user = ($_SESSION["user"] ?? '');	
	if($desig!="admin" && $desig!="subadmin" )
	{
		header("location:home.php");
	}
	
}
*/

?>
<?php

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	extract($_REQUEST);
	$type =  ($_REQUEST["type"] ?? '');
	$price=  ($_REQUEST["Area_code"] ?? '');
	$date= ($_REQUEST["b_date"] ?? '');
	   	
	if($mode=='insert')
	{
			 $str="insert into cost values('','".$price."','".$type."','".$date."','".$userid."')";
				 //exit();
				if(mysqli_query($cn,$str))
				{
					//header("location:cost.php?msg= Cost Added successfully");
				}
				else
				{
					//header("location:cost.php?msg1=Cost Already Exist..");
				}

				
	}
	else if($mode=='update')
	{
		
		 $str="update cost set type='".$type."',price='".$price."',updated_date='".$date."' where id='".($_REQUEST["Areaid"] ?? '')."'";
			//	echo $str;
				 //exit();
		if(mysqli_query($cn,$str))
				{
					header("location:cost.php?msg= Cost Updated successfully");
				}
				else
				{
					header("location:cost.php?msg1=Data Already Exist..");
				}
				
		
	}			
	
}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	//$area = str_replace('\'', '*', ($_REQUEST["Area_name"] ?? ''));
	//$code = ($_REQUEST["Area_code"] ?? '');
	$id=($_REQUEST["Areaid"] ?? '');	
	$type =  ($_REQUEST["type"] ?? '');
	$price=  ($_REQUEST["Area_code"] ?? '');
	$date= ($_REQUEST["b_date"] ?? '');
	
			 $str="update cost set type='".$type."',price='".$price."',updated_date='".$date."' where id='".$id."' ";
			//	echo $str;
				 //exit();
		if(mysqli_query($cn,$str))
				{
					header("location:cost.php?msg= Cost Updated successfully");
				}
				else
				{
					header("location:cost.php?msg1=Cost Already Exist..");
				}
	
}
if(($_REQUEST["flg"] ?? '')=="del")
{
			extract($_REQUEST);
	
			 $str="delete from cost where id ='".($_REQUEST["c_id"] ?? '')."'";
			
			 $res=mysqli_query($cn,$str);
				 if($res==1)
				 {
			 header("location:cost.php?msg=Cost Deleted successfully");
			 }
			 else
			 {
			 header("location:cost.php?msg1=You Can't Delete This Cost");
			 }
				
				
	
}

?>

 
      <script type="text/javascript">

	function deletedata(a_id)
	{

		if(confirm("Are you sure to delete data?"))
		{	var loc="cost.php?flg=del&c_id="+a_id;
			
			window.location=loc;
		}
		
	}
	
	function editdata(a_id,a_type,a_price,a_date)
	{				
		alert("edit");
		$('#Areaid').val(a_id);
		$('#type').val(a_type);
		$('#mode').val('update');
		$('#b_date').val(a_date);
		
		$('#Area_code').val(a_price);
		
	//	$(".select2-chosen").text(stname);
		
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');
		$('#type').focus();
				 
	}
	
	
	function resetdata()
	{
		
	window.location="cost.php";
	}

function showimg(url)
	{
		
		
		document.getElementById("pimg").src="uploads/"+url;	
		 document.getElementById('light').style.visibility='visible';
 		document.getElementById('fade').style.visibility='visible';
	}
	
function closeimg()
{
	 	document.getElementById('light').style.visibility='hidden';
 		document.getElementById('fade').style.visibility='hidden';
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
                                         
									    <label class="control-label col-lg-2">Type*</label>

                    <div class="col-lg-9 col-md-8">
                    
                        <select name="type" id="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <?php
							$qr="select * from type";
							$res=mysqli_query($cn,$qr);
							while($row=mysqli_fetch_row($res))
							{
							?>
                   <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>
                           
                          <?php
						  
						  }
						 
						  ?>

                            </optgroup>
                        </select>
                  
												<input type="hidden" id="Areaid" name="Areaid" value="" >
                                                <input type="hidden" id="mode" name="mode" value="insert" >
                  					   </div>
									   </div>
                                        
                                         <div class="form-group ">
                                            <label for="cname" class="control-label col-lg-2">Price*</label>
                                            <div class="col-lg-9 col-md-8">
                                                <input class=" form-control" id="Area_code" name="Area_code" type="number" required />
                                                </div>									
                                        </div>
                                          <div class="form-group ">
                                            <label for="cname" class="control-label col-lg-2">Date*</label>
                                            <div class="col-lg-9 col-md-8">
                                            <div data-date-viewmode="years" data-date-format="dd-mm-yyyy" data-date="<?php echo date("d-m-Y");?>"  class="input-append date dpYears">
			                                        <input type="text" readonly="" value="<?php echo date("d-m-Y");?>" name="b_date"  id="b_date" size="16"  class="form-control">
            			                            <span class="input-group-btn add-on">
		                                            	<button class="btn btn-primary" type="button"><i class="fa fa-calendar"></i></button>
													</span>
                                    			</div>
                                                </div>									
                                        </div>
                                        <div class="form-group">
                                            <div class="col-lg-offset-2 col-lg-10">     
                                                <button class="btn btn-success" value="submit" id="btnsubmit" name="btnsubmit" type="submit"> Save </button>
                                                <button class="btn btn-success hidden"  value="update" id="btnupdate" name="btnupdate" type="submit" >Update</button>
                                                <button class="btn btn-default" type="button" onclick="resetdata()">Cancel</button>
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
                                    Serial No.
                                </th>
                                <th>
									Type
                                </th>
								
                                <th>
									Price
                                </th>
                                <th>
									Date
                                </th>
								<th>
									User Name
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
							
							$qr="select cs.id,cs.price,cs.type,cs.updated_date,cs.updated_by,ad.id,ad.userid,ty.id,ty.type from type as ty,cost as cs,admin as ad where ad.id=cs.updated_by and ty.id=cs.type";
							$result=mysqli_query($cn,$qr);
							$i=1;
							while($row=mysqli_fetch_array($result))
							{
						
							?>
                            
                            <tr>
                                <td>
								<?php echo $i ?>
                                </td>
                                <td>
								<?php echo $row[8]?>
                                </td>
								<td>
								<?php echo $row[1] ?>
                                </td>
                                <td>
								<?php echo $row[3] ?>
                                </td>
                                <td>
								<?php  echo $row[6] ?>
                                </td>
                               <td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[2] ?>','<?php echo $row[1] ?>','<?php echo $row[3] ?>')" >Edit</a></td>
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
include("footer.php");
?>