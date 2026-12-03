# Member 4 – Admin page flows (CRUD)

Format: **Click / page → Request → PHP → Database → Result page**

| # | Function | CRUD | Click / page | Request | PHP processing | Database action | Result |
|---|----------|------|--------------|---------|----------------|-----------------|--------|
| 1 | Open dashboard | Read | Sidebar "Dashboard" | GET `admin/dashboard.php` | `admin_auth.php` checks session + Admin role | SELECT counts per status (statuses LEFT JOIN complaints); SELECT 5 latest complaints | Stat cards + recent table |
| 2 | List / search / filter | Read | Sidebar "All Complaints"; Search button | GET `admin/complaints.php?q=&status=&category=&kolej=&priority=&page=` | Auth check; build WHERE with bound parameters; paginate (10/page) | SELECT COUNT(*) and SELECT … JOIN users, kolejs, categories, statuses, complaint_priorities | Filtered table |
| 3 | View complaint | Read | "View" button on a row | GET `admin/complaint_details.php?id=N` | Auth check; id cast to int | SELECT complaint + joins; SELECT complaint_images; SELECT complaint_updates (history) | Details, images, history, update form (form hidden if Withdrawn) |
| 4 | Update status / priority / remarks | Update | "Save update" | POST `handlers/admin_update_complaint.php` (csrf_token, complaint_id, status_id, priority_id, remarks) | Auth; CSRF; validate status ∈ {Pending, In Progress, Resolved}, priority exists, complaint not Withdrawn, something changed; transaction | UPDATE complaints (status, priority); INSERT complaint_updates (admin ID, status, priority, remarks); COMMIT | Redirect to details page with success/error message |
| 5 | Add category | Create | "Add" button | POST `handlers/admin_category_save.php` action=add | Auth; CSRF; name 2–100 chars | INSERT categories (duplicate name → UNIQUE error caught) | Redirect to `admin/categories.php` |
| 6 | Edit category | Update | "Edit" → "Save" | POST same handler action=edit | Same validation | UPDATE categories (name, description) | Redirect to categories page |
| 7 | Deactivate / activate category | Soft-delete / restore | "Deactivate" (confirm) | POST same handler action=toggle | Auth; CSRF | UPDATE categories SET Category_is_active = 1 - Category_is_active | Redirect to categories page |

Notes
- Categories and complaints are never hard-deleted by admins; deactivating a category keeps old complaints valid (FK RESTRICT).
- Every admin page and handler starts with `includes/admin_auth.php`: no session → login page; non-Admin → 403.
- Withdrawn is set only by the student (Member 3's withdraw function), never by an admin.

## Tested (local MariaDB, seeded data)
Access control (guest redirect, student 403 on pages and handlers) · dashboard counts · each filter, combined filters, search by name/matric/ID, SQL-injection string returns nothing · details page · update saves complaint + history row · rejected: bad CSRF, Withdrawn status, withdrawn complaint, no change · remark with `<script>` is escaped · category add / duplicate / too short / edit / duplicate rename / deactivate / reactivate / bad CSRF.
