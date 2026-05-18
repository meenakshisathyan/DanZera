<?php
include("../Connection/Connection.php");
session_start();
$selqry="select * from tbl_request where student_id='".$_SESSION["uid"]."' and request_status='0'";

$result=$Con->query($selqry);
if($result->num_rows>0)
{
	
	if($row=$result->fetch_assoc())
	{
		$bid = $row["request_id"];
		
		
		
		$selqry="select * from tbl_requestitem where request_id='".$bid."' and dancesubform_id='".$_GET["did"]."'  and requestitem_status='0'";
		//echo $selqry;
		$result=$Con->query($selqry);
		if($result->num_rows>0)
		{
			 echo "Already Added to requestitem";
			
		}
		else
		{
		
		 $insQry1="insert into tbl_requestitem(dancesubform_id,request_id,slot_id,staff_id)values('".$_GET["did"]."','".$bid."','".$_GET["sid"]."','".$_GET['staffid']."')";
         if($Con->query($insQry1))
          { 
             echo "Added to requestitem";
                        }
                        else
                        {
	                       echo"Failed";
                        }
		}
		
	}
	
}
else
{
	

$insQry=" insert into tbl_request(student_id,request_date)values('".$_SESSION["uid"]."',curdate())";
			if($Con->query($insQry))
			{
				$selqry1="select MAX(request_id) as id from tbl_request";
                $result=$Con->query($selqry1);
				if($row=$result->fetch_assoc())
				{
					$bid=$row["id"];
					
					
					$selqry="select * from tbl_requestitem where request_id='".$bid."'and dancesubform_id='".$_GET["did"]."' and requestitem_status='0'";
		$result=$Con->query($selqry);
		if($result->num_rows>0)
		{
			 echo "Already Added to requestitem";
			
		}
		else
		{
					
					
	                   $insQry1="insert into tbl_requestitem(dancesubform_id,request_id,slot_id,staff_id)values('".$_GET["did"]."','".$bid."','".$_GET["sid"]."','".$_GET['staffid']."')";
                        if($Con->query($insQry1))
                        { 
                          echo "Added to requestitem";
                        }
                        else
                        {
	                       echo"Failed";
                        }
					  
		}

                }
			}
}
?>