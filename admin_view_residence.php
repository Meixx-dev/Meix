<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];
	 
    if($session_type != '1'){
       header("location:login.php?e=Restricted Area");  
    }
    if($session_status != 'Active'){
        header("location:login.php?e= Wait for your account to verify by the admin");  
     }
    ?>

<?php include ('header.php'); ?>
<body>
     <?php include ('sidebar.php'); ?>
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
                        <h1>Resident Information</h1>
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
            <?php
if (!isset($_GET['id'])) {
    die("No Head ID provided.");
}
$head_id = intval($_GET['id']);

// FETCH HEAD OF FAMILY
$stmt = $connectDB->prepare("SELECT * FROM tbl_users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $head_id);
$stmt->execute();
$head_result = $stmt->get_result();

if ($head_result->num_rows == 0) {
    die("Invalid Head ID.");
}

$head = $head_result->fetch_assoc();

// FETCH FAMILY MEMBERS
$family_stmt = $connectDB->prepare("SELECT * FROM tbl_family_members WHERE head_id = ?");
$family_stmt->bind_param("i", $head_id);
$family_stmt->execute();
$family_res = $family_stmt->get_result();
?>


  

    <style>
        body { background: #f1f3f8; }
        .profile-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); }
        .profile-photo { width: 100%; max-width: 150px; height: auto; object-fit: cover; border-radius: 12px; border: 4px solid #dee2e6; }
        .header-tag { background: #007bff; color: white; padding: 6px 15px; border-radius: 30px; font-size: 14px; display: inline-block; margin-bottom: 10px; }
        .info-label { font-weight: 600; color: #555; }
        .member-card { border-radius: 15px; overflow: hidden; background: #fff; border: 1px solid #e0e0e0; transition: 0.2s; }
        .member-card:hover { transform: scale(1.02); box-shadow: 0px 4px 15px rgba(0,0,0,0.1); }
        .member-photo { width: 100%; height: auto; max-height: 200px; object-fit: cover; }
        .member-body { padding: 15px; }
        .btn-show, .btn-add-member { font-size: 16px; padding: 10px 22px; border-radius: 25px; margin: 5px; }
        .btn-show { background: #007bff; color: white; }
        .btn-add-member { background: #28a745; color: white; }

        /* Responsive adjustments */
        @media (max-width: 767px) {
            .profile-container { padding: 15px; }
            .profile-photo { max-width: 120px; margin: 0 auto 15px; }
            .member-card { margin-bottom: 15px; }
            .btn-show, .btn-add-member { width: 100%; }
        }

        .camera-wrapper { position: relative; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 100%; max-width: 100%; }
        video, canvas { width: 100%; height: auto; border-radius: 12px; }
        .modal-lg { max-width: 900px; }
        .form-control-lg { font-size: 1rem; }
    </style>

<div class="container py-4">

    <!-- PAGE TITLE -->
    <div class="text-center mb-4">
        <h2 class="font-weight-bold">Household Profile</h2>
        <p class="text-muted m-0">Complete Registration Details</p>
    </div>

    <!-- HEAD OF FAMILY CARD -->
    <div class="profile-container mb-4">
       <div class="header-tag">Head of the Family</div>
<div class="header-tag"><?php echo $head['household_id']; ?></div>


        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3">
                <img src="<?php echo $head['photo']; ?>" onerror="this.src='images/noimage.png'" class="profile-photo">
            </div>
            <div class="col-md-9">
                <h3 class="text-center text-md-left"><b><?php echo $head['firstname']." ".$head['lastname']; ?></b></h3>
                <div class="row mt-3 text-center text-md-left">
                    <div class="col-6 col-sm-4 mt-2"><span class="info-label">Age:</span> <?php echo $head['age']; ?></div>
                    <div class="col-6 col-sm-4 mt-2"><span class="info-label">Sex:</span> <?php echo $head['sex']; ?></div>
                    <div class="col-6 col-sm-4 mt-2"><span class="info-label">Birthdate:</span> <?php echo $head['birth']; ?></div>
                    <div class="col-6 col-sm-4 mt-2"><span class="info-label">Status:</span> <?php echo $head['active_status']; ?></div>
                    <div class="col-12 mt-2"><span class="info-label">Address:</span> <?php echo $head['street']." ".$head['house_number']." ". $head['purok']; ?></div>
                    <div class="col-6 col-sm-4 mt-2"><span class="info-label">Email:</span> <?php echo $head['email']; ?></div>
                    <div class="col-6 col-sm-4 mt-2"><span class="info-label">Phone:</span> <?php echo $head['Phone']; ?></div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <button class="btn btn-add-member" data-toggle="modal" data-target="#addMemberModal">Add Member</button>
            <button class="btn btn-show" data-toggle="collapse" data-target="#membersSection">Show Members</button>
   <!-- REGENERATE CODE BUTTON -->
<!-- REGENERATE CODE BUTTON -->
<!-- REGENERATE CODE BUTTON -->
            <button class="btn btn-show" data-toggle="modal" data-target="#regenCodeModal">
                Regenerate Code
            </button>

<!-- REGENERATE CODE MODAL -->
<div class="modal fade" id="regenCodeModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 shadow-lg rounded-lg">
      <form id="regenCodeForm">
        <div class="modal-header bg-primary text-white border-0">
          <h5 class="modal-title"><i class="fas fa-key"></i> Regenerate Access Code</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to regenerate the access code for <b><?php echo $head['firstname']." ".$head['lastname']; ?></b>?</p>
            <input type="hidden" name="head_id" value="<?php echo $head_id; ?>">
            <div id="regenResult" class="alert alert-success text-center" style="display:none; font-size:18px;"></div>
        </div>
        <div class="modal-footer border-0">
          <button type="submit" class="btn btn-primary"><i class="fas fa-sync"></i> Regenerate</button>
          <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.getElementById('regenCodeForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    let resultDiv = document.getElementById('regenResult');

    fetch('regeneratecode.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text()) // <-- plain text
    .then(data => {
        resultDiv.innerHTML = "New Code: <b>" + data + "</b>";
        resultDiv.style.display = "block";
    })
    .catch(error => {
        resultDiv.innerHTML = "Error: " + error;
        resultDiv.classList.remove('alert-success');
        resultDiv.classList.add('alert-danger');
        resultDiv.style.display = "block";
    });
});

</script>



        </div>
    </div>

    <!-- FAMILY MEMBERS COLLAPSIBLE SECTION -->
    <div id="membersSection" class="collapse">
        <h4 class="mb-3">Family Members</h4>
        <?php if ($family_res->num_rows == 0) { ?>
            <div class="alert alert-info text-center">No family members recorded.</div>
        <?php } ?>
        <div class="row">
            <?php while ($row = $family_res->fetch_assoc()) { ?>
            <div class="col-md-4 col-sm-6 col-12 mb-4">
                <div class="member-card">
                    <img src="<?php echo $row['photo']; ?>" onerror="this.src='images/noimage.png'" class="member-photo">
                    <div class="member-body">
                        <h5><b><?php echo $row['firstname']." ".$row['middlename']." ".$row['lastname']; ?></b></h5>
                        <p class="mb-1"><b>Role:</b> <?php echo $row['role_in_family']; ?></p>
                        <p class="mb-1"><b>Age:</b> <?php echo $row['age']; ?></p>
                        <p class="mb-1"><b>Sex:</b> <?php echo $row['sex']; ?></p>
                        <p class="mb-1"><b>Birthdate:</b> <?php echo $row['birth']; ?></p>
                        <p class="mb-1"><b>Email:</b> <?php echo $row['email']; ?></p>
                        <p class="mb-1"><b>Phone:</b> <?php echo $row['phone']; ?></p>

                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

</div>

<!-- MODERN ADD MEMBER MODAL -->
<div class="modal fade" id="addMemberModal" tabindex="-1" role="dialog" aria-labelledby="addMemberModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content border-0 shadow-lg rounded-lg">
      <form action="save_family_member.php" method="POST" enctype="multipart/form-data" id="addMemberForm">
        <div class="modal-header bg-primary text-white border-0">
          <h5 class="modal-title" id="addMemberModalLabel"><i class="fas fa-user-plus"></i> Add Family Member</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
        </div>

        <div class="modal-body bg-light">
            <input type="hidden" name="head_id" value="<?php echo $head_id; ?>">
            <input type="hidden" name="captured_photo" id="captured_photo">

            <div class="row">
                <!-- LEFT SIDE FORM -->
                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label>Household ID</label>
                        <input type="text" name="HHID" class="form-control form-control-lg rounded-pill" value="<?php echo $head['household_id']; ?>" readonly>
                        <input type="hidden" name="ID" value="<?php echo $head['id']; ?>">
                    </div>
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" class="form-control form-control-lg rounded-pill" placeholder="Enter first name" required>
                    </div>
                     <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middlename" class="form-control form-control-lg rounded-pill" placeholder="Enter middle name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" class="form-control form-control-lg rounded-pill" placeholder="Enter last name" required>
                    </div>
                    <div class="form-group">
                         <label>Role in Family</label>
                            <select name="role_in_family" class="form-control" required>
                                <option value="">--Select Role--</option>
                                <option value="Spouse">Spouse</option>
                                <option value="Son">Son</option>
                                <option value="Daughter">Daughter</option>
                            </select>
                    </div>
                    <div class="form-group">
                        <label>Birthdate</label>
                        <input type="date" name="birth" class="form-control form-control-lg rounded-pill" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control form-control-lg rounded-pill" value="<?php echo $head['street']." ".$head['house_number']." ". $head['purok']; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Sex</label>
                        <select name="sex" class="form-control form-control-lg rounded-pill" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" class="form-control form-control-lg rounded-pill" placeholder="Enter age" required readonly>
                    </div>
                      <div class="form-group">
                        <label>Phone</label>
                        <input type="number" name="number" class="form-control form-control-lg rounded-pill" placeholder="Phone Number">
                    </div>
                 
                </div>

                <!-- RIGHT SIDE CAMERA / UPLOAD -->
                <div class="col-md-6 text-center">
                    <label class="d-none d-md-block"> Capture Photo</label>
                    

                    <div class="camera-wrapper mb-2">
                        <video id="video" autoplay ></video>
                        <canvas id="canvas" style="display:none;" required></canvas>
                    </div>
                    <button type="button" class="btn btn-primary btn-block mb-2" id="snap"><i class="fas fa-camera"></i> Capture</button>
                    <button type="button" class="btn btn-secondary btn-block mb-2" id="retake" style="display:none;"><i class="fas fa-redo"></i> Retake</button>
                </div>
            </div>
        </div>

        <div class="modal-footer border-0 flex-column flex-md-row">
          <button type="submit" class="btn btn-success btn-lg rounded-pill mb-2 mb-md-0 mr-md-2"><i class="fas fa-save"></i> Save Member</button>
          <button type="button" class="btn btn-outline-secondary btn-lg rounded-pill" data-dismiss="modal"><i class="fas fa-times"></i> Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- CAMERA SCRIPT -->
<script>
navigator.mediaDevices.getUserMedia({ video: true, audio: false })
.then(function(stream) {
    let video = document.getElementById('video');
    video.srcObject = stream;
    video.play();
})
.catch(function(err) {
    console.error("Camera error: ", err);
});

let canvas = document.getElementById('canvas');
let video = document.getElementById('video');
let snapBtn = document.getElementById('snap');
let retakeBtn = document.getElementById('retake');
let capturedInput = document.getElementById('captured_photo');

snapBtn.addEventListener('click', function() {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
    let dataURL = canvas.toDataURL('image/png');
    capturedInput.value = dataURL;
    video.style.display = 'none';
    canvas.style.display = 'block';
    snapBtn.style.display = 'none';
    retakeBtn.style.display = 'inline-block';
});

retakeBtn.addEventListener('click', function() {
    video.style.display = 'block';
    canvas.style.display = 'none';
    snapBtn.style.display = 'inline-block';
    retakeBtn.style.display = 'none';
    capturedInput.value = '';
});
</script>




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
       function printContent() {
    const printContents = document.getElementById('printable-area').innerHTML;
    const originalContents = document.body.innerHTML;
    
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}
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

  // Auto-fill last name
document.addEventListener('DOMContentLoaded', function() {
    const headLastName = "<?php echo $head['lastname']; ?>"; // Head's last name from PHP
    const lastNameInput = document.querySelector('input[name="lastname"]');

    if(lastNameInput && !lastNameInput.value) {
        lastNameInput.value = headLastName;
    }
});

// Auto-calculate age
document.addEventListener('DOMContentLoaded', function() {
    const birthInput = document.querySelector('input[name="birth"]');
    const ageInput = document.querySelector('input[name="age"]');

    if(birthInput && ageInput){
        birthInput.addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            ageInput.value = age;
        });
    }
});

</script>
<style>
    
     .container { width: 85%; margin: 20px auto; background: #fff; padding: 25px;
        border: 1px solid #000; }
    h2 { text-align: center; text-transform: uppercase; margin-bottom: 20px; }
    h3 { margin-top: 25px; text-decoration: underline; font-size: 16px; }
    .form-row { display: flex; gap: 20px; margin-top: 10px; }
    .form-group { flex: 1; }
    label { font-weight: bold; font-size: 14px; display: block; margin-bottom: 5px; }
    input, select {
        width: 100%; padding: 6px; font-size: 14px;
        border: 1px solid #000; border-radius: 2px;
        background: #f0f0f0; color: #333;
    }
    input:disabled, select:disabled { background: #f0f0f0; }
    .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none;
        color: #007bff; font-weight: bold; }

        /* Optional: Hide everything else when printing */
@media print {
    body * {
        visibility: hidden;
    }
    #printable-area, #printable-area * {
        visibility: visible;
    }
    #printable-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
@media print {
  .back-btn {
    display: none !important;
  }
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
<script>
function printProfile() {
  const printContents = document.getElementById("printable-area").innerHTML;
  const printWindow = window.open('', '', 'height=900,width=800');
  
  printWindow.document.write(`
    <html>
      <head>
        <title>Barangay Health Worker Profile</title>
        <style>
          body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
          }
          h2, h3 {
            text-align: center;
            margin-top: 10px;
            color: #222;
          }
          .form-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
          }
          .form-group {
            flex: 1;
            margin: 5px;
          }
          label {
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
          }
          input {
            width: 100%;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background: #f9f9f9;
          }
          input:disabled {
            color: #000;
          }
          hr {
            border: none;
            border-top: 1px solid #ccc;
            margin: 15px 0;
          }
          .container {
            width: 100%;
          }
          @media print {
            button, .back-btn {
              display: none;
            }
          }
        </style>
      </head>
      <body onload="window.print(); window.close();">
        ${printContents}
      </body>
    </html>
  `);
  printWindow.document.close();
}
</script>


</body>
</html>