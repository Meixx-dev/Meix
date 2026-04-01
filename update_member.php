<?php
include("connect.php");

$id = $_POST['id'];

$stmt = $connectDB->prepare("
UPDATE tbl_family_members
SET firstname=?, lastname=?, role_in_family=?, sex=?, age=?, phone=?
WHERE id=?
");

$stmt->bind_param("ssssisi",
    $_POST['firstname'],
    $_POST['lastname'],
    $_POST['role'],
    $_POST['sex'],
    $_POST['age'],
    $_POST['phone'],
    $id
);

$stmt->execute();

/* Get the head ID to return safely */
$head = $connectDB->query(
"SELECT head_id FROM tbl_family_members WHERE id=$id"
)->fetch_assoc();

header("Location: admin_edit_residence.php?id=".$head['head_id']);
