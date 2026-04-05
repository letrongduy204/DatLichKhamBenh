-- Vô hiệu hóa tính toàn vẹn khóa ngoại tạm thời 
SET FOREIGN_KEY_CHECKS = 0;

-- Xóa toàn bộ dữ liệu cũ
TRUNCATE TABLE `ketquakham`;
TRUNCATE TABLE `lichhen`;
TRUNCATE TABLE `lichlamviec`;
TRUNCATE TABLE `benhnhan`;
TRUNCATE TABLE `bacsi`;
TRUNCATE TABLE `admin`;
TRUNCATE TABLE `users`;
TRUNCATE TABLE `chuyenkhoa`;

-- Bật lại tính toàn vẹn khóa ngoại
SET FOREIGN_KEY_CHECKS = 1;


-- --------------------------------------------------------
-- 1. DỮ LIỆU BẢNG: chuyenkhoa
-- --------------------------------------------------------
INSERT INTO `chuyenkhoa` (`MaChuyenKhoa`, `TenChuyenKhoa`, `MoTa`) VALUES
(1, 'Nội Khoa', 'Khám, chẩn đoán và điều trị bệnh lý đường tiêu hóa, hô hấp, nội tiết.'),
(2, 'Nhi Khoa', 'Khám tổng quát, tư vấn dinh dưỡng và điều trị bệnh lây nhiễm cho trẻ nhỏ dưới 16 tuổi.'),
(3, 'Da Liễu', 'Điều trị các bệnh lý về da, dị ứng, mụn trứng cá và tư vấn thẩm mỹ da.'),
(4, 'Răng Hàm Mặt', 'Nhổ răng, tẩy trắng răng, lấy cao răng, điều trị tủy và nha chu.'),
(5, 'Tai Mũi Họng', 'Chẩn đoán và điều trị viêm tai giữa, viêm xoang, viêm họng mãn tính, nội soi tai mũi họng.');

-- --------------------------------------------------------
-- 2. DỮ LIỆU BẢNG: users (Mật khẩu: password123)
-- --------------------------------------------------------
INSERT INTO `users` (`MaUser`, `Email`, `MatKhau`, `Role`, `TrangThaiEmail`) VALUES
(1, 'admin@phongkham.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'Admin', 'DaXacThuc'),
(2, 'bs.khiem@phongkham.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BacSi', 'DaXacThuc'),
(3, 'bs.thao@phongkham.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BacSi', 'DaXacThuc'),
(4, 'bs.long@phongkham.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BacSi', 'DaXacThuc'),
(5, 'bs.nga@phongkham.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BacSi', 'DaXacThuc'),
(6, 'nguyen.van.a@gmail.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BenhNhan', 'DaXacThuc'),
(7, 'tran.thi.b@gmail.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BenhNhan', 'DaXacThuc'),
(8, 'le.hoang.c@gmail.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BenhNhan', 'DaXacThuc'),
(9, 'pham.minh.d@gmail.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BenhNhan', 'DaXacThuc'),
(10, 'vu.thanh.e@gmail.com', '$2y$12$LS1UEwvG5335DXOoQ0kcLOLF98X4rX1qzxbM..ubODZ1g0yIxHLe2', 'BenhNhan', 'DaXacThuc');

-- --------------------------------------------------------
-- 3. DỮ LIỆU BẢNG: admin, bacsi, benhnhan
-- --------------------------------------------------------
INSERT INTO `admin` (`MaAdmin`, `MaUser`, `HoTen`) VALUES
(1, 1, 'Quản Trị Viên Hệ Thống');

INSERT INTO `bacsi` (`MaBacSi`, `MaUser`, `HoTen`, `SoDienThoai`, `MaChuyenKhoa`, `TrangThai`) VALUES
(1, 2, 'BS. Trần Văn Khiêm', '0901234567', 1, 'NhanLich'),
(2, 3, 'BS. Nguyễn Phương Thảo', '0912345678', 2, 'NhanLich'),
(3, 4, 'BS. Lê Bảo Long', '0923456789', 3, 'NhanLich'),
(4, 5, 'BS. Phạm Thanh Ngà', '0934567890', 4, 'NhanLich');

INSERT INTO `benhnhan` (`MaBenhNhan`, `MaUser`, `HoTen`, `NgaySinh`, `GioiTinh`, `SoDienThoai`, `DiaChi`) VALUES
(1, 6, 'Nguyễn Văn An', '1985-05-12', 'Nam', '0981112233', 'Quận 1, TP. Hồ Chí Minh'),
(2, 7, 'Trần Thị Bảo Ngọc', '1992-08-25', 'Nu', '0982223344', 'Quận Cầu Giấy, Hà Nội'),
(3, 8, 'Lê Hoàng Cường', '1978-11-03', 'Nam', '0983334455', 'Quận 7, TP. Hồ Chí Minh'),
(4, 9, 'Phạm Minh Đạt', '2001-02-14', 'Nam', '0984445566', 'Quận Đống Đa, Hà Nội'),
(5, 10, 'Vũ Thanh Em', '1995-09-30', 'Nu', '0985556677', 'Quận Gò Vấp, TP. Hồ Chí Minh');

-- --------------------------------------------------------
-- 4. DỮ LIỆU BẢNG: lichlamviec
-- --------------------------------------------------------
INSERT INTO `lichlamviec` (`MaLich`, `MaBacSi`, `NgayLamViec`, `CaLamViec`, `SoLuongToiDa`, `SoLuongDaDat`) VALUES
(1, 1, '2026-03-20', 'Sang', 10, 3),
(2, 1, '2026-03-21', 'Chieu', 10, 2),
(3, 1, '2026-03-22', 'Toi', 10, 1),
(4, 2, '2026-03-20', 'Sang', 10, 2),
(5, 2, '2026-03-21', 'Sang', 10, 1),
(6, 2, '2026-03-22', 'Chieu', 10, 0),
(7, 3, '2026-03-23', 'Toi', 10, 1),
(8, 3, '2026-03-24', 'Sang', 10, 0),
(9, 3, '2026-03-25', 'Chieu', 10, 0),
(10, 4, '2026-03-24', 'Sang', 10, 0),
(11, 4, '2026-03-25', 'Sang', 10, 0),
(12, 4, '2026-03-26', 'Toi', 10, 0);

-- --------------------------------------------------------
-- 5. DỮ LIỆU BẢNG: lichhen
-- --------------------------------------------------------
INSERT INTO `lichhen` (`MaLichHen`, `MaBenhNhan`, `MaBacSi`, `NgayHen`, `MaTimeSlot`, `TrangThai`, `GhiChuBenhNhan`, `Created_at`) VALUES
(1, 1, 1, '2026-03-20', 1, 'HoanThanh', 'Bị đau rát hầu họng kéo dài, ho khan nhiều về đêm.', NOW()),
(2, 2, 1, '2026-03-20', 2, 'DaXacNhan', 'Khó thở nhẹ, tức ngực.', NOW()),
(3, 3, 1, '2026-03-20', 3, 'ChoXacNhan', 'Sốt nhẹ 38 độ và ớn lạnh từ tối qua.', NOW()),
(4, 4, 1, '2026-03-21', 5, 'HoanThanh', 'Đau thắt thượng vị, ăn uống không tiêu, lợm giọng.', NOW()),
(5, 5, 1, '2026-03-21', 6, 'DaXacNhan', 'Tiêu chảy nhiều ngày, mất nước.', NOW()),
(6, 1, 2, '2026-03-21', 1, 'HoanThanh', 'Bé 5 tuổi bị ho có đờm, khò khè, sổ mũi.', NOW()),
(7, 2, 2, '2026-03-22', 2, 'DaXacNhan', 'Con hay bỏ bú, quấy khóc ban đêm suốt 3 hôm nay.', NOW()),
(8, 3, 2, '2026-03-21', 3, 'HoanThanh', 'Bé bị nổi mẩn ngứa quanh mép miệng và cổ.', NOW()),
(9, 4, 3, '2026-03-23', 7, 'HoanThanh', 'Bị ngứa tay, da khô tróc vảy từng mảng.', NOW()),
(10, 5, 1, '2026-03-22', 8, 'ChoXacNhan', 'Xin kiểm tra tổng quát đường tiêu hoá định kỳ.', NOW());

-- --------------------------------------------------------
-- 6. DỮ LIỆU BẢNG: ketquakham 
-- --------------------------------------------------------
INSERT INTO `ketquakham` (`MaKetQua`, `MaLichHen`, `TrieuChung`, `ChuanDoan`, `LoiKhuyen`, `DonThuoc`, `NgayTaiKham`) VALUES
(1, 1, 'Họng sưng đỏ, amidan có mủ, nêm mạc phù nề, ho đàm nhầy.', 'Viêm họng cấp có mủ.', 'Uống nhiều nước ấm, súc miệng đều đặn, không ăn đồ chua cay nóng cứng.', '1. Kháng sinh Amoxicillin 500mg - 20 viên (Chia sáng/tối)\n2. Alphachoay - 20 viên (Ngậm tan dưới lưỡi)\n3. Tiêu đờm Halixol - 01 chai', '2026-03-27'),
(2, 4, 'Ấn đau vùng thượng vị lan ra chóp ngực, ợ hơi ợ chua nhiều.', 'Viêm loét dạ dày - tá tràng Hp (+).', 'Chia nhỏ bữa ăn làm nhiều cữ. Tránh stress, tuyệt đối không dùng rượu bia.', '1. Omeprazole 20mg - 14 viên (Uống 30p trước bữa sáng)\n2. Thuốc trung hòa Phosphalugel - 14 gói (Ngày 2 gói)\n3. Clarithromycin 500mg - 10 viên', '2026-03-28'),
(3, 6, 'Phổi nghe có ran rít nổ, ho đàm xanh đục, nhịp thở nhanh, sốt 38.5 độ.', 'Viêm tiểu phế quản ở trẻ em.', 'Cần theo dõi sát nhịp thở, chườm ấm liên tục, cho bú mẹ hoặc uống thêm nước sữa đều đặn.', '1. Kháng sinh Klamentin 250mg - 15 gói (Ngày 3 lần)\n2. Cảm cúm Baby - 01 Hộp', '2026-03-25'),
(4, 8, 'Da quanh miêng ban đỏ, sẩn li ti, rỉ dịch mỏng.', 'Viêm da cơ địa tiếp xúc (Chàm sữa).', 'Thường xuyên thoa kem dưỡng ẩm, lau khô nước dãi cho trẻ, không được tắm nước bẩn.', '1. Eumovate Cream 15g - Bôi lớp mỏng sáng tối\n2. Hồ nước - 01 lọ bôi giữ ẩm', NULL),
(5, 9, 'Tổn thương da màu đỏ hồng, ranh giới rõ ràng với da lành, bong vảy trắng dễ tróc.', 'Vảy nến mảng bám (Psoriasis Vulgaris).', 'Sinh hoạt điều độ, cung cấp đủ Vitamin. Rất cần giữ tâm lý tránh hoảng loạn hay căng thẳng.', '1. Thuốc bôi Daivobet Ointment 15g - Thoa buổi tối\n2. Sữa tắm gội dịu nhẹ Cetaphil Restoraderm 295ml - 1 chai', '2026-03-30');
