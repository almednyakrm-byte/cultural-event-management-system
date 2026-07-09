<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Include database connection
include '../backend/db.php';

// Check if id is valid
$query = "SELECT * FROM مالية WHERE id = '$id'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    header('Location: list_مالية.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مالية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 mt-10 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-emerald-600 mb-4">تعديل مالية</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">اسم</label>
                <input type="text" id="name" name="name" class="block mt-1 w-full rounded-lg shadow-sm border-gray-300 focus:border-emerald-600 focus:ring-emerald-600">
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-gray-700">مبلغ</label>
                <input type="number" id="amount" name="amount" class="block mt-1 w-full rounded-lg shadow-sm border-gray-300 focus:border-emerald-600 focus:ring-emerald-600">
            </div>
            <div class="mb-4">
                <label for="date" class="block text-sm font-medium text-gray-700">تاريخ</label>
                <input type="date" id="date" name="date" class="block mt-1 w-full rounded-lg shadow-sm border-gray-300 focus:border-emerald-600 focus:ring-emerald-600">
            </div>
            <button type="submit" class="py-2 px-4 bg-emerald-600 text-white rounded-lg hover:bg-teal-500">تعديل</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch existing record details
            $.ajax({
                type: 'GET',
                url: '../backend/مالية.php?id=<?php echo $id; ?>',
                dataType: 'json',
                success: function(data) {
                    // Populate form fields
                    $('#name').val(data.name);
                    $('#amount').val(data.amount);
                    $('#date').val(data.date);
                }
            });

            // Submit form using AJAX
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مالية.php',
                    data: {
                        id: '<?php echo $id; ?>',
                        name: $('#name').val(),
                        amount: $('#amount').val(),
                        date: $('#date').val()
                    },
                    success: function() {
                        window.location.href = 'list_مالية.php';
                    }
                });
            });
        });
    </script>
</body>
</html>