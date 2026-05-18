<?php
include("../Connection/Connection.php");
$upQry="update tbl_student set student_type='".$_GET['type']."', student_status=1 where student_id='".$_GET['sid']."'";
$Con->query($upQry)
?>