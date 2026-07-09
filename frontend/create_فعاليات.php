**create_فعاليات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';

// Get module slug
$mod_slug = 'فعاليات';

// Get form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $location = trim($_POST['location']);

    if (!empty($name) && !empty($description) && !empty($date) && !empty($time) && !empty($location)) {
        // Insert data into database
        $sql = "INSERT INTO فعاليات (name, description, date, time, location) VALUES ('$name', '$description', '$date', '$time', '$location')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Redirect back to list page
            header("Location: list_$mod_slug.php");
            exit;
        } else {
            echo 'Error inserting data';
        }
    } else {
        echo 'Please fill in all fields';
    }
}

// Include form
include 'create_form.php';
?>

<!-- JavaScript for form submission -->
<script>
    $(document).ready(function() {
        $('#create-form').submit(function(event) {
            event.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/فعاليات.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_<?= $mod_slug ?>.php';
                    } else {
                        alert('Error creating record');
                    }
                }
            });
        });
    });
</script>


**create_form.php**

<!-- Create form -->
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New <?= $mod_slug ?></h2>
    <form id="create-form" class="space-y-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="mt-1 block w-full pl-10 pr-12 py-2 text-base border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" name="description" class="mt-1 block w-full pl-10 pr-12 py-2 text-base border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
        </div>
        <div class="flex justify-between">
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" id="date" name="date" class="mt-1 block w-full pl-10 pr-12 py-2 text-base border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div>
                <label for="time" class="block text-sm font-medium text-gray-700">Time</label>
                <input type="time" id="time" name="time" class="mt-1 block w-full pl-10 pr-12 py-2 text-base border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
        </div>
        <div>
            <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
            <input type="text" id="location" name="location" class="mt-1 block w-full pl-10 pr-12 py-2 text-base border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600">Create <?= $mod_slug ?></button>
    </form>
</div>


**header.php and navigation.php** are assumed to be existing files that include the necessary HTML for the header and navigation of the application.

**backend/فعاليات.php** is assumed to be a file that handles the insertion of data into the database.