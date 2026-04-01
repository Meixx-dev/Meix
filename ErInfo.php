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
            <div class="card shadow-sm">
                <div class="card-header text-white" style="background: #2c303b;">
                    <strong class="card-title">🚨 Emergency Response News Feed Management</strong>
                </div>
                <div class="card-body">

                    <?php
                    $sel = "SELECT * FROM `tbl_emergency` ORDER BY Emergency_ID DESC";
                    $result = $connectDB->query($sel);  

                    if ($result->num_rows > 0) {
                        while ($row_data = $result->fetch_assoc()) {
                            $Emergency_Location   = $row_data['Emergency_Location'];
                            $Emergency_Type       = $row_data['Emergency_Type'];
                            $Emergency_Description= $row_data['Emergency_Description'];
                            $Date                 = $row_data['Date'];
                            $Emergency_Status     = $row_data['Emergency_Status'];
                            $Emergency_ID         = $row_data['Emergency_ID'];
                            $photo                = $row_data['photo'];

                            date_default_timezone_set('Asia/Manila');
                    ?>
                        <!-- Newsfeed Card -->
                        <div class="card mb-4 feed-card shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h4 class="card-title text-danger mb-1">
                                            <i class="fa fa-exclamation-triangle"></i> 
                                            <?php echo $Emergency_Type; ?>
                                        </h4>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            <i class="fa fa-map-marker-alt"></i> 
                                             <?php echo $Emergency_Location; ?>                                        
                                        </h6>
                                         <h6 class="card-subtitle mb-2 text-muted">
                                             • <small><?php echo $Date; ?></small>
                                         </h6>
                                    </div>
                                    <span class="badge 
                                        <?php echo ($Emergency_Status == 'Resolved') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                        <?php echo $Emergency_Status; ?>
                                    </span>
                                </div>

                                <p class="mt-3"><?php echo nl2br($Emergency_Description); ?></p>

                                <?php if (!empty($photo)) { ?>
                                    <div class="mt-2 text-center">
                                        <img src="<?php echo $photo; ?>" class="img-fluid rounded" style="max-height:250px; object-fit:cover;">
                                    </div>
                                <?php } ?>

                                <div class="mt-3">
                                    <a href="edit_ER.php?ID=<?php echo $Emergency_ID; ?>" class="btn btn-sm btn-primary">
                                        <i class="fa fa-edit"></i> Edit Status
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php
                        }
                    } else {
                        echo "<p class='text-muted'>No emergency reports found.</p>";
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- .animated -->

           
        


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