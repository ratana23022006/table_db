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
        <form action="insert.php" method="post">
            <h1 class="text-center">Form Employee</h1>
            <div class="mb-2">
                <label for="" class="form-label">Employee Name</label>
                <input type="text" name="name" id="" class="form-control" placeholder="Employee name...">
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Gender</label>
                <select name="gender" id="" class="form-select">
                    <option value="" disabled selected>--other--</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Email</label>
                <input type="email" name="email" id="" class="form-control" placeholder="Email...">
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Employee Position</label>
                <select name="position" id="" class="form-select">
                    <option value="" disabled selected>--Positon--</option>
                    <option value="software_engineer">Software Engineer</option>
                    <option value="frontend_dev">Frontend Developer</option>
                    <option value="backend_dev">Backend Developer</option>
                    <option value="fullstack_dev">Full Stack Developer</option>
                    <option value="mobile_dev">Mobile App Developer</option>
                    <option value="qa_engineer">QA / Test Engineer</option>
                    <option value="devops_engineer">DevOps Engineer</option>
                    <option value="system_admin">System Administrator</option>
                    <option value="network_engineer">Network Engineer</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Salary</label>
                <input type="number" name="salary" id="" class="form-control" placeholder="Salary...">
            </div>
            <button  type="submit" name="btnSubmit" class="btn btn-success d-flex mx-auto">Submit</button>
        </form>
    </div>
</body>
</html>