<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lichhen', function (Blueprint $table) {
            $table->dateTime('ThoiGianDen')->nullable()->after('NgayHen');
            $table->dateTime('ThoiGianBatDauKham')->nullable()->after('ThoiGianDen');
            $table->dateTime('ThoiGianKetThuc')->nullable()->after('ThoiGianBatDauKham');
            $table->text('LyDoKham')->nullable()->after('GhiChuBenhNhan');
            $table->string('KieuLich', 20)->default('DatTruoc')->after('LyDoKham');
        });

        // Update enum values for TrangThai to support new flow states
        DB::statement("
            ALTER TABLE lichhen
            MODIFY COLUMN TrangThai ENUM(
                'ChoXacNhan',
                'DaXacNhan',
                'DaDen',
                'DangKham',
                'DaHuy',
                'HoanThanh',
                'KhongDen'
            ) DEFAULT 'ChoXacNhan'
        ");

        Schema::table('ketquakham', function (Blueprint $table) {
            $table->decimal('NhietDo', 4, 1)->nullable()->after('HuyetAp');
            $table->integer('Mach')->nullable()->after('NhietDo');
            $table->integer('SpO2')->nullable()->after('Mach');
            $table->integer('NhipTho')->nullable()->after('SpO2');
            $table->string('ChuanDoanICD', 20)->nullable()->after('ChuanDoan');
            $table->json('DonThuocChiTiet')->nullable()->after('DonThuoc');
            $table->boolean('DaKy')->default(false)->after('DonThuocChiTiet');
            $table->dateTime('ThoiGianKy')->nullable()->after('DaKy');
        });
    }

    public function down(): void
    {
        Schema::table('lichhen', function (Blueprint $table) {
            $table->dropColumn(['ThoiGianDen', 'ThoiGianBatDauKham', 'ThoiGianKetThuc', 'LyDoKham', 'KieuLich']);
        });

        DB::statement("
            ALTER TABLE lichhen
            MODIFY COLUMN TrangThai ENUM(
                'ChoXacNhan',
                'DaXacNhan',
                'DaHuy',
                'HoanThanh',
                'KhongDen'
            ) DEFAULT 'ChoXacNhan'
        ");

        Schema::table('ketquakham', function (Blueprint $table) {
            $table->dropColumn(['NhietDo', 'Mach', 'SpO2', 'NhipTho', 'ChuanDoanICD', 'DonThuocChiTiet', 'DaKy', 'ThoiGianKy']);
        });
    }
};
