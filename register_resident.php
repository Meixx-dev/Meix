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
<style type="text/css">
    .button-row {
    display: flex;
    flex-wrap: wrap;     /* allows wrapping on tablets and phones */
    justify-content: space-between;
    gap: 12px;           /* consistent spacing */
}

/* Medium screens (tablets) */
@media (max-width: 992px) {
    .button-row {
        justify-content: center;
    }

    .button-row button {
        flex: 1 1 45%;   /* two buttons per row */
    }
}

/* Small screens (phones) */
@media (max-width: 768px) {
    .button-row {
        flex-direction: column; /* stack vertically */
    }

    .button-row button {
        width: 100%;
        flex: unset;
    }
}
</style>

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

<div class="content mt-3">
<div class="container mt-4 mb-5">
<div class="reg-card" style="max-width:900px;margin:auto;box-shadow:0 8px 25px rgba(0,0,0,0.1);border-radius:20px;">
    <div class="reg-header" style="background:linear-gradient(135deg,#6a8dff,#8e5cff);padding:40px 20px;color:white;text-align:center;">
        <h2 class="mb-2">Add Household Record</h2>
    </div>
    <div class="reg-body" style="padding:40px 30px;background:#f7f9fc;">
        <form action="save_residence.php" method="POST" id="familyForm" enctype="multipart/form-data" novalidate>

            <!-- Head Selector Dropdown -->
<div class="head-selector mb-3">
    <label>Select Head</label>
    <select id="headDropdown" class="form-control">
        <option value="0" selected>Head #1</option>
    </select>
</div>


            <!-- HEAD OF FAMILY -->
            <div id="headContainer">
                <div class="head-card border p-3 mb-3" data-head-index="0">
                    <h4>Head of Family #1</h4>
                    <div class="form-row">
                        <div class="form-group col-sm-4">
                            <label>Role in Family</label>
                            <select name="head_role[]" class="form-control" required>
                                <option value="Head of Family" selected>Head of Family</option>
                                <option>Spouse</option>
                                <option>Son</option>
                                <option>Daughter</option>
                            </select>
                        </div>
                        <div class="form-group col-sm-4"><label>First Name</label><input type="text" name="head_firstname[]" class="form-control" required></div>
                        <div class="form-group col-sm-4"><label>Middle Name</label><input type="text" name="head_middlename[]" class="form-control"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-sm-4"><label>Last Name</label><input type="text" name="head_lastname[]" class="form-control head-lastname" required></div>
                        <div class="form-group col-sm-3"><label>Age</label><input type="number" class="form-control head-age" readonly></div>
                        <div class="form-group col-sm-5"><label>Birth Date</label><input type="date" name="head_birthdate[]" class="form-control head-bdate" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-sm-4"><label>Sex</label>
                            <select name="head_sex[]" class="form-control" required>
                                <option value="">--Select--</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="form-group col-sm-5"><label>Phone Number</label><input type="tel" name="head_phone[]" class="form-control" placeholder="+63..." required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-sm-4"><label>Purok</label><input type="text" name="head_purok[]" class="form-control" value="<?php echo htmlspecialchars($session_purok); ?>" readonly></div>
                        <div class="form-group col-sm-4"><label>House Number</label><input type="text" name="head_house[]" class="form-control head-house" value="<?php echo $nextHouseNumber; ?>" readonly required></div>
                        <div class="form-group col-sm-4"><label>Street</label><input type="text" name="head_street[]" class="form-control" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-sm-6"><label>Email (Optional)</label><input type="email" name="head_email[]" class="form-control"></div>
                        <div class="form-group col-sm-6"><label>Password</label><input type="password" name="head_password[]" class="form-control"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-sm-6"><label>Photo (Optional)</label><input type="file" name="head_photo[]" class="form-control" accept="image/*"></div>
                    </div>
                </div>
            </div>

            <!-- MEMBERS -->
            <div id="memberContainer"></div>

            <!-- BUTTONS -->
           <div class="button-row mt-3">
    <button type="button" id="addMemberBtn" class="btn btn-success">Add Member</button>
    <button type="button" id="addHeadBtn" class="btn btn-primary">Add Additional Head</button>
    <button type="submit" class="btn btn-success">Submit Registration</button>
</div>


        </form>
    </div>
</div>
</div>
</div>

<script src="vendors/jquery/dist/jquery.min.js"></script>
<script>
let purok = "<?php echo $session_purok; ?>";
let nextHouseNumber = "<?php echo $nextHouseNumber; ?>";
let headIndex = $('#headContainer .head-card').length - 1; // start from number of existing heads
let memberIndex = 0;

// Hide all heads except the first one on load
$('.head-card').hide();
$('.head-card[data-head-index="0"]').show();

// AGE CALCULATION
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

// CREATE MEMBER FORM
function createMemberForm(idx, headIdx){
    return `
    <div class="member-card border p-3 mt-3" data-head-index="${headIdx}" style="display:none;">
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
            <div class="form-group col-sm-4"><label>First Name</label><input type="text" name="member_firstname[]" class="form-control" required></div>
            <div class="form-group col-sm-4"><label>Middle Name</label><input type="text" name="member_middlename[]" class="form-control"></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-4">
                <label>Last Name</label>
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

// 1 - 1 = 0

$('#addHeadBtn').click(function(){
    headIndex++;

    const newHead = $(`
    <div class="head-card border p-3 mb-3" data-head-index="${headIndex}" style="display:none;">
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
            <div class="form-group col-sm-4"><label>First Name</label><input type="text" name="head_firstname[]" class="form-control" required></div>
            <div class="form-group col-sm-4"><label>Middle Name</label><input type="text" name="head_middlename[]" class="form-control"></div>
        </div>
        <div class="form-row">
            <div class="form-group col-sm-4"><label>Last Name</label><input type="text" name="head_lastname[]" class="form-control head-lastname" required></div>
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

    $('#headContainer').append(newHead);

    // Hide all other heads and their members
    $('.head-card').hide();
    $('#memberContainer .member-card').hide();

    // Show the newly added head
    newHead.show();

    // Add to dropdown and select it
    $('#headDropdown').append(`<option value="${headIndex}">Head #${headIndex + 1}</option>`);
    $('#headDropdown').val(headIndex);
});


// SWITCH HEAD ON DROPDOWN CHANGE
$(document).on('change', '#headDropdown', function(){
    const selected = $(this).val();

    $('.head-card').hide();
    $(`.head-card[data-head-index="${selected}"]`).show();

    // Hide all members, then show only members of the selected head
    $('#memberContainer .member-card').hide();
    $(`#memberContainer .member-card[data-head-index="${selected}"]`).show();
});

// ADD MEMBER BUTTON
$('#addMemberBtn').click(function(){
    if ($('.head-card:visible').length === 0){
        alert("Please add a head first!");
        return;
    }
    memberIndex++;
    const currentHeadIdx = $('.head-card:visible').data('head-index');
    const memberForm = $(createMemberForm(memberIndex, currentHeadIdx));
    $('#memberContainer').append(memberForm);

    // Show the new member only for the current head
    $(`#memberContainer .member-card[data-head-index="${currentHeadIdx}"]`).show();

    applyHeadData(currentHeadIdx);

    // SCROLL INTO VIEW the newly added member
    memberForm[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
});

// DELEGATED EVENT LISTENERS
$(document).on('change', '.head-bdate', function(){
    const dob = $(this).val();
    $(this).closest('.head-card').find('.head-age').val(calculateAge(dob));
});

$(document).on('change', '.member-bdate', function(){
    const dob = $(this).val();
    $(this).closest('.member-card').find('.member-age').val(calculateAge(dob));
});

$(document).on('change', '.allow-lastname-change', function(){
    const checked = $(this).prop('checked');
    const headIdx = $(this).closest('.member-card').data('head-index');
    $(this).closest('.member-card').find('input.member-lastname').prop('readonly', !checked);
    if (!checked){
        applyHeadData(headIdx);
    }
});
</script>

</body>
</html>
