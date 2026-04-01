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


       <!-- Mission List -->
  <div class="card shadow-sm">
    <div class="card-header text-white" style="background: #2c303b;">
      <strong>Medical Mission Announcements</strong>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="missionsTable" class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr style="background: #2c303b;">
              <th>ID</th>
              <th>Date</th>
              <th>Description</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $connectDB->query("SELECT * FROM tbl_medical_mission ORDER BY mission_date DESC");
            while ($row = $result->fetch_assoc()):
            ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo date("F j, Y", strtotime($row['mission_date'])); ?></td>
               <td style="white-space: wrap; max-width: 400px;">
    <?php 
        $fullText = htmlspecialchars($row['mission_description']);
        $maxLength = 150; // number of characters to show initially
    ?>
    <span class="mission-text">
        <?php 
            if(strlen($fullText) > $maxLength){
                $shortText = substr($fullText, 0, $maxLength);
                echo nl2br($shortText);
                echo '... <a href="javascript:void(0);" class="show-more">Show More</a>';
                echo '<span class="more-text" style="display:none;">' . nl2br(substr($fullText, $maxLength)) . ' <a href="javascript:void(0);" class="show-less">Show Less</a></span>';
            } else {
                echo nl2br($fullText);
            }
        ?>
    </span>
</td>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const showMoreLinks = document.querySelectorAll(".show-more");
    const showLessLinks = document.querySelectorAll(".show-less");

    showMoreLinks.forEach(link => {
        link.addEventListener("click", function() {
            this.style.display = "none";
            this.nextElementSibling.style.display = "inline";
        });
    });

    showLessLinks.forEach(link => {
        link.addEventListener("click", function() {
            this.parentElement.style.display = "none";
            this.parentElement.previousElementSibling.style.display = "inline";
        });
    });
});
</script>

                <td>
                  <span class="badge 
                    <?php echo ($row['mission_status'] == 'Completed') ? 'bg-success' : 
                               (($row['mission_status'] == 'Ongoing') ? 'bg-warning text-dark' : 'bg-secondary'); ?>">
                    <?php echo $row['mission_status']; ?>
                  </span>
                </td>
                <td>
                  <a href="edit_mission.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                    <i class="fa fa-edit"></i> Edit Status
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>


            <!--/.col-->

        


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