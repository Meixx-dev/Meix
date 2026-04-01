<?php
ob_start();
session_start();
include('db_connect.php'); // your mysqli connection as $conn

// --- SESSION CHECKS ---
$session_id = $_SESSION['session_ID'] ?? null;
$session_type = $_SESSION['session_type'] ?? null;
$session_purok = $_SESSION['session_purok'] ?? null;
$session_name = $_SESSION['session_Name'] ?? null;
$session_status = $_SESSION['session_Status'] ?? null;

if (!$session_id) {
    header("Location: login.php?e=Please login");
    exit;
}
if ($session_type != '3') {
    header("location:login.php?e=Restricted Area");
    exit;
}
if ($session_status != 'Active') {
    header("location:login.php?e=Wait for your account to verify by the admin");
    exit;
}

// --- HELPER FUNCTIONS ---
function clean($data) {
    return is_array($data) ? $data : htmlspecialchars(trim($data));
}

function calculateAge($dob) {
    if (empty($dob)) return null;
    try {
        $birth = new DateTime($dob);
        $today = new DateTime();
        return $today->diff($birth)->y;
    } catch (Exception $e) {
        return null;
    }
}

function genRanNum($length) {
    $res = '';
    for ($i=0; $i<$length; $i++) $res .= mt_rand(0,9);
    return $res;
}

function saveUploadedFile($fileInfo, $index=null, $uploadDir) {
    if (empty($fileInfo) || !isset($fileInfo['tmp_name'])) return null;

    // Single file input
    if (!is_array($fileInfo['tmp_name'])) {
        if ($fileInfo['tmp_name'] && is_uploaded_file($fileInfo['tmp_name'])) {
            $ext = pathinfo($fileInfo['name'], PATHINFO_EXTENSION);
            $fname = uniqid('img_').'.'.$ext;
            $target = $uploadDir . $fname;
            if (move_uploaded_file($fileInfo['tmp_name'], $target)) return 'uploads/'.$fname;
        }
        return null;
    }

    // Multiple files input
    if ($index === null) return null;
    if (empty($fileInfo['tmp_name'][$index]) || !is_uploaded_file($fileInfo['tmp_name'][$index])) return null;
    $ext = pathinfo($fileInfo['name'][$index], PATHINFO_EXTENSION);
    $fname = uniqid('img_').'.'.$ext;
    $target = $uploadDir . $fname;
    if (move_uploaded_file($fileInfo['tmp_name'][$index], $target)) return 'uploads/'.$fname;
    return null;
}

// --- CREATE UPLOADS DIRECTORY ---
$uploadDir = __DIR__."/uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// --- START TRANSACTION ---
$conn->begin_transaction();

try {
    // --- HOUSEHOLD ID & HOUSE NUMBER ---
    $purok_for_house = clean($_POST['head_purok'][0] ?? $session_purok);
    $stmtHouse = $conn->prepare("SELECT MAX(CAST(house_number AS UNSIGNED)) AS max_house FROM tbl_users WHERE purok=?");
    $stmtHouse->bind_param("s", $purok_for_house);
    $stmtHouse->execute();
    $resHouse = $stmtHouse->get_result()->fetch_assoc();
    $nextHouseNumber = isset($resHouse['max_house']) && $resHouse['max_house'] !== null ? ((int)$resHouse['max_house']+1) : 1;
    $stmtHouse->close();

    $purok_code = strtoupper(substr(preg_replace('/\s+/', '', $purok_for_house ?: 'UNK'),0,4));
    $hhb_suffix = '-HHB';
    $res_passcode = 'MC'.genRanNum(12);

    // Use first house number as base for repeating pattern (safe default)
    $firstNumber = !empty($nextHouseNumber) ? (string)$nextHouseNumber : '1';

    // --- PROCESS HEADS OF FAMILY ---
    $heads_first = $_POST['head_firstname'] ?? [];
    $heads_middle = $_POST['head_middlename'] ?? [];
    $heads_last = $_POST['head_lastname'] ?? [];
    $heads_birth = $_POST['head_birthdate'] ?? [];
    $heads_sex = $_POST['head_sex'] ?? [];
    $heads_street = $_POST['head_street'] ?? [];
    $heads_purok = $_POST['head_purok'] ?? [];
    $heads_email = $_POST['head_email'] ?? [];
    $heads_phone = $_POST['head_phone'] ?? [];
    $heads_password = $_POST['head_password'] ?? [];
    $heads_role = $_POST['head_role'] ?? [];

    if(count($heads_first) < 1) throw new Exception("At least one head of family is required.");

    $head_ids = []; // map head index to inserted head_id

    $stmtHead = $conn->prepare("
        INSERT INTO tbl_users
        (household_id,res_passcode,firstname,middlename,lastname,age,sex,birth,street,house_number,purok,email,photo,Phone,password,user_type,active_status,role_in_family)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    if(!$stmtHead) throw new Exception("Prepare failed (head insert): ".$conn->error);

    $user_type = 2;
    $active_status = 'Active';

    for($i=0;$i<count($heads_first);$i++){
        // --- UPDATED HOUSEHOLD ID GENERATION ---
        $houseNumberRepeated = str_repeat($firstNumber, $i + 1); // H3, H33, H333
        $household_id = $purok_code . '-H' . $houseNumberRepeated . $hhb_suffix;

        if(empty($household_id)) throw new Exception("Household ID is empty at index $i");

        $hf = clean($heads_first[$i] ?? '');
        $hm = clean($heads_middle[$i] ?? '');
        $hl = clean($heads_last[$i] ?? '');
        $hb = $heads_birth[$i] ?? null;
        $ha = calculateAge($hb);
        $hs = clean($heads_sex[$i] ?? '');
        $hs_street = clean($heads_street[$i] ?? '');
        $hpurok = clean($heads_purok[$i] ?? $purok_for_house);
        $he = !empty($heads_email[$i]) ? clean($heads_email[$i]) : null;
        $hp = !empty($heads_phone[$i]) ? clean($heads_phone[$i]) : null;
        $hpassword = !empty($heads_password[$i]) ? password_hash($heads_password[$i],PASSWORD_DEFAULT) : null;
        $hrole = clean($heads_role[$i] ?? 'Head of Family');
        $hphoto = saveUploadedFile($_FILES['head_photo'] ?? null, $i, $uploadDir);

        $stmtHead->bind_param(
            "sssssisssissssssss",
            $household_id,
            $res_passcode,
            $hf,
            $hm,
            $hl,
            $ha,
            $hs,
            $hb,
            $hs_street,
            $nextHouseNumber,
            $hpurok,
            $he,
            $hphoto,
            $hp,
            $hpassword,
            $user_type,
            $active_status,
            $hrole
        );

        if(!$stmtHead->execute()) throw new Exception("Head insert failed: ".$stmtHead->error);

        $head_ids[$i] = $stmtHead->insert_id;
    }
    $stmtHead->close();

    // --- PROCESS MEMBERS ---
    if(!empty($_POST['member_firstname'])){
        $m_first = $_POST['member_firstname'] ?? [];
        $m_middle = $_POST['member_middlename'] ?? [];
        $m_last = $_POST['member_lastname'] ?? [];
        $m_birth = $_POST['member_birthdate'] ?? [];
        $m_role = $_POST['member_role'] ?? [];
        $m_phone = $_POST['member_phone'] ?? [];
        $m_sex = $_POST['member_sex'] ?? [];
        $m_purok = $_POST['member_purok'] ?? [];
        $m_house = $_POST['member_house'] ?? [];
        $m_street = $_POST['member_street'] ?? [];
        $m_head_index = $_POST['member_head_index'] ?? [];

        $stmtM = $conn->prepare("
            INSERT INTO tbl_family_members
            (head_id, household_id, firstname, middlename, lastname, age, sex, birth, address, phone, role_in_family, photo)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        if(!$stmtM) throw new Exception("Prepare failed (member insert): ".$conn->error);

        for($m=0;$m<count($m_first);$m++){
            $mf = clean($m_first[$m] ?? '');
            $mm = clean($m_middle[$m] ?? '');
            $ml = clean($m_last[$m] ?? '');
            $mb = $m_birth[$m] ?? null;
            $ma = calculateAge($mb);
            $ms = clean($m_sex[$m] ?? '');
            $mphone = !empty($m_phone[$m]) ? clean($m_phone[$m]) : null;
            $mrole = clean($m_role[$m] ?? '');
            $mstreet = clean($m_street[$m] ?? '');
            $mhouse = clean($m_house[$m] ?? $nextHouseNumber);
            $mpurok = clean($m_purok[$m] ?? $purok_for_house);
            $m_address = trim($mstreet.' '.$mhouse.' '.$mpurok);

            $headIndex = isset($m_head_index[$m]) ? intval($m_head_index[$m]) : 0;
            $this_head_id = $head_ids[$headIndex] ?? $head_ids[0];

            $mphoto = saveUploadedFile($_FILES['member_photo'] ?? null, $m, $uploadDir);

            $stmtM->bind_param(
                "issssissssss",
                $this_head_id,
                $household_id,
                $mf,
                $mm,
                $ml,
                $ma,
                $ms,
                $mb,
                $m_address,
                $mphone,
                $mrole,
                $mphoto
            );

            if(!$stmtM->execute()) throw new Exception("Member insert failed (index {$m}): ".$stmtM->error);
        }
        $stmtM->close();
    }

    // --- COMMIT ---
    $conn->commit();
    header("Location: add_residence.php?passcode=".urlencode($res_passcode));
    exit;

}catch(Exception $e){
    $conn->rollback();

    // Save all submitted form data so it won't disappear
    $_SESSION['old_input'] = $_POST;

    echo '
    <div class="error-wrapper d-flex justify-content-center align-items-center">
        <div class="error-card shadow-lg">
            <div class="error-header">
                <i class="fas fa-triangle-exclamation"></i>
                <span>Error Saving Residence</span>
            </div>

            <div class="error-body">
                <p class="msg-title">We encountered an issue while processing your request.</p>

                <div class="error-box">
                    '.htmlspecialchars($e->getMessage()).'
                </div>

                <div class="btn-container">
                    <a href="register_resident.php?error=1" class="btn-return">
                        <i class="fas fa-arrow-left"></i> Return to Form
                    </a>
                </div>
            </div>
        </div>
    </div>

    
       <style>
   body {
    background: #f0f2f5;
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* FULL CENTERING */
.error-wrapper {
    width: 100%;
    min-height: 100vh;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    box-sizing: border-box;
}

.error-card {
    background: #ffffff;
    width: 100%;
    max-width: 520px;
    border-radius: 14px;
    overflow: hidden;
    animation: fadeIn 0.3s ease-out;
    box-sizing: border-box;
}

.error-header {
    background: #c0392b;
    color: #fff;
    padding: 18px 22px;
    font-size: 19px;
    display: flex;
    align-items: center;
    font-weight: 600;
    gap: 10px;
    flex-wrap: wrap; /* wrap icon & text on tiny screens */
}

.error-body {
    padding: 25px 30px;
}

.msg-title {
    font-size: 16px;
    margin-bottom: 15px;
    color: #333;
    word-break: break-word;
}

.error-box {
    padding: 15px;
    background: #fdf1f0;
    border-left: 4px solid #c0392b;
    border-radius: 6px;
    font-size: 14px;
    color: #7a1c12;
    margin-bottom: 20px;
    word-break: break-word;
}

.btn-container {
    text-align: center; /* center buttons on mobile */
}

.btn-return {
    background: #2c3e50;
    color: #fff;
    padding: 10px 18px;
    font-size: 14px;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.2s;
    display: inline-block;
    margin-top: 10px;
}

.btn-return:hover {
    background: #1a252f;
}

/* MOBILE RESPONSIVE */
@media (max-width: 576px) {
    .error-card {
        margin: 0 10px;
    }
    .error-body {
        padding: 20px;
    }
    .error-header {
        padding: 16px;
        font-size: 17px;
        justify-content: center; /* center icon + text */
    }
    .btn-container {
        text-align: center;
    }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
    </style>';

    exit();
}

?>
