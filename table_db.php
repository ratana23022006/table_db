<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container shadow mt-4 shadow-lg p-5 rounded-2">
        <a href="form_db.php" type="button" class="btn btn-success float-end mb-2">
            + Employee
        </a>
        <table class="table table-bordered table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    include 'connection.php';
                    $select = "SELECT * FROM tbl_db";
                    $ex = mysqli_query($cn,$select);
                    while($row=mysqli_fetch_assoc($ex)){
                        echo '
                            <tr>
                                <td>'.$row['id'].'</td>
                                <td>'.$row['name'].'</td>
                                <td>'.$row['gender'].'</td>
                                <td>'.$row['email'].'</td>
                                <td>'.$row['position'].'</td>
                                <td>$'.$row['salary'].'</td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <form action="delete.php" method="post">
                                            <input type="hidden" name="id" value='.$row['id'].'>
                                            <button class="btn btn-outline-danger" name="delete">Delete</button>
                                        </form>
                                        <a href="edit.php?id='.$row['id'].'" class="btn btn-outline-warning">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        ';
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>