<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <h1>Dashboard</h1>
    <h4>Welcome!</h4>
    <hr>
    <div class="complaint_summary">
        <div class="dashboard_card">
            <h3>Total Complaints</h3>
            <p>1</p>
        </div>

        <div class="dashboard_card">
            <h3>Pending</h3>
            <p>1</p>
        </div>

        <div class="dashboard_card">
            <h3>In Progress</h3>
            <p>0</p>
        </div>

        <div class="dashboard_card">
            <h3>Resolved</h3>
            <p>0</p>
        </div>

        <div class="dashboard_card">
            <h3>Withdrawn</h3>
            <p>0</p>
        </div>
    </div>

    <a href="Complaint_Submission_Form.php">+ Submit New Complaint</a>
    <a href="My_Complaints.php">View My Complaints</a>

    <hr>

    <h2>Recent Complaints</h2>
    <table border="1">
        <thead>
            <tr align="center">
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <tr align="center">
                <td>Ceiling fan not working</td>
                <td>Pending</td>
                <td>
                    <a href="Complaint_Details.php?id=1">View</a>
                    <a href="Edit_Complaint.php?id=1">Edit</a>
                </td>
            </tr>
        </tbody>

    </table>

    <a href="My_Complaints.php">View all complaints</a>

</body>
</html>