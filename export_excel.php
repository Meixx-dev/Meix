<?php
// export_excel.php
include("connect.php");

if (!isset($_GET['head_id'])) die("No head id.");
$head_id = intval($_GET['head_id']);

// Build same filter logic as family_members.php
$selectedRoles = isset($_GET['role']) && is_array($_GET['role']) ? $_GET['role'] : [];
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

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

$order = "ORDER BY lastname ASC";
switch($sort) {
    case 'name_asc': $order = "ORDER BY lastname ASC, firstname ASC"; break;
    case 'name_desc': $order = "ORDER BY lastname DESC, firstname DESC"; break;
    case 'age_asc': $order = "ORDER BY age + 0 ASC"; break;
    case 'age_desc': $order = "ORDER BY age + 0 DESC"; break;
    case 'role_asc': $order = "ORDER BY role_in_family ASC"; break;
    case 'role_desc': $order = "ORDER BY role_in_family DESC"; break;
}

$sql = "SELECT * FROM tbl_family_members $where $order";
$stmt = $connectDB->prepare($sql);
if ($stmt === false) die("SQL prepare error: ".$connectDB->error);

// bind params
if (!empty($params)) {
    $bind_names[] = $types;
    for ($i=0; $i<count($params); $i++) {
        $bind_name = 'b'.$i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array([$stmt, 'bind_param'], $bind_names);
}
$stmt->execute();
$res = $stmt->get_result();

$filename = "members_head_{$head_id}_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename={$filename}");

$out = fopen('php://output', 'w');
// header row
fputcsv($out, ['ID','Firstname','Middlename','Lastname','Role','Sex','Age','Birth','Address','Phone','Email','Photo']);
while($row = $res->fetch_assoc()) {
    fputcsv($out, [
        $row['id'],
        $row['firstname'],
        $row['middlename'],
        $row['lastname'],
        $row['role_in_family'],
        $row['sex'],
        $row['age'],
        $row['birth'],
        $row['address'],
        $row['phone'],
        $row['email'],
        $row['photo']
    ]);
}
fclose($out);
exit;
