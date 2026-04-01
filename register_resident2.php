<?php
ob_start();
session_start();

// SESSION CHECKS
$session_id = $_SESSION['session_ID'] ?? null;
$session_type = $_SESSION['session_type'] ?? null;
$session_purok = $_SESSION['session_purok'] ?? null;
$session_name = $_SESSION['session_Name'] ?? null;
$session_status = $_SESSION['session_Status'] ?? null;

if (!$session_id) { header("Location: login.php?e=Please login"); exit; }
if ($session_type != '3') { header("location:login.php?e=Restricted Area"); exit; }
if ($session_status != 'Active') { header("location:login.php?e=Wait for your account to verify by the admin"); exit; }

include('header.php'); 
include('db_connect.php'); // DB connection

// --- Fetch next house number for current purok ---
$nextHouseNumber = 1;
$purok = $session_purok;

$stmt = $conn->prepare("SELECT MAX(house_number) AS max_house FROM tbl_users WHERE purok = ?");
$stmt->bind_param("s", $purok);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $nextHouseNumber = intval($row['max_house']) + 1;
}
$stmt->close();
?>

<body>
<?php include('bhwsidebar.php'); ?>

<div id="right-panel" class="right-panel">
<header id="header" class="header">
    <div class="header-menu">
        <div class="col-sm-7">
            <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa-tasks"></i></a>
        </div>
        <div class="col-sm-5">
            <div class="user-area dropdown float-right">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                    <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
                </a>
                <div class="user-menu dropdown-menu">                       
                    <a class="nav-link" href="login.php"><i class="fa fa-power-off"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="breadcrumbs">
    <div class="col-sm-4">
        <div class="page-header float-left">
            <div class="page-title"><h1>Household Registration</h1></div>
        </div>
    </div>
    <div class="col-sm-8">
        <div class="page-header float-right">
            <div class="page-title">
                <ol class="breadcrumb text-right">
                    <li class="active">Welcome, <?php echo htmlspecialchars($session_name); ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div id="formContainer">
    <!-- Form content will be injected here -->
</div>

<div id="preview"></div>
<button onclick="submitHousehold()">Submit All</button>

<script>
let heads = [];
let currentHeadIndex = null;

// Start by showing the first head form
showHeadForm();

function showHeadForm() {
    const container = document.getElementById('formContainer');
    container.innerHTML = `
       <h4>Additional Head #${headIndex + 1}</h4>
        <div class="form-row">
            <div class="form-group col-sm-4">
                <label>Role in Family</label>
                <select name="head_role[]" class="form-control" required>
                    <option>Head of Family</option>
                    <option>Spouse</option>
                    <option>Son</option>
                    <option>Daughter</option>
                </select>
            </div>
            <div class="form-group col-sm-4"><label>Firstname</label><input type="text" name="head_firstname[]" class="form-control" required></div>
            <div class="form-group col-sm-4"><label>Middlename</label><input type="text" name="head_middlename[]" class="form-control"></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-4"><label>Lastname</label><input type="text" name="head_lastname[]" class="form-control head-lastname" required></div>
            <div class="form-group col-sm-3"><label>Age</label><input type="number" class="form-control head-age" readonly></div>
            <div class="form-group col-sm-5"><label>Birthdate</label><input type="date" name="head_birthdate[]" class="form-control head-bdate" required></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-4">
                <label>Sex</label>
                <select name="head_sex[]" class="form-control" required>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="form-group col-sm-5"><label>Phone Number</label><input type="tel" name="head_phone[]" class="form-control" placeholder="+63..." required></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-4"><label>Purok</label><input type="text" name="head_purok[]" class="form-control" value="${purok}" readonly></div>
            <div class="form-group col-sm-4"><label>House Number</label><input type="text" name="head_house[]" class="form-control head-house" value="${nextHouseNumber}" readonly required></div>
            <div class="form-group col-sm-4"><label>Street</label><input type="text" name="head_street[]" class="form-control" required></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-6"><label>Email (Optional)</label><input type="email" name="head_email[]" class="form-control"></div>
            <div class="form-group col-sm-6"><label>Password</label><input type="password" name="head_password[]" class="form-control"></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-6"><label>Photo (Optional)</label><input type="file" name="head_photo[]" class="form-control" accept="image/*"></div>
        </div>
    </div>`);

function saveHead() {
    const first = document.getElementById('headFirst').value.trim();
    const last = document.getElementById('headLast').value.trim();
    if(!first || !last) { alert('Fill all fields'); return; }

    heads.push({ first_name: first, last_name: last, members: [] });
    currentHeadIndex = heads.length - 1;
    updatePreview();
    showMemberForm();
}

function showMemberForm() {
    const container = document.getElementById('formContainer');
    container.innerHTML = `
       <h5>Member #${idx}</h5>
        <input type="hidden" name="member_head_index[]" value="${headIdx}">
        <div class="form-row">
            <div class="form-group col-sm-4">
                <label>Role</label>
                <select name="member_role[]" class="form-control" required>
                    <option>Spouse</option>
                    <option>Son</option>
                    <option>Daughter</option>
                    <option>Mother</option>
                    <option>Father</option>
                    <option>Sibling</option>
                    <option>Grandparent</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="form-group col-sm-4"><label>Firstname</label><input type="text" name="member_firstname[]" class="form-control" required></div>
            <div class="form-group col-sm-4"><label>Middlename</label><input type="text" name="member_middlename[]" class="form-control"></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-4">
                <label>Lastname</label>
                <input type="text" name="member_lastname[]" class="form-control member-lastname" readonly required>
                <div><input type="checkbox" class="allow-lastname-change"> Different Lastname?</div>
            </div>
            <div class="form-group col-sm-3"><label>Age</label><input type="number" name="member_age[]" class="form-control member-age" readonly></div>
            <div class="form-group col-sm-5"><label>Birthdate</label><input type="date" name="member_birthdate[]" class="form-control member-bdate" required></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-4"><label>Purok</label><input type="text" name="member_purok[]" class="form-control" readonly></div>
            <div class="form-group col-sm-4"><label>House Number</label><input type="text" name="member_house[]" class="form-control" readonly required></div>
            <div class="form-group col-sm-4"><label>Street</label><input type="text" name="member_street[]" class="form-control" required></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-6"><label>Photo (Optional)</label><input type="file" name="member_photo[]" class="form-control" accept="image/*"></div>
        </div>
    </div>`;
}

function addMember() {
    const first = document.getElementById('memberFirst').value.trim();
    if(!first) { alert('Enter member first name'); return; }
    heads[currentHeadIndex].members.push({ first_name: first, last_name: heads[currentHeadIndex].last_name });
    updatePreview();
    document.getElementById('memberFirst').value = ''; // clear for next member
}

function addNextHead() {
    showHeadForm();
}

function finishMembers() {
    // Go back to main form (optionally allow adding another head)
    document.getElementById('formContainer').innerHTML = `<p>All heads and members entered. Click Submit to save.</p>
    <button onclick="showHeadForm()">Add Additional Head</button>`;
}

function updatePreview() {
    const preview = document.getElementById('preview');
    preview.innerHTML = '';
    heads.forEach((head, i) => {
        let html = `<strong>Head ${i+1}:</strong> ${head.first_name} ${head.last_name}<br>`;
        head.members.forEach((m,j) => {
            html += `&nbsp;&nbsp;Member ${j+1}: ${m.first_name} ${m.last_name}<br>`;
        });
        preview.innerHTML += html + '<br>';
    });
}

function submitHousehold() {
    if(heads.length === 0) { alert('Add at least one head'); return; }
    fetch('save_household.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify(heads)
    })
    .then(res => res.text())
    .then(data => alert(data))
    .catch(err => console.error(err));
}

let purok = "<?php echo $session_purok; ?>";
let nextHouseNumber = "<?php echo $nextHouseNumber; ?>";
let headIndex = $('#headContainer .head-card').length; // start from number of existing heads
let memberIndex = 0;

function calculateAge(dob){
    const birth = new Date(dob);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    const d = today.getDate() - birth.getDate();
    if (m < 0 || (m === 0 && d < 0)) age--;
    return age >= 0 ? age : '';
}

// APPLY HEAD DATA TO MEMBERS
function applyHeadData(headIdx){
    const currentHead = $(`.head-card[data-head-index="${headIdx}"]`);
    if (!currentHead.length) return;
    const ln = currentHead.find('input.head-lastname').val() || '';
    const purokVal = currentHead.find('input[name="head_purok[]"]').val() || '';
    const house = currentHead.find('input[name="head_house[]"]').val() || '';
    const street = currentHead.find('input[name="head_street[]"]').val() || '';

    $(`#memberContainer .member-card[data-head-index="${headIdx}"]`).each(function(){
        if (!$(this).find('.allow-lastname-change').prop('checked')){
            $(this).find('input.member-lastname').val(ln).prop('readonly', true);
        }
        $(this).find('input[name="member_purok[]"]').val(purokVal);
        $(this).find('input[name="member_house[]"]').val(house);
        $(this).find('input[name="member_street[]"]').val(street);
    });
}
</script>


