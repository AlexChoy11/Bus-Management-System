<?php
include 'conn.php';
if(isset($_POST['apply_id'])) {
    $id = $_POST['apply_id'];
    $status = $_POST['action']; // Approved or Rejected

    $sql = "UPDATE maintenance_apply SET status = '$status' WHERE apply_id = '$id'";
    if(mysqli_query($con, $sql)) {
        header("Location: BMS_admin_busmanagement.php"); 
        exit();
    }
}
?>