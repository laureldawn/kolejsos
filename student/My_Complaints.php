<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <h1>My Complaints</h1>
    <a href="Complaint_Submission_Form.php">+ Submit New Complaint</a>

    <hr>

    <form method="GET">
        <label for="search">Search Complaints</label> <br>
        <input id="search" name="search" type="search" placeholder="Search by complaint title...">
        <br>
        <label for="complaint_status">Status</label>
        <select id="complaint_status" name="complaint_status">
            <option value="">All statuses</option>
            <option value="1">Pending</option>
            <option value="2">In Progress</option>
            <option value="3">Resolved</option>
            <option value="4">Withdrawn</option>
        </select>

        <label for="complaint_category">Category</label>
        <select id="complaint_category" name="complaint_category">
            <option value="">All categories</option>
            <option value="1">Electrical</option>
            <option value="2">Plumbing</option>
            <option value="3">Furniture</option>
        </select>

        <label for="priority_id">Priority</label>
        <select id="priority_id" name="priority_id">
            <option value="">All priorities</option>
            <option value="1">Low</option>
            <option value="2">Medium</option>
            <option value="3">High</option>
        </select>
    
        <button type="submit">Filter</button>
        <a href="My_Complaints.php">Reset</a>

    </form> 

    <hr>

    <table border="1">
        <thead>
            <tr align="center">
                <th>Complaint ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Date Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <tr align="center">
                <td>1</td>
                <td align="left">Ceiling fan not working</td>
                <td>Electrical</td>
                <td>High</td>
                <td>Pending</td>
                <td>28/11/2026</td>
                <td>
                    <a href="Complaint_Details.php?id=1">View</a>
                    <a href="Edit_Complaint.php?id=1">Edit</a>
                    <button type="button">Withdraw</button>
                </td>
            </tr>
        </tbody>

    </table>

</body>
</html>