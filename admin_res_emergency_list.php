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
                           
                        </div>

                        <div class="dropdown for-message">
                           
                            
                        </div>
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
                        <h1>Verify Emergency</h1>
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

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fa fa-list"></i> Resident Emergency Reports</h5>
           
        </div>

        <div class="card-body">

            <!-- 🔍 Filter Section -->
            <form method="GET" class="filter-section row g-2">
                <div class="col-md-4">
                    <input type="text" name="keyword" value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>" class="form-control" placeholder="Search by location or description...">
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="Fire" <?= (isset($_GET['type']) && $_GET['type'] == 'Fire') ? 'selected' : '' ?>>Fire</option>
                        <option value="Medical" <?= (isset($_GET['type']) && $_GET['type'] == 'Medical') ? 'selected' : '' ?>>Medical</option>
                        <option value="Natural Disaster" <?= (isset($_GET['type']) && $_GET['type'] == 'Natural Disaster') ? 'selected' : '' ?>>Natural Disaster</option>
                        <option value="Other" <?= (isset($_GET['type']) && $_GET['type'] == 'Other') ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
             <div class="col-md-3">
    <select name="status" class="form-control">
        <option value="">All Status</option>
        <option value="Pending Verification" <?= (isset($_GET['status']) && $_GET['status'] == 'Pending Verification') ? 'selected' : '' ?>>Pending Verification</option>
        <option value="Verified" <?= (isset($_GET['status']) && $_GET['status'] == 'Verified') ? 'selected' : '' ?>>Verified</option>
        <option value="Rejected" <?= (isset($_GET['status']) && $_GET['status'] == 'Rejected') ? 'selected' : '' ?>>Rejected</option>
    </select>
</div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                </div>
            </form>

            <?php
            // 🧮 Apply filters
            $where = [];
            if (!empty($_GET['keyword'])) {
                $keyword = "%" . $connectDB->real_escape_string($_GET['keyword']) . "%";
                $where[] = "(r.Emergency_Location LIKE '$keyword' OR r.Emergency_Description LIKE '$keyword')";
            }
            if (!empty($_GET['type'])) {
                $type = $connectDB->real_escape_string($_GET['type']);
                $where[] = "r.Emergency_Type = '$type'";
            }
            if (!empty($_GET['status'])) {
                $status = $connectDB->real_escape_string($_GET['status']);
                $where[] = "r.Emergency_Status = '$status'";
            }

            $whereSQL = "";
            if (count($where) > 0) {
                $whereSQL = "WHERE " . implode(" AND ", $where);
            }

            // 🧾 Fetch filtered results
            $query = "SELECT r.*, u.firstname, u.lastname 
                      FROM tbl_res_emergency r 
                      LEFT JOIN tbl_users u ON r.Resident_ID = u.id 
                      $whereSQL
                      ORDER BY r.Emergency_ID DESC";

            $result = $connectDB->query($query);

            if ($result->num_rows > 0) {
                echo '<div class="table-responsive mt-3">';
                echo '<table class="table table-hover table-bordered align-middle text-center">';
                echo '<thead>
                        <tr>
                            <th>ID</th>
                            <th>Resident</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Photo</th>
                            <th>Action</th>
                        </tr>
                      </thead>';
                echo '<tbody>';

                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . $row['Emergency_ID'] . '</td>';
                    echo '<td>' . htmlspecialchars($row['firstname'] . ' ' . $row['lastname']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Emergency_Location']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Emergency_Type']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Emergency_Description']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Date']) . '</td>';

                    $statusColor = $row['Emergency_Status'] == 'Verified' ? 'bg-success' : 'bg-warning text-dark';
                    echo '<td><span class="badge ' . $statusColor . '">' . htmlspecialchars($row['Emergency_Status']) . '</span></td>';
                    
                    // ✅ Clickable photo (opens modal)
                    if (!empty($row['photo'])) {
                        echo '<td>
                                <img src="' . htmlspecialchars($row['photo']) . '" 
                                     class="photo-thumb"
                                     alt="Emergency Photo"
                                     data-bs-toggle="modal"
                                     data-bs-target="#photoModal"
                                     onclick="viewPhoto(\'' . htmlspecialchars($row['photo']) . '\')">
                              </td>';
                    } else {
                        echo '<td><span class="text-muted">No Image</span></td>';
                    }

            if ($row['Emergency_Status'] !== 'Rejected') {
    echo '<td>
        <a href="admin_verify_emergency.php?id=' . $row['Emergency_ID'] . '" 
           class="btn btn-success btn-sm verify-btn"
           onclick="return confirm(\'Verify this emergency and move to main emergency list?\')">
           <i class="fa fa-check"></i> Verify
        </a>

        <!-- Reject Button -->
        <button type="button" class="btn btn-danger btn-sm ml-1" data-toggle="modal" data-target="#rejectModal' . $row['Emergency_ID'] . '">
          <i class="fa fa-times"></i> Reject
        </button>

        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal' . $row['Emergency_ID'] . '" tabindex="-1" aria-labelledby="rejectLabel' . $row['Emergency_ID'] . '" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <form action="admin_reject_emergency.php" method="POST">
                <div class="modal-header bg-danger text-white">
                  <h5 class="modal-title" id="rejectLabel' . $row['Emergency_ID'] . '">Reject Emergency Report</h5>
                  <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="Emergency_ID" value="' . $row['Emergency_ID'] . '">
                  <p><strong>Location:</strong> ' . htmlspecialchars($row['Emergency_Location']) . '</p>
                  <p><strong>Type:</strong> ' . htmlspecialchars($row['Emergency_Type']) . '</p>
                  <div class="form-group">
                    <label for="reason" class="fw-bold">Reason for Rejection</label>
                    <textarea name="reason" class="form-control" rows="3" placeholder="Enter reason..." required></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-danger">Reject</button>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </td>';
} else {
    echo '<td><span class="text-muted">No Actions</span></td>';
}

                    echo '</tr>';
                }

                echo '</tbody></table></div>';
            } else {
                echo '<div class="alert alert-info text-center mt-3">No emergencies found matching your filters.</div>';
            }

            $connectDB->close();
            ?>
        </div>
    </div>
</div>

<!-- 🖼️ Image Modal -->
<div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fa fa-image"></i> Emergency Photo</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalImage" src="" alt="Emergency Photo">
      </div>
    </div>
  </div>
</div>

<script>
function viewPhoto(src) {
    document.getElementById('modalImage').src = src;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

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
<style>
          .card {
            background-color: #2a2f3e;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .card-header {
            background-color: #1f2330;
            color: #ffffff;
            border-bottom: 1px solid #3a3f52;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .table {
            color: #f8f9fa;
        }
        .table thead {
            background-color: #34394c;
            color: #ffffff;
        }
        .table-hover tbody tr:hover {
            background-color: #2e3446;
        }
        .photo-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #3b4257;
            cursor: pointer;
            transition: 0.2s ease;
        }
        .photo-thumb:hover {
            transform: scale(1.05);
        }
        .verify-btn {
            background-color: #00b894;
            border: none;
            color: #fff;
        }
        .verify-btn:hover {
            background-color: #019875;
        }
        .filter-section {
            background: #2a2f3e;
            border-radius: 10px;
            padding: 15px 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.25);
            margin-bottom: 20px;
        }
        .form-control, select {
            background-color: #34394c;
            color: #fff;
            border: 1px solid #4b5166;
        }
        .form-control:focus {
            background-color: #3a4052;
            color: #fff;
            border-color: #00b894;
            box-shadow: none;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056d2;
        }
        .badge.bg-warning {
            background-color: #ffc107;
            color: #1f2330;
        }
        .badge.bg-success {
            background-color: #28a745;
        }
        .alert-info {
            background-color: #2a2f3e;
            color: #dfe6ee;
            border: 1px solid #3a3f52;
        }
        a.btn-light {
            background-color: #3a3f52;
            color: #f8f9fa;
            border: none;
        }
        a.btn-light:hover {
            background-color: #4b5166;
        }
        /* Modal styling */
        .modal-content {
            background-color: #2a2f3e;
            border-radius: 10px;
            color: #fff;
        }
        .modal-header {
            border-bottom: 1px solid #3a3f52;
        }
        .modal-body img {
            width: 100%;
            border-radius: 10px;
        }
    </style>
</body>
</html>