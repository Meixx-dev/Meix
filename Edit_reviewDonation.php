<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];

     if($session_type != '1' && $session_status != 'Active'){
       header("location:login.php?e=Restricted Area");  
    }
    if($session_status != 'Active'){
        header("location:login.php?e= Wait for your account to verify by the admin");  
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
                <a class="navbar-brand" href="./"><img src="images/MANDA-cares.png" alt="Logo"></a>
                <a class="navbar-brand hidden" href="./"><img src="images/MANDAcares.png" alt="Logo"></a>
            </div>
           
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="index1.php"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <h3 class="menu-title">MandaCares</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Residence</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="Account.php">Accounts Information</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="AccountVerify.php">Verify account</a></li>
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Emergency Response</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="ErInfo.php">Emergency Management</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="EmergencyResponse.php">Post Emergency</a></li>
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Announcement</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="Announcement.php">Announcement Management</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="Add_Announcement.php">Post Announcement</a></li>
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Donation</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="">New Entry (Goods & Cash)</a></li>
                        <li><i class="fa fa-puzzle-piece"></i><a href="">Manage Donation</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="ReviewDonation.php">Review Donation</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="">Track & Record Donation Usage</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Medical Mission</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="">Add Entry</a></li>
                           
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Reports</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="">Donations</a></li>
                        <li><i class="fa fa-puzzle-piece"></i><a href="">Assistance</a></li>
                        <li><i class="fa fa-puzzle-piece"></i><a href="">Emergency Response</a></li>
                           
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Complain</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="">Manage Complain</a></li>
                           
                            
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
                    <?php
                      
                      // Database query to get the 3 most recent notifications
$sel = "SELECT * FROM `tbl_notification` ORDER BY Notf_ID DESC LIMIT 6";
$result = $connectDB->query($sel);

// Check for the latest "Notf_Read" notifications
$unreadNotifications = $connectDB->query("SELECT COUNT(*) AS unread_count FROM `tbl_notification` WHERE `Notf_Read` = 0");
$unreadCount = $unreadNotifications->fetch_assoc()['unread_count'];

// Get the current latest notification date
$maxDateResult = $connectDB->query("SELECT MAX(Notf_Date) AS max_date FROM `tbl_notification`");
$maxDateRow = $maxDateResult->fetch_assoc();
$currentMaxDate = $maxDateRow['max_date'];

// 2) Reset notification count if clicked
if (isset($_GET['read_notf_id'])) {
   $notif_id = $_GET['read_notf_id'];
   // Mark the notification as read (set Notf_Read = 1)
   $updateRead = "UPDATE `tbl_notification` SET `Notf_Read` = 1 WHERE `Notf_ID` = '$notif_id'";
   $connectDB->query($updateRead);
   
   // After marking as read, update the unread count
   $unreadNotifications = $connectDB->query("SELECT COUNT(*) AS unread_count FROM `tbl_notification` WHERE `Notf_Read` = 0");
   $unreadCount = $unreadNotifications->fetch_assoc()['unread_count'];
   
   // Update session to prevent showing new notifications on page refresh
   $_SESSION['last_notf_date'] = $currentMaxDate;
}

// Render the dropdown notification
?>
<li class="nav-item dropdown">
   <a class="nav-link dropdown-toggle" href="#" id="message" data-toggle="dropdown">
       <i class="fa fa-bell"></i>
       <?php if ($unreadCount > 0): ?>
           <span class="count bg-danger"><?php echo $unreadCount; ?></span>
       <?php endif; ?>
   </a>

   <div class="dropdown-menu" aria-labelledby="message">
       <p class="red">You have Notifications</p>
       <?php while ($row = $result->fetch_assoc()): ?>
           <a class="dropdown-item media bg-flat-color-1" href="?read_notf_id=<?php echo $row['Notf_ID']; ?>">
               <span class="photo media-left">
                   <img alt="avatar" src="images/avatar/1.jpg">
               </span>
               <span class="message media-body">
                   <span class="name float-left">ADMIN</span>
                   <span class="time float-right"><?= $row['Notf_Date'] ?></span>
                   <p><?= $row['Notf_Detail'] ?></p>
               </span>
           </a>
       <?php endwhile; ?>
   </div>
</li>


                        <div class="dropdown for-message">
                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                id="message"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ti-email"></i>
                              
                            </button>

                                                      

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
                        <h1>Dashboard</h1>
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
  
            </div>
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
                                                    $Donation_ID = $_GET['Donation_ID'];

                                $sel = "Select * from `tbl_donation` Where Donation_ID='$Donation_ID'";
                                $result = $connectDB->query($sel);  
                                if($result->num_rows > 0){  
                                while($row_data = $result->fetch_assoc()){

                                    $Donation_ID = $row_data['Donation_ID'];
                                    $Donation_Type = $row_data['Donation_Type'];
                                    $Donation_Reference = $row_data['Donation_Reference'];
                                    $Donation_Amount = $row_data['Donation_Amount'];
                                    $Donation_AmountSpent = $row_data['Donation_AmountSpent'];
                                    $Donation_Proof = $row_data['Donation_Proof'];
                                    $Donation_ProofSpent = $row_data['Donation_ProofSpent'];
                                    $Donation_Purpose = $row_data['Donation_Purpose'];
                                    $Donor_Name = $row_data['Donor_Name'];
                                    $Donation_Time = $row_data['Donation_Time'];
                                }
                            }
                                ?>
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Donation</strong>
                            </div>
                            <div class="card-body">
                            <form action="save_reviewDonation.php" method="POST" enctype="multipart/form-data">
                            <label >Proof of Donation</label><br>
                            <center><img src="<?php echo $Donation_Proof; ?>"><br></center><br>
                            <label>Donation Amount:</label>
                            <input type="number" name="amount" class="form-control" required><br>
                            <input type="hidden" name="Donation_ID" class="form-control" value="<?php echo $Donation_ID; ?>" required><br>
                          
                                <button type="submit" class="btn btn-primary btn-flat m-b-30 m-t-30" onclick="return confirm('Are you sure you want to submit donation entry?')">Submit</button>

                                </form>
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