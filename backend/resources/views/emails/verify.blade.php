<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực tài khoản ProClinic</title>
    <style>
        body { font-family: Arial, sans-serif; background: #0f172a; margin: 0; padding: 0; color: #cbd5e1; }
        .container { max-width: 600px; margin: 40px auto; background: #1e293b; border-radius: 16px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); }
        .header { background: linear-gradient(135deg, #3b82f6, #6366f1); padding: 40px 32px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 28px; font-weight: 900; letter-spacing: -0.5px; }
        .header p { color: rgba(255,255,255,0.8); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 40px 32px; }
        .body h2 { color: #f1f5f9; font-size: 22px; margin-top: 0; }
        .body p { line-height: 1.7; color: #94a3b8; }
        .btn-container { text-align: center; margin: 32px 0; }
        .btn { display: inline-block; background: linear-gradient(135deg, #3b82f6, #6366f1); color: #fff !important; text-decoration: none; padding: 16px 40px; border-radius: 12px; font-weight: 700; font-size: 16px; }
        .footer { padding: 24px 32px; border-top: 1px solid rgba(255,255,255,0.05); text-align: center; color: #475569; font-size: 12px; }
        .url-text { word-break: break-all; color: #60a5fa; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏥 ProClinic</h1>
            <p>Hệ thống đặt lịch khám chuyên khoa</p>
        </div>
        <div class="body">
            <h2>Chào {{ $user->benhnhan->HoTen ?? $user->Email }}! 👋</h2>
            <p>Cảm ơn bạn đã đăng ký tài khoản tại <strong>ProClinic</strong>. Để hoàn tất quá trình đăng ký và bắt đầu đặt lịch khám, vui lòng xác thực địa chỉ email của bạn bằng cách nhấn vào nút bên dưới.</p>

            <div class="btn-container">
                <a href="{{ $verifyUrl }}" class="btn">✅ Xác thực email ngay</a>
            </div>

            <p style="font-size: 13px; color: #64748b;">Nếu nút không hoạt động, hãy copy và dán đường link sau vào trình duyệt:</p>
            <p class="url-text">{{ $verifyUrl }}</p>

            <p style="font-size: 13px; color: #64748b; margin-top: 24px;">⚠️ Link xác thực sẽ hết hạn sau <strong>24 giờ</strong>. Nếu bạn không thực hiện thao tác này, vui lòng bỏ qua email này.</p>
        </div>
        <div class="footer">
            <p>© 2026 ProClinic. Mọi quyền được bảo lưu.</p>
            <p>Đây là email tự động, vui lòng không trả lời.</p>
        </div>
    </div>
</body>
</html>
