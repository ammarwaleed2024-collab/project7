<?php
include_once '../../connect/code.php';
include_once '../../layout/header.php';
include_once '../../layout/navbar.php';
$select_student="SELECT*FROM students";

?>


    <h1>students</h1>
    <a href="add.php" class="btn btn-info float-end">add student</a>
    <table class="table table-info table-hover">
        <thead>
            <tr>
                <th>id</th>
                <th>full name</th>
                <th>age</th>
                <th>phone</th>
                <th>gender</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student) : ?>
            <tr>
            <td><?=$student['id']?></td>
            <td><?=$student['full_name']?></td>
            <td><?=$student['age']?></td>
            <td><?=$student['phone']?></td>
            <td><?=$student['gender']?></td>
            </tr>
            <?php endforeach;?>
        </tbody>
</table>
<?php
   include_once '../../layout/footer.php';
?>