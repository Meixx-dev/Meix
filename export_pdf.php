<?php
ob_start();
session_start();
include('connect.php');
require('fpdf.php');

if (!isset($_GET['head_id'])) {
    die("No head selected.");
}
$head_id = intval($_GET['head_id']);

// Get head details
$stmt = $connectDB->prepare("SELECT * FROM tbl_users WHERE id = ?");
$stmt->bind_param("i", $head_id);
$stmt->execute();
$head = $stmt->get_result()->fetch_assoc();
if (!$head) { die("Head not found."); }

// Handle filters from GET
$selectedRoles = isset($_GET['role']) && is_array($_GET['role']) ? array_map('trim', $_GET['role']) : [];
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

// Build SQL
$where = "WHERE head_id = ?";
$params = [$head_id];
$types = "i";

if (!empty($selectedRoles)) {
    $in = implode(",", array_fill(0, count($selectedRoles), "?"));
    $where .= " AND role_in_family IN ($in)";
    $types .= str_repeat("s", count($selectedRoles));
    $params = array_merge($params, $selectedRoles);
}

if ($search !== '') {
    $where .= " AND (firstname LIKE ? OR middlename LIKE ? OR lastname LIKE ? OR role_in_family LIKE ? OR phone LIKE ? OR address LIKE ?)";
    $like = "%{$search}%";
    $types .= "ssssss";
    $params = array_merge($params, [$like,$like,$like,$like,$like,$like]);
}

// Sorting
$order = "ORDER BY lastname ASC";
switch($sort) {
    case 'name_asc': $order = "ORDER BY lastname ASC, firstname ASC"; break;
    case 'name_desc': $order = "ORDER BY lastname DESC, firstname DESC"; break;
    case 'age_asc': $order = "ORDER BY age + 0 ASC"; break;
    case 'age_desc': $order = "ORDER BY age + 0 DESC"; break;
    case 'role_asc': $order = "ORDER BY role_in_family ASC"; break;
    case 'role_desc': $order = "ORDER BY role_in_family DESC"; break;
}

// Prepare dynamic statement
$sql = "SELECT * FROM tbl_family_members $where $order";
$stmt = $connectDB->prepare($sql);
if ($stmt === false) { die("SQL prepare error: " . $connectDB->error); }

// Bind params dynamically
if (!empty($params)) {
    $bind_names[] = $types;
    for ($i=0; $i<count($params); $i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array([$stmt, 'bind_param'], $bind_names);
}

$stmt->execute();
$members = $stmt->get_result();

// --- Start PDF ---
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

// Header
$pdf->Cell(0,10,"Municipal Residents Report",0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,"Head of Household: ".$head['firstname'].' '.$head['lastname'],0,1,'C');
$pdf->Cell(0,8,"Address: ".$head['address'],0,1,'C');
$pdf->Cell(0,8,"Date Generated: ".date('F d, Y'),0,1,'C');
$pdf->Ln(5);

// Head photo
$headPhoto = !empty($head['photo']) && file_exists($head['photo']) ? $head['photo'] : 'images/admin.jpg';
$pdf->Image($headPhoto, 160, 25, 35, 35);

// Table header
$pdf->SetFont('Arial','B',11);
$pdf->Cell(10,10,'#',1,0,'C');
$pdf->Cell(50,10,'Name',1,0,'C');
$pdf->Cell(20,10,'Age',1,0,'C');
$pdf->Cell(20,10,'Sex',1,0,'C');
$pdf->Cell(45,10,'Role',1,0,'C');
$pdf->Cell(50,10,'Phone / Address',1,1,'C');

$pdf->SetFont('Arial','',10);
$counter = 1;

while ($m = $members->fetch_assoc()) {
    $fullName = $m['firstname'].' '.($m['middlename'] ?? '').' '.$m['lastname'];
    $role = $m['role_in_family'];
    $contact = $m['phone'].' / '.substr($m['address'],0,40);

    $pdf->Cell(10,15,$counter,1,0,'C');
    $pdf->Cell(50,15,$fullName,1,0);
    $pdf->Cell(20,15,$m['age'],1,0,'C');
    $pdf->Cell(20,15,$m['sex'],1,0,'C');
    $pdf->Cell(45,15,$role,1,0,'C');
    $pdf->Cell(50,15,$contact,1,1);

    $counter++;
}

// Output PDF inline in browser
$pdf->Output('I','Resident_Report.pdf');
exit;
?>
