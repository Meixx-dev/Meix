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
                           
                            <a class="nav-link" href="index.php"><i class="fa fa-power-off"></i> Logout</a>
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
                        <h1>Ongoing Residence Appointment</h1>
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
                    date_default_timezone_set('Asia/Manila');

                    // Fetch accepted appointments only
                    $query = "SELECT a.*, u.firstname, u.lastname 
                            FROM appointments a
                            JOIN tbl_users u ON a.res_id = u.id
                            WHERE a.status = 'Accepted'
                            ORDER BY a.appointment_date DESC";
                    $result = $connectDB->query($query);
                    
// 🔹 Fetch inventory for modal
$inventoryQuery = "SELECT * FROM tbl_inventory ORDER BY product_name ASC";
$inventoryResult = $connectDB->query($inventoryQuery);
                    ?>
        <div class="container">
    <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-info"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>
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
          <th>Appointment / Donation Date</th>
          <th>Time</th>
          <th>Message</th>
          <th>Action</th>
        </tr>
      </thead>
     <tbody>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></td>
      <td><?php echo htmlspecialchars($row['phone']); ?></td>
      <td><?php echo htmlspecialchars($row['email']); ?></td>
      <td><?php echo date("F j, Y", strtotime($row['appointment_date'])); ?></td>
      <td><?php echo date("g:i A", strtotime($row['appointment_time'])); ?></td>
      <td><?php echo htmlspecialchars($row['message']); ?></td>
      <td>
        <?php 
          $today = date('Y-m-d');
          $appointmentDate = $row['appointment_date'];

          if ($row['status'] === "Accepted") {
              if ($today === $appointmentDate) {
        ?>
                           <button
  type="button" 
  class="btn btn-primary" 
  data-toggle="modal" 
  data-target="#donationModal"
  data-appointment-id="<?php echo $row['id']; ?>"        
  data-resident-id="<?php echo $row['res_id']; ?>"       
  data-name="<?php echo $row['firstname'] . ' ' . $row['lastname']; ?>" 
  data-phone="<?php echo $row['phone']; ?>" 
  data-date="<?php echo date('F j, Y', strtotime($row['appointment_date'])); ?>">
  Donate
</button>
        <?php
              } else {
                echo '<button class="btn btn-secondary btn-sm" disabled>Donation</button>';
              }
          } else {
              echo "<em>Not available</em>";
          }
        ?>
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
          <div class="modal fade" id="donationModal" tabindex="-1" role="dialog" aria-labelledby="donationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="donationForm" method="POST" action="save_donation.php">
        <div class="modal-header">
          <h5 class="modal-title" id="donationModalLabel">Donation</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
         <input type="hidden" name="appointment_id" id="appointment_id">
<input type="hidden" name="resident_id" id="resident_id">
<input type="hidden" name="resident_name" id="resident_name">
<input type="hidden" name="resident_phone" id="resident_phone">


<p><strong>Resident:</strong> <span id="residentName"></span></p>
<p><strong>Resident Phone Number:</strong> <span id="resPhone"></span></p>
<p><strong>Appointment Date:</strong> <span id="appointmentDate"></span></p>
          <hr>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="thead-dark">
                <tr>
                  <th>Product</th>
                  <th>Available</th>
                  <th>Quantity</th>
                </tr>
              </thead>
          <tbody>
  <?php while ($inv = $inventoryResult->fetch_assoc()): ?>
<tr>
  <td>
    <?php echo htmlspecialchars($inv['product_name']); ?>
  </td>
  <td><?php echo $inv['available_qty'] . ' ' . htmlspecialchars($inv['unit']); ?></td>
  <td>
    <div class="input-group">
    <div class="input-group-prepend">
        <button class="btn btn-danger btn-sm minus-btn" type="button">-</button>
    </div>
    <input type="text" 
           name="product[<?php echo $inv['id']; ?>]" 
           class="form-control text-center qty-input" 
           value="0" 
           readonly 
           data-max="<?php echo $inv['available_qty']; ?>">
    <div class="input-group-append">
        <button class="btn btn-success btn-sm plus-btn" type="button">+</button>
    </div>
</div>

<?php if ($inv['product_name'] === "Others"): ?>
    <div id="otherDescriptionBox_<?php echo $inv['id']; ?>" 
         style="display:none; margin-top:5px;">
        <input type="text" 
               name="other_description[<?php echo $inv['id']; ?>]" 
               class="form-control" 
               placeholder="Please specify (e.g., blankets, oil)">
    </div>
<?php endif; ?>

  </td>
</tr>
<?php endwhile; ?>
</tbody>
            </table>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Donation</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>  <!--/.col-->

        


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
<script>
$('#donationModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);

    var appointmentId = button.data('appointment-id'); 
    var residentId    = button.data('resident-id'); 
    var residentName  = button.data('name');  
    var residentPhone = button.data('phone'); 
    var appointmentDate = button.data('date'); 

    var modal = $(this);
    modal.find('#appointment_id').val(appointmentId);
    modal.find('#resident_id').val(residentId);
    modal.find('#resident_name').val(residentName);
    modal.find('#resident_phone').val(residentPhone);

    modal.find('#residentName').text(residentName);
    modal.find('#resPhone').text(residentPhone);
    modal.find('#appointmentDate').text(appointmentDate);
});

</script>
<script>
// PLUS button
$(document).on('click', '.plus-btn', function() {
    var input = $(this).closest('.input-group').find('.qty-input');
    var currentVal = parseInt(input.val()) || 0;
    input.val(currentVal + 1).trigger('input'); // allow any number
});

// MINUS button
$(document).on('click', '.minus-btn', function() {
    var input = $(this).closest('.input-group').find('.qty-input');
    var currentVal = parseInt(input.val()) || 0;

    if (currentVal > 0) {
        input.val(currentVal - 1).trigger('input'); // 🔥 trigger input event
    }
});

// Show/hide "Others" description when qty changes
$(document).on('input', '.qty-input', function() {
    var row = $(this).closest('tr');
    var productName = row.find('td:first').text().trim();
    var qty = parseInt($(this).val());

    if (productName === "Others") {
        var descBox = row.find('[id^="otherDescriptionBox"]');
        var descInput = descBox.find('input');

        if (qty > 0) {
            descBox.show();
            descInput.attr('required', true);
        } else {
            descBox.hide();
            descInput.removeAttr('required').val('');
        }
    }
});

</script>
</body>
</html>