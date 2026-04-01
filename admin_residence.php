<?php 
ob_start(); 
session_start(); 

$session_id = $_SESSION['session_ID'] ?? '';
$session_type = $_SESSION['session_type'] ?? '';
$session_address = $_SESSION['session_Address'] ?? '';
$session_name = $_SESSION['session_Name'] ?? '';
$session_status = $_SESSION['session_Status'] ?? '';

if($session_type != '1'){
   header("location:login.php?e=Restricted Area");  
   exit;
}
if($session_status != 'Active'){
    header("location:login.php?e= Wait for your account to verify by the admin");  
    exit;
}
?>

<?php include ('header.php'); ?>
<body>
<?php include ('sidebar.php'); ?>

<div id="right-panel" class="right-panel">
    <header id="header" class="header">
        <div class="header-menu">
            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                <div class="header-left"></div>
            </div>

            <div class="col-sm-5">
                <div class="user-area dropdown float-right">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="user-avatar rounded-circle" src="images/user.png" alt="User Avatar">
                    </a>
                    <div class="user-menu dropdown-menu">                                          
                        <a class="nav-link" href="index.php"><i class="fa fa-power-off"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Resident Information</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content mt-3">
        <div class="col-sm-12">
        <?php
          $e = isset($_GET['e']) ? htmlspecialchars($_GET['e']) : '';
          if (!empty($e)):  
        ?>
        <div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
            <span class="badge badge-pill badge-success">Success</span> <?php echo $e; ?>
            <button type="button" class="close" onclick="closeAlert()" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>
        </div>

        <div class="animated fadeIn">
            <div class="row">
                <div class="col-md-12">

                    <!-- Table for desktop -->
                    <div class="card d-none d-md-block">
                        <div class="card-header"><strong class="card-title">Data</strong></div>
                        <div class="card-body">
                            <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Date of Registration</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $sel = "SELECT * FROM `tbl_users` WHERE user_type = 2 ORDER BY created_at DESC";
                                $result = $connectDB->query($sel);

                                if ($result && $result->num_rows > 0) {  
                                    while ($row_data = $result->fetch_assoc()) {
                                        $User_ID     = $row_data['id'];
                                        $Fullname    = $row_data['firstname'] . " " . $row_data['middlename'] . " " . $row_data['lastname'];
                                        $Email       = $row_data['email'];
                                        $DateAdded   = $row_data['created_at'];
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($Fullname); ?></td>
                                        <td><?php echo htmlspecialchars($Email); ?></td>         
                                        <td><?php echo date("F j, Y g:i A", strtotime($DateAdded)); ?></td>
                                        <td>
                                            <a href="admin_edit_residence.php?id=<?php echo $User_ID; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="admin_view_residence.php?id=<?php echo $User_ID; ?>" class="btn btn-success btn-sm">View</a>
                                        </td>
                                    </tr>
                                <?php 
                                    }
                                }
                                ?>                                  
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Card layout for mobile -->
                    <div class="d-block d-md-none">
                        <?php
                        if ($result && $result->num_rows > 0) {  
                            $result->data_seek(0); // Reset result pointer for mobile cards
                            while ($row_data = $result->fetch_assoc()) {
                                $User_ID     = $row_data['id'];
                                $Fullname    = $row_data['firstname'] . " " . $row_data['middlename'] . " " . $row_data['lastname'];
                                $Email       = $row_data['email'];
                                $DateAdded   = $row_data['created_at'];
                        ?>
                        <div class="card mb-3 shadow-sm mobile-card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($Fullname); ?></h5>
                                <p class="card-text"><strong>Email:</strong> <?php echo htmlspecialchars($Email); ?></p>
                                <p class="card-text"><strong>Registered:</strong> <?php echo date("F j, Y g:i A", strtotime($DateAdded)); ?></p>
                                <a href="admin_edit_residence.php?id=<?php echo $User_ID; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="admin_view_residence.php?id=<?php echo $User_ID; ?>" class="btn btn-success btn-sm">View</a>
                            </div>
                        </div>
                        <?php 
                            }
                        }
                        ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/popper.js/dist/umd/popper.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="assets/js/main.js"></script>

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
  window.onload = function() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) {
      setTimeout(() => { alertBox.style.display = "none"; }, 5000);
    }
  };
  function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) alertBox.style.display = "none";
  }
</script>

<style>
/* Mobile card layout styling */
.mobile-card {
    border-radius: 10px;
    border: 1px solid #ddd;
}
.mobile-card .card-body {
    padding: 15px;
}
.mobile-card h5.card-title {
    font-size: 1.1rem;
    margin-bottom: 10px;
}
.mobile-card p {
    margin-bottom: 5px;
}
</style>
</body>
</html>
