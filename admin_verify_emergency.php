<?php
include('connect.php');
date_default_timezone_set('Asia/Manila');

if (isset($_GET['id'])) {
    $resEmergencyID = $_GET['id'];

    // 1️⃣ Get the resident emergency details
    $getQuery = "SELECT * FROM tbl_res_emergency WHERE Emergency_ID = ?";
    $stmt = $connectDB->prepare($getQuery);
    $stmt->bind_param("i", $resEmergencyID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Extract data from resident emergency
        $date = $row['Date'];
        $location = $row['Emergency_Location'];
        $type = $row['Emergency_Type'];
        $description = $row['Emergency_Description'];
        $status = "Ongoing";
        $photo = $row['photo'];

        // 2️⃣ Insert into tbl_emergency (main emergency list)
        $insertQuery = "INSERT INTO tbl_emergency 
            (Emergency_Location, Emergency_Type, Emergency_Description, Date, Emergency_Status, photo)
            VALUES (?, ?, ?, ?, ?, ?)";
        $insertStmt = $connectDB->prepare($insertQuery);
        $insertStmt->bind_param("ssssss", $location, $type, $description, $date, $status, $photo);

        if ($insertStmt->execute()) {

            // 3️⃣ Insert notification BEFORE deleting from tbl_res_emergency
            $notifType = $type; // or 'Emergency Verified' if you want a static type
            $notifDetail =  $notifType." at -". $location;
            $notifDate = date("F j, Y - g:i a"); // example: October 5, 2025 - 1:20 am

            $notifQuery = "INSERT INTO tbl_notification (Notf_Type, Notf_Detail, Notf_Date)
                           VALUES (?, ?, ?)";
            $notifStmt = $connectDB->prepare($notifQuery);
            $notifStmt->bind_param("sss", $notifType, $notifDetail, $notifDate);
            $notifStmt->execute();
            $notifStmt->close();

            // 4️⃣ Delete verified record from tbl_res_emergency
            $deleteQuery = "DELETE FROM tbl_res_emergency WHERE Emergency_ID = ?";
            $deleteStmt = $connectDB->prepare($deleteQuery);
            $deleteStmt->bind_param("i", $resEmergencyID);
            $deleteStmt->execute();
            $deleteStmt->close();

            // 5️⃣ Success message
            echo "<script>
                    alert('Emergency successfully verified and moved to main emergency list.');
                    window.location.href='admin_res_emergency_list.php';
                  </script>";
        } else {
            echo "Error inserting into tbl_emergency: " . $insertStmt->error;
        }

        $insertStmt->close();
    } else {
        echo "Emergency record not found.";
    }

    $stmt->close();
    $connectDB->close();
} else {
    echo "Invalid request.";
}
?>
