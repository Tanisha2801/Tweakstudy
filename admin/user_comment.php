<?php 
include("conn.php");
include("header.php");

$aid=($_REQUEST["aid"] ?? '');
//$cmtqry="select u1.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,r1.userid,u1.date,u1.comment from user_comment u1,exm_paper p1,subject s1,reg r1 where u1.paper_id=p1.id and p1.sub_id=s1.id and u1.posted_by=r1.id and u1.id='".$pid."'";
//echo $cmtqry;


if(($_REQUEST["flg"] ?? '')=="del")
{
	$str="delete from user_answer  where id='".($_REQUEST["uid"] ?? '')."'";
	//echo $str;
			 $res=mysqli_query($cn,$str);
	 if($res==1)
		{
		header("location:user_comment.php?msg=del&pid=$pid");								
		}
		else
		{
		header("location:user_comment.php?msg1=not&pid=$pid");								
		}

}

if(($_REQUEST["flg"] ?? '')=="del_me")
{
	$str="delete from user_comment  where id='".($_REQUEST["uid"] ?? '')."'";
	//echo $str;
			 $res=mysqli_query($cn,$str);
	if($res==1)
	{
	header("location:user_comment.php?msg=del");								
	}
	else
	{
	header("location:user_comment.php?msg1=not");								
	}

}

if(($_REQUEST["flg"] ?? '')=="delall")
{
	$str="delete from user_answer";
//	echo $str;
			 $res=mysqli_query($cn,$str);
				if($res==1)
				{
					header("location:user_comment.php?msg=del");								
				}
				else
				{
					header("location:user_comment.php?msg1=not");								
				}

}
if(($_REQUEST["flg"] ?? '')=="delall2")
{
	$str="delete from user_comment";
//	echo $str;
			 $res=mysqli_query($cn,$str);
				if($res==1)
				{
					header("location:user_comment.php?msg=del");								
				}
				else
				{
					header("location:user_comment.php?msg1=not");								
				}

}
?>
<style>
/*.col-md-6 {
    width: 100%;
}*/
a.btn-view-all {
    position: absolute;
    right: 15px;
    top: 15px;
    padding: 3px 10px;
    border-radius: 30px;
    text-decoration: none;
    white-space: nowrap;
}
ol.linenums { margin-top: 0; margin-bottom: 0 } /* IE indents via margin-left */
li.L0,
li.L1,
li.L2,
li.L3,
li.L5,
li.L6,
li.L7,
li.L8 { list-style-type:decimal /* <<< remove this! */ }
 Alternate shading for lines 
li{ background: #FFF  !important} 
pre.prettyprint{
    width: auto;
    overflow: scroll;
    
	display:block;
	min-height:400px !important;
	max-height:400px !important;

}
.form-control {
    display: block;
    width: 30%;
    height: 34px;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857;
    color: #555;
    background-color: #FFF;
    background-image: none;
    border: 1px solid #CCC;
    border-radius: 4px;
    box-shadow: 0px 1px 1px rgba(0, 0, 0, 0.075) inset;
    transition: border-color 0.15s ease-in-out 0s, box-shadow 0.15s ease-in-out 0s;
}
</style>
<script src="run_prettify.js"></script>
<link rel="stylesheet" href="prettify.css"/>
<?php 
if(($_REQUEST['aid'] ?? '')<>"")
{
		$cnt=($_REQUEST["cnt"] ?? '');
	//echo ($_REQUEST["aid"] ?? '');
	//$cmtqry="select u1.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,r1.userid,u1.date,u1.comment,u1.que_id,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks from user_comment u1,exm_paper p1,subject s1,reg r1,exm_paper_que q1 where u1.paper_id=p1.id and p1.sub_id=s1.id and u1.posted_by=r1.id and u1.que_id=q1.id and u1.id='".$pid."'";
	$cmtqry="select u1.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,r1.userid,u1.date,u1.ans,u1.qid,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks,u1.status from user_answer u1,exm_paper p1,subject s1,reg r1,exm_paper_que q1 where q1.paper_id=p1.id and p1.sub_id=s1.id and u1.posted_by=r1.id and u1.qid=q1.id and u1.status='0'  LIMIT ".$cnt.",1";
	//echo $cmtqry."alternat";
$c=1;	
$respcmt=mysqli_query($cn,$cmtqry);
$cmnt=mysqli_fetch_array($respcmt);
//echo $cmtqry."1";	
		if($numcnt=mysqli_num_rows($respcmt)>0)
		{
			//echo $numcnt."re";
		//	echo $c;
	
?>	
			<div class="panel-group m-bot20" id="accordion">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                        <?php echo $cmnt[2]?>
                        <strong style="float:right"><?php echo $cmnt[6].'-'.$cmnt[5]?> </strong>
                        <?php
						if($cmnt[14]=="true")
						{
							?>
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                                        <?php echo 'Q-'.$cmnt[12].'('.$cmnt[13].')(OR)'.$cmnt[11]?> 
                            </a>
                            
						<?php	
						}
						else
						{
							?>
                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                                        <?php echo 'Q-'.$cmnt[12].'('.$cmnt[13].')'.$cmnt[11]?> 
                                         <!--<strong style="float:inherit"><?php echo $cmnt[6].'-'.$cmnt[5]?> </strong>-->
                            </a>
						<?php	
						}
						?>
                        
                            
                        </h4>
                       
							
                    </div>
                    
                    <div id="collapseOne" class="panel-collapse collapse in">
                        <div class="panel-body">
                         <body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                             <div id="data">
											<pre id="data12" class="prettyprint linenums:1" >
                                           
                              <?php echo str_replace("*","'",$cmnt[9])?><br/>
                              </pre>
                              </div>
                              </body>
                              Posted by:<span class="purple-color"><?php echo $cmnt[7]?></span><br/>
                              Date:<span class="purple-color"><?php echo $cmnt[8]?></span>
                              
                               <span class="thumb-small" style="margin-left:80%">
                              
                             
                             
                                <input type="checkbox"   name="approve<?php echo $c?>" id="approve<?php echo $c?>" onChange="approve('<?php echo $cmnt[0]?>','<?php echo $c?>')"/><label> Approve</label>
                             
                                         <input type="button" class="btn btn-round btn-danger" name="del" id="del"  value="Delete" onClick="del('<?php echo $cmnt[0]?>')"/>
                                               
                                    </span>
                        </div>
                    </div>
                </div>
                
                </div>
                
                
               <?php
			}
			
			?>
   							
<?php
}
else
{
	$cmtqry1="select u1.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,r1.userid,u1.date,u1.ans,u1.qid,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks,u1.status from user_answer u1,exm_paper p1,subject s1,reg r1,exm_paper_que q1 where q1.paper_id=p1.id and p1.sub_id=s1.id and u1.posted_by=r1.id and u1.qid=q1.id and u1.status='0' ";
	//echo $cmtqry1."11111";
$respcmt1=mysqli_query($cn,$cmtqry1);
$num=mysqli_num_rows($respcmt1);
$c=1;
	if($num>0)
	{
	?>
	<hr>
	<?php
		
		while($cmnt1=mysqli_fetch_array($respcmt1))
		{
		?>
            
            <div class="panel-group m-bot20" id="accordion">
            <?php
            if($c==1)
            {
			
				//echo $c;
			?>
			 <div class="panel panel-default">
                    <div class="panel-heading">
                       <h4 class="panel-title">
                        <?php echo $cmnt1[2]?>
              				 <strong style="float:right"><?php echo $cmnt1[6].'-'.$cmnt1[5]?> </strong>
                        <?php
						if($cmnt1[14]=="true")
						{
							?>
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt1[12].'('.$cmnt1[13].')(OR)'.$cmnt1[11]?> 
                            </a>
                            
						<?php	
						}
						else
						{
							?>
                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt1[12].'('.$cmnt1[13].')'.$cmnt1[11]?> 
                                      <!--<strong style="float:inherit"><?php echo $cmnt1[6].'-'.$cmnt1[5]?> </strong>-->
                            </a>
						<?php	
						}
						?>
                        </h4>
                    </div>
                    <div id="collapse<?php echo $c;?>" class="panel-collapse collapse in">
                        <div class="panel-body">
                         <body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                             <div id="data">
											<pre id="data12" class="prettyprint linenums:1" >
                                           
                              <?php echo $cmnt1[9]?><br/>
                              </pre>
                              </div>
                              </body>
                              Posted by:<span class="purple-color"><?php echo $cmnt1[7]?></span><br/>
                              Date:<span class="purple-color"><?php echo $cmnt1[8]?></span>
                              
                               <span class="thumb-small" style="margin-left:70%">
                             	  
                                      <input type="checkbox"   name="approve<?php echo $c?>" id="approve<?php echo $c?>" onChange="approve('<?php echo $cmnt1[0]?>','<?php echo $c?>')"/><label> Approve</label>    
                                               <input type="button" class="btn btn-round btn-danger" name="del" id="del<?php echo $c;?>" onClick="javascript:del('<?php echo $cmnt1[0]?>')" value="Delete" />
<!--                           onClick="del('<?php echo $cmnt1[0]?>')"                   -->
                                    </span>
                                       <input type="hidden" id="postedby<?php echo $c?>" name="postedby<?php echo $c?>" value="<?php echo $cmnt1[7]?>"/>
                                   <input type="hidden" id="date<?php echo $c?>" name="date<?php echo $c?>" value="<?php echo $cmnt2[9] ?? ""?>"/>
                        </div>
                    </div>
                </div>
            
            
        <?php    
			
			}
			else
			{
				//echo $c;
			?>
		
         <div class="panel panel-default">
                    <div class="panel-heading">
                       <h4 class="panel-title">
                        <?php echo $cmnt1[2]?>
              				 <strong style="float:right"><?php echo $cmnt1[6].'-'.$cmnt1[5]?> </strong>
                        <?php
						if($cmnt1[14]=="true")
						{
							?>
							<a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt1[12].'('.$cmnt1[13].')(OR)'.$cmnt1[11]?> 
                            </a>
                            
						<?php	
						}
						else
						{
							?>
                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt1[12].'('.$cmnt1[13].')'.$cmnt1[11]?> 
                                      <!--<strong style="float:inherit"><?php echo $cmnt1[6].'-'.$cmnt1[5]?> </strong>-->
                            </a>
						<?php	
						}
						?>
                        </h4>
                    </div>
                    <div id="collapse<?php echo $c;?>" class="panel-collapse collapse">
                        <div class="panel-body">
                         <body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                             <div id="data">
											<pre id="data12" class="prettyprint linenums:1" >
                                           
                              <?php echo $cmnt1[9]?><br/>
                              </pre>
                              </div>
                              </body>
                              Posted by:<span class="purple-color"><?php echo $cmnt1[7]?></span><br/>
                              Date:<span class="purple-color"><?php echo $cmnt1[8]?></span>
                              
                               <span class="thumb-small" style="margin-left:70%">
                             	   <input type="checkbox"   name="approve<?php echo $c?>" id="approve<?php echo $c?>" onChange="approve('<?php echo $cmnt1[0]?>','<?php echo $c?>')"/><label> Approve</label> 
                                  
                                               <input type="button" class="btn btn-round btn-danger" name="del" id="del<?php echo $c ?>"  value="Delete" onClick="javascript:del('<?php echo $cmnt1[0]?>')"/>
                                               
                                    </span>
                        </div>
                    </div>
                </div>
        
			<?php		
				}
				
				?>
           </div>
	<?php
			$c++;	
		}
?>
	
    

<input type="button" class="btn btn-round btn-danger" name="del_all" id="del_all"  value="Delete All" onClick="del_all()"/><br/><br/>
<?php
	
}
	
	$commentqry="select c1.id,c1.date,c1.comment,r1.userid,q1.id,q1.que_no,q1.sub_que,q1.optional,q1.main_que_optional,q1.question,p1.id,p1.name,p1.month,p1.year from user_comment c1,exm_paper_que q1,reg r1,exm_paper p1 where c1.que_id=q1.id and c1.paper_id=p1.id and c1.posted_by=r1.id and c1.status=1";
	
$rescn=mysqli_query($cn,$commentqry);
$numres=mysqli_num_rows($rescn);
	if($numres>0)
	{
		?>
		User Comments
		<hr>
		<?php
		//$j=1;
		while($cmnt2=mysqli_fetch_array($rescn))
		{
		?>
            
            <div class="panel-group m-bot20" id="accordion">
            <?php
            if($c==1)
            {
			
				//echo $c;
			?>
			 <div class="panel panel-default">
                    <div class="panel-heading">
                       <h4 class="panel-title">
                        <?php echo $cmnt2[11]?>
              				 <strong style="float:right"><?php echo $cmnt2["month"].'-'.$cmnt2["year"]?> </strong>
                        <?php
						if($cmnt2["optional"]=="true" || $cmnt2["main_que_optional"])
						{
							?>
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt2["que_no"].'('.$cmnt2["sub_que"].')(OR)'.$cmnt2["question"]?> 
                            </a>
                            
						<?php	
						}
						else
						{
							?>
                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt2["que_no"].'('.$cmnt2["sub_que"].')'.$cmnt2["question"]?> 
                                      
                            </a>
						<?php	
						}
						?>
                        </h4>
                    </div>
                    <div id="collapse<?php echo $c;?>" class="panel-collapse collapse in">
                        <div class="panel-body">
                        
                              <?php echo $cmnt2["comment"]?><br/>
                             
                              Posted by:<span class="purple-color"><?php echo $cmnt2["userid"]?></span><br/>
                              Date:<span class="purple-color"><?php echo $cmnt2["date"]?></span>
                              
                               <span class="thumb-small" style="margin-left:70%">
                            
                                       
                                               <input type="button" class="btn btn-round btn-danger" name="del" id="del" onClick="javascript:del_me('<?php echo $cmnt2[0]?>')" value="Delete" />
<!--                           onClick="del('<?php echo $cmnt2[0]?>')"                   -->
                                    </span>
                                    <input type="hidden" id="postedby<?php echo $c?>" name="postedby<?php echo $c?>" value="<?php echo $cmnt2[7]?>"/>
                                   <input type="hidden" id="date<?php echo $c?>" name="date<?php echo $c?>" value="<?php echo $cmnt2[9]?>"/>   
                        </div>
                    </div>
                </div>
            
            
        <?php    
			
			}
			else
			{
				//echo $c;
			?>
		
         <div class="panel panel-default">
                    <div class="panel-heading">
                       <h4 class="panel-title">
                       <?php echo $cmnt2[11]?>
              				 <strong style="float:right"><?php echo $cmnt2["month"].'-'.$cmnt2["year"]?> </strong>
                        <?php
						if($cmnt2["optional"]=="true" || $cmnt2["main_que_optional"])
						{
							?>
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt2["que_no"].'('.$cmnt2["sub_que"].')(OR)'.$cmnt2["question"]?> 
                            </a>
                            
						<?php	
						}
						else
						{
							?>
                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $c;?>">
                                                        <?php echo 'Q-'.$cmnt2["que_no"].'('.$cmnt2["sub_que"].')'.$cmnt2["question"]?> 
                                      
                            </a>
						<?php	
						}
						?>
                        </h4>
                    </div>
                    <div id="collapse<?php echo $c;?>" class="panel-collapse collapse">
                        <div class="panel-body">
                         <?php echo $cmnt2["comment"]?><br/>
                             
                              Posted by:<span class="purple-color"><?php echo $cmnt2["userid"]?></span><br/>
                              Date:<span class="purple-color"><?php echo $cmnt2["date"]?></span>
                              
                               <span class="thumb-small" style="margin-left:70%">
                            
                                 
                                               <input type="button" class="btn btn-round btn-danger" name="del" id="del"  value="Delete" onClick="javascript:del_me('<?php echo $cmnt2[0]?>')"/>
                                               
                                    </span>
                                    <input type="hidden" id="postedby<?php echo $c?>" name="postedby<?php echo $c?>" value="<?php echo $cmnt2[7]?>"/>
                                   <input type="hidden" id="date<?php echo $c?>" name="date<?php echo $c?>" value="<?php echo $cmnt2[9]?>"/>
                        </div>
                    </div>
                </div>
        
			<?php		
				}
				
				?>
           </div>
	<?php
			$c++;	
	
	}?>
	<input type="button" class="btn btn-round btn-danger" name="del_all_2" id="del_all_2"  value="Delete All" onClick="del_all2()"/><br/><br/>	
    <?php
	}
	
	

}

?>

 <script type="text/javascript">
function del(id)
{
	alert(id);
	//var pid=0;
	if(confirm("Are you sure to DELETE Comment?"))
		{
			var loc="user_comment.php?flg=del&uid="+id;			
			window.location=loc;
		}
	
	
}

function del_me(id)
{
	//alert(id);
	
	if(confirm("Are you sure to DELETE Comment?"))
		{
			var loc="user_comment.php?flg=del_me&uid="+id;			
			window.location=loc;
		}
	
	
}

function del_all()
{
	//alert("hi");
		if(confirm("Are you sure to DELETE Question?"))
		{
			var loc="user_comment.php?flg=delall";			
			window.location=loc;
		}

	
}
function del_all2()
{
	//alert("hi");
		if(confirm("Are you sure to DELETE Question?"))
		{
			var loc="user_comment.php?flg=delall2";			
			window.location=loc;
		}

	
}
function approve(val,c)
{
	//alert(val);
	//alert("approve"+c);
	 //var x=$("#approve").is(':checked');
	  var x=document.getElementById('approve'+c).checked;
	 
	
	
					$.ajax({
									type: "POST",
									url: "load.php?action=approve",
									data: "uid="+val+"&check="+x,
									cache: false,
									success: function(result){
										//$("#approve").attr('checked', true);
									
									}
									
							}
	
	);
	
	
}




</script>

<?php 
include("footer.php");
?>