<?php
    include'connection.php';

    if(isset($_POST['btnSubmit'])){
        $name= $_POST['name'];
        $gender= $_POST['gender'];
        $email= $_POST['email'];
        $positon= $_POST['position'];
        $salary = $_POST['salary'];
        $insert="INSERT INTO tbl_db (name,gender,email,position,salary) 
        VALUES ('$name','$gender','$email','$positon','$salary')";
        $execute=mysqli_query($cn,$insert);
        // $execute = $cn->query($insert);
        
        if($execute){
           header('location:form_db.php');
        }
    }
?>