<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu ProClinic</title>
    <style>
        body { font-family: Arial, sans-serif; background: #0f172a; margin: 0; padding: 0; color: #cbd5e1; }
        .container { max-width: 600px; margin: 40px auto; background: #1e293b; border-radius: 16px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); }
        .header { background: linear-gradient(135deg, #ef4444, #f97316); padding: 40px 32px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 28px; font-weight: 900; letter-spacing: -0.5px; }
        .header p { color: rgba(255,255,255,0.8); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 40px 32px; }
        .body h2 { color: #f1f5f9; font-size: 22px; margin-top: 0; }
        .body p { line-height: 1.7; color: #94a3b8; }
        .btn-container { text-align: center; margin: 32px 0; }
        .btn { display: inline-block; background: linear-gradient(135deg, #ef4444, #f97316); color: #fff !important; text-decoration: none; padding: 16px 40px; border-radius: 12px; font-weight: 700; font-size: 16px; }
        .warning-box { background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.2); border-radius: 12px; padding: 16px 20px; margin: 24px 0; }
        .warning-box p { color: #fca5a5; margin: 0; font-size: 13px; }
        .footer { padding: 24px 32px; border-top: 1px solid rgba(255,255,255,0.05); text-align: center; color: #475569; font-size: 12px; }
        .url-text { word-break: break-all; color: #f97316; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 ProClinic</h1>
            <p>Đặt lại mật khẩu tài khoản</p>
        </div>
        <div class="body">
            <h2>Xin chào {{ $user->benhnhan->HoTen ?? $user->admin->HoTen ?? $user->Email }}!</h2>
            <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản <strong>{{ $user->Email }}</strong> tại ProClinic.</p>
            <p>Nhấn vào nút bên dưới để tạo mật khẩu mới. Link có hiệu lực trong <strong>2 giờ</strong>.</p>

            <div class="btn-container">
                <a href="{{ $resetUrl }}" class="btn">🔑 Đặt lại mật khẩu</a>
            </div>

            <p style="font-size: 13px; color: #64748b;">Nếu nút không hoạt động, copy link sau vào trình duyệt:</p>
            <p class="url-text">{{ $resetUrl }}</p>

            <div class="warning-box">
                <p>⚠️ <strong>Lưu ý bảo mật:</strong> Nếu bạn KHÔNG yêu cầu đặt lại mật khẩu, hãy bỏ qua email này. Tài khoản của bạn vẫn an toàn. Không chia sẻ link này với bất kỳ ai.</p>
            </div>
        </div>
        <div class="footer">
            <p>© 2026 ProClinic. Mọi quyền được bảo lưu.</p>
            <p>Đây là email tự động, vui lòng không trả lời.</p>
        </div>
    </div>
</body>
</html>
