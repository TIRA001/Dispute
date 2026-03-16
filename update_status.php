<?php

session_start();
include "config.php";

$id=$_POST['id'];
$status=$_POST['status'];
$role=$_SESSION['role'];
$assigned=$_POST['assigned_role'];

$q=mysqli_query($conn,"SELECT status FROM disputes WHERE id='$id'");
$row=mysqli_fetch_assoc($q);

$current=$row['status'];

$allowed=false;

/* FRONTLINE SUPPORT RULE */

if($role=="frontline_support"){

if($current=="Pending" && $status=="In Progress"){
$allowed=true;
}

}

if(!$allowed){

echo "You cannot change this status";

exit();

}

/* Update dispute */

mysqli_query($conn,"
UPDATE disputes
SET status='$status',
assigned_role='$assigned'
WHERE id='$id'
");

echo "Case updated and escalated successfully";

?>