<?php
    include 'connection.php'; 
    $id= $_GET['id'];
    $select = "SELECT * FROM tbl_db WHERE id='$id'";
    $ex= $cn->query($select);
    $row=mysqli_fetch_assoc($ex);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="p-4">
    <a href="table_db.php"><i class="fa-solid fa-left-long fs-4"></i></a>
    <div class="container shadow-lg mt-4 p-4 w-50 rounded-2">
        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <h1 class="text-center">Form Edit</h1>
            <div class="mb-2">
                <label for="" class="form-label">Employee Name</label>
                <input type="text" name="name" id=""  value="<?= $row['name'] ?>" class="form-control" placeholder="Employee name...">
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Gender</label>
                <select name="gender" id="" class="form-select">
                    <option value="" disabled>--other--</option>
                    <option value="male"   <?= $row['gender']== 'male'?'selected':'' ?> >Male</option>
                    <option value="female" <?= $row['gender']== 'female'?'selected':'' ?> >Female</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Email</label>
                <input type="email" name="email" id="" value="<?= $row['email'] ?>" class="form-control" placeholder="Email...">
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Employee Position</label>
                <select name="position" id="" class="form-select">
                    <option value="" disabled >--Positon--</option>
                    <option <?= $row['position']=='software_engineer'? 'selected' : ''  ?> value="software_engineer">Software Engineer</option >
                    <option <?= $row['position']=='frontend_dev'? 'selected' : ''  ?> value="frontend_dev">Frontend Developer</option >
                    <option <?= $row['position']=='backend_dev'? 'selected' : ''  ?> value="backend_dev">Backend Developer</option >
                    <option <?= $row['position']=='fullstack_dev'? 'selected' : ''  ?> value="fullstack_dev">Full Stack Developer</option >
                    <option <?= $row['position']=='mobile_dev'? 'selected' : ''  ?> value="mobile_dev">Mobile App Developer</option >
                    <option <?= $row['position']=='qa_engineer'? 'selected' : ''  ?> value="qa_engineer">QA / Test Engineer</option >
                    <option <?= $row['position']=='devops_engineer'? 'selected' : ''  ?> value="devops_engineer">DevOps Engineer</option >
                    <option <?= $row['position']=='system_admin'? 'selected' : ''  ?> value="system_admin">System Administrator</option >
                    <option <?= $row['position']=='network_engineer'? 'selected' : ''  ?> value="network_engineer">Network Engineer</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Salary</label>
                <input type="number" name="salary" id="" value="<?= $row['salary'] ?>" class="form-control" placeholder="Salary...">
            </div>
            <button  type="submit" name="update" class="btn btn-warning d-flex mx-auto">Update</button>
        </form>
    </div>
</body>
</html>