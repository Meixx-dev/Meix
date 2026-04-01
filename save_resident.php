<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "db_mms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO tbl_users (
    firstname, middlename, lastname, street, purok,
    mother_name, mother_citizenship, mother_religion, mother_occupation, mother_age, mother_residence,
    father_name, father_citizenship, father_religion, father_occupation, father_age, father_residence,
    marriage_date, marriage_place, registry_no, date_registered, registrar_name,
    age, sex, birth, birthplace, birth_order, citizenship, religion, employment,
    barangay, city, province, email, Phone, password, user_type, active_status
) VALUES (?,?,?,?,?,
          ?,?,?,?,?,?,
          ?,?,?,?,?,?,
          ?,?,?,?,?,
          ?,?,?,?,?,?,?,?,
          ?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssss" .  // firstname - purok
    "ssssis" . // mother fields
    "ssssis" . // father fields
    "sssss" .  // marriage & registrar
    "issssss" .// age - employment
    "sssssss" .// barangay - password
    "is",      // user_type, active_status
    $_POST['firstname'],
    $_POST['middlename'],
    $_POST['lastname'],
    $_POST['street'],
    $_POST['purok'],

    $_POST['mother_name'],
    $_POST['mother_citizenship'],
    $_POST['mother_religion'],
    $_POST['mother_occupation'],
    $_POST['mother_age'],
    $_POST['mother_residence'],

    $_POST['father_name'],
    $_POST['father_citizenship'],
    $_POST['father_religion'],
    $_POST['father_occupation'],
    $_POST['father_age'],
    $_POST['father_residence'],

    $_POST['marriage_date'],
    $_POST['marriage_place'],
    $_POST['registry_no'],
    $_POST['date_registered'],
    $_POST['registrar_name'],

    $_POST['age'],
    $_POST['sex'],
    $_POST['birth'],
    $_POST['birthplace'],
    $_POST['birth_order'],
    $_POST['citizenship'],
    $_POST['religion'],
    $_POST['employment'],

    $_POST['barangay'],
    $_POST['city'],
    $_POST['province'],
    $_POST['email'],
    $_POST['Phone'],
    $hashedPassword,
    $_POST['user_type'],
    $_POST['active_status']
);

if ($stmt->execute()) {
    // Redirect to login.php with success message
    header("Location: add_residence.php?e=Registration successful!");
    exit();
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
