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
                                  
                                
                            </div>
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
                        <h1>Barangay Health Workers Information</h1>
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


    if (!isset($_GET['id'])) die("No Head ID provided");
    $head_id = intval($_GET['id']);

    /* ================= FETCH HEAD ================= */
    $stmt = $connectDB->prepare("SELECT * FROM tbl_users WHERE id=? LIMIT 1");
    $stmt->bind_param("i",$head_id);
    $stmt->execute();
    $head = $stmt->get_result()->fetch_assoc();

    /* ================= FETCH FAMILY ================= */
    $stmt2 = $connectDB->prepare("SELECT * FROM tbl_family_members WHERE head_id=?");
    $stmt2->bind_param("i",$head_id);
    $stmt2->execute();
    $family = $stmt2->get_result();
    ?>



    <style>
        body { background:#f1f3f8; }
        .profile-container {
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 4px 12px rgba(0,0,0,.1)
        }
        .profile-photo {
            max-width:150px;
            width:100%;
            border-radius:12px;
            border:4px solid #dee2e6
        }
        .header-tag {
            background:#007bff;
            color:white;
            padding:6px 15px;
            border-radius:30px;
            display:inline-block;
            margin-bottom:10px;
        }
        .info-input {
            width:100%;
            border:none;
            border-bottom:1px solid #ccc;
            background:#f9f9f9;
            padding:4px;
            border-radius:5px;
        }
        .member-card {
            background:white;
            border-radius:15px;
            overflow:hidden;
            border:1px solid #e0e0e0;
            box-shadow:0 4px 10px rgba(0,0,0,.05)
        }
        .member-body { padding:15px; }
    </style>


    <div class="container py-4">

    <!-- PAGE TITLE -->
    <div class="text-center mb-4">
        <h2>Edit BHW Profile</h2>
        <p class="text-muted">Modify details</p>
    </div>

    <!-- ================================================================= -->
    <!-- ===================== HEAD OF HOUSEHOLD ======================== -->
    <!-- ================================================================= -->
    <form action="bhw_update_head.php" method="POST">

    <input type="hidden" name="id" value="<?=$head['id']?>">

    <div class="profile-container mb-4">


    <div class="row align-items-center">

    <div class="col-md-3 text-center mb-3">
        <img src="<?=$head['photo']?>"
            onerror="this.src='images/noimage.png'"
            class="profile-photo">
    </div>

    <div class="col-md-9">

    <h3>
    <input name="firstname" class="info-input w-25"
        value="<?=$head['firstname']?>" required>

    <input name="lastname" class="info-input w-25"
        value="<?=$head['lastname']?>" required>
    </h3>

    <div class="row mt-2">

    <div class="col-md-4">
    <b>Sex:</b>
    <select class="info-input" name="sex">
    <option <?=($head['sex']=="Male")?"selected":""?>>Male</option>
    <option <?=($head['sex']=="Female")?"selected":""?>>Female</option>
    </select>
    </div>

    <div class="col-md-4">
    <b>Age:</b>
    <input type="number"
        class="info-input"
        name="age"
        value="<?=$head['age']?>">
    </div>

    <div class="col-md-4">
    <b>Birthdate:</b>
    <input type="date"
        class="info-input"
        name="birth"
        value="<?=$head['birth']?>">
    </div>

    <div class="col-md-6 mt-2">
    <b>Email:</b>
    <input class="info-input"
        name="email"
        value="<?=$head['email']?>">
    </div>

    <div class="col-md-6 mt-2">
    <b>Phone:</b>
    <input class="info-input"
        name="Phone"
        value="<?=$head['Phone']?>">
    </div>

   

    <div class="col-md-4 mt-2">
    <b>Purok:</b>
    <input class="info-input"
        name="purok"
        value="<?=$head['purok']?>">
    </div>

    </div>

    </div>

    </div>

    <div class="text-right mt-3">
    <button class="btn btn-success btn-lg px-5">
    Save Changes
    </button>
    </div>

    </form>

    <hr>

    <!-- ================================================================= -->
    <!-- ===================== FAMILY MEMBERS ============================ -->
    <!-- ================================================================= -->

    

    <div class="row">

    <?php while($row = $family->fetch_assoc()): ?>

    <div class="col-md-4 mb-4">
    <div class="member-card">

    <img src="<?=$row['photo']?>"
        class="w-100"
        onerror="this.src='images/noimage.png'">

    <div class="member-body">

    <h5><b><?=$row['firstname']." ".$row['lastname']?></b></h5>

    <p><b>Role:</b> <?=$row['role_in_family']?></p>
    <p><b>Age:</b> <?=$row['age']?></p>

    <button type="button" class="btn btn-primary btn-sm"
        data-toggle="modal"
        data-target="#edit<?=$row['id']?>">


    Edit Member
    </button>

    </div>
    </div>
    </div>


    <!-- ================================================= -->
    <!-- ============== EDIT MEMBER MODAL ================ -->
    <!-- ================================================= -->

    <div class="modal fade" id="edit<?=$row['id']?>">

    <div class="modal-dialog">
    <div class="modal-content">

    <form action="bhw_update_member.php" method="POST">

    <input type="hidden" name="id" value="<?=$row['id']?>">

    <div class="modal-header bg-primary text-white">
    <h5>Edit Member</h5>
    <button class="close text-white" data-dismiss="modal">&times;</button>
    </div>

    <div class="modal-body">

    <input class="form-control mb-2"
        name="firstname"
        value="<?=$row['firstname']?>">

    <input class="form-control mb-2"
        name="lastname"
        value="<?=$row['lastname']?>">

    <input class="form-control mb-2"
        name="role"
        value="<?=$row['role_in_family']?>">

    <select class="form-control mb-2"
            name="sex">

    <option <?=($row['sex']=="Male")?"selected":""?>>Male</option>
    <option <?=($row['sex']=="Female")?"selected":""?>>Female</option>

    </select>

    <input type="number"
        class="form-control mb-2"
        name="age"
        value="<?=$row['age']?>">

    <input class="form-control"
        name="phone"
        value="<?=$row['phone']?>">

    </div>

    <div class="modal-footer">
    <button class="btn btn-success">Save</button>
    </div>

    </form>

    </div>
    </div>
    </div>

    <?php endwhile; ?>

    </div>

    </div>



            
        
            </div> <!-- .content -->
        </div><!-- /#right-panel -->

        <!-- Right Panel -->

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>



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
        <script></script>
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
        
        .container { width: 85%; margin: 20px auto; background: #fff; padding: 25px;
            border: 1px solid #000; }
        h2 { text-align: center; text-transform: uppercase; margin-bottom: 20px; }
        h3 { margin-top: 25px; text-decoration: underline; font-size: 16px; }
        .form-row { display: flex; gap: 20px; margin-top: 10px; }
        .form-group { flex: 1; }
        label { font-weight: bold; font-size: 14px; display: block; margin-bottom: 5px; }
        input, select {
            width: 100%; padding: 6px; font-size: 14px;
            border: 1px solid #000; border-radius: 2px;
            background: #f0f0f0; color: #333;
        }
        input:disabled, select:disabled { background: #f0f0f0; }
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none;
            color: #007bff; font-weight: bold; }

            /* Optional: Hide everything else when printing */
    @media print {
        body * {
            visibility: hidden;
        }
        #printable-area, #printable-area * {
            visibility: visible;
        }
        #printable-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
    @media print {
    .back-btn {
        display: none !important;
    }
    }

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggles = document.querySelectorAll(".status-icon");

        toggles.forEach(toggle => {
            toggle.addEventListener("click", function () {
                let userId = this.getAttribute("data-id");
                let currentStatus = this.getAttribute("data-status");
                let newStatus = (currentStatus === "Active") ? "Inactive" : "Active";

                if (!confirm(`Are you sure you want to set this user as ${newStatus}?`)) {
                    return; // cancel action
                }

                fetch("toggle_status.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: `id=${userId}&status=${newStatus}`
                })
                .then(response => response.text())
                .then(data => {
                    if (newStatus === "Active") {
                        this.innerHTML = '<i class="fas fa-toggle-on text-success fa-2x"></i>';
                    } else {
                        this.innerHTML = '<i class="fas fa-toggle-off text-secondary fa-2x"></i>';
                    }
                    this.setAttribute("data-status", newStatus);
                })
                .catch(error => console.error("Error:", error));
            });
        });
    });
    </script>
    <script>
    function printProfile() {
    const printContents = document.getElementById("printable-area").innerHTML;
    const printWindow = window.open('', '', 'height=900,width=800');
    
    printWindow.document.write(`
        <html>
        <head>
            <title>Barangay Health Worker Profile</title>
            <style>
            body {
                font-family: Arial, sans-serif;
                margin: 30px;
                color: #333;
            }
            h2, h3 {
                text-align: center;
                margin-top: 10px;
                color: #222;
            }
            .form-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 10px;
            }
            .form-group {
                flex: 1;
                margin: 5px;
            }
            label {
                font-weight: bold;
                display: block;
                margin-bottom: 3px;
            }
            input {
                width: 100%;
                padding: 6px;
                border: 1px solid #ccc;
                border-radius: 4px;
                background: #f9f9f9;
            }
            input:disabled {
                color: #000;
            }
            hr {
                border: none;
                border-top: 1px solid #ccc;
                margin: 15px 0;
            }
            .container {
                width: 100%;
            }
            @media print {
                button, .back-btn {
                display: none;
                }
            }
            </style>
        </head>
        <body onload="window.print(); window.close();">
            ${printContents}
        </body>
        </html>
    `);
    printWindow.document.close();
    }
    </script>

    </body>
    </html>