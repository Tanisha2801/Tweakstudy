<?php 
	include("header.php");
	
	
	$uname=($_SESSION["user"] ?? '');
	

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	
	$query = "Select * from admin where userid = '".$uname."' and BINARY password = '".str_replace('\'', '*', ($_REQUEST["Old"] ?? ''))."'";

	$res  =$db->select($query);
	
	$row = mysqli_fetch_array($res);
	if($row>0)
	{
		
		$qr = "update admin set password = '".str_replace('\'', '*', ($_REQUEST["Re"] ?? ''))."' where userid = '".$uname."'";
	
		if($db->select($qr))
		{
			header("location:home.php?msg=changed");
		}
	}
	else
	{
		header("location:ChangePD.php?msg1=notmatch");
	}
	
}

if(isset($_REQUEST["msg"])) {
    if (($_REQUEST["msg"] ?? '') == "changed") {

        ?>
        <div class="alert alert-success fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong>Password updated successfully


        </div>
        <?php
    }
    if (($_REQUEST["msg"] ?? '') == "notmatch") {

        ?>
        <div class="alert alert-danger fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong>Old password doesn't match.


        </div>
        <?php
    }
    }
?>
<form method="post" action="">
<div class="wrapper">

	<br><br><br><br><br><br><br><br>
	<div class="row">
    	<div class="col-lg-3">
        </div>
    	<div class="col-lg-6">
			<section class="panel">
            	<div class="panel-body">
                	<div class="row">
                		<div class="col-lg-4">
                        	<center>
                			<label for="Old">Old Password</label>
                            </center>
                		</div>
                		<div class="col-lg-8">
                        	<center>
                			<input class=" form-control" id="Old" name="Old" minlength="2" type="password"  />
                            </center>
                		</div>
                	</div>
                    <br/>
                    <div class="row">
                		<div class="col-lg-4">
                        	<center>
                			<label for="Old">New Password</label>
                            </center>
                		</div>
                		<div class="col-lg-8">
                        	<center>
                			<input class=" form-control" id="New" name="New" minlength="2" type="password"  />
                            </center>
                		</div>
                	</div>
                    <br/>
                    <div class="row">
                		<div class="col-lg-4">
                        	<center>
                			<label for="Old">Re-Enter Password</label>
                            </center>
                		</div>
                		<div class="col-lg-8">
                        	<center>
                			<input class=" form-control" id="Re" name="Re" minlength="2" type="password" />
                            </center>
                		</div>
                	</div>
                    <br/>
                    <div class="row">
                		<div class="col-lg-12">
                			<button class="btn btn-success" value="submit" id="btnsubmit" name="btnsubmit" onClick=" return getpa();" type="submit" style="width:inherit	;"> Change </button>
                		</div>
                	</div>
                </div>
        	</section>
		</div>  
        <div class="col-lg-3">
        </div>         
    </div>
    
</form>
<script type="text/javascript">

function getpa()
{
	var oldd = document.getElementById("Old").value;
	if(oldd!="")
	{
		var  p1 = document.getElementById("New").value;
		var p2 = document.getElementById("Re").value;
		if(p1!="" && p2!="")
		{
			if(p1==p2)
			{				
				return true;
			}
			else
			{
				alert("Passwords Doesn't Matched...!");
				return false;
			}
		}
		else
		{
			alert("Please Enter New Password");
			return false;
		}
	}
	else
	{
		alert("Please Enter Old Password..!");
		return false;
	}
}

</script>

</div>

<?php include("footer.php");?>