**list_مشاركون.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشاركون</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الصفحة الرئيسية</a>
            <div class="flex items-center">
                <p class="mr-2">مرحباً, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-red-600 hover:text-red-800">تسجيل خروج</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">مشاركون</h1>
            <a href="create_مشاركون.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600" placeholder="بحث...">
            <button id="search-btn" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">بحث</button>
        </div>
        <table class="w-full table-auto border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2">اسم</th>
                    <th class="px-4 py-2">عنوان</th>
                    <th class="px-4 py-2">تاريخ</th>
                    <th class="px-4 py-2">حذف</th>
                    <th class="px-4 py-2">تعديل</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const recordsTable = document.getElementById('records');

        searchBtn.addEventListener('click', async () => {
            const searchQuery = searchInput.value.trim();
            const response = await fetch('../backend/مشاركون.php', {
                method: 'GET',
                params: { search: searchQuery }
            });
            const data = await response.json();
            recordsTable.innerHTML = '';
            data.forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-4 py-2">${record.اسم}</td>
                    <td class="px-4 py-2">${record.عنوان}</td>
                    <td class="px-4 py-2">${record.تاريخ}</td>
                    <td class="px-4 py-2">
                        <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                    <td class="px-4 py-2">
                        <a href="edit_مشاركون.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-800">تعديل</a>
                    </td>
                `;
                recordsTable.appendChild(row);
            });
        });

        async function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                const response = await fetch('../backend/مشاركون.php', {
                    method: 'DELETE',
                    params: { id }
                });
                if (response.ok) {
                    alert('تم حذف السجل بنجاح');
                    window.location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف السجل');
                }
            }
        }
    </script>
</body>
</html>


**مشاركون.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
$search = $_GET['search'] ?? '';

// Fetch records
$query = "SELECT * FROM مشاركون";
if ($search) {
    $query .= " WHERE اسم LIKE '%$search%' OR عنوان LIKE '%$search%'";
}
$result = $conn->query($query);

// Output records
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Output JSON
header('Content-Type: application/json');
echo json_encode($data);

// Delete record
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'];
    $query = "DELETE FROM مشاركون WHERE id = '$id'";
    $conn->query($query);
    echo 'Record deleted successfully';
}
?>