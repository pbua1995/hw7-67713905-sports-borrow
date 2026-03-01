<?php
session_start();

// ตรวจสอบว่าได้ Login หรือยัง
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sports Borrowing System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex">

    <aside class="w-64 bg-blue-800 text-white min-h-screen p-4 flex flex-col shadow-xl">
        <div class="text-2xl font-bold mb-10 text-center flex items-center justify-center gap-2">
            <span>🏟️</span> Sports Borrow
        </div>
        
        <nav class="flex-grow space-y-2">
            <a href="dashboard.php" class="block py-2.5 px-4 rounded transition bg-blue-900 shadow-inner">
                <i class="fas fa-home mr-2"></i> หน้าหลัก
            </a>
            <a href="equipments.php" class="block py-2.5 px-4 rounded transition hover:bg-blue-700">
                <i class="fas fa-table-tennis-paddle-ball mr-2"></i> รายการอุปกรณ์
            </a>
            <a href="borrow_history.php" class="block py-2.5 px-4 rounded transition hover:bg-blue-700">
                <i class="fas fa-history mr-2"></i> ประวัติการยืม-คืน
            </a>
            
            <?php if ($role === 'admin'): ?>
            <div class="pt-4 mt-4 border-t border-blue-600">
                <p class="text-xs text-blue-300 mb-2 uppercase tracking-widest px-4">Admin Only</p>
                <a href="manage_users.php" class="block py-2.5 px-4 rounded transition hover:bg-blue-700">
                    <i class="fas fa-users-cog mr-2"></i> จัดการผู้ใช้
                </a>
            </div>
            <?php endif; ?>
        </nav>

        <div class="mt-auto pt-4 border-t border-blue-600">
            <a href="api/logout.php" class="block py-2.5 px-4 rounded transition hover:bg-red-600">
                <i class="fas fa-sign-out-alt mr-2"></i> ออกจากระบบ
            </a>
        </div>
    </aside>

    <main class="flex-grow p-8">
        <header class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">แผงควบคุม (Dashboard)</h2>
                <p class="text-slate-500">ยินดีต้อนรับกลับมา, <span class="text-blue-600 font-medium"><?php echo htmlspecialchars($username); ?></span></p>
            </div>
            <div class="flex items-center gap-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold uppercase">
                    <?php echo $role; ?>
                </span>
                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-100 text-blue-600 rounded-lg"><i class="fas fa-volleyball-ball fa-2x"></i></div>
                    <div>
                        <p class="text-sm text-slate-500">อุปกรณ์ทั้งหมด</p>
                        <h3 class="text-2xl font-bold">42 รายการ</h3>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-orange-100 text-orange-600 rounded-lg"><i class="fas fa-hand-holding mr-2 fa-2x"></i></div>
                    <div>
                        <p class="text-sm text-slate-500">กำลังยืม</p>
                        <h3 class="text-2xl font-bold">12 รายการ</h3>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-green-100 text-green-600 rounded-lg"><i class="fas fa-check-circle fa-2x"></i></div>
                    <div>
                        <p class="text-sm text-slate-500">ว่างให้ยืม</p>
                        <h3 class="text-2xl font-bold">30 รายการ</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-bold text-slate-700">กิจกรรมล่าสุด (Recent Activity)</h3>
            </div>
            <div class="p-8 text-center text-slate-400">
                <i class="fas fa-folder-open fa-3x mb-4"></i>
                <p>ยังไม่มีข้อมูลการยืมล่าสุดในขณะนี้</p>
            </div>
        </div>
    </main>

</body>
</html>