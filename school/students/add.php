<?php
include_once '../../connect/code.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $full_name=$_POST['full_name'];
    $age=$_POST['age'];
    $phone=$_POST['phone'];
    $gender=$_POST['gender'];
    $insert_student="INSERT INTO `students` (`full_name`,`age`,`phone`,`gender`) VALUES ('$full_name','$age','$phone','$gender')";
    mysqli_query($code, $insert_student);
    header("Location: index.php");
}
include_once '../../layout/header.php';
include_once '../../layout/navbar.php';
?>
<h2 class="container">add student</h2>
<form action="add.php" method="POST" class="container" >
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <label for="full_name"  class="form-label">Full Name</label>
                <input type="text" required  name="full_name" class="form-control" id="full_name">
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input type="number" required class="form-control" name="age" id="age">
            </div>
        </div>
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="phone" required class="form-control" name="phone" id="phone">
            </div>
        </div>
        <div class="col-12" >
            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select name="gender" required id="gender" class="form-control">
        <option value="male">male</option>
        <option value="female">female</option>
    </select>        
            </div>
        </div>
            </div>
            <button type="submit" class="btn btn-info mx-auto d-block">create</button>

</form>
<?php
include_once '../../layout/footer.php';
?>  