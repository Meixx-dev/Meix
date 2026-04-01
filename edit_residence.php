<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];
	 
    if($session_type != '3'){
       header("location:login.php?e=Restricted Area");  
    }
    if($session_status != 'Active'){
        header("location:login.php?e= Your account status is inactive");  
     }
    ?>

<?php include ('header.php'); ?>
<body>
   <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">

            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="index3.php"><img src="images/MANDA-cares.png" alt="Logo"></a>
                <a class="navbar-brand hidden" href="index3.php"><img src="images/MANDAcares.png" alt="Logo"></a>
            </div>
           
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="index3.php"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <h3 class="menu-title">MandaCares</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Residence Account</a>
                        <ul class="sub-menu children dropdown-menu">
                             <li><i class="fa fa-puzzle-piece"></i><a href="add_residence.php">Add Residence</a></li>
                              <li><i class="fa fa-puzzle-piece"></i><a href="residence_information.php">Residence Information</a></li>                                                  
                        </ul>
                    </li>
                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside><!-- /#left-panel -->

    <!-- Left Panel -->

    <!-- Right Panel -->

    <div id="right-panel" class="right-panel">

        <!-- Header-->
        <header id="header" class="header">

            <div class="header-menu">

                <div class="col-sm-7">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                    <div class="header-left">
                    

                      
                    </div>
                </div>

                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
                        </a>

                        <div class="user-menu dropdown-menu">
                            <a class="nav-link" href="#"><i class="fa fa-user"></i> My Profile</a>

                            <a class="nav-link" href="#"><i class="fa fa-user"></i> Notifications <span class="count">13</span></a>

                            <a class="nav-link" href="#"><i class="fa fa-cog"></i> Settings</a>

                            <a class="nav-link" href="login.php"><i class="fa fa-power-off"></i> Logout</a>
                        </div>
                    </div>

                    

                </div>
            </div>

        </header><!-- /header -->
        <!-- Header-->

        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Residence Information</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li class="active">Welcome, <?php echo $session_name; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">

            <div class="col-sm-12">
            <?php
  $e = isset($_GET['e']) ? htmlspecialchars($_GET['e']) : '';
  if (!empty($e)):  // Only show the alert if there's a message
?>
<div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
    <span class="badge badge-pill badge-success">Success</span> <?php echo $e; ?>
    <button type="button" class="close" onclick="closeAlert()" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>
            </div>
            <!--/.col-->
<div class="row">
  <?php
include("connect.php");
date_default_timezone_set('Asia/Manila');

// Validate ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: bhw_list.php?msg=Missing ID");
    exit();
}

$User_ID = intval($_GET['id']);

// Fetch record
$query = "SELECT * FROM tbl_users WHERE id = ?";
$stmt = $connectDB->prepare($query);
$stmt->bind_param("i", $User_ID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: bhw_list.php?msg=Record not found");
    exit();
}

$row = $result->fetch_assoc();

// Update logic
if (isset($_POST['update_bhw'])) {
    $fields = [
        'firstname', 'middlename', 'lastname', 'age', 'sex', 'birth', 'birthplace', 'birth_order',
        'citizenship', 'religion', 'employment', 'street', 'purok', 'barangay', 'city', 'province',
        'mother_name', 'mother_citizenship', 'mother_religion', 'mother_occupation', 'mother_age', 'mother_residence',
        'father_name', 'father_citizenship', 'father_religion', 'father_occupation', 'father_age', 'father_residence',
        'marriage_date', 'marriage_place', 'registry_no', 'date_registered', 'registrar_name',
        'email', 'Phone', 'password'
    ];

    $data = [];
    foreach ($fields as $f) {
        $data[$f] = $_POST[$f] ?? '';
    }

    // Optional: Hash password if changed
    if (!empty($data['password'])) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    } else {
        $data['password'] = $row['password'];
    }

    // Prepare update query dynamically
    $update = "UPDATE tbl_users SET 
        firstname=?, middlename=?, lastname=?, age=?, sex=?, birth=?, birthplace=?, birth_order=?, 
        citizenship=?, religion=?, employment=?, street=?, purok=?, barangay=?, city=?, province=?,
        mother_name=?, mother_citizenship=?, mother_religion=?, mother_occupation=?, mother_age=?, mother_residence=?,
        father_name=?, father_citizenship=?, father_religion=?, father_occupation=?, father_age=?, father_residence=?,
        marriage_date=?, marriage_place=?, registry_no=?, date_registered=?, registrar_name=?,
        email=?, Phone=?, password=? 
        WHERE id=?";
    
    $stmt2 = $connectDB->prepare($update);
    $stmt2->bind_param(
        "ssssssssssssssssssssssssssssssssssssi",
        $data['firstname'], $data['middlename'], $data['lastname'], $data['age'], $data['sex'],
        $data['birth'], $data['birthplace'], $data['birth_order'], $data['citizenship'], $data['religion'],
        $data['employment'], $data['street'], $data['purok'], $data['barangay'], $data['city'], $data['province'],
        $data['mother_name'], $data['mother_citizenship'], $data['mother_religion'], $data['mother_occupation'], $data['mother_age'], $data['mother_residence'],
        $data['father_name'], $data['father_citizenship'], $data['father_religion'], $data['father_occupation'], $data['father_age'], $data['father_residence'],
        $data['marriage_date'], $data['marriage_place'], $data['registry_no'], $data['date_registered'], $data['registrar_name'],
        $data['email'], $data['Phone'], $data['password'], $User_ID
    );

   if ($stmt2->execute()) {
    // Redirect to the view page with a success message
    $msg = urlencode("Successfully edit a user Information");
    header("Location: admin_view_residence.php?id=$User_ID&e=$msg");
    exit();
} else {
    $error = "Error updating record: " . $stmt2->error;
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit BHW</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body { font-family: "Times New Roman", serif; background: #f9f9f9; }
    .container { width: 85%; margin: 20px auto; background: #fff; padding: 25px; border: 1px solid #000; }
    h2 { text-align: center; text-transform: uppercase; margin-bottom: 20px; }
    h3 { margin-top: 25px; text-decoration: underline; font-size: 16px; }
    .form-row { display: flex; gap: 20px; margin-top: 10px; }
    .form-group { flex: 1; }
    label { font-weight: bold; font-size: 14px; display: block; margin-bottom: 5px; }
    input, select { width: 100%; padding: 6px; font-size: 14px; border: 1px solid #000; border-radius: 2px; }
    .btn-submit { display: block; margin: 30px auto; background: #000; color: #fff; padding: 10px 25px; border: none; cursor: pointer; font-size: 16px; }
    .btn-submit:hover { background: #444; }
    .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #007bff; font-weight: bold; }
    .alert { background: #ffecec; color: #c00; padding: 10px; margin-bottom: 15px; border: 1px solid #c00; }
</style>
</head>
<body>
<div class="container">
    <a href="residence_information.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Resident List</a>
    <h2>Edit Barangay Resident Worker</h2>

    <?php if (isset($error)) echo "<div class='alert'>$error</div>"; ?>

    <form method="POST">
        <!-- PERSONAL INFO -->
        <h3>I. Personal Information</h3>
        <div class="form-row">
            <div class="form-group"><label>First Name:</label><input type="text" name="firstname" value="<?php echo $row['firstname']; ?>" required></div>
            <div class="form-group"><label>Middle Name:</label><input type="text" name="middlename" value="<?php echo $row['middlename']; ?>"></div>
            <div class="form-group"><label>Last Name:</label><input type="text" name="lastname" value="<?php echo $row['lastname']; ?>" required></div>
        </div>

        <div class="form-row">
            <div class="form-group"><label>Age:</label><input type="number" name="age" value="<?php echo $row['age']; ?>" required></div>
            <div class="form-group"><label>Sex:</label>
                <select name="sex" required>
                    <option value="Male" <?php if($row['sex']=="Male") echo "selected"; ?>>Male</option>
                    <option value="Female" <?php if($row['sex']=="Female") echo "selected"; ?>>Female</option>
                </select>
            </div>
            <div class="form-group"><label>Date of Birth:</label><input type="date" name="birth" value="<?php echo $row['birth']; ?>" required></div>
        </div>

        <div class="form-row">
            <div class="form-group"><label>Birthplace:</label><input type="text" name="birthplace" value="<?php echo $row['birthplace']; ?>"></div>
            <div class="form-group"><label>Birth Order:</label><input type="number" name="birth_order" value="<?php echo $row['birth_order']; ?>"></div>
        </div>

        <div class="form-row">
            <div class="form-group"><label>Citizenship:</label><input type="text" name="citizenship" value="<?php echo $row['citizenship']; ?>"></div>
            <div class="form-group"><label>Religion:</label><input type="text" name="religion" value="<?php echo $row['religion']; ?>"></div>
            <div class="form-group"><label>Employment:</label><input type="text" name="employment" value="<?php echo $row['employment']; ?>"></div>
        </div>

        <!-- ADDRESS -->
        <h3>II. Address</h3>
        <div class="form-row">
            <div class="form-group"><label>Street:</label><input type="text" name="street" value="<?php echo $row['street']; ?>"></div>
            <div class="form-group"><label>Purok:</label><input type="text" name="purok" value="<?php echo $row['purok']; ?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Barangay:</label><input type="text" name="barangay" value="<?php echo $row['barangay']; ?>"></div>
            <div class="form-group"><label>City:</label><input type="text" name="city" value="<?php echo $row['city']; ?>"></div>
            <div class="form-group"><label>Province:</label><input type="text" name="province" value="<?php echo $row['province']; ?>"></div>
        </div>

        <!-- PARENTS -->
        <h3>III. Parents' Information</h3>
        <div class="form-row">
            <div class="form-group"><label>Mother's Name:</label><input type="text" name="mother_name" value="<?php echo $row['mother_name']; ?>"></div>
            <div class="form-group"><label>Mother Citizenship:</label><input type="text" name="mother_citizenship" value="<?php echo $row['mother_citizenship']; ?>"></div>
            <div class="form-group"><label>Mother Religion:</label><input type="text" name="mother_religion" value="<?php echo $row['mother_religion']; ?>"></div>
        </div>

        <div class="form-row">
            <div class="form-group"><label>Mother Occupation:</label><input type="text" name="mother_occupation" value="<?php echo $row['mother_occupation']; ?>"></div>
            <div class="form-group"><label>Mother Age:</label><input type="number" name="mother_age" value="<?php echo $row['mother_age']; ?>"></div>
            <div class="form-group"><label>Mother Residence:</label><input type="text" name="mother_residence" value="<?php echo $row['mother_residence']; ?>"></div>
        </div>

        <div class="form-row">
            <div class="form-group"><label>Father's Name:</label><input type="text" name="father_name" value="<?php echo $row['father_name']; ?>"></div>
            <div class="form-group"><label>Father Citizenship:</label><input type="text" name="father_citizenship" value="<?php echo $row['father_citizenship']; ?>"></div>
            <div class="form-group"><label>Father Religion:</label><input type="text" name="father_religion" value="<?php echo $row['father_religion']; ?>"></div>
        </div>

        <div class="form-row">
            <div class="form-group"><label>Father Occupation:</label><input type="text" name="father_occupation" value="<?php echo $row['father_occupation']; ?>"></div>
            <div class="form-group"><label>Father Age:</label><input type="number" name="father_age" value="<?php echo $row['father_age']; ?>"></div>
            <div class="form-group"><label>Father Residence:</label><input type="text" name="father_residence" value="<?php echo $row['father_residence']; ?>"></div>
        </div>

        <!-- MARRIAGE -->
        <h3>IV. Marriage & Registration</h3>
        <div class="form-row">
            <div class="form-group"><label>Marriage Date:</label><input type="date" name="marriage_date" value="<?php echo $row['marriage_date']; ?>"></div>
            <div class="form-group"><label>Marriage Place:</label><input type="text" name="marriage_place" value="<?php echo $row['marriage_place']; ?>"></div>
            <div class="form-group"><label>Registry No:</label><input type="text" name="registry_no" value="<?php echo $row['registry_no']; ?>"></div>
        </div>

        <div class="form-row">
            <div class="form-group"><label>Date Registered:</label><input type="date" name="date_registered" value="<?php echo $row['date_registered']; ?>"></div>
            <div class="form-group"><label>Registrar Name:</label><input type="text" name="registrar_name" value="<?php echo $row['registrar_name']; ?>"></div>
        </div>

        <!-- ACCOUNT -->
        <h3>V. Account Information</h3>
        <div class="form-row">
            <div class="form-group"><label>Email:</label><input type="email" name="email" value="<?php echo $row['email']; ?>"></div>
            <div class="form-group"><label>Phone:</label><input type="text" name="Phone" value="<?php echo $row['Phone']; ?>"></div>
            <div class="form-group"><label>New Password (leave blank to keep old):</label><input type="password" name="password"></div>
        </div>

        <button type="submit" name="update_bhw" class="btn-submit">Update Record</button>
    </form>
</div>
</body>
</html>

</div>

        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <!-- Right Panel -->

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>


    <script src="vendors/chart.js/dist/Chart.bundle.min.js"></script>
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/widgets.js"></script>
    <script src="vendors/jqvmap/dist/jquery.vmap.min.js"></script>
    <script src="vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <script src="vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script src="vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="vendors/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    <script src="vendors/jszip/dist/jszip.min.js"></script>
    <script src="vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="vendors/pdfmake/build/vfs_fonts.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    <script src="assets/js/init-scripts/data-table/datatables-init.js"></script>
  
    <script>
        (function($) {
            "use strict";

            jQuery('#vmap').vectorMap({
                map: 'world_en',
                backgroundColor: null,
                color: '#ffffff',
                hoverOpacity: 0.7,
                selectedColor: '#1de9b6',
                enableZoom: true,
                showTooltip: true,
                values: sample_data,
                scaleColors: ['#1de9b6', '#03a9f5'],
                normalizeFunction: 'polynomial'
            });
        })(jQuery);
    </script>


<script>
  window.onload = function() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) {
      setTimeout(() => {
        alertBox.style.display = "none";
      }, 5000); // Auto hide after 5 seconds
    }
  };

  function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) {
      alertBox.style.display = "none";
    }
  }
</script>
<style>
    
      .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 350px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .form-container label {
      font-weight: bold;
      display: block;
      margin: 10px 0 5px;
    }

    .form-container input,
    .form-container select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .form-container input:focus,
    .form-container select:focus {
      border-color: #007bff;
      outline: none;
    }

    .form-container button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #007bff;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .form-container button:hover {
      background: #0056b3;
    }

    .form-container p {
      text-align: center;
      margin-top: 10px;
      font-size: 14px;
    }

    .form-container a {
      color: #007bff;
      text-decoration: none;
    }

    .form-container a:hover {
      text-decoration: underline;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggles = document.querySelectorAll(".status-icon");

    toggles.forEach(toggle => {
        toggle.addEventListener("click", function () {
            let userId = this.getAttribute("data-id");
            let currentStatus = this.getAttribute("data-status");
            let newStatus = (currentStatus === "Active") ? "Inactive" : "Active";

            if (!confirm(`Are you sure you want to set this user as ${newStatus}?`)) {
                return; // cancel action
            }

            fetch("toggle_status.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id=${userId}&status=${newStatus}`
            })
            .then(response => response.text())
            .then(data => {
                if (newStatus === "Active") {
                    this.innerHTML = '<i class="fas fa-toggle-on text-success fa-2x"></i>';
                } else {
                    this.innerHTML = '<i class="fas fa-toggle-off text-secondary fa-2x"></i>';
                }
                this.setAttribute("data-status", newStatus);
            })
            .catch(error => console.error("Error:", error));
        });
    });
});
</script>
</body>
</html>