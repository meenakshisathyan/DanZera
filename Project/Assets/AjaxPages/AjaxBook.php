<?php
session_start();
include("../Connection/Connection.php");
?>
<?php

    if ($_GET["action"]=="Delete") {
        $id = $_GET["id"];
        $delQry = "delete from tbl_requestitem where requestitem_id ='" .$id. "'";
        $Con->query($delQry);
    }
   // if ($_GET["action"]=="Update") {
       // $id = $_GET["id"];
       // $qty = $_GET["qty"];
       // $upQry = "update tbl_grooming set cart_quantity = '" .$qty. "' where grooming_id='" .$id. "'";
       // $Con->query($upQry);
    //}
?>