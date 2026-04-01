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
                      <div class="dropdown for-notification">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                              
                            </button>
                            <div class="dropdown-menu" aria-labelledby="notification">
                                <p class="red">You have  Notification</p>
                                <a class="dropdown-item media bg-flat-color-1" href="#">
                                <i class="fa fa-check"></i>
                                <p>Server #1 overloaded.</p>
                            </a>
                               
                                
                            </div>
                        </div>

                        <div class="dropdown for-message">
                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                id="message"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ti-email"></i>
                              
                            </button>
                            <div class="dropdown-menu" aria-labelledby="message">
                                    <p class="red">You have Mails</p>
                                    <a class="dropdown-item media bg-flat-color-1" href="#">
                                   
                                    <span class="message media-body">
                                    <span class="name float-left">Jean Elijah Beronio</span>
                                    <span class="time float-right">Just now</span>
                                        <p>Hello, this is an example msg</p>
                                    </span>
                                    </a>
                                  
                                
                            </div>
                        </div>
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
                        <h1>Emergency Details</h1>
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
      if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Emergency ID.");
}

$emergency_id = intval($_GET['id']);

// fetch emergency details
$query = "SELECT * FROM tbl_emergency WHERE Emergency_ID = $emergency_id";
$result = $connectDB->query($query);

if ($result->num_rows == 0) {
    die("Emergency record not found.");
}

$row = $result->fetch_assoc();

// format date (since your column is varchar, handle carefully)
$dateString = $row['Date'];
$timestamp = strtotime($dateString);
$formattedDate = $timestamp ? date("F j, Y", $timestamp) : htmlspecialchars($dateString);
?>
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-danger text-white">
            <h4>Emergency Details</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Emergency Photo -->
                <div class="col-md-4 text-center">
                    <?php if (!empty($row['photo'])): ?>
                        <img src="<?php echo htmlspecialchars($row['photo']); ?>" 
                             class="img-fluid rounded mb-3" alt="Emergency Photo">
                    <?php else: ?>
                        <img src="uploads/default.png" 
                             class="img-fluid rounded mb-3" alt="No Photo Available">
                    <?php endif; ?>
                </div>

                <!-- Emergency Info -->
                <div class="col-md-8">
                    <h5><strong>ID:</strong> <?php echo $row['Emergency_ID']; ?></h5>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($row['Emergency_Location']); ?></p>
                    <p><strong>Type:</strong> <?php echo htmlspecialchars($row['Emergency_Type']); ?></p>
                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($row['Emergency_Description'])); ?></p>
                    <p><strong>Date:</strong> <?php echo $formattedDate; ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?php echo $row['Emergency_Status'] == 'Ongoing' ? 'danger' : 'secondary'; ?>">
                            <?php echo htmlspecialchars($row['Emergency_Status']); ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="admin_donate_now.php" class="btn btn-secondary">Back</a>
       <button type="button" 
    class="btn btn-success" 
    data-toggle="modal" 
    data-target="#emergencyDonationModal" 
    data-emergency-id="<?php echo $row['Emergency_ID']; ?>">
    Donate Now
</button>


        </div>
    </div>
</div>

<!-- Emergency Donation Modal -->
<div class="modal fade" id="emergencyDonationModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form method="POST" action="save_emergency_donation.php">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Donate to Emergency</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
   <input type="hidden" name="emergency_id" value="<?php echo $emergency_id;?>">

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="thead-dark">
                <tr>
                  <th>Product</th>
                  <th>Available</th>
                  <th>Donate Quantity</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $inv = $connectDB->query("SELECT * FROM tbl_inventory");
                while ($prod = $inv->fetch_assoc()):
                ?>
                <tr>
                  <td><?= htmlspecialchars($prod['product_name']); ?></td>
                  <td><?= $prod['available_qty'].' '.htmlspecialchars($prod['unit']); ?></td>
                  <td>
                    <input type="number" 
                           class="form-control"
                           name="products[<?= $prod['id']; ?>]" 
                           min="0" 
                           max="<?= $prod['available_qty']; ?>" 
                           value="0">
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Confirm Donation</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <!--/.col-->

        


        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <!-- Right Panel -->

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
 <script src="assets/js/main.js"></script>





</body>
</html>