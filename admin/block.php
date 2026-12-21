<?php
include("header.php");
?>
<div class="wrapper">
<div class="row">
                      <div class="row">
                    <div class="col-sm-12">
                        <section class="panel">

                                    <table class="table convert-data-table data-table" id="table1">
                            <thead>
                            <tr>
                                <th style="width:5%">
                                    Sr no
                                </th>
                                <th style="width:5%">
                                    User id
                                </th>
                                <th style="width:5%">
									 Name
                                </th>
                                <th style="width:10%">
									 College Name
                                </th>
								<th style="width:5%">
									 Photo
                                </th>
                               
                                <th style="width:5%">
									 Warning Count
                                </th>
                                <th style="width:15%">
									 Warning
                                </th>
                                <th style="width:5%">
									 Block                               
                                </th>
								<th style="width:5%">
									 Reason
                                </th>
								<th style="width:5%">Reset</th>
								
                               
                            </tr>
                            </thead>
                            <tbody>
                            <?php
							
							$qr = "select sf.id, sf.fname,sf.lname,sf.userid,sf.image,cf.cname,sf.warning_count,sf.status from reg as sf,college as cf where sf.clg_name = cf.id union

select sf.id, sf.fname,sf.lname,sf.userid,sf.image,cf.cname,sf.warning_count,sf.status from reg as sf,other_college as cf where sf.clg_name = cf.cname";
						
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
								<?php echo str_replace('*', '\'', $row[3]) ?>
                                <input type="hidden" name="username" id="username" value="<?php echo $row[3]?>">                                </td>
                                <td>
								<?php echo str_replace('*', '\'', $row[1]." ".$row[2]) ?>
                                </td>
                                 <td>
								<?php echo str_replace('*', '\'', $row[5]) ?>
                                </td>
								<td>
                                <?php //echo $row[3];?>
								<?php echo "<img src='../images/".$row[4]."' height='65' width='100' >";?>
<input type="hidden" id="<?php echo 'count_'.$i?>" name="<?php echo 'count_'.$i?>" value="<?php echo $row[6]?>"/>

                                </td>
                               
                                                                 <td id=<?php echo "warn_".$i;?>>
								<?php echo  $row[6];

								?>
                                <input type="hidden" id="count1" name="count1" value="<?php echo $row[6]?>"/>
                               
                                </td>
                               
                               <td><a href="javascript: warning('<?php echo $row[0]?>','<?php echo $i?>')">Warning</a></td>
							   <td ><a href="javascript: block('<?php echo $row[0]?>','<?php echo $i?>')" id="<?php echo $row[0]?>">
							  <div id=<?php echo $row[0]?>>
							   <?php
							   	if($row[7]=="unblock")
								{
									  
									echo "block";
									
								}
								else
								{
									echo "unblock";
								}
							   
							   
							  ?>
                               </div>
                               
                               </a></td>      
                            	<td>
								<textarea id="<?php echo "reason_".$i ?>" name="reason" rows="4" cols="4" required></textarea>	
                                </td>
        <td ><a href="javascript: resetw('<?php echo $row[0]?>','<?php echo $i?>')" >Reset Count</a></td>                                  </tr>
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
                    
<script type="text/javascript">
function resetw(val,i)
{
	
	
	var dataStr = 'usr='+val;
	$.ajax({
		type: "POST",
		url: "action1.php?action=resetcnt",
		data: dataStr,
		cache: false,
		success: function(resu){

			var ss=resu.split(":");
			alert(ss[1]);

			if(ss[0]=='Reset')
			{

				document.getElementById("warn_"+i).innerHTML=0;
				document.getElementById("count_"+i).value=0;
				document.getElementById(val).innerHTML="";

				document.getElementById(val).innerHTML="block";

			}

		}
	});
	
}

function warning(val,i)
{

	 var num=$('#num').val();
		

		  var rs=$('#reason_'+i).val();
		  var cnt=+$('#count_'+i).val();

		
	  
	if(rs == "")
	{
		alert('Insert Value in Reason field');
	}
	 

	else
	{

		var dataStr = "usr="+val+"&rsn="+rs+"&cnt="+cnt;
		$.ajax({
		type: "POST",
		url: "action1.php?action=reason",
		data: dataStr,
		cache: false,
		success: function(resu){
			alert(resu);
			var aa=resu.split(":");
			//alert(aa[1]);
		document.getElementById('warn_'+i).innerHTML=aa[0];	
		document.getElementById("count_"+i).value=aa[0];
				if(aa[1]=="block")
				{
					alert("Warning Counts of User Exceeded!");
					document.getElementById(val).innerHTML="";
					document.getElementById(val).innerHTML="unblock";	
//					document.getElementById(val+1).innerHTML=aa[1];			//
				}
			
			//$('#blk'+i).html('');
				//document.getElementById('#blk'+i).innerHTML=aa[1];
			
		}
	});
	}
 $('#reason_'+i).val('');
}
function block(val,i)
{


			 var num=$('#num').val();

				  var rs=$('#reason_'+i).val();

		
			 

			if(rs == "")
			{
				alert('Insert Value in Reason field')
			}
			else
			{
		
				var dataStr = "usr="+val+"&blk="+rs;
				$.ajax({
				type: "POST",
				url: "action1.php?action=block",
				data: dataStr,
				cache: false,
				success: function(resu){
					alert(resu);
					
				document.getElementById(val).innerHTML=resu;	
				document.getElementById('warn_'+i).innerHTML=0;	
				window.location.href="block.php";
					
				}
			});
	}
//}
 $('#reason_'+i).val('');
//$('#reason_'+i).html('<textarea id="<?php echo "reason_".$i ?>" name="reason" rows="4" cols="4" required></textarea>');
}

</script>                    
                    
                    
<?php
include("footer.php");
?>