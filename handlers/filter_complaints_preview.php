<?php
// Temporary AJAX complaint filtering handler.
// Input: GET search, status, category, college and priority.
// Database tables: None (fictional preview data).
// Output: JSON containing matching complaints.
// Remove this preview handler before public deployment.

header('Content-Type: application/json; charset=UTF-8');

// Only allow GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');

    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);

    exit;
}

// Temporary complaint records.
$complaints = [
    [
        'id' => 24,
        'title' => 'Faulty ceiling fan',
        'student' => 'Student A',
        'college' => 'College A',
        'category' => 'Electrical',
        'status' => 'Pending',
        'priority' => 'High'
    ],
    [
        'id' => 23,
        'title' => 'Leaking bathroom tap',
        'student' => 'Student B',
        'college' => 'College B',
        'category' => 'Plumbing',
        'status' => 'In Progress',
        'priority' => 'Medium'
    ],
    [
        'id' => 22,
        'title' => 'Broken study chair',
        'student' => 'Student C',
        'college' => 'College A',
        'category' => 'Furniture',
        'status' => 'Resolved',
        'priority' => 'Low'
    ],
    [
        'id' => 21,
        'title' => 'Faulty corridor light',
        'student' => 'Student D',
        'college' => 'College C',
        'category' => 'Electrical',
        'status' => 'Pending',
        'priority' => 'High'
    ],
    [
        'id' => 20,
        'title' => 'Damaged cupboard',
        'student' => 'Student E',
        'college' => 'College B',
        'category' => 'Furniture',
        'status' => 'In Progress',
        'priority' => 'Medium'
    ]
];

// Allowed filter values.
$allowedFilters = [
    'status' => [
        '', 'Pending', 'In Progress',
        'Resolved', 'Withdrawn'
    ],
    'category' => [
        '', 'Electrical', 'Plumbing',
        'Furniture', 'Facilities'
    ],
    'college' => [
        '', 'College A', 'College B', 'College C'
    ],
    'priority' => [
        '', 'Low', 'Medium', 'High'
    ]
];

// Read and validate filter parameters.
$filters = [];

foreach ($allowedFilters as $name => $allowedValues) {

    $value = $_GET[$name] ?? '';

    if (!is_string($value) ||
        !in_array($value, $allowedValues, true)) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid filter value.'
        ]);

        exit;
    }

    $filters[$name] = $value;
}

// Read and validate the search input.
$search = $_GET['search'] ?? '';

if (!is_string($search) || strlen($search) > 200) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid search input.'
    ]);

    exit;
}

$search = trim($search);

// Find matching complaints.
$results = array_filter(
    $complaints,
    function ($complaint) use ($search, $filters) {

        if ($search !== '' &&
            stripos($complaint['title'], $search) === false) {
            return false;
        }

        foreach ($filters as $name => $value) {

            if ($value !== '' &&
                $complaint[$name] !== $value) {
                return false;
            }
        }

        return true;
    }
);

// Return the results as JSON.
echo json_encode([
    'success' => true,
    'count' => count($results),
    'complaints' => array_values($results)
]);