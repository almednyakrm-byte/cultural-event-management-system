**list_تذاكر.php**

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
    <title>تذاكر</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #03C789;
        }
        .text-teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4 mb-4">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-teal-500 hover:text-emerald-600">الرئيسية</a>
                <div class="flex items-center">
                    <span class="text-teal-500 mr-2"><?= $_SESSION['username'] ?></span>
                    <a href="logout.php" class="text-teal-500 hover:text-emerald-600">تسجيل الخروج</a>
                </div>
            </nav>
        </header>
        <main class="bg-white shadow-md p-4">
            <h1 class="text-3xl text-teal-500 mb-4">تذاكر</h1>
            <button class="bg-emerald-600 hover:bg-teal-500 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_تذاكر.php'">إضافة تذكرة جديدة</button>
            <div class="flex justify-between items-center mb-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="بحث...">
                <button class="bg-emerald-600 hover:bg-teal-500 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
            </div>
            <table class="w-full table-auto">
                <thead>
                    <tr>
                        <th class="px-4 py-2">رقم التذكرة</th>
                        <th class="px-4 py-2">تاريخ التذكرة</th>
                        <th class="px-4 py-2">معلومات التذكرة</th>
                        <th class="px-4 py-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be loaded here -->
                </tbody>
            </table>
        </main>
    </div>

    <script>
        // Fetch API to load records
        async function loadRecords() {
            try {
                const response = await fetch('../backend/تذاكر.php', { method: 'GET' });
                const data = await response.json();
                const records = document.getElementById('records');
                records.innerHTML = '';
                data.forEach((record) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${record.id}</td>
                        <td class="px-4 py-2">${record.date}</td>
                        <td class="px-4 py-2">${record.info}</td>
                        <td class="px-4 py-2">
                            <a href="edit_تذاكر.php?id=${record.id}" class="text-teal-500 hover:text-emerald-600">تعديل</a>
                            <button class="text-teal-500 hover:text-emerald-600" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    records.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        // Search records
        function searchRecords() {
            const searchInput = document.getElementById('search');
            const searchValue = searchInput.value.trim();
            if (searchValue) {
                fetch('../backend/تذاكر.php', { method: 'GET', params: { search: searchValue } })
                    .then((response) => response.json())
                    .then((data) => {
                        const records = document.getElementById('records');
                        records.innerHTML = '';
                        data.forEach((record) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${record.id}</td>
                                <td class="px-4 py-2">${record.date}</td>
                                <td class="px-4 py-2">${record.info}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_تذاكر.php?id=${record.id}" class="text-teal-500 hover:text-emerald-600">تعديل</a>
                                    <button class="text-teal-500 hover:text-emerald-600" onclick="deleteRecord(${record.id})">حذف</button>
                                </td>
                            `;
                            records.appendChild(row);
                        });
                    })
                    .catch((error) => console.error(error));
            } else {
                loadRecords();
            }
        }

        // Delete record
        async function deleteRecord(id) {
            if (confirm('هل تريد حذف التذكرة؟')) {
                try {
                    const response = await fetch('../backend/تذاكر.php', { method: 'DELETE', params: { id } });
                    if (response.ok) {
                        loadRecords();
                    } else {
                        console.error('Error deleting record');
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        }

        // Load records on page load
        loadRecords();
    </script>
</body>
</html>

This code includes a premium Tailwind UI, session validation, and a list of records with actions. It also includes a search bar and AJAX calls to fetch and delete records.