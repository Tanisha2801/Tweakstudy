<?php
include("../db_connect.php");
include_once __DIR__ . "/auth_check.php";
$db=new DB_Connect();
date_default_timezone_set('Asia/Calcutta');
$typ=($_REQUEST["typ"] ?? '');
$counter=date("d_m_Ysu");
$id=isset($_REQUEST["id"])?($_REQUEST["id"] ?? ''):"";
if(isset($_REQUEST["upload"]))
{
	
	require_once __DIR__ . '/../upload_check.php';
	$img_nm=$_FILES["img1"]["name"];
	$real_ext=ts_upload_image($_FILES["img1"]["tmp_name"] ?? '');
	if(!$real_ext)
	{
		echo "<font color='red'>Please choose a JPG, PNG, GIF or WEBP image up to 2 MB.</font>";
		exit;
	}
	
		$sid=($_REQUEST["subid"] ?? '');
	
	
	$qry_sub="select * from subject where id='".$sid."'";
	$res_sub=$db->select($qry_sub);
        
	$subnm=mysqli_fetch_array($res_sub);
	
	
		$Arr = explode('.',$img_nm);
//		echo $Arr[0];exit();
		$MainFileName =$counter.".".$real_ext;		
//		echo $MainFileName;exit();
		$MainFileName=str_replace(' ','',$MainFileName);
		$MainFileName=str_replace('*','',$MainFileName);
		
		if($typ=="que")
		{
			$qry_max="select max(id+1) from exm_paper_que";
			$res_max=$db->select($qry_max);
			$max=mysqli_fetch_array($res_max);
			if (!file_exists('upload/questions/'.$subnm[1])) 
			{
 			   mkdir('upload/questions/'.$subnm[1], 0777, true);
			  				
			}
			if (file_exists("upload/questions/".$subnm[1]."/" . $MainFileName)) 
				  {				
					  $Arr = explode('.',$MainFileName);
					  $i=0;
					  $MainFileName =$counter.$i.".".$Arr[1];
					  while(file_exists("upload/questions/".$subnm[1]."/".$MainFileName))
					  {
						  $i++;
						  $MainFileName = $counter.$i.".".$Arr[1];
					  }
				
				}
			
			if(move_uploaded_file($_FILES["img1"]["tmp_name"],"upload/questions/".$subnm[1]."/".$MainFileName))
			{
				$path="upload/questions/".$subnm[1]."/".$MainFileName;
				if($id<>"")
				{
					$imgqry="insert into image_upload values(NULL,'".$id."','que','".$path."')";	
				}
				else
				{
					$imgqry="insert into image_upload values(NULL,'".$max[0]."','que','".$path."')";
				}
                $db->insert($imgqry);
			}
			echo "<font color='#0033FF'>https://tweakstudy.com/admin/upload/questions/".$subnm[1]."/".$MainFileName."</font><br/>";
			
		}
		else if($typ=="ans")
		{
			$qry_max="select max(id+1) from exm_paper_ans";
			$res_max=$db->select($qry_max);
			$max=mysqli_fetch_array($res_max);
			if (!file_exists('upload/answers/'.$subnm[1])) 
			{
 			   mkdir('upload/answers/'.$subnm[1], 0777, true);
			   
				
			}
			
			   if (file_exists("upload/answers/".$subnm[1]."/" . $MainFileName)) 
				  {				
					  $Arr = explode('.',$MainFileName);
					  $i=0;
					  $MainFileName = $counter.$i.".".$Arr[1];
					  while(file_exists("upload/answers/".$subnm[1]."/".$MainFileName))
					  {
						  $i++;
						  $MainFileName = $counter.$i.".".$Arr[1];
					  }
				
				}
			if(move_uploaded_file($_FILES["img1"]["tmp_name"],"upload/answers/".$subnm[1]."/".$MainFileName))
			{
				$path="upload/answers/".$subnm[1]."/".$MainFileName;
				if($id<>"")
				{
					$imgqry="insert into image_upload values(NULL,'".$id."','ans','".$path."')";	
				}
				else
				{
					$imgqry="insert into image_upload values(NULL,'".$max[0]."','ans','".$path."')";
				}
                $db->insert($imgqry);
			}
		
			echo "<font color='#0033FF'>https://tweakstudy.com/admin/upload/answers/".$subnm[1]."/".$MainFileName."</font><br/>";
		}
		
		
}

?>

							<form name="frm1" action="" method="post" enctype="multipart/form-data"> 
                                <div class="form-group ">
                            	
                                    <div class="col-lg-10"  >
                                     <input type="hidden" name="subid" id="subid" value=""/>
                                   
										<input type="file" name="img1" id="img1" onchange="changevalue();"/>
                                         <img id="PreviewImage" name="PreviewImage" src=""  height="100" width="120" hidden="true">
                                         <input type="submit" name="upload" id="upload" value="Upload" />
                                    </div>
								</div>
								</form>
                                
<script type="text/javascript"> 
    function changevalue()
	 {
		
			var subj=window.parent.document.getElementById('sbid').value;
			
			document.getElementById('subid').value=subj;
				
				
            
        }
</script>