**edit_تذاكر.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via AJAX
$js = "
<script>
    $(document).ready(function() {
        $.get('../backend/تذاكر.php?id=" . $id . "')
            .done(function(data) {
                $('#edit_tazkir_form').html(data);
            })
            .fail(function() {
                alert('Error fetching data');
            });
    });
</script>
";

// Display form
echo $js;
?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Edit تذاكر</h2>
        <form id="edit_tazkir_form">
            <!-- Form fields will be populated here -->
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#edit_tazkir_form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/تذاكر.php',
                data: $(this).serialize(),
                success: function(data) {
                    window.location.href = 'list_تذاكر.php';
                },
                error: function(xhr, status, error) {
                    alert('Error updating record');
                }
            });
        });
    });
</script>


**تذاكر.php (backend)**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    header('Location: list_تذاكر.php');
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get ID
$id = $_GET['id'];

// Fetch existing record details
$query = "SELECT * FROM تذاكر WHERE id = '$id'";
$result = $conn->query($query);

// Check if record exists
if ($result->num_rows > 0) {
    // Get record details
    $row = $result->fetch_assoc();
    echo "
        <div class='grid grid-cols-1 gap-4'>
            <div class='flex flex-col'>
                <label class='text-lg font-bold text-emerald-600 mb-2'>تذاكر</label>
                <input type='text' class='w-full p-2 border border-gray-300 rounded-lg' value='" . $row['تذاكر'] . "' name='تذاكر'>
            </div>
            <button type='submit' class='bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded'>Update</button>
        </div>
    ";
} else {
    echo "Record not found";
}

// Close connection
$conn->close();
?>

Note: This code assumes you have a `تذاكر` table in your database with columns `id`, `تذاكر`. You should replace the placeholders with your actual database credentials and table structure.