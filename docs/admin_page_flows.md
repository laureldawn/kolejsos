# Admin Page Flows (CRUD)

Integrated with the shared authentication, database and frontend components by Laurel.

Format: **Click / Page → Request → PHP → Database → Result Page**

| # | Function | CRUD | Click / Page | Request | PHP Processing | Database Action | Result |
|---|---|---|---|---|---|---|---|
| 1 | Open dashboard | Read | Sidebar "Dashboard" | GET `admin/dashboard.php` | Shared authentication checks session and Admin role | SELECT complaint counts by status and five latest complaints | Dashboard statistics and recent complaints |
| 2 | List, search and filter | Read | Sidebar "All Complaints"; Search button | GET `admin/complaints.php` | Validate search and filters; build WHERE conditions using PDO prepared statements; paginate results | SELECT COUNT and SELECT with JOINs across related tables | Filtered complaint table and result count |
| 3 | View complaint | Read | "View" button | GET `admin/complaint_details.php?id=N` | Validate complaint ID and Admin role | SELECT complaint details, student information, images and update history | Complaint details and update form |
| 4 | Update status, priority and remarks | Update | "Save update" | POST `handlers/admin_update_complaint.php` | Verify authentication and CSRF token; validate inputs; reject updates to withdrawn complaints; execute transaction | UPDATE complaints, including last-updated timestamp; INSERT complaint_updates; COMMIT | Redirect to complaint details with success or error message |
| 5 | View categories | Read | Sidebar "Manage Categories" | GET `admin/categories.php` | Verify Admin role and retrieve category information | SELECT categories and associated complaint counts | Category management table |
| 6 | Add category | Create | "Add" button | POST `handlers/admin_category_save.php` | Verify authentication and CSRF token; validate category name and description; handle duplicate names | INSERT categories | Redirect to category management with feedback |
| 7 | Edit category | Update | "Edit" → "Save" | POST `handlers/admin_category_save.php` | Validate category ID, name, description and CSRF token | UPDATE category name and description | Updated category table |
| 8 | Deactivate category | Soft Delete | "Deactivate" → Confirm | POST `handlers/admin_category_save.php` | Verify authentication, CSRF token and category ID | UPDATE Category_is_active to 0 | Category becomes inactive and is excluded from new student complaint submissions |
| 9 | Reactivate category | Restore | "Activate" button | POST `handlers/admin_category_save.php` | Verify authentication, CSRF token and category ID | UPDATE Category_is_active to 1 | Category becomes available for student complaint submissions |
| 10 | Logout | Session Management | Header "Logout" button | POST `logout.php` | Validate CSRF token and terminate authenticated session | No database modification | Redirect to login page |

## Implementation Notes

- All admin pages and handlers use the shared `includes/auth.php` authentication system and require the Admin role.
- Database operations use the shared PDO connection provided by `config/database.php`.
- Prepared statements are used for parameterised database queries.
- Admin pages use the shared header, admin sidebar and footer components.
- Categories and complaints are not permanently deleted by administrators.
- Category deactivation preserves existing complaint relationships.
- Withdrawn complaints cannot be updated by administrators.
- Complaint updates and their corresponding history records are saved within a database transaction.
- The logout operation requires a POST request and CSRF validation.

## Integration Testing

Environment: Local XAMPP, PHP, MariaDB and seeded test data.

### Completed Integration Tests

- Admin login and logout.
- Unauthenticated dashboard access restriction.
- Database-driven dashboard statistics.
- Complaint listing, search and individual and combined filters.
- Complaint details and update history retrieval.
- Status and priority updates with remarks.
- Admin updates reflected in the student portal.
- Category creation, editing, deactivation and reactivation.
- Duplicate category name rejection.
- Inactive categories excluded from the student submission form.
- Reactivated categories available in the student submission form.

### Remaining Verification

- Pagination with more than ten complaints.
- Student access restrictions on admin pages and handlers.
- Invalid or missing CSRF tokens.
- SQL injection and cross-site scripting protection.
- Server-side rejection of invalid complaint updates.
- Server-side rejection of inactive categories during complaint submission.
- Preservation of existing complaint relationships when an associated category is deactivated.
- Uploaded image rendering.
- Database-driven AJAX filtering.
- Final responsive interface testing.

The original admin module testing was conducted by Nickson. The integration tests above reflect the subsequent integration work with the shared system.