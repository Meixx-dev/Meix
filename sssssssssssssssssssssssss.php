<?php
include("connect.php"); // adjust path to your DB connection

// Get mission ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: medical_mission_list.php?e=Invalid mission ID");
    exit();
}

$id = intval($_GET['id']);

// Fetch mission details
$stmt = $connectDB->prepare("SELECT * FROM tbl_medical_mission WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: medical_mission_list.php?e=Mission not found");
    exit();
}

$mission = $result->fetch_assoc();

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $status = $_POST['mission_status'];

    $update = $connectDB->prepare("UPDATE tbl_medical_mission SET mission_status = ? WHERE id = ?");
    $update->bind_param("si", $status, $id);

    if ($update->execute()) {
        header("Location: medical_mission_list.php?e=Mission status updated successfully");
        exit();
    } else {
        $error = "Error updating status: " . $update->error;
    }
}
?>


<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <strong>Edit Mission Status</strong>
    </div>
    <div class="card-body">

      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Mission Date</label>
          <input type="text" class="form-control" value="<?php echo date("F j, Y", strtotime($mission['mission_date'])); ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea class="form-control" rows="3" disabled><?php echo htmlspecialchars($mission['mission_description']); ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select class="form-select" name="mission_status" required>
            <option value="Upcoming" <?php if ($mission['mission_status'] == 'Upcoming') echo 'selected'; ?>>Upcoming</option>
            <option value="Ongoing" <?php if ($mission['mission_status'] == 'Ongoing') echo 'selected'; ?>>Ongoing</option>
            <option value="Completed" <?php if ($mission['mission_status'] == 'Completed') echo 'selected'; ?>>Completed</option>
          </select>
        </div>

        <button type="submit" name="update_status" class="btn btn-success">Update Status</button>
        <a href="medical_mission.php" class="btn btn-secondary">Back</a>
      </form>

    </div>
  </div>
</div>

</body>
</html>
