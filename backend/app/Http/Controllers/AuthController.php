<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BenhNhan;
use App\Models\BacSi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Email' => 'required|email',
            'MatKhau' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credentials = [
            'Email' => $request->Email,
            'password' => $request->MatKhau // JWT Auth credentials lookup
        ];

        try {
            if (! $token = auth('api')->attempt($credentials)) {
                return response()->json(['error' => 'Invalid email or password'], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Internal Server Error',
                'message' => $e->getMessage()
            ], 500);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Register a new Patient (BenhNhan)
     */
    public function registerPatient(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Email' => [
                'required',
                'email',
                'unique:users',
                'regex:/^[a-zA-Z0-9._%+\-]+@gmail\.com$/',
            ],
            'MatKhau' => 'required|string|min:6',
            'HoTen' => 'required|string|max:20',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|in:Nam,Nu,Khac',
            'SoDienThoai' => [
                'nullable',
                'regex:/^(03[2-9]|07[06-9]|08[1-9]|09[0-9])\d{7}$/',
            ],
            'DiaChi' => 'nullable|string|max:255',
        ], [
            'Email.regex' => 'Email phải có đuôi @gmail.com.',
            'HoTen.max' => 'Họ tên không được vượt quá 20 ký tự.',
            'SoDienThoai.regex' => 'Số điện thoại phải đúng 10 số và là đầu số Việt Nam hợp lệ (03x, 07x, 08x, 09x).',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'Email' => $request->Email,
            'MatKhau' => Hash::make($request->MatKhau),
            'Role' => 'BenhNhan',
            'email_verified_at' => null,
            'verification_token' => Str::random(64),
        ]);

        BenhNhan::create([
            'MaUser' => $user->MaUser,
            'HoTen' => $request->HoTen,
            'NgaySinh' => $request->NgaySinh,
            'GioiTinh' => $request->GioiTinh,
            'SoDienThoai' => $request->SoDienThoai,
            'DiaChi' => $request->DiaChi,
        ]);

        // Gửi email xác thực
        try {
            $verifyUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'))
                . '/verify-email?token=' . $user->verification_token . '&email=' . urlencode($user->Email);

            Mail::send('emails.verify', ['verifyUrl' => $verifyUrl, 'user' => $user], function ($message) use ($user) {
                $message->to($user->Email)
                    ->subject('Xác thực tài khoản ProClinic');
            });
        } catch (\Exception $e) {
            // Log lỗi nhưng vẫn tiếp tục đăng ký
            \Log::warning('Không thể gửi email xác thực: ' . $e->getMessage());
        }

        // Auto login sau khi đăng ký (token vẫn được cấp)
        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'email_verification_required' => true,
        ], 201);
    }

    /**
     * Verify email address
     */
    public function verifyEmail(Request $request)
    {
        $user = User::where('Email', $request->email)
            ->where('verification_token', $request->token)
            ->first();

        if (!$user) {
            return response()->json(['error' => 'Token xác thực không hợp lệ hoặc đã hết hạn.'], 400);
        }

        $user->update([
            'email_verified_at' => now(),
            'verification_token' => null,
        ]);

        return response()->json(['message' => 'Xác thực email thành công! Bạn có thể đăng nhập.']);
    }

    /**
     * Forgot Password – Gửi link reset qua email
     */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Email' => 'required|email|exists:users,Email',
        ], [
            'Email.exists' => 'Email này không tồn tại trong hệ thống.',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::where('Email', $request->Email)->first();

        // Tạo reset token
        $token = Str::random(64);
        $user->update([
            'reset_token' => Hash::make($token),
            'reset_token_expires_at' => now()->addHours(2),
        ]);

        $resetUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'))
            . '/reset-password?token=' . $token . '&email=' . urlencode($user->Email);

        try {
            Mail::send('emails.reset_password', ['resetUrl' => $resetUrl, 'user' => $user], function ($message) use ($user) {
                $message->to($user->Email)
                    ->subject('Đặt lại mật khẩu ProClinic');
            });
        } catch (\Exception $e) {
            return response()->json(['error' => 'Không thể gửi email. Vui lòng thử lại sau.'], 500);
        }

        return response()->json(['message' => 'Đã gửi link đặt lại mật khẩu đến email của bạn. Vui lòng kiểm tra hộp thư.']);
    }

    /**
     * Reset Password – Đặt lại mật khẩu từ link
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::where('Email', $request->email)->first();

        if (!$user || !$user->reset_token || !Hash::check($request->token, $user->reset_token)) {
            return response()->json(['error' => 'Token không hợp lệ hoặc đã hết hạn.'], 400);
        }

        if ($user->reset_token_expires_at && now()->isAfter($user->reset_token_expires_at)) {
            return response()->json(['error' => 'Link đặt lại mật khẩu đã hết hạn. Vui lòng yêu cầu lại.'], 400);
        }

        $user->update([
            'MatKhau' => Hash::make($request->password),
            'reset_token' => null,
            'reset_token_expires_at' => null,
        ]);

        return response()->json(['message' => 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập.']);
    }

    /**
     * Register a new Doctor (BacSi)
     * Usually restricted to Admins.
     */
    public function registerDoctor(Request $request)
    {
        // Require admin permissions (can be handled via middleware or inline)
        if (auth('api')->user()->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'Email' => 'required|email|unique:users',
            'MatKhau' => 'required|string|min:6',
            'HoTen' => 'required|string|max:100',
            'SoDienThoai' => 'nullable|string|max:15',
            'MaChuyenKhoa' => 'nullable|exists:chuyenkhoa,MaChuyenKhoa',
            'TrangThai' => 'nullable|in:NhanLich,KhongNhanLich,NghiPhep'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'Email' => $request->Email,
            'MatKhau' => Hash::make($request->MatKhau),
            'Role' => 'BacSi',
        ]);

        $bacsi = BacSi::create([
            'MaUser' => $user->MaUser,
            'HoTen' => $request->HoTen,
            'SoDienThoai' => $request->SoDienThoai,
            'MaChuyenKhoa' => $request->MaChuyenKhoa,
            'TrangThai' => $request->TrangThai ?? 'NhanLich',
        ]);

        return response()->json([
            'message' => 'Successfully registered a new Doctor',
            'bacsi' => $bacsi
        ], 201);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        $user = auth('api')->user();
        if ($user->Role === 'Admin') {
            $user->load('admin');
        } elseif ($user->Role === 'BacSi') {
            $user->load('bacsi.chuyenkhoa');
        } elseif ($user->Role === 'BenhNhan') {
            $user->load('benhnhan');
        }
        
        return response()->json($user);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth('api')->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'role' => auth('api')->user()->Role
        ]);
    }
}
