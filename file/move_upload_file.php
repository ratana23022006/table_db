<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <style>
        .bar{
            border: 2px solid green;
            position: relative;
        }
    </style>
    <div class="container w-50 mt-3 p-5 shadow-lg rounded-3 d-flex justify-content-center align-items-center">
        <form action="" >
            <img id="image" src="https://i.pinimg.com/736x/3c/ae/07/3cae079ca0b9e55ec6bfc1b358c9b1e2.jpg" alt=""  width="250px" height="250px"   class="rounded-circle bar">
            <h1 style="text-align: center;">Rata Na</h1>
            <input type="file" name="" id="file" class="form-control">
        </form>
    </div>
</body>
<script>
    $(document).ready(function(){
        $('#file').hide();
        $('#image').click(function(){
            $('#file').click();
        });
        $('#file').change(function(){
            const file = this.files[0];
            if(file){
                const image = URL.createObjectURL(file)
                $('#image').attr('src',image);
            }
        });
    });
</script>
</html>