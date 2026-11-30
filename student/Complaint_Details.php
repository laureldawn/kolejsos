<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Details</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <a href="My_Complaints.php">Back to My Complaints</a>
    <br>
    <h1>Complaint Details</h1>
    <hr>

    <h2>Ceiling fan not working</h2>
    <p><strong>Complaint ID:</strong> 1</p>
    <p><strong>Category:</strong> Electrical</p>
    <p><strong>Priority:</strong> High</p>
    <p><strong>Status:</strong> Pending</p>
    <p><strong>Date Submitted:</strong> 28/11/2026</p>
    <p><strong>Last Updated:</strong> 28/11/2026</p>    

    <hr>

    <h2>Location Information</h2>
    <p><strong>Residential College:</strong> Kolej Allamanda</p>
    <p><strong>Location Type:</strong> Room</p>
    <p><strong>Location Details:</strong> K4/B/1/1A</p>

    <hr>

    <h2>Issue Description</h2>
    <p>The ceiling fan in my room is not working even after turning on and off the switch. But the lights are working.</p>

    <hr>

    <h2>Supporting Evidence</h2>
    <img src="sample_fanrosak.jpeg" alt="Ceiling fan not working" width="200">

    <hr>
    <h2>Update History</h2>
    <table border="1">
        <thead>
            <tr align="center">
                <th>Date</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Remarks</th>
            </tr>
        </thead>

        <tbody>
            <tr align="center">
                <td>28/11/2026</td>
                <td>Pending</td>
                <td>High</td>
                <td>Complaint Submitted</td>
            </tr>
        </tbody>

    </table>

    <a href="Edit_Complaint.php?id=1">Edit</a>
    <button type="button">Withdraw</button>

</body>
</html>