# CHANGELOG

## [Unreleased] - 2026-04-03
### Cập nhật Logic nghiệp vụ và Fix lỗi
- **Bảo mật & Đăng ký (Auth)**:
  - Bổ sung validation: Email bắt buộc @gmail.com, Số điện thoại đúng 10 số đầu Việt Nam, Họ tên tối đa 20 ký tự.
  - Implement tính năng gửi email xác thực tài khoản (Verify Email). Xóa tự động đăng nhập khi mới đăng ký.
  - Thêm chức năng Quên mật khẩu / Đặt lại mật khẩu qua Email (Forgot Password / Reset Password).
  - Cập nhật `.env` thêm thư viện cấu hình Mail SMTP và `FRONTEND_URL`.
- **Đặt lịch (Booking)**:
  - Cập nhật logic ràng buộc người dùng chỉ có thể đặt lịch hẹn khám từ ngày mai trở đi (`after:today`).
- **Phân quyền & Chức năng Role-based**:
  - **Bác sĩ**: Update lại các trường cho phép chỉnh sửa. Bác sĩ KHÔNG được tự ý thay đổi họ tên (bảo lưu cho Admin). Thông quyền xác nhận có mặt trực tiếp.
  - **Bác sĩ**: Bổ sung API/chức năng cho phép bác sĩ cấp quyền (grant) hoặc thu hồi quyền xem các chỉ số nhạy cảm (Cân nặng, Chiều cao, Huyết áp) của bệnh nhân. Tránh bệnh nhân tự ý xem mà chưa có sự đồng ý.
  - **Admin**: Thêm quyền huỷ lịch bệnh nhân kể cả khi đã muộn thời gian.
  - **Bệnh nhân**: Filter kết quả trả về, ẩn các thuộc tính nhạy cảm khi chưa được quyền.
- **Frontend**:
  - Form validation được đồng bộ với Backend.
  - Tạo trang UI `VerifyEmailPage.jsx`, `ForgotPassword.jsx`, `ResetPassword.jsx`. Cập nhật routes cho `App.jsx`.
- **Hệ thống**:
  - Tạo các template Blade Email (`verify`, `reset_password`).
  - Chạy Database Migration để add missing columns: `verification_token`, `email_verified_at`, `reset_token`, `reset_token_expires_at` vào bảng `users`.
  - Check & verify case sensitivity, đảm bảo tương thích môi trường server Linux production.
