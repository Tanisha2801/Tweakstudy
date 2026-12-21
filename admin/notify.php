
<?php
include("header.php");
date_default_timezone_set('Asia/Calcutta');
$date=date("d/m/Y");
if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	
	extract($_REQUEST);		
	$title = str_replace('\'', '*', ($_REQUEST["title"] ?? ''));	
	$msg= str_replace('\'', '*', ($_REQUEST["msg"] ?? ''));
	$link = str_replace('\'', '*', ($_REQUEST["link"] ?? ''));
    $mode=($_REQUEST["mode"] ?? '');
	
	if($mode=='insert')
	{
		
			$str="INSERT INTO notificationall  VALUES (NULL,'".$title."','".$msg."','','".$link."','".$date."')";
			$res=$db->insert_id($str);

			$ii=$_FILES["fileToUpload"]["name"];
			if($ii!="")
			{
				require_once __DIR__ . '/../upload_check.php';
					$ext = ts_upload_image($_FILES["fileToUpload"]["tmp_name"] ?? '');
					if($ext)
					{
						$datenew=str_replace('/','_',$date);
						$logo=$datenew.'_'.$res.'.'.$ext;
						move_uploaded_file($_FILES["fileToUpload"]["tmp_name"],"images/notification/".$logo);
						$qr1="update notificationall set img='".$logo."' where id=".$res;
						$db->update($qr1);
					}
			}
			
			$url=SITE_URL."/notification_android.php?key=".urlencode(PUSH_SECRET)."&msg=".urlencode($msg)."&title=".urlencode($title)."&link=".urlencode($link)."&img=".urlencode($img);
	
			$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
		$r=curl_exec($ch);
		header("location:notify.php?msg=in");
		
		
		
	}

}
if(($_REQUEST["flg"] ?? '')=="del")
{
	extract($_REQUEST);
	$str="delete from notificationall  where id='".($_REQUEST["sid"] ?? '')."'";
	unlink('images/notification/'.($_REQUEST["iname"] ?? ''));

	$res=$db->delete($str);
	if($res==1)
	{
		
	header("location:notify.php?msg=del");								
	}
	else
	{
		
		header("location:notify.php?msg1=not");								
	}
}

?> 
<script type="text/javascript">	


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
			Send Notification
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
                                	<label for="subjectName" class="control-label col-lg-2">Title*</label>
                                    <div class="col-lg-10">
                                    	<input class=" form-control" id="title" name="title" minlength="2" type="text" required />
                                        <input type="hidden" id="tid" name="tid" value="" >
                                        <input type="hidden" id="mode" name="mode" value="insert" >
                                        <input type="hidden" id="old" name="old" value="" >
                                    </div>
								</div>
                                
                                <div class="form-group ">
                                	<label for="subjectCode" class="control-label col-lg-2">Message*</label>
                                    <div class="col-lg-10">
                                 <textarea class=" form-control" id="msg" name="msg"  required ></textarea>
                                    </div>	
                                </div>
                                <div class="form-group ">
                                	<label for="image" class="control-label col-lg-2">Image</label>
                                    <div class="col-lg-10">
                                    	<input id="fileToUpload" name="fileToUpload"  class="btn btn-success" type="file" multiple="false">
                                    </div>
                                </div>
                                <div class="form-group " id="img">        
                              </div>
                                 <div class="form-group ">
                                	<label for="subjectCode" class="control-label col-lg-2">Link</label>
                                    <div class="col-lg-10">
                                   <textarea class=" form-control" id="link" name="link"  ></textarea>
                                    </div>	
                                </div>   
                                                                                  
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
                          
                    	<table class="table convert-data-table data-table">
                            <thead>
                            	<tr>
                                	<th>
                                    	Serial No.
                                	</th>
	                                <th>
										Title
        	                        </th>
                                    
                        	        <th>
										Message
                                	</th>
                                    <th>
										Image
                                	</th>  
                                    <th>
										Link
                                	</th>   
                                    <th>
										Date
                                	</th>                      	                                        
                        	       <!-- <th>
                                    Edit
                                </th>
                                <th>
									Delete
                                </th>-->
                               
	                            </tr>
                            </thead>
                            <tbody>
<?php
								$qr="select * from notificationall";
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
										<?php echo str_replace('*', '\'', $row[1]) ?>
                                	</td>
                                    <td>
										<?php echo str_replace('*', '\'', $row[2]) ?>
                                	</td>
                                    <td>
										<?php echo '<img src="images/notification/'.$row[3].'"  height="65" width="100" >'; ?>
                                	</td>
                                    <td>
										<?php echo $row[4] ?>
                                	</td>  
                                    <td>
										<?php echo $row[5] ?>
                                	</td>                              
                               		<!--<td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[1] ?>','<?php echo $row[2] ?>','<?php echo $row[3] ?>','<?php echo $row[4] ?>' )" >Edit</a></td>
							   		<td ><a href="javascript: deletedata('<?php echo $row[0] ?>','<?php echo $row[3]; ?>')" >Delete</a></td>-->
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
		$('#img').html('');
		$('#tid').val("");
	}
	
	</script>
    
<?php
	include("footer.php");
?>