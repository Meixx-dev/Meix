<?php
include("connect.php");

$id = $_POST['id'];

$stmt = $connectDB->prepare("
UPDATE tbl_users
SET firstname=?, lastname=?, Phone=?, sex=?, age=?, birth=?,
street=?, house_number=?, purok=?
WHERE id=?
");

$stmt->bind_param("ssssissssi",
    $_POST['firstname'],
    $_POST['lastname'],
    $_POST['Phone'],
    $_POST['sex'],
    $_POST['age'],
    $_POST['birth'],
    $_POST['street'],
    $_POST['house_number'],
    $_POST['purok'],
    $id
);

$stmt->execute();

header("Location: admin_edit_residence.php?id=$id");
