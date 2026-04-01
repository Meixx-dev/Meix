<?php
include('db_connect.php'); // your DB connection

$head_id = isset($_GET['head_id']) ? (int)$_GET['head_id'] : 0;
if($head_id <= 0){
    echo 'No members';
    exit;
}

$result = $connectDB->query("SELECT firstname, lastname, age, role_in_family FROM tbl_family_members WHERE head_id={$head_id}");
$members = [];
while($row = $result->fetch_assoc()){
    $members[] = $row;
}

if(empty($members)){
    echo 'No family members';
} else {
    echo '<table class="table table-sm table-bordered mb-0"><thead><tr><th>First Name</th><th>Last Name</th><th>Age</th><th>Role</th></tr></thead><tbody>';
    foreach($members as $m){
        echo '<tr><td>'.$m['firstname'].'</td><td>'.$m['lastname'].'</td><td>'.$m['age'].'</td><td>'.$m['role_in_family'].'</td></tr>';
    }
    echo '</tbody></table>';
}
?>
