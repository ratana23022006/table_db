<?php
    include 'connection.php';
    if(isset($_POST['delete'])){
        $id=$_POST['id'];
        $delete = "DELETE FROM tbl_db WHERE id='$id'";
        $rs = mysqli_query($cn,$delete);
        if($rs){
            header('location: table_db.php');
        }
    }
?>