<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];
   
	 
    if($session_type != '3'){
       header("location:login.php?e=Restricted Area");  
    }
    if($session_status != 'Active'){
        header("location:login.php?e= Your account status is inactive");  
     }
    ?>

<?php include ('header.php'); ?>
<body>
    <?php include ('bhwsidebar.php'); ?>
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
<?php
date_default_timezone_set('Asia/Manila');
$today = date('Y-m-d');

// ========== TOTAL ==========
$query_total = "SELECT COUNT(*) AS count_total 
                FROM tbl_users 
                WHERE user_type = 2
                AND purok = '$session_address'";
$result_total = $connectDB->query($query_total);
$count_total = ($result_total && $result_total->num_rows > 0) ? $result_total->fetch_assoc()['count_total'] : 0;

// ========== DAILY ==========
$query_day = "SELECT COUNT(*) AS count_day
              FROM tbl_users
              WHERE DATE(created_at) = CURDATE()
              AND user_type = 2
              AND purok = '$session_address'";
$result_day = $connectDB->query($query_day);
$count_day = ($result_day && $result_day->num_rows > 0) ? $result_day->fetch_assoc()['count_day'] : 0;

// ========== WEEKLY ==========
$query_week = "SELECT COUNT(*) AS count_week
               FROM tbl_users
               WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)
               AND user_type = 2
               AND purok = '$session_address'";
$result_week = $connectDB->query($query_week);
$count_week = ($result_week && $result_week->num_rows > 0) ? $result_week->fetch_assoc()['count_week'] : 0;

// ========== MONTHLY ==========
$query_month = "SELECT COUNT(*) AS count_month
                FROM tbl_users
                WHERE YEAR(created_at) = YEAR(CURDATE())
                AND MONTH(created_at) = MONTH(CURDATE())
                AND user_type = 2
                AND purok = '$session_address'";
$result_month = $connectDB->query($query_month);
$count_month = ($result_month && $result_month->num_rows > 0) ? $result_month->fetch_assoc()['count_month'] : 0;

// ========== YEARLY ==========
$query_year = "SELECT COUNT(*) AS count_year
               FROM tbl_users
               WHERE YEAR(created_at) = YEAR(CURDATE())
               AND user_type = 2
               AND purok = '$session_address'";
$result_year = $connectDB->query($query_year);
$count_year = ($result_year && $result_year->num_rows > 0) ? $result_year->fetch_assoc()['count_year'] : 0;

?>


<div class="container-fluid mt-4">
  <div class="row justify-content-center">

    <!-- Residents Registered Today -->
    <div class="col-md-5 mb-4">
      <div class="card dashboard-card shadow-lg border-0 rounded-4">
        <div class="card-body d-flex align-items-center p-4">
          <div class="icon-box bg-gradient-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
            <i class="fa fa-user-plus fa-lg"></i>
          </div>
          <div>
            <h6 class="text-muted mb-1">Residents Registered Today</h6>
            <h2 class="fw-bold mb-0 text-dark"><?php echo $count_day ; ?></h2>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Residents -->
    <div class="col-md-5 mb-4">
      <div class="card dashboard-card shadow-lg border-0 rounded-4">
        <div class="card-body d-flex align-items-center p-4">
          <div class="icon-box bg-gradient-success text-white rounded-circle d-flex align-items-center justify-content-center me-3">
            <i class="fa fa-users fa-lg"></i>
          </div>
          <div>
            <h6 class="text-muted mb-1">Total Registered Residents</h6>
            <h2 class="fw-bold mb-0 text-dark"><?php echo $count_total; ?></h2>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- 📊 Resident Registration Statistics Graph -->
  <div class="row justify-content-center mt-4">
    <div class="col-lg-10">
      <div class="card border-0 shadow-lg rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="fa fa-chart-bar"></i> Resident Registration Statistics</h5>
          <span class="badge bg-light text-dark fw-bold">Total: <?php echo $count_total; ?></span>
        </div>
        <div class="card-body p-4">
          <canvas id="residentChart" height="120"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('residentChart').getContext('2d');
const residentChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Today', 'This Week', 'This Month', 'This Year'],
        datasets: [{
            label: 'Registered Residents',
            data: [
                <?php echo $count_day; ?>,
                <?php echo $count_week; ?>,
                <?php echo $count_month; ?>,
                <?php echo $count_year; ?>
            ],
            backgroundColor: [
                'rgba(0, 123, 255, 0.8)',
                'rgba(40, 167, 69, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(111, 66, 193, 0.8)'
            ],
            borderRadius: 10,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Resident Registration Overview',
                color: '#333',
                font: { size: 16, weight: 'bold' }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { color: '#444', stepSize: 1 },
                grid: { color: '#eee' }
            },
            x: {
                ticks: { color: '#444' },
                grid: { display: false }
            }
        },
        animation: {
            duration: 1200,
            easing: 'easeOutBounce'
        }
    }
});
</script>

<!-- 💅 Dashboard Styles -->
<style>
.dashboard-card {
  background: #ffffff;
  transition: all 0.3s ease;
}
.dashboard-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}
.icon-box {
  width: 60px;
  height: 60px;
  font-size: 1.5rem;
}
.bg-gradient-primary {
  background: linear-gradient(135deg, #007bff, #00a8ff);
}
.bg-gradient-success {
  background: linear-gradient(135deg, #28a745, #5be584);
}
h6 {
  letter-spacing: 0.5px;
}
canvas {
  margin-top: 10px;
}
.card-header {
  border-top-left-radius: 1rem !important;
  border-top-right-radius: 1rem !important;
}
</style>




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