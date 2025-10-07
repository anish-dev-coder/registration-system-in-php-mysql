<?php
include './conn.php';
$id = $_GET['id'];
$select  = "SELECT * FROM register  WHERE id=$id";
$selectrun  = mysqli_query($con, $select);
$img = mysqli_fetch_assoc($selectrun);
unlink('upload/' . $img['image']);
$delete  = "DELETE FROM register  WHERE id=$id";
$deleterun  = mysqli_query($con, $delete);
echo "<script>window.location='display.php'</script>";
