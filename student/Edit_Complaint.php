<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Complaint</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <h1>Edit Complaint</h1>
    <p>Complaint ID: 1</p>
    <p>Current Status: Pending</p>

    <hr>
    <form method="POST" enctype="multipart/form-data">
        <h2>Complaint Information</h2>
        <label for="complaint_title">Complaint Title</label>
        <input type="text" id="complaint_title" name="complaint_title" value="Ceiling fan not working" maxlength="100" required>

        <br><br>

        <label for="complaint_category">Category</label>
        <select id="complaint_category" name="complaint_category" required>
            <option value="">Select complaint category</option>
            <option value="1" selected>Electrical</option>
            <option value="2">Plumbing</option>
            <option value="3">Furniture</option>
        </select>

        <hr>

        <h2>Location Information</h2>
        <label for="kolej">Residential College (Kolej)</label>
        <select id="kolej" name="kolej" required>
            <option value="">Select residential college</option>
            <option value="1" selected>Kolej Allamanda</option>
            <option value="2">Kolej Bunga Raya</option>
            <option value="3">Kolej Cempaka</option>
            <option value="4">Kolej Dahlia</option>
            <option value="5">Kolej Kasturi</option>
            <option value="6">Kolej Kenanga</option>
            <option value="7">Kolej Rafflesia</option>
            <option value="8">Kolej Sakura</option>
            <option value="9">Kolej Seroja</option>
            <option value="10">Kolej Tun Ahmad Zaidi (TAZ)</option>
        </select>

        <br><br>

        <label>Location Type</label><br>
        <input type="radio" id="location_type1" name="location_type" value="Room" required checked>
        <label for="location_type1">Room</label>

        <input type="radio" id="location_type2" name="location_type" value="Common Area">
        <label for="location_type2">Common Area</label>

        <label for="location_details">Location Details</label>
        <input type="text" id="location_details" name="location_details" value="K4/B/1/1A" maxlength="255" required>

        <hr>

        <h2>Issue Details</h2>
        <label for="complaint_description">Description</label>
        <textarea id="complaint_description" name="complaint_description" rows="5" cols="40" required>The ceiling fan in my room is not working even after turning on and off the switch. But the lights are working.</textarea>

        <br><br>

        <label>Priority</label><br>
        <input type="radio" id="priority1" name="priority_id" value="1" required>
        <label for="priority1">Low</label>

        <input type="radio" id="priority2" name="priority_id" value="2">
        <label for="priority2">Medium</label>

        <input type="radio" id="priority3" name="priority_id" value="3" checked>
        <label for="priority3">High</label>

        <hr>

        <h2>Supporting Evidence</h2>
        <p><strong>Existing image(s)</strong></p>
        <img src="sample_fanrosak.jpeg" alt="Ceiling fan not working" width="200">

        <br>

        <label for="images">Upload additional images (optional)</label>
        <input type="file" id="images" name="images[]" accept="image/jpeg, image/png" multiple>

        <hr>

        <a href="Complaint_Details.php?id=1">Cancel</a>
        <input type="submit" value="Save Changes">
    </form>

</body>
</html>