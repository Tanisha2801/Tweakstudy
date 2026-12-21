
<?php
include("header.php");
require_once __DIR__ . '/../upload_check.php';

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	
	extract($_REQUEST);		
	//$Sname = str_replace('\'', '*', ($_REQUEST["subjectName"] ?? ''));	
	$Sname = str_replace('+', '_', str_replace('\'', '*', ($_REQUEST["subjectName"] ?? '')));
	$Scode= str_replace('\'', '*', ($_REQUEST["subjectCode"] ?? ''));
	$branch=($_REQUEST["branch"] ?? '');
	$mode=($_REQUEST["mode"] ?? '');
	$filename="";

	$target_dir = "images/";
	$target_file ="images/".basename($_FILES["fileToUpload"]["name"]);

	$uploadOk = 1;
	$existOk=0;
	$upld=0;	
	$filename=substr($target_file,7,strlen($target_file));	
	
	if($mode=='insert')
	{
		
			$str="INSERT INTO subject  VALUES (NULL,'".htmlentities($Sname)."','".htmlentities($Scode)."','','".$branch."')";

            $id1=$db->insert_id($str);


			$ii=$_FILES["fileToUpload"]["name"];
			if($ii!="")
			{
				$ext = pathinfo($ii, PATHINFO_EXTENSION);
			$logo='logo'.$id1.'.'.$ext;
			//echo $logo;
		  if((strtolower($ext)=="jpg" || strtolower($ext)=="jpeg" || strtolower($ext)=="png") && ts_upload_image($_FILES["fileToUpload"]["tmp_name"] ?? ''))
                {
                    move_uploaded_file($_FILES["fileToUpload"]["tmp_name"],"images/".$logo);
                    $qr1="update subject set image='".$logo."' where id=".$id1;
                   $db->update($qr1);
    
                }

			}
		
		header("location:subject.php?msg=in");
		
		
	}
	else if($mode=='update')
	{

        $dtl=($_REQUEST["subjectId"] ?? '');
		$ii=$_FILES["fileToUpload"]["name"];
		if($ii!="")
		{
			
			$ext = pathinfo($ii, PATHINFO_EXTENSION);
				$logo='logo'.$dtl.'.'.$ext;
				    if((strtolower($ext)=="jpg" || strtolower($ext)=="jpeg" || strtolower($ext)=="png") && ts_upload_image($_FILES["fileToUpload"]["tmp_name"] ?? '')) {
				unlink('images/'.($_REQUEST["old"] ?? ''));
				move_uploaded_file($_FILES["fileToUpload"]["tmp_name"],"images/".$logo);
				    }
			//unlink(($_REQUEST["old"] ?? ''));
		$str="update subject set name='".htmlentities($Sname)."', sub_code='".htmlentities($Scode)."', image='".$logo."', b_id='".$branch."'  where id='".($_REQUEST["subjectId"] ?? '')."'";
		$res=$db->update($str);
			
					
		}
		else
		{
			$str="update subject set name='".htmlentities($Sname)."', sub_code='".htmlentities($Scode)."',  b_id='".$branch."' where id='".($_REQUEST["subjectId"] ?? '')."'";
			$res=$db->update($str);

		}
        if($res)
        {
            header("location:subject.php?msg=up");
        }
        else
        {
            header("location:subject.php?msg1=already");
        }
	}				
}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	
	//$Sname = str_replace('\'', '*', ($_REQUEST["subjectName"] ?? ''));	
	$Sname = str_replace('+', '_', str_replace('\'', '*', ($_REQUEST["subjectName"] ?? '')));
	$Scode = str_replace('\'', '*', ($_REQUEST["subjectCode"] ?? ''));
	$target_dir = "images/";
	$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
	$logo=$_FILES["fileToUpload"]["name"];

	$ii=$_FILES["fileToUpload"]["name"];
	$dtl=($_REQUEST["subjectId"] ?? '');
	$branch=($_REQUEST["branch"] ?? '');
	if($ii!="")
	{
		
		
			$ext = pathinfo($ii, PATHINFO_EXTENSION);
				$logo='logo'.$dtl.'.'.$ext;
				
			if((strtolower($ext)=="jpg" || strtolower($ext)=="jpeg" || strtolower($ext)=="png") && ts_upload_image($_FILES["fileToUpload"]["tmp_name"] ?? '')) {
                unlink('images/' . ($_REQUEST["old"] ?? ''));
                move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "images/" . $logo);
            }
			//unlink(($_REQUEST["old"] ?? ''));
		$str="update subject set name='".htmlentities($Sname)."', sub_code='".htmlentities($Scode)."', image='".$logo."',  b_id='".$branch."' where id='".($_REQUEST["subjectId"] ?? '')."'";

		$res=$db->update($str);
		
		
		
		
		header("location:subject.php?msg=up");
	}
	else
	{
		$str="update subject set name='".htmlentities($Sname)."', sub_code='".htmlentities($Scode)."',  b_id='".$branch."' where id='".($_REQUEST["subjectId"] ?? '')."'";
        $res=$db->update($str);

	}
    if($res)
    {
        header("location:subject.php?msg=up ");
    }
    else
    {
        header("location:subject.php?msg1=already");
    }
}
if(($_REQUEST["flg"] ?? '')=="del")
{
	extract($_REQUEST);
	$str="delete from subject  where id='".($_REQUEST["sid"] ?? '')."'";
	unlink(($_REQUEST["iname"] ?? ''));
	//echo $str;exit();
			 $res=$db->delete($str);
	if($res==1)
	{
		
	header("location:subject.php?msg=del");								
	}
	else
	{
		
		header("location:subject.php?msg1=not");								
	}
}

?> 
<script type="text/javascript">	
	function deletedata(sid,m)
	{
		var m1="abc";
		if(confirm("Are you sure to DELETE data?"))
		{	var loc="subject.php?flg=del&sid="+sid+"&iname="+m;			
			//alert(m);
			window.location=loc;
		}		
	}	
	function editdata(sid,sname,scode,ipath,branch)
	{				
		//alert(document.getElementById("fileToUpload").value);
		
		//alert (ipath);
		//alert (iname);
		$('#subjectId').val(sid);
		$('#old').val(ipath);
		$('#subjectName').val(sname.replace("*", "'"));		
		$('#subjectCode').val(scode.replace("*", "'"));
		$('#branch').val(branch);		
	//	$('#img').html('<label for="image" class="control-label col-lg-2">Preview</label> <div class="col-lg-10"><img src="images/'+ipath+'" name="preview" id="preview" height="180" width="250" ></div>');
		$("#PreviewImage").attr("src","images/"+ipath);
		document.getElementById("PreviewImage").hidden=false;
		$('#mode').val('update');
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');		
		$('#subjectName').focus();
	}	
	function resetdata()
	{		
		window.location="adcity.php";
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
			Subject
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
                        	<form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action="" enctype="multipart/form-data">
								
                                	<div class="form-group ">
	                                <label for="branch" class="control-label col-lg-2">Branch Name*</label>
                                	<div class="col-lg-10">
                                   <!-- <div class="col-lg-9 col-md-8">    -->                            
                        			<select name="branch" id="branch" class="form-control  " required>
                            			<option  selected="selected" value="">Please Select Branch </option>
<?php
											$qr="select * from branch";
											$res=$db->select($qr);
                                                
											while($row=mysqli_fetch_row($res))
											{
?>
				                                <option value="<?php echo $row[0] ?>"><?php
												echo str_replace('*', '\'', $row[1]);
												// echo str_replace('*', '\'', $row[1]) ?></option>           
<?php						  
											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                                
                                <div class="form-group ">
                                	<label for="subjectName" class="control-label col-lg-2">Subject Name*</label>
                                    <div class="col-lg-10">
                                    	<input class=" form-control" id="subjectName" name="subjectName" minlength="2" type="text" required />
                                        <input type="hidden" id="subjectId" name="subjectId" value="" >
                                        <input type="hidden" id="mode" name="mode" value="insert" >
                                        <input type="hidden" id="old" name="old" value="" >
                                    </div>
								</div>
                                
                                <div class="form-group ">
                                	<label for="subjectCode" class="control-label col-lg-2">Subject Code*</label>
                                    <div class="col-lg-10">
                                    	<input class=" form-control" id="subjectCode" name="subjectCode" minlength="2" type="text" required />
                                    </div>	
                                </div>
                                <div class="form-group ">
                                	<label for="image" class="control-label col-lg-2">Image</label>
                                    <div class="col-lg-10">
                                    	<input id="fileToUpload" name="fileToUpload"  class="btn btn-success" type="file" multiple="false" onchange="readURL(this)">
                                     <img id='PreviewImage' name="PreviewImage" src="" hidden="true"  height="180" width="250">
                                    </div>
                                </div>
                                
                                <div class="form-group " id="img">        
<!--                                	<label for="image" class="control-label col-lg-2">Preview</label>
                                    <div class="col-lg-10">
                                    	<img src="images/images.jpg" name="preview" id="preview" height="180" width="250" > 
                                    </div>
-->                                </div>
                                                                                  
                            	<div class="form-group">
                                	<div class="col-lg-offset-2 col-lg-10">
                                    	<button class="btn btn-success" value="submit" id="btnsubmit" name="btnsubmit" type="submit"> Save </button>
                                        <button class="btn btn-success hidden"  value="update" id="btnupdate" name="btnupdate" type="submit" >Update</button>
                                        <button class="btn btn-default" type="reset" onClick="getBlank()">Cancel</button>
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
                                    	Branch 
                                	</th>
	                                <th>
										Subject Name
        	                        </th>
                                    
                        	        <th>
										Subject Code
                                	</th>
                                    <th>
										Subject Image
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
								$qr="select * from subject order by id DESC";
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
										<?php 
												$branchq="select * from branch where id='".$row[4]."'";
												$bexecute=$db->select($branchq);
												$bfetch=mysqli_fetch_array($bexecute);
												echo str_replace('*', "'", $bfetch[1] ?? '');
												//echo str_replace('*', '\'', $row[1]); 
												//echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
										?>
                                	</td>
                                	<td>
										<?php //echo str_replace('*', '\'', $row[1]); 
												echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
										?>
                                	</td>
                                    <td>
										<?php echo str_replace('*', '\'', $row[2]) ?>
                                	</td>
                                    <td>
										<?php echo '<img src="images/'.$row[3].'"  height="65" width="100" >'; ?>
                                	</td>
                                                                      
                               		<td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[1] ?>','<?php echo $row[2] ?>','<?php echo $row[3] ?>','<?php echo $row[4] ?>' )" >Edit</a></td>
							   		<td ><a href="javascript: deletedata('<?php echo $row[0] ?>','<?php echo $row[3]; ?>')" >Delete</a></td>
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
	function getPreview()
	{
		var file = document.getElementById("fileToUpload").value;
		alert(file+" : ");
		document.getElementById("preview").setAttribute("src",file);				
	}
	function getBlank()
	{
		$('#PreviewImage').html('');
		$('#subjectId').val("");
		document.getElementById("PreviewImage").hidden=true;
	}
	
	</script>
     <script type="text/javascript">
     function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#PreviewImage').attr('src', e.target.result);
					document.getElementById("PreviewImage").hidden=false;
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    
    
<?php
	include("footer.php");
?>