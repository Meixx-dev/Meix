<?php
// save_bhw.php

// ================= DATABASE CONNECTION =================
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_mms";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// ================= UPLOAD FOLDER =================
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// ================= HELPERS =================
function clean($data) {
    return htmlspecialchars(trim($data));
}

function genRanNum($length) {
    $result = '';
    for ($i = 0; $i < $length; $i++) {
        $result .= mt_rand(0, 9);
    }
    return $result;
}

function saveBase64Image($base64, $folder) {
    if(empty($base64)) return '';

    if(!preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) return '';

    $data = substr($base64, strpos($base64, ',') + 1);
    $data = base64_decode($data);
    if($data === false) return '';

    $ext = strtolower($type[1]);
    $filename = uniqid('img_') . '.' . $ext;

    if(file_put_contents($folder . $filename, $data) === false) return '';

    return 'uploads/' . $filename;
}

// ================= START TRANSACTION =================
$mysqli->begin_transaction();

try {

    // ================= HEAD OF FAMILY DATA =================
    $head_firstname     = clean($_POST['head_firstname']);
    $head_middlename    = clean($_POST['head_middlename']);
    $head_lastname      = clean($_POST['head_lastname']);
    $head_age           = intval($_POST['head_age']);
    $head_birthdate    = $_POST['head_birthdate'];
    $head_street        = clean($_POST['head_street']);
    $head_house_number = clean($_POST['head_house#']);   // field name maintained
    $head_purok         = clean($_POST['purok']);
    $head_sex           = clean($_POST['head_sex']);
    $head_phone         = clean($_POST['head_phone']);
    $head_email         = !empty($_POST['head_email']) ? clean($_POST['head_email']) : null;
    $head_password     = password_hash($_POST['head_password'], PASSWORD_DEFAULT);
    $head_role          = clean($_POST['head_role']);

    // ================= DUPLICATE EMAIL / PHONE CHECK =================
    $check = $mysqli->prepare("
        SELECT id, email, phone
        FROM tbl_users
        WHERE email = ? OR phone = ?
    ");
    $check->bind_param("ss", $head_email, $head_phone);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {

        $msg = "Duplicate entry detected: ";

        while ($row = $res->fetch_assoc()) {

            if (!empty($head_email) && $row['email'] === $head_email) {
                $msg .= "Email already exists. ";
            }

            if ($row['phone'] === $head_phone) {
                $msg .= "Phone number already exists.";
            }
        }

        $mysqli->rollback();
        header("Location: add_bhw.php?e=" . urlencode(trim($msg)));
        exit;
    }

    $check->close();

    // ================= SAVE HEAD PHOTO =================
    $head_photo = saveBase64Image($_POST['head_photo'] ?? '', $uploadDir);

    if (empty($head_photo)) {
        throw new Exception("Please capture the photo before submitting.");
    }

    // ================= HOUSEHOLD ID =================
    $purok_code    = strtoupper(substr($head_purok, 0, 4));
    $house_no_code = 'H' . $head_house_number;
    $household_id = $purok_code . '-' . $house_no_code . '-HHB';

    // ================= PASSCODE =================
    $res_passcode = 'MC' . genRanNum(12);

    // ================= INSERT HEAD USER =================
    $stmt = $mysqli->prepare("
        INSERT INTO tbl_users
        (
            household_id,
            res_passcode,
            firstname,
            middlename,
            lastname,
            age,
            sex,
            birth,
            street,
            house_number,
            purok,
            email,
            photo,
            phone,
            password,
            user_type,
            active_status,
            role_in_family
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 3, 'Active', ?
        )
    ");

    $stmt->bind_param(
        "sssssissssssssss",
        $household_id,
        $res_passcode,
        $head_firstname,
        $head_middlename,
        $head_lastname,
        $head_age,
        $head_sex,
        $head_birthdate,
        $head_street,
        $head_house_number,
        $head_purok,
        $head_email,
        $head_photo,
        $head_phone,
        $head_password,
        $head_role
    );

    $stmt->execute();
    $head_id = $stmt->insert_id;
    $stmt->close();

    // ================= FAMILY MEMBERS =================
    if (!empty($_POST['member_firstname']) && is_array($_POST['member_firstname'])) {

        foreach ($_POST['member_firstname'] as $i => $val) {

            $m_firstname  = clean($val);
            $m_middlename = clean($_POST['member_middlename'][$i] ?? "");
            $m_lastname   = clean($_POST['member_lastname'][$i]);
            $m_age        = intval($_POST['member_age'][$i]);
            $m_birth      = $_POST['member_birthdate'][$i];
            $m_sex        = clean($_POST['member_sex'][$i]);
            $m_phone      = clean($_POST['member_phone'][$i]);
            $m_role       = clean($_POST['member_role'][$i]);

            $m_photo   = saveBase64Image($_POST['member_photo'][$i] ?? '', $uploadDir);
            $m_address = $head_street . " " . $head_house_number . " " . $head_purok;

            $stmt = $mysqli->prepare("
                INSERT INTO tbl_family_members
                (
                    head_id,
                    firstname,
                    middlename,
                    lastname,
                    age,
                    sex,
                    birth,
                    address,
                    phone,
                    role_in_family,
                    photo
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "isssissssss",
                $head_id,
                $m_firstname,
                $m_middlename,
                $m_lastname,
                $m_age,
                $m_sex,
                $m_birth,
                $m_address,
                $m_phone,
                $m_role,
                $m_photo
            );

            $stmt->execute();
            $stmt->close();
        }
    }

    // ================= COMMIT =================
    $mysqli->commit();

    // ================= SUCCESS REDIRECT =================
    header("Location: add_bhw.php?passcode=" . urlencode($res_passcode));
    exit;

} catch (Exception $e) {

    $mysqli->rollback();

    header("Location: add_bhw.php?error=" . urlencode($e->getMessage()));
    exit;
}
