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
                                    <a class="dropdown-item media bg-flat-color-4" href="#">
                                  
                                    <span class="message media-body">
                                        <span class="name float-left">Jean Elijah Beronio</span>
                                        <span class="time float-right">5 minutes ago</span>
                                            <p>Lorem ipsum dolor sit amet, consectetur</p>
                                </span>
                              </a>
                                
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                   
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            
                            <img class="user-avatar rounded-circle" src="images/user.png" alt="User Avatar">
                        </a>

                        <div class="user-menu dropdown-menu">                                          
                            <a class="nav-link" href="#"><i class="fa fa-user"></i> Notifications</a>                         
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
        <?php
        $ID = $_GET['ID'];

        $sel = "SELECT * FROM `tbl_emergency` WHERE Emergency_ID = '$ID' LIMIT 1";
        $result = $connectDB->query($sel);  
        if ($result->num_rows > 0) {  
            $row_data = $result->fetch_assoc();

            $Emergency_ID          = $row_data['Emergency_ID'];
            $Emergency_Location    = $row_data['Emergency_Location'];
            $Emergency_Type        = $row_data['Emergency_Type'];
            $Emergency_Description = $row_data['Emergency_Description'];
            $Date                  = $row_data['Date'];
            $Emergency_Status      = $row_data['Emergency_Status'];
        }
        ?>
        
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <strong class="card-title">
                        <i class="fa fa-edit"></i> Edit Emergency Response
                    </strong>
                </div>
                <div class="card-body">
                    <form action="edit_emergency.php" method="POST">

                        <!-- Location -->
                        <div class="mb-3">
                            <label for="location" class="form-label fw-bold"> Location of Emergency</label>
                            <input type="text" id="location" name="location" 
                                   class="form-control" 
                                   value="<?php echo $Emergency_Location; ?>" required>
                        </div>

                        <!-- Type -->
                        <div class="mb-3">
                            <label for="emergencyType" class="form-label fw-bold"> Type of Emergency</label>
                            <input type="text" id="emergencyType" name="type" 
                                   class="form-control" 
                                   value="<?php echo $Emergency_Type; ?>" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold"> Description</label>
                            <textarea id="description" name="description" rows="4" class="form-control" required><?php echo $Emergency_Description; ?></textarea>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold"> Emergency Status</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="">-- Select Status --</option>
                                <option value="Ongoing" <?php if ($Emergency_Status == "Ongoing") echo "selected"; ?>>Ongoing</option>
                                <option value="Ended" <?php if ($Emergency_Status == "Ended") echo "selected"; ?>>Ended</option>
                            </select>
                        </div>

                        <!-- Hidden ID -->
                        <input type="hidden" name="ID" value="<?php echo $Emergency_ID; ?>">

                        <!-- Submit -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-warning btn-lg" 
                                    onclick="return confirm('Are you sure you want to update this emergency report?')">
                                <i class="fa fa-save"></i> Update Emergency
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