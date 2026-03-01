<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sports Borrowing System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-slate-200">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-600">🏟️ Sports Borrow</h1>
            <p class="text-slate-500 mt-2">เข้าสู่ระบบเพื่อยืม-คืนอุปกรณ์กีฬา</p>
        </div>

        <form id="loginForm" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ชื่อผู้ใช้งาน (Username)</label>
                <input type="text" name="username" id="username" required
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all"
                    placeholder="กรอกชื่อผู้ใช้งาน" autocomplete="username">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">รหัสผ่าน (Password)</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all"
                    placeholder="••••••••" autocomplete="current-password">
            </div>

            <button type="submit" id="btnLogin"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg shadow-md transition-colors duration-300 flex justify-center items-center">
                <span>เข้าสู่ระบบ</span>
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-400">
            &copy; 2026 Sports Borrowing System
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                
                const btn = $('#btnLogin');
                const originalText = btn.html();
                
                // เริ่มต้นการส่งข้อมูล
                btn.prop('disabled', true).html('<span class="animate-spin mr-2">⏳</span> กำลังตรวจสอบ...');

                $.ajax({
                    url: 'api/auth.php', // Path ไปยังโฟลเดอร์ api
                    type: 'POST',
                    data: $(this).serialize() + '&action=login',
                    success: function(response) {
                        // ตรวจสอบว่า Response มีโครงสร้างตามที่กำหนดไหม
                        if (response.status === 'success') {
                            $.confirm({
                                title: 'สำเร็จ!',
                                content: response.message,
                                type: 'green',
                                buttons: {
                                    ok: function() {
                                        window.location.href = 'dashboard.php'; // ไปยังหน้า Dashboard
                                    }
                                }
                            });
                        } else {
                            $.alert({
                                title: 'เข้าสู่ระบบไม่สำเร็จ',
                                content: response.message || 'ข้อมูลไม่ถูกต้อง',
                                type: 'red',
                                theme: 'modern'
                            });
                            btn.prop('disabled', false).html(originalText);
                        }
                    },
                    error: function(xhr) {
                        // กรณีที่ PHP พ่น Error หรือเชื่อมต่อ DB ไม่ได้
                        let errorMsg = 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้';
                        try {
                            const res = JSON.parse(xhr.responseText);
                            errorMsg = res.message;
                        } catch(e) {}

                        $.alert({
                            title: 'เกิดข้อผิดพลาด',
                            content: errorMsg,
                            type: 'orange'
                        });
                        btn.prop('disabled', false).html(originalText);
                    }
                });
            });
        });
    </script>
</body>
</html>