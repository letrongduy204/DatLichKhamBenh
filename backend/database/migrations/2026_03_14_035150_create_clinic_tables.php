<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('MaUser');
            $table->string('Email', 100)->unique();
            $table->string('MatKhau', 255);
            $table->enum('Role', ['Admin', 'BacSi', 'BenhNhan']);
            $table->enum('TrangThaiEmail', ['ChuaXacThuc', 'DaXacThuc'])->default('ChuaXacThuc')->nullable();
            $table->string('MaXacThucEmail', 100)->nullable();
            $table->dateTime('ThoiGianHetHanMaXacThuc')->nullable();
            $table->string('ResetToken', 100)->nullable();
            $table->dateTime('ResetTokenExpire')->nullable();
            $table->enum('TrangThaiToken', ['ChuaSuDung', 'DaSuDung'])->default('ChuaSuDung')->nullable();
            $table->timestamp('Created_at')->useCurrent()->nullable();
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->increments('MaAdmin');
            $table->integer('MaUser')->unsigned()->nullable();
            $table->string('HoTen', 100)->nullable();

            $table->foreign('MaUser')->references('MaUser')->on('users')->onDelete('cascade');
        });

        Schema::create('chuyenkhoa', function (Blueprint $table) {
            $table->increments('MaChuyenKhoa');
            $table->string('TenChuyenKhoa', 100);
            $table->text('MoTa')->nullable();
        });

        Schema::create('bacsi', function (Blueprint $table) {
            $table->increments('MaBacSi');
            $table->integer('MaUser')->unsigned()->nullable();
            $table->string('HoTen', 100);
            $table->string('SoDienThoai', 15)->nullable();
            $table->integer('MaChuyenKhoa')->unsigned()->nullable();
            $table->enum('TrangThai', ['NhanLich', 'KhongNhanLich', 'NghiPhep'])->default('NhanLich')->nullable();

            $table->foreign('MaUser')->references('MaUser')->on('users')->onDelete('cascade');
            $table->foreign('MaChuyenKhoa')->references('MaChuyenKhoa')->on('chuyenkhoa')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('benhnhan', function (Blueprint $table) {
            $table->increments('MaBenhNhan');
            $table->integer('MaUser')->unsigned()->nullable();
            $table->string('HoTen', 100);
            $table->date('NgaySinh')->nullable();
            $table->enum('GioiTinh', ['Nam', 'Nu', 'Khac'])->nullable();
            $table->string('SoDienThoai', 15)->nullable();
            $table->string('DiaChi', 255)->nullable();

            $table->foreign('MaUser')->references('MaUser')->on('users')->onDelete('cascade');
        });

        Schema::create('lichlamviec', function (Blueprint $table) {
            $table->increments('MaLich');
            $table->integer('MaBacSi')->unsigned()->nullable();
            $table->date('NgayLamViec');
            $table->enum('CaLamViec', ['Sang', 'Chieu', 'Toi'])->nullable();
            $table->integer('SoLuongToiDa')->default(10)->nullable();
            $table->integer('SoLuongDaDat')->default(0)->nullable();

            $table->foreign('MaBacSi')->references('MaBacSi')->on('bacsi')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('timeslot', function (Blueprint $table) {
            $table->increments('MaTimeSlot');
            $table->time('GioBatDau');
            $table->time('GioKetThuc');
        });

        DB::table('timeslot')->insert([
            ['MaTimeSlot' => 1, 'GioBatDau' => '08:00:00', 'GioKetThuc' => '08:30:00'],
            ['MaTimeSlot' => 2, 'GioBatDau' => '08:30:00', 'GioKetThuc' => '09:00:00'],
            ['MaTimeSlot' => 3, 'GioBatDau' => '09:00:00', 'GioKetThuc' => '09:30:00'],
            ['MaTimeSlot' => 4, 'GioBatDau' => '09:30:00', 'GioKetThuc' => '10:00:00'],
            ['MaTimeSlot' => 5, 'GioBatDau' => '10:00:00', 'GioKetThuc' => '10:30:00'],
            ['MaTimeSlot' => 6, 'GioBatDau' => '10:30:00', 'GioKetThuc' => '11:00:00'],
            ['MaTimeSlot' => 7, 'GioBatDau' => '13:00:00', 'GioKetThuc' => '13:30:00'],
            ['MaTimeSlot' => 8, 'GioBatDau' => '13:30:00', 'GioKetThuc' => '14:00:00'],
            ['MaTimeSlot' => 9, 'GioBatDau' => '14:00:00', 'GioKetThuc' => '14:30:00'],
            ['MaTimeSlot' => 10, 'GioBatDau' => '14:30:00', 'GioKetThuc' => '15:00:00'],
        ]);

        Schema::create('lichhen', function (Blueprint $table) {
            $table->increments('MaLichHen');
            $table->integer('MaBenhNhan')->unsigned()->nullable();
            $table->integer('MaBacSi')->unsigned()->nullable();
            $table->dateTime('NgayHen');
            $table->enum('TrangThai', ['ChoXacNhan', 'DaXacNhan', 'DaHuy', 'HoanThanh', 'KhongDen'])->default('ChoXacNhan')->nullable();
            $table->text('GhiChuBenhNhan')->nullable();
            $table->timestamp('Created_at')->useCurrent()->nullable();
            $table->integer('MaTimeSlot')->unsigned()->nullable();

            $table->foreign('MaBenhNhan')->references('MaBenhNhan')->on('benhnhan')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('MaBacSi')->references('MaBacSi')->on('bacsi')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('MaTimeSlot')->references('MaTimeSlot')->on('timeslot');
        });

        Schema::create('ketquakham', function (Blueprint $table) {
            $table->increments('MaKetQua');
            $table->integer('MaLichHen')->unsigned()->nullable()->unique();
            $table->text('TrieuChung')->nullable();
            $table->text('ChuanDoan')->nullable();
            $table->text('LoiKhuyen')->nullable();
            $table->text('DonThuoc')->nullable();
            $table->date('NgayTaiKham')->nullable();

            $table->foreign('MaLichHen')->references('MaLichHen')->on('lichhen')->onDelete('cascade')->onUpdate('cascade');
        });

        // Add the SQL Triggers dynamically
        DB::unprepared("
            DROP TRIGGER IF EXISTS `Check_LichHen_1Ngay_1Lan`;
            CREATE TRIGGER `Check_LichHen_1Ngay_1Lan` BEFORE INSERT ON `lichhen` FOR EACH ROW BEGIN
                IF EXISTS (
                    SELECT 1
                    FROM lichhen
                    WHERE MaBenhNhan = NEW.MaBenhNhan
                    AND DATE(NgayHen) = DATE(NEW.NgayHen)
                    AND TrangThai != 'DaHuy'
                ) THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Ban chi duoc dat 1 lich trong 1 ngay';
                END IF;
            END;
        ");

        DB::unprepared("
            DROP TRIGGER IF EXISTS `Check_Update_LichHen`;
            CREATE TRIGGER `Check_Update_LichHen` BEFORE UPDATE ON `lichhen` FOR EACH ROW BEGIN
                IF EXISTS (
                    SELECT 1
                    FROM lichhen
                    WHERE MaBenhNhan = NEW.MaBenhNhan
                    AND DATE(NgayHen) = DATE(NEW.NgayHen)
                    AND TrangThai != 'DaHuy'
                    AND MaLichHen != OLD.MaLichHen
                ) THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Ban da co lich trong ngay nay';
                END IF;
            END;
        ");

        DB::unprepared("
            DROP TRIGGER IF EXISTS `trg_after_insert_lichhen`;
            CREATE TRIGGER `trg_after_insert_lichhen` AFTER INSERT ON `lichhen` FOR EACH ROW BEGIN
                UPDATE lichlamviec
                SET SoLuongDaDat = SoLuongDaDat + 1
                WHERE MaBacSi = NEW.MaBacSi
                AND NgayLamViec = DATE(NEW.NgayHen);
            END;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS `Check_LichHen_1Ngay_1Lan`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `Check_Update_LichHen`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_after_insert_lichhen`;");

        Schema::dropIfExists('ketquakham');
        Schema::dropIfExists('lichhen');
        Schema::dropIfExists('timeslot');
        Schema::dropIfExists('lichlamviec');
        Schema::dropIfExists('benhnhan');
        Schema::dropIfExists('bacsi');
        Schema::dropIfExists('chuyenkhoa');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('users');
    }
};
