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
        <header id="header" class="header">
            <div class="header-menu">
                <div class="col-sm-7">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                </div>
                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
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
                <div class="page-header float-left"><div class="page-title"><h1>📅Residence Appointment</h1></div></div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <ol class="breadcrumb text-right">
                        <li class="active">Welcome, <?php echo $session_name; ?></li>
                    </ol>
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
                <button type="button" class="close" onclick="closeAlert()"><span>&times;</span></button>
            </div>
            <?php endif; ?>
            </div>
<?php
          date_default_timezone_set('Asia/Manila');
            $query = "SELECT a.*, CONCAT(u.firstname, ' ', u.lastname) AS fullname
                      FROM appointments a
                      JOIN tbl_users u ON a.res_id = u.id 
                      WHERE a.status='Pending'
                      ORDER BY a.created_at DESC";

            $result = $connectDB->query($query);
            ?>

            <div class="container">
                <div class="animated fadeIn">
                    <div class="card">
                        <div class="card-body pb-0">
                            <div class="table-responsive">
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Resident</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo date("F j, Y", strtotime($row['appointment_date'])); ?></td>
                                            <td><?php echo date("g:i A", strtotime($row['appointment_time'])); ?></td>
                                            <td><?php echo htmlspecialchars($row['message']); ?></td>
                                            <td><span class="badge bg-warning">Pending</span></td>
                                            <td>
                                                <a href="update_appointment.php?id=<?php echo $row['id']; ?>&status=Accepted" 
                                                   class="btn btn-success btn-sm"
                                                   onclick="return confirm('Accept this appointment?');">Accept</a>

                                                <button class="btn btn-danger btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#declineModal" 
                                                        data-id="<?php echo $row['id']; ?>">
                                                    Decline
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Decline Modal -->
            <div class="modal fade" id="declineModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form method="POST" action="decline_appointment.php" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Decline Appointment</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <!-- IMPORTANT: Leave value empty, JS will fill -->
                            <input type="hidden" name="id" id="decline_id">

                            <div class="form-group">
                                <label for="reason">Reason for Decline</label>
                                <textarea name="reason" id="reason" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Submit Decline</button>
                        </div>
                    </form>
                </div>
            </div>

        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <script src="vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/init-scripts/data-table/datatables-init.js"></script>

    <script>
      // Fill the hidden input when Decline button is clicked
      $('#declineModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var appointmentId = button.data('id');
        $(this).find('#decline_id').val(appointmentId);
      });

      // Auto-hide success alert
      window.onload = function() {
        var alertBox = document.getElementById("alertBox");
        if (alertBox) {
          setTimeout(() => { alertBox.style.display = "none"; }, 5000);
        }
      };
      function closeAlert() {
        var alertBox = document.getElementById("alertBox");
        if (alertBox) { alertBox.style.display = "none"; }
      }
    </script>
</body>
</html>
