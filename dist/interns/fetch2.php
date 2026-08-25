<?php
require '../connection.php';
header('Content-Type: application/json');

// DataTables parameters
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$searchValue = $_POST['search']['value'] ?? '';
$orderColumnIndex = $_POST['order'][0]['column'] ?? 0;
$orderDir = $_POST['order'][0]['dir'] ?? 'asc';

// Define columns for ordering
$columns = [
    'intern_id',
    'intern_name',
    'intern_email',
    'intern_phone',
    'intern_start_date',
    'intern_end_date',
    'department_name',
    'intern_target',
    'user_name',
    'intern_status_id'
];

// Determine ORDER BY column
$orderColumn = $columns[$orderColumnIndex] ?? 'intern_id';

// Base query
$baseQuery = "
    FROM interns
    JOIN users ON users.user_id = interns.intern_supervisor_id
    JOIN departments ON departments.department_id = interns.intern_department_id
";

// Count total records
$totalQuery = $pdo->query("SELECT COUNT(*) $baseQuery");
$totalRecords = $totalQuery->fetchColumn();

// Filtering (search)
$where = '';
$params = [];
if(!empty($searchValue)){
    $where = " WHERE interns.intern_name LIKE :search
               OR interns.intern_email LIKE :search
               OR interns.intern_phone LIKE :search
               OR departments.department_name LIKE :search
               OR users.user_name LIKE :search";
    $params[':search'] = "%$searchValue%";
}

// Count filtered records
$filteredQuery = $pdo->prepare("SELECT COUNT(*) $baseQuery $where");
$filteredQuery->execute($params);
$filteredRecords = $filteredQuery->fetchColumn();

// Fetch actual data
$dataQuery = $pdo->prepare("
    SELECT interns.intern_id, interns.intern_name, interns.intern_email, 
           interns.intern_phone, interns.intern_start_date, interns.intern_end_date, 
           departments.department_name, interns.intern_target,
           interns.intern_status_id, users.user_name
    $baseQuery
    $where
    ORDER BY $orderColumn $orderDir
    LIMIT :start, :length
");
foreach($params as $key => $val){
    $dataQuery->bindValue($key, $val);
}
$dataQuery->bindValue(':start', $start, PDO::PARAM_INT);
$dataQuery->bindValue(':length', $length, PDO::PARAM_INT);
$dataQuery->execute();
$interns = $dataQuery->fetchAll(PDO::FETCH_ASSOC);

// Fetch statuses (can also cache if static)
$status_stmt = $pdo->prepare("SELECT intern_status_id, intern_status_name FROM intern_statuses");
$status_stmt->execute();
$statuses = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

// Return in DataTables expected format
echo json_encode([
    "draw" => $draw,
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($filteredRecords),
    "data" => $interns,
    "statuses" => $statuses
]);
