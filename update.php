<?php

    include 'connection.php';
    if(isset($_POST['update'])){
        $id = $_POST['id'];
        $name= $_POST['name'];
        $gender= $_POST['gender'];
        $email= $_POST['email'];
        $positon= $_POST['position'];
        $salary = $_POST['salary'];
        $update = "UPDATE tbl_db SET name='$name', gender ='$gender', position= '$positon',salary= '$salary' WHERE id = '$id'";
        $rs= $cn->query($update);
        if($rs){
            header('location: table_db.php');
        }
    }
?>