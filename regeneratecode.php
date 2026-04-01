<?php
include("connect.php");

if(isset($_POST['head_id'])){
    $head_id = intval($_POST['head_id']);

    // Generate new code
  function genRanNum($length) {
    $result = '';
    for($i = 0; $i < $length; $i++) {
        $result .= mt_rand(0, 9); 
    }
    return $result;
}

// Generate a res_passcode starting with 2 and 5 random digits (example)
$new_code = 'MC'. genRanNum(12);

    $stmt = $connectDB->prepare("UPDATE tbl_users SET res_passcode=? WHERE id=?");
    $stmt->bind_param("si",$new_code,$head_id);

    if($stmt->execute()){
        echo $new_code; // just plain text
    } else {
        echo "Error updating database";
    }

} else {
    echo "No head_id provided";
}
