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
                        <h1>Post Emergency Response</h1>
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
                    <strong class="card-title">
                        <i class="fa fa-exclamation-triangle"></i> Emergency Response Form
                    </strong>
                </div>
                <div class="card-body">
                    <form action="save_emergency.php" method="POST" enctype="multipart/form-data">
                        
                        <!-- Location -->
                      <div class="mb-3">
    <label for="location" class="form-label fw-bold"> Location of Emergency</label>
    <select id="location" name="location" class="form-control" required>
        <option value="">-- Select Location --</option>
        <option value="Mercy">Mercy</option>
        <option value="Luhod luhod">Luhod luhod</option>
        <option value="Ravadilla">Ravadilla</option>
        <option value="CARVIC">CARVIC</option>
        <option value="MT.VIEW PHASE2">MT.VIEW PHASE2</option>
        <option value="OTSO">OTSO</option>
        <option value="FORPERIA">FORPERIA</option>
        <option value="SANTOL">SANTOL</option>
        <option value="TUBURAN">TUBURAN</option>
        <option value="SAMBAG">SAMBAG</option>
        <option value="13">13</option>
        <option value="14">14</option>
        <option value="BULAK">BULAK</option>
        <option value="CANAAN">CANAAN</option>
        <option value="SULOM">SULOM</option>
        <option value="CASIANA">CASIANA</option>
        <option value="YANSON1">YANSON1</option>
        <option value="YANSON2">YANSON2</option>
        <option value="ERORECO">ERORECO</option>
        <option value="CASANAG">CASANAG</option>
        <option value="ACTIVE">ACTIVE</option>
        <option value="FOODMAN VILLAGE">FOODMAN VILLAGE</option>
        <option value="EZTANCIA">EZTANCIA</option>
        <option value="CAMELLA">CAMELLA</option>
        <option value="ABKASA">ABKASA</option>
        <option value="VILLA LUCASAN">VILLA LUCASAN</option>
    </select>
</div>


                        <!-- Emergency Type -->
                        <div class="mb-3">
                            <label for="emergencyType" class="form-label fw-bold"> Type of Emergency</label>
                            <select id="emergencyType" name="emergencyType" class="form-control" required>
                                <option value="">-- Select Emergency Type --</option>
                                <option value="Fire"> Fire</option>
                                <option value="Medical"> Medical</option>
                                <option value="Natural Disaster"> Natural Disaster</option>
                                <option value="Other"> Other</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold"> Description</label>
                            <textarea id="description" name="description" rows="4" class="form-control" placeholder="Provide details of the emergency..." required></textarea>
                        </div>

                        <!-- Upload Image -->
                        <div class="mb-3">
                            <label for="photo" class="form-label fw-bold"> Upload Image</label>
                            <input type="file" id="photo" name="photo" class="form-control" accept="image/*" required>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end">
                           <button type="submit" class="btn btn-outline-danger btn-lg shadow-sm" 
        onclick="return confirm('Are you sure you want to send an emergency alert?')"
        style="border-radius: 0.5rem; transition: transform 0.2s, box-shadow 0.2s;">
    <i class="fa fa-paper-plane me-2"></i> Send Emergency Alert
</button>
                        </div>
                    
                    </form>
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