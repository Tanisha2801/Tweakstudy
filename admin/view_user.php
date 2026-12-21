<?php
include("header.php");


if(($_REQUEST["flg"] ?? '')=="del")
{
	extract($_REQUEST);
	$str="delete from reg  where id='".($_REQUEST["uid"] ?? '')."'";

	//echo $str;exit();
			 $res=$db->delete($str);
	if($res==1)
	{
		
	header("location:view_user.php?msg=del");								
	}
	else
	{
		
		header("location:view_user.php?msg1=not");								
	}
}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	$id=($_REQUEST["fid"] ?? '');
	$fname=($_REQUEST["fname"] ?? '');
	$lname=($_REQUEST["lname"] ?? '');
	$usrid=($_REQUEST["usrid"] ?? '');
	$email=($_REQUEST["email"] ?? '');
	$contact=($_REQUEST["contact"] ?? '');
	$updt_qry="update reg set fname='".$fname."',lname='".$lname."',userid='".$usrid."',email='".$email."',contact_no='".$contact."' where id='".$id."'";
	if($db->update($updt_qry))
	{
		header("location:view_user.php?msg=up");
	}
}
?>
 <div class="page-head">
        <h3 class="m-b-less">
			Users
        </h3>
                <!--<span class="sub-title">Welcome to Static Table</span>-->             
	</div>
            <!-- page head end-->

            <!--body wrapper start-->
	<div class="wrapper">
		<div class="row">
        	<div class="col-lg-12" style="display:none" id="form_user">
            	<section class="panel">          
					<div class="panel-body">
                    	<div class=" form">
                        	<form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action="" enctype="multipart/form-data">
								<input type="hidden" name="fid" id="fid" value=""/>
                                	<div class="form-group ">
	                                <label for="fname" class="control-label col-lg-2">First Name*</label>
                                        <div class="col-lg-10">
                                       <!-- <div class="col-lg-9 col-md-8">    -->                            
                                       	 <input class=" form-control" id="fname" name="fname" minlength="2" type="text" required  />
                                        </div>
                               		</div>
                                    <div class="form-group ">
	                                <label for="lname" class="control-label col-lg-2">Last Name*</label>
                                        <div class="col-lg-10">
                                       <!-- <div class="col-lg-9 col-md-8">    -->                            
                                       	 <input class=" form-control" id="lname" name="lname" minlength="2" type="text" required  />
                                        </div>
                               		</div>
                                    <div class="form-group ">
	                                <label for="user" class="control-label col-lg-2">Userid*</label>
                                        <div class="col-lg-10">
                                       <!-- <div class="col-lg-9 col-md-8">    -->                            
                                       	 <input class=" form-control" id="usrid" name="usrid" minlength="2" type="text" required  />
                                        </div>
                               		</div>
                                    <div class="form-group ">
	                                <label for="email" class="control-label col-lg-2">Email*</label>
                                        <div class="col-lg-10">
                                       <!-- <div class="col-lg-9 col-md-8">    -->                            
                                       	 <input class=" form-control" id="email" name="email" minlength="2" type="text" required  />
                                        </div>
                               		</div>
                                    <div class="form-group ">
	                                <label for="email" class="control-label col-lg-2">Contact No.*</label>
                                        <div class="col-lg-10">
                                       <!-- <div class="col-lg-9 col-md-8">    -->                            
                                       	 <input class=" form-control" id="contact" name="contact" minlength="10" type="text" required  />
                                        </div>
                               		</div>
                                    
                                    
                                                                                  
                            	<div class="form-group">
                                	<div class="col-lg-offset-2 col-lg-10">
                                    	
                                        <button class="btn btn-success "  value="update" id="btnupdate" name="btnupdate" type="submit" >Update</button>
                                        <button class="btn btn-default" type="reset" onClick="document.location.href='view_user.php'">Cancel</button>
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
                                    <table class="table convert-data-table data-table" id="table1">
                            <thead>
                            <tr>
                            	<th >
                               		Sr No.
                                </th>
                               
                                <th >
                               		Name
                                </th>
                               
                                <th >
									User id
                                </th>
                                <th>
									Email
                                </th>
                                <th>
									Contact No.
                                </th>
                                <th>
                                	Confirmed
								</th>
								<th>
                                User type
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
							
							$qr = "select id,fname,lname,userid,email,type,contact_no,confirmed from reg order by id desc";
						
							//echo $qr;
							$result=$db->select($qr);
							
							$i=1;
							while($row=mysqli_fetch_array($result))
							{

							?>
                            
                            <tr>
                                <td>
								<?php echo $i ?>
                                </td>
								 <td>
								<?php echo str_replace('*', '\'', $row[1]." ".$row[2]) ?>
                                </td>
                                 <td>
								<?php echo str_replace('*', '\'', $row[3]) ?>
                                </td>
								<td>                                
								<?php echo $row[4];?>
                         		</td>
                                <td>                                
								<?php echo $row[6];?>
                         		</td>
                                <td>                                
								<?php 
									if($row[7]=="")
									{
										
										echo "-";
									}
									else
									{
										echo $row[7];
									}
									?>
                         		</td>
                               
                                 
                                <td >
								<?php
								if($row[5]=="")
								{
									echo "-"; 
								}
								else
								{
									 echo  $row[5];
								}
								//$_REQUEST["count_".$i];
								// 
								
								?>
                                
                               
                                </td>
                               
                               <td><a href="javascript: edit('<?php echo $row[0]?>','<?php echo $row[1]?>','<?php echo $row[2]?>','<?php echo $row[3]?>','<?php echo $row[4]?>','<?php echo $row[6]?>')">Edit</a></td>
							   <td ><a href="javascript: deletedata('<?php echo $row[0]?>')">Delete</a></td>      
                            	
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
                    
                    
                    
<script type="text/javascript">
function deletedata(uid)
	{
	
		if(confirm("Are you sure to DELETE data?"))
		{	var loc="view_user.php?flg=del&uid="+uid;			
			//alert(m);
			window.location=loc;
		}		
	}	


function edit(id,fnm,lnm,uid,email,contact)
{
	$('#fid').val(id);
	$('#fname').val(fnm);
	$('#lname').val(lnm);
	$('#usrid').val(uid);
	$('#email').val(email);
	$('#contact').val(contact);
	$('#form_user').show();
}


</script>                    
                    
                    
<?php
include("footer.php");
?>