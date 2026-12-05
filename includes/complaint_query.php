<?php
/**
 * Shared admin complaint query.
 *
 * Input: Search, status, category, kolej, priority and page.
 * Tables: complaints, users, kolejs, categories,
 *         statuses and complaint_priorities.
 * Output: Matching complaints, filters and pagination data.
 *
 * Calling pages must enforce Admin authentication.
 */

function get_admin_complaints(PDO $pdo, array $input): array
{
    // Retrieve database-driven filter options.
    $statuses = $pdo->query(
        'SELECT Status_ID, Status_name
         FROM statuses ORDER BY Status_ID'
    )->fetchAll(PDO::FETCH_ASSOC);

    $categories = $pdo->query(
        'SELECT Category_ID, Category_name
         FROM categories ORDER BY Category_name'
    )->fetchAll(PDO::FETCH_ASSOC);

    $kolejs = $pdo->query(
        'SELECT Kolej_ID, Kolej_name
         FROM kolejs ORDER BY Kolej_name'
    )->fetchAll(PDO::FETCH_ASSOC);

    $priorities = $pdo->query(
        'SELECT Priority_ID, Priority_level
         FROM complaint_priorities ORDER BY Priority_ID'
    )->fetchAll(PDO::FETCH_ASSOC);

    // Validate incoming parameter types.
    foreach (['q', 'status', 'category', 'kolej', 'priority', 'page'] as $field) {
        if (isset($input[$field]) && !is_string($input[$field])) {
            throw new InvalidArgumentException('Invalid filter input.');
        }
    }

    $q = mb_substr(trim($input['q'] ?? ''), 0, 200);
    $status = $input['status'] ?? '';

    // Support dashboard links that use status names.
    foreach ($statuses as $s) {
        if ($status === $s['Status_name']) {
            $status = (string) $s['Status_ID'];
            break;
        }
    }

    // Validate numeric filter parameters.
    $readId = static function (string $value): int {
        if ($value === '') {
            return 0;
        }

        if (!ctype_digit($value)) {
            throw new InvalidArgumentException('Invalid filter value.');
        }

        return (int) $value;
    };

    $status = $readId($status);
    $category = $readId($input['category'] ?? '');
    $kolej = $readId($input['kolej'] ?? '');
    $priority = $readId($input['priority'] ?? '');

    // Build search conditions using prepared statements.
    $where = [];
    $params = [];

    if ($q !== '') {
        $where[] = '(
            c.Complaint_title LIKE ?
            OR c.Complaint_description LIKE ?
            OR u.User_full_name LIKE ?
            OR u.User_matric_no LIKE ?
            OR c.Complaint_location_detail LIKE ?
            OR c.Complaint_ID = ?
        )';

        $like = '%' . $q . '%';

        array_push(
            $params,
            $like,
            $like,
            $like,
            $like,
            $like,
            ctype_digit($q) ? (int) $q : 0
        );
    }

    // Combine selected filters.
    $filters = [
        ['c.Complaint_status_ID', $status],
        ['c.Complaint_category_ID', $category],
        ['c.Complaint_kolej_ID', $kolej],
        ['c.Complaint_priority_ID', $priority]
    ];

    foreach ($filters as [$column, $value]) {
        if ($value > 0) {
            $where[] = "$column = ?";
            $params[] = $value;
        }
    }

    $whereSql = $where
        ? 'WHERE ' . implode(' AND ', $where)
        : '';

    // Retrieve related information using SQL JOINs.
    $from = 'FROM complaints c
        JOIN users u
            ON u.User_ID = c.Complaint_user_ID
        JOIN kolejs k
            ON k.Kolej_ID = c.Complaint_kolej_ID
        JOIN categories cat
            ON cat.Category_ID = c.Complaint_category_ID
        JOIN statuses s
            ON s.Status_ID = c.Complaint_status_ID
        JOIN complaint_priorities p
            ON p.Priority_ID = c.Complaint_priority_ID';

    // Count matching complaints.
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) $from $whereSql"
    );

    $stmt->execute($params);
    $totalRows = (int) $stmt->fetchColumn();
    $stmt->closeCursor();

    // Preserve ten-record pagination.
    $perPage = 10;
    $pages = max(1, (int) ceil($totalRows / $perPage));

    $requestedPage = $readId($input['page'] ?? '1');
    $page = min(max(1, $requestedPage), $pages);

    $offset = ($page - 1) * $perPage;

    // Retrieve matching complaint records.
    $stmt = $pdo->prepare(
        "SELECT
            c.Complaint_ID,
            c.Complaint_title,
            c.Complaint_location_detail,
            c.Complaint_submitted_at,
            u.User_full_name,
            u.User_matric_no,
            k.Kolej_name,
            cat.Category_name,
            s.Status_name,
            p.Priority_level
        $from
        $whereSql
        ORDER BY
            c.Complaint_submitted_at DESC,
            c.Complaint_ID DESC
        LIMIT $perPage OFFSET $offset"
    );

    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    // Preserve selected filters in pagination links.
    $qs = array_filter([
        'q' => $q,
        'status' => $status ?: '',
        'category' => $category ?: '',
        'kolej' => $kolej ?: '',
        'priority' => $priority ?: ''
    ], fn($value) => $value !== '');

    // Return data for normal PHP pages and AJAX requests.
    return [
        'statuses' => $statuses,
        'categories' => $categories,
        'kolejs' => $kolejs,
        'priorities' => $priorities,
        'q' => $q,
        'status' => $status,
        'category' => $category,
        'kolej' => $kolej,
        'priority' => $priority,
        'rows' => $rows,
        'totalRows' => $totalRows,
        'perPage' => $perPage,
        'pages' => $pages,
        'page' => $page,
        'qs' => $qs
    ];
}
