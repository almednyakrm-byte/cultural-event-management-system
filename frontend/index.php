<?php
session_start();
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
    <title>نظام إدارة الفعاليات الثقافية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-emerald-600 text-white">
        <h1 class="text-3xl font-bold">نظام إدارة الفعاليات الثقافية</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-white">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl font-bold">مرحباً، <?= $_SESSION['username'] ?></h2>
            <div class="flex justify-between items-center p-4">
                <div class="w-1/2">
                    <h3 class="text-lg font-bold">إحصائيات</h3>
                    <div class="flex justify-between items-center p-2 bg-emerald-600 text-white rounded">
                        <span>عدد الفعاليات:</span>
                        <span id="events-count"></span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-emerald-600 text-white rounded">
                        <span>عدد المشاركين:</span>
                        <span id="participants-count"></span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-emerald-600 text-white rounded">
                        <span>إجمالي التذاكر:</span>
                        <span id="tickets-count"></span>
                    </div>
                </div>
                <div class="w-1/2">
                    <h3 class="text-lg font-bold">روابط سريعة</h3>
                    <ul class="list-none p-0 m-0">
                        <li class="p-2 bg-emerald-600 text-white rounded">
                            <a href="events.php" class="text-white">فعاليات</a>
                        </li>
                        <li class="p-2 bg-emerald-600 text-white rounded">
                            <a href="participants.php" class="text-white">مشاركون</a>
                        </li>
                        <li class="p-2 bg-emerald-600 text-white rounded">
                            <a href="tickets.php" class="text-white">تذاكر</a>
                        </li>
                        <li class="p-2 bg-emerald-600 text-white rounded">
                            <a href="finance.php" class="text-white">مالية</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('events-count').textContent = data.events_count;
                document.getElementById('participants-count').textContent = data.participants_count;
                document.getElementById('tickets-count').textContent = data.tickets_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a PHP file named `api/stats.php` that returns a JSON object with the stats data. You'll need to create this file and implement the API call to fetch the stats data.


<?php
header('Content-Type: application/json');
$data = array(
    'events_count' => 10,
    'participants_count' => 50,
    'tickets_count' => 200
);
echo json_encode($data);
?>


This is a basic implementation, and you'll need to modify it to fit your specific requirements.