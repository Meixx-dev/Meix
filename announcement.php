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
                            
                            <img class="user-avatar rounded-circle" src="images/user.png" alt="User Avatar">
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
                        <h1>Emergency Response</h1>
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
                                            <div class="animated fadeIn">
                                                <div class="row">

              <div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <strong class="card-title">Announcement News Feed</strong>
        </div>
        <div class="card-body">
            <?php
            date_default_timezone_set('Asia/Manila'); // set timezone once

            $sel = "SELECT * FROM tbl_announcement ORDER BY Announcement_ID DESC";
            $result = $connectDB->query($sel);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $Announcement_ID = $row['Announcement_ID'];
                    $Title = $row['title']; // fetch title
                    $Announcement = $row['Announcement'];
                    $Date = $row['Date'];
                    ?>
                    <div class="card my-3 shadow-sm">
                        <div class="card-body">
                            <!-- Title -->
                            <h5 class="card-title text-danger"><?php echo htmlspecialchars($Title); ?></h5>

                            <!-- Announcement Content -->
                            <h6 class="card-subtitle mb-2 text-muted">
                                <i class="fa fa-map-marker-alt"></i>
                                <span style="white-space: pre-wrap;"><?php echo htmlspecialchars($Announcement); ?></span>
                                • <small><?php echo $Date; ?></small>
                            </h6>

                            <!-- Edit Button -->
                            <a href="edit_Announcement.php?ID=<?php echo $Announcement_ID; ?>">
                                <button class="btn btn-primary">EDIT</button>
                            </a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No emergency reports found.</p>";
            }
            ?>
        </div>
    </div>
</div>



                </div>
            </div><!-- .animated -->

           
        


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

</body>
</html>