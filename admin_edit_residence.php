<?php 
ob_start(); 
session_start(); 

$session_id = $_SESSION['session_ID'] ?? '';
$session_type = $_SESSION['session_type'] ?? '';
$session_address = $_SESSION['session_Address'] ?? '';
$session_name = $_SESSION['session_Name'] ?? '';
$session_status = $_SESSION['session_Status'] ?? '';

if($session_type != '1'){
    header("location:login.php?e=Restricted Area");  
    exit;
}
if($session_status != 'Active'){
    header("location:login.php?e= Your account status is inactive");  
    exit;
}
?>

<?php include('header.php'); ?>
<body>
<?php include('sidebar.php'); ?>

<div id="right-panel" class="right-panel">

    <!-- Header -->
    <header id="header" class="header">
        <div class="header-menu d-flex justify-content-between">
            <div class="d-flex align-items-center">
                <a id="menuToggle" class="menutoggle"><i class="fa fa-tasks"></i></a>
            </div>
            <div class="user-area dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                    <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
                </a>
                <div class="user-menu dropdown-menu">
                    <a class="nav-link" href="login.php"><i class="fa fa-power-off"></i> Logout</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Breadcrumbs -->
    <div class="breadcrumbs d-flex flex-column flex-md-row justify-content-between align-items-center p-3">
        <h2 class="mb-2 mb-md-0">Update Residence Information</h2>
        <span>Welcome, <?php echo $session_name; ?></span>
    </div>

    <div class="content mt-3">
        <div class="container">

            <!-- Alert -->
            <?php
            $e = isset($_GET['e']) ? htmlspecialchars($_GET['e']) : '';
            if (!empty($e)):
            ?>
            <div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
                <span class="badge badge-pill badge-success">Success</span> <?php echo $e; ?>
                <button type="button" class="close" onclick="closeAlert()">&times;</button>
            </div>
            <?php endif; ?>

            <?php
            if (!isset($_GET['id'])) die("No Head ID provided");
            $head_id = intval($_GET['id']);
            $stmt = $connectDB->prepare("SELECT * FROM tbl_users WHERE id=? LIMIT 1");
            $stmt->bind_param("i",$head_id);
            $stmt->execute();
            $head = $stmt->get_result()->fetch_assoc();

            $stmt2 = $connectDB->prepare("SELECT * FROM tbl_family_members WHERE head_id=?");
            $stmt2->bind_param("i",$head_id);
            $stmt2->execute();
            $family = $stmt2->get_result();
            ?>

            <!-- Edit Head Form -->
            <form action="update_head.php" method="POST">
            <input type="hidden" name="id" value="<?=$head['id']?>">

            <div class="card mb-4 shadow-sm p-3">
                <div class="d-flex flex-column flex-md-row align-items-center">
                    <div class="text-center mb-3 mb-md-0 mr-md-3">
                        <img src="<?=$head['photo']?>" onerror="this.src='images/noimage.png'" class="rounded img-fluid" style="max-width:150px;">
                    </div>
                    <div class="flex-fill w-100">
                        <div class="form-group mb-2">
                            <label>First Name</label>
                            <input name="firstname" class="form-control" value="<?=$head['firstname']?>" required>
                        </div>
                        <div class="form-group mb-2">
                            <label>Last Name</label>
                            <input name="lastname" class="form-control" value="<?=$head['lastname']?>" required>
                        </div>
                        <div class="form-row">
                            <div class="col-6 col-md-4 mb-2">
                                <label>Sex</label>
                                <select class="form-control" name="sex">
                                    <option <?=($head['sex']=="Male")?"selected":""?>>Male</option>
                                    <option <?=($head['sex']=="Female")?"selected":""?>>Female</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-4 mb-2">
                                <label>Age</label>
                                <input type="number" class="form-control" name="age" value="<?=$head['age']?>">
                            </div>
                            <div class="col-12 col-md-4 mb-2">
                                <label>Birthdate</label>
                                <input type="date" class="form-control" name="birth" value="<?=$head['birth']?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-12 col-md-6 mb-2">
                                <label>Email</label>
                                <input class="form-control" name="email" value="<?=$head['email']?>">
                            </div>
                            <div class="col-12 col-md-6 mb-2">
                                <label>Phone</label>
                                <input class="form-control" name="Phone" value="<?=$head['Phone']?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-12 col-md-6 mb-2">
                                <label>Street</label>
                                <input class="form-control" name="street" value="<?=$head['street']?>">
                            </div>
                            <div class="col-6 col-md-3 mb-2">
                                <label>House #</label>
                                <input class="form-control" name="house_number" value="<?=$head['house_number']?>">
                            </div>
                            <div class="col-6 col-md-3 mb-2">
                                <label>Purok</label>
                                <input class="form-control" name="purok" value="<?=$head['purok']?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right mt-3">
                    <button class="btn btn-success btn-lg">Save Head Changes</button>
                </div>
            </div>
            </form>

            <!-- Family Members -->
            <h4 class="mb-3">Family Members</h4>
            <div class="row">
                <?php while($row = $family->fetch_assoc()): ?>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="card shadow-sm">
                        <img src="<?=$row['photo']?>" class="card-img-top" onerror="this.src='images/noimage.png'">
                        <div class="card-body">
                            <h5 class="card-title"><?=$row['firstname']." ".$row['lastname']?></h5>
                            <p class="card-text"><b>Role:</b> <?=$row['role_in_family']?></p>
                            <p class="card-text"><b>Age:</b> <?=$row['age']?></p>
                            <button type="button" class="btn btn-primary btn-sm w-100 mb-1" data-toggle="modal" data-target="#edit<?=$row['id']?>">Edit Member</button>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="edit<?=$row['id']?>">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="update_member.php" method="POST">
                                    <input type="hidden" name="id" value="<?=$row['id']?>">
                                    <div class="modal-header bg-primary text-white">
                                        <h5>Edit Member</h5>
                                        <button class="close text-white" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <label>First Name</label>
                                        <input class="form-control mb-2" name="firstname" value="<?=$row['firstname']?>">
                                        <label>Last Name</label>
                                        <input class="form-control mb-2" name="lastname" value="<?=$row['lastname']?>">
                                        <label>Role</label>
                                        <input class="form-control mb-2" name="role" value="<?=$row['role_in_family']?>">
                                        <label>Sex</label>
                                        <select class="form-control mb-2" name="sex">
                                            <option <?=($row['sex']=="Male")?"selected":""?>>Male</option>
                                            <option <?=($row['sex']=="Female")?"selected":""?>>Female</option>
                                        </select>
                                        <label>Age</label>
                                        <input type="number" class="form-control mb-2" name="age" value="<?=$row['age']?>">
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-success w-100">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
window.onload = function() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) {
        setTimeout(() => { alertBox.style.display = "none"; }, 5000);
    }
};
function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) alertBox.style.display = "none";
}
</script>

<style>
body { background: #f1f3f8; }
.card { border-radius: 12px; overflow: hidden; }
.card-img-top { max-height: 200px; object-fit: cover; }
@media (max-width: 767px) {
    .form-row { flex-direction: column; }
}
</style>

</body>
</html>
