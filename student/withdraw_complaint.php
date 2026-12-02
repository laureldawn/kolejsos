<?php
    //authentication
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    //only allow POST requests
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        header("Allow: POST");
        exit("Method not allowed.");
    }

    //verify CSRF token
    csrf_check();

    //retrieve complaint ID
    $complaint_id = $_POST['complaint_id'] ?? '';

    //validate complaint ID
    if (
        !is_string($complaint_id) ||
        filter_var($complaint_id, FILTER_VALIDATE_INT) === false ||
        (int)$complaint_id <= 0
    ) {
        $_SESSION["error_message"] = "Invalid complaint ID.";
        redirect("/student/my_complaints.php");
    }

    $complaint_id = (int)$complaint_id;

    try {
        //start database transaction
        $pdo->beginTransaction();

        //retrieve required status IDs
        $pending_id = get_status_id($pdo, "Pending");
        $withdrawn_id = get_status_id($pdo, "Withdrawn");

        //retrieve complaint and verify ownership
        $stmt = $pdo->prepare(
            "SELECT
                Complaint_ID,
                Complaint_status_ID,
                Complaint_priority_ID
            FROM complaints
            WHERE Complaint_ID = ?
                AND Complaint_user_ID = ?
            FOR UPDATE"
        );

        $stmt->execute([
            $complaint_id,
            $student_id
        ]);

        $complaint = $stmt->fetch();

        //verify complaint exists and belongs to student
        if (!$complaint) {
            $pdo->rollBack();

            $_SESSION["error_message"] =
                "Complaint not found or access denied.";

            redirect("/student/my_complaints.php");
        }

        //only pending complaints can be withdrawn
        if ((int)$complaint['Complaint_status_ID'] !== $pending_id) {
            $pdo->rollBack();

            $_SESSION["error_message"] =
                "Only pending complaints can be withdrawn.";

            redirect("/student/my_complaints.php");
        }

        //update complaint status to Withdrawn
        $stmt = $pdo->prepare(
            "UPDATE complaints
            SET Complaint_status_ID = ?
            WHERE Complaint_ID = ?
                AND Complaint_user_ID = ?
                AND Complaint_status_ID = ?"
        );

        $stmt->execute([
            $withdrawn_id,
            $complaint_id,
            $student_id,
            $pending_id
        ]);

        //verify complaint was successfully updated
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Complaint withdrawal failed."
            );
        }

        //insert complaint withdrawal history
        $stmt = $pdo->prepare(
            "INSERT INTO complaint_updates (
                Update_complaint_ID,
                Update_updated_by,
                Update_status_ID,
                Update_priority_ID,
                Update_remarks
            ) VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $complaint_id,
            $student_id,
            $withdrawn_id,
            (int)$complaint['Complaint_priority_ID'],
            "Complaint withdrawn by student."
        ]);

        //commit transaction
        $pdo->commit();
        
    } catch (Throwable $e) {

        //rollback incomplete database operations
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        //log error for debugging
        error_log(
            "Complaint withdrawal failed: " . $e->getMessage()
        );

        //store safe error message
        $_SESSION["error_message"] =
            "Unable to withdraw complaint. Please try again later.";

        redirect("/student/my_complaints.php");
    }

    //store withdrawal confirmation
    $_SESSION["success_message"] =
        "Complaint withdrawn successfully!";

    //redirect student
    redirect("/student/my_complaints.php");