<?php
ob_start();
session_start();


if (!isset($_SESSION['session_ID'])) {
    header("Location: login.php?e=Please login");
    exit;
}
if ($_SESSION['session_type'] != '1') {
    header("location:login.php?e=Restricted Area");
    exit;
}
if ($_SESSION['session_Status'] != 'Active') {
    header("location:login.php?e=Wait for account verification");
    exit;
}

$session_name = htmlspecialchars($_SESSION['session_Name']);
?>

<?php include('header.php'); ?>
<body>
<?php include('sidebar.php'); ?>

<div id="right-panel" class="right-panel">

<header id="header" class="header">
    <div class="header-menu">
        <div class="col-sm-7">
            <a id="menuToggle" class="menutoggle pull-left">
                <i class="fa fa-tasks"></i>
            </a>
        </div>
        <div class="col-sm-5">
            <div class="user-area dropdown float-right">
                <a class="dropdown-toggle" data-toggle="dropdown">
                    <img class="user-avatar rounded-circle" src="images/admin.jpg">
                </a>
                <div class="user-menu dropdown-menu">
                    <a class="nav-link" href="login.php">
                        <i class="fa fa-power-off"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="breadcrumbs">
    <div class="col-sm-4">
        <h1>Barangay Health Workers Information</h1>
    </div>
    <div class="col-sm-8 text-right pt-2">
        Welcome, <?= $session_name ?>
    </div>
</div>

<div class="content mt-3">
    <div class="col-sm-12">
        <?php if (!empty($_GET['e'])): ?>
            <div id="alertBox" class="alert alert-success alert-dismissible fade show">
                <span class="badge badge-pill badge-success">Success</span>
                <?= htmlspecialchars($_GET['e']) ?>
                <button class="close" onclick="closeAlert()">
                    <span>&times;</span>
                </button>
            </div>
        <?php endif; ?>
    </div>

<style>
.reg-card {max-width: 900px;margin:auto;border-radius:20px;box-shadow:0 8px 25px rgba(0,0,0,0.1);}
.reg-header {background:linear-gradient(135deg,#6a8dff,#8e5cff);padding:40px;color:white;text-align:center;}
.reg-body {padding:30px;background:#f7f9fc;}
.photo-preview {width:130px;height:130px;border-radius:15px;object-fit:cover;display:none;}
</style>

<div class="container mt-4 mb-5">
<div class="reg-card">

    <div class="reg-header">
        <h2>Add New BHW Record</h2>
    </div>

    <div class="reg-body">

<form action="save_bhw.php" method="POST" id="bhwForm" novalidate>

    <h5 class="mb-3">BHW Information</h5>

    <div class="form-row">
        <div class="form-group col-sm-4">
            <label>Firstname</label>
            <input type="text" name="head_firstname" class="form-control" required>
        </div>

        <div class="form-group col-sm-4">
            <label>Middlename</label>
            <input type="text" name="head_middlename" class="form-control">
        </div>

        <div class="form-group col-sm-4">
            <label>Lastname</label>
            <input type="text" name="head_lastname" class="form-control" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-sm-3">
            <label>Age</label>
            <input type="number" name="head_age" id="head_age" class="form-control" readonly>
        </div>

        <div class="form-group col-sm-5">
            <label>Birthdate</label>
            <input type="date" name="head_birthdate" id="head_birthdate" class="form-control" required>
        </div>

        <div class="form-group col-sm-4">
            <label>Purok</label>
                <select id="purok" name="purok" class="form-control">
    <option value="">--Choose a Purok--</option>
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
    </div>

    <div class="form-row">
        <div class="form-group col-sm-3">
            <label>Sex</label>
            <select name="head_sex" class="form-control" required>
                <option value="">--Select--</option>
                <option>Male</option>
                <option>Female</option>
            </select>
        </div>

        <div class="form-group col-sm-5">
            <label>Phone Number</label>
            <input type="tel" name="head_phone" class="form-control" placeholder="+63..." required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-sm-6">
            <label>Email</label>
            <input type="email" name="head_email" class="form-control">
        </div>

        <div class="form-group col-sm-6">
            <label>Password</label>
            <input type="password" name="head_password" class="form-control">
        </div>
    </div>

    <!-- CAMERA -->
    <div class="form-group">
    <label>Photo</label>
    
    <!-- Camera preview -->
    <video id="headVideo" autoplay muted playsinline style="display:none;width:100%;"></video>
    <canvas id="headCanvas" hidden></canvas>
    <img id="headPhotoPreview" class="photo-preview" style="max-width:200px; display:block; margin-top:10px;">

    <div class="mt-2">
        <button type="button" id="openHeadCamera" class="btn btn-success btn-sm">Open</button>
        <button type="button" id="captureHeadBtn" class="btn btn-primary btn-sm">Capture</button>
        <button type="button" class="btn btn-danger btn-sm" id="removePhotoBtn">Remove</button>
        <button type="button" id="stopHeadCameraBtn" class="btn btn-secondary btn-sm">Stop</button>
        
        <!-- Hidden input for unified photo -->
        <input type="hidden" name="head_photo" id="headPhotoInput">
    </div>

    <div class="form-row mt-2">
        <div class="form-group col-sm-6">
            <label>Or Upload Photo (Optional)</label>
            <input type="file" id="headPhotoFile" class="form-control" accept="image/*">
        </div>
    </div>
</div>


    <div class="text-right mt-4">
        <button type="submit" class="btn btn-success">Submit Registration</button>
    </div>

</form>

</div></div></div>

<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>

<script>
// Age calculator
document.getElementById("head_birthdate").addEventListener("change", function () {
    const b = new Date(this.value);
    if (!isNaN(b)) {
        const diff = Date.now() - b.getTime();
        document.getElementById("head_age").value =
            Math.floor(diff / (365.25 * 24 * 60 * 60 * 1000));
    }
});

// Camera
let headStream=null;
const video = document.getElementById('headVideo');
const canvas = document.getElementById('headCanvas');
const preview = document.getElementById('headPhotoPreview');
const hiddenInput = document.getElementById('headPhotoInput');
const fileInput = document.getElementById('headPhotoFile');

let stream = null;

// Open camera
document.getElementById('openHeadCamera').addEventListener('click', async () => {
    stream = await navigator.mediaDevices.getUserMedia({ video: true });
    video.srcObject = stream;
    video.style.display = 'block';
});

// Capture photo
document.getElementById('captureHeadBtn').addEventListener('click', () => {
    if (!stream) return alert('Camera not started');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    const dataURL = canvas.toDataURL('image/png');
    preview.src = dataURL;
    preview.style.display = 'block';
    hiddenInput.value = dataURL;

    // Stop camera after capture
    stopCamera();
});

// Stop camera
document.getElementById('stopHeadCameraBtn').addEventListener('click', stopCamera);

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
        video.style.display = 'none';
    }
}

// Remove photo
document.getElementById('removePhotoBtn').addEventListener('click', () => {
    preview.src = '';
    preview.style.display = 'none';
    hiddenInput.value = '';
    fileInput.value = '';
});

// File upload overrides hidden input
fileInput.addEventListener('change', () => {
    const file = fileInput.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
        hiddenInput.value = e.target.result; // Save as Base64
    };
    reader.readAsDataURL(file);
});

window.onbeforeunload=stopStream;

// Auto-hide alert
setTimeout(()=>{ let a=document.getElementById("alertBox"); if(a) a.style.display="none"; },4000);
</script>

</body>
</html>
