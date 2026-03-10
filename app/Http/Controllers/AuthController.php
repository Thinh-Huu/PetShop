<?php

namespace App\Http\Controllers;

use App\Models\TaiKhoan;
use App\Models\KhachHang;
use App\Models\PhanQuyen;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use App\Notifications\RegistrationOtpNotification;

class AuthController extends Controller
{
    public function register(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'HoTen' => 'required|string|max:255',
            'Email' => 'required|email|unique:TaiKhoan,Email',
            'MatKhau' => 'required|min:6',
            'SoDienThoai' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            // Web request - redirect back with errors
            if ($req->expectsJson() === false) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // API request - JSON response
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Always require OTP verification for registration
        try {
            // Check if email already exists
            $existingEmail = TaiKhoan::where('Email', $req->Email)->first();
            if ($existingEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email đã được sử dụng'
                ], 422);
            }

            // Normalize phone number: remove all spaces, dashes, parentheses
            $normalizedPhone = null;
            if (!empty($req->SoDienThoai)) {
                $normalizedPhone = preg_replace('/[\s\-\(\)]/', '', trim($req->SoDienThoai));
                // If empty after normalization, set to null
                if (empty($normalizedPhone)) {
                    $normalizedPhone = null;
                }
            }

            // Check if phone number already exists (if provided)
            if (!empty($normalizedPhone)) {
                $existingPhone = TaiKhoan::where('SoDienThoai', $normalizedPhone)->first();
                if ($existingPhone) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Số điện thoại đã được sử dụng'
                    ], 422);
                }
            }

            $code = random_int(100000, 999999);
            $cacheKey = 'registration_otp:' . strtolower(trim($req->Email));

            // store payload including plain password for short time
            $payload = [
                'Email' => $req->Email,
                'MatKhau' => $req->MatKhau,
                'SoDienThoai' => $normalizedPhone,
                'HoTen' => $req->HoTen,
                'DiaChiGiaoHang' => $req->DiaChiGiaoHang,
            ];

            Cache::put($cacheKey, [
                'code' => (string)$code,
                'payload' => $payload
            ], now()->addMinutes(config('registration.otp_ttl_minutes')));

            // Send OTP email to the user's registration email
            Notification::route('mail', $req->Email)->notify(new RegistrationOtpNotification((string)$code, 'registration'));

            return response()->json([
                'success' => true,
                'need_otp' => true,
                'message' => 'Mã OTP đã được gửi tới email của bạn'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Registration OTP failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi mã OTP: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify registration OTP - only validates OTP, does not create account yet
     * Similar to change password flow
     */
    public function verifyRegistrationOtp(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'Email' => 'required|email',
            'code' => 'required|digits:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $cacheKey = 'registration_otp:' . strtolower(trim($req->Email));
        $data = Cache::get($cacheKey);

        if (!$data || ($data['code'] ?? null) !== (string)$req->code) {
            return response()->json([
                'success' => false,
                'message' => 'Mã OTP không đúng hoặc đã hết hạn'
            ], 400);
        }

        // Mark OTP as verified in cache, keep payload for finalization
        Cache::put($cacheKey, array_merge($data, ['verified' => true]), now()->addMinutes(10));

        return response()->json([
            'success' => true,
            'message' => 'Xác thực OTP thành công',
            'need_confirmation' => true
        ], 200);
    }

    /**
     * Finalize registration - create account after OTP is verified
     * Called when user confirms registration
     */
    public function finalizeRegistration(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'Email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $cacheKey = 'registration_otp:' . strtolower(trim($req->Email));
        $data = Cache::get($cacheKey);

        if (!$data || !isset($data['verified']) || $data['verified'] !== true) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng xác thực OTP trước'
            ], 400);
        }

        $payload = $data['payload'] ?? [];

        // Check if account already exists
        $existing = TaiKhoan::where('Email', $payload['Email'])->first();
        if ($existing) {
            Cache::forget($cacheKey);

            // Update verification status
            $existing->email_verified_at = now();
            $existing->save();

            $existing->load(['phanquyen.vaitro', 'khachhang']);
            $token = $existing->createToken('api-token')->plainTextToken;
            $vaiTroId = $existing->phanquyen->VaiTroID ?? null;
            $vaiTro = $existing->phanquyen?->vaitro?->TenVaiTro ?? 'Khach hang';
            $hoTen = $existing->khachhang?->HoTen ?? 'User';

            return response()->json([
                'success' => true,
                'message' => 'Đăng ký thành công',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'TaiKhoanID' => $existing->TaiKhoanID,
                        'Email' => $existing->Email,
                        'SoDienThoai' => $existing->SoDienThoai,
                        'HoTen' => $hoTen,
                        'VaiTro' => $vaiTro,
                        'VaiTroID' => $vaiTroId
                    ]
                ]
            ], 200);
        }

        try {
            DB::beginTransaction();

            $tk = TaiKhoan::create([
                'Email' => $payload['Email'],
                'MatKhauHash' => bcrypt($payload['MatKhau']),
                'SoDienThoai' => $payload['SoDienThoai'] ?? null,
                'TrangThai' => 1,
                'email_verified_at' => now()
            ]);

            PhanQuyen::create([
                'TaiKhoanID' => $tk->TaiKhoanID,
                'VaiTroID' => 4
            ]);

            $existingCustomer = KhachHang::where('TaiKhoanID', $tk->TaiKhoanID)->first();
            if (!$existingCustomer) {
                KhachHang::create([
                    'TaiKhoanID' => $tk->TaiKhoanID,
                    'HoTen' => $payload['HoTen'] ?? null,
                    'DiaChiGiaoHang' => $payload['DiaChiGiaoHang'] ?? null,
                    'DiemTichLuy' => 0
                ]);
            }

            DB::commit();
            Cache::forget($cacheKey);

            // Reload with relationships
            $tk->load(['phanquyen.vaitro', 'khachhang']);

            $token = $tk->createToken('api-token')->plainTextToken;
            $vaiTroId = $tk->phanquyen->VaiTroID ?? null;
            $vaiTro = $tk->phanquyen?->vaitro?->TenVaiTro ?? 'Khach hang';
            $hoTen = $tk->khachhang?->HoTen ?? 'User';

            return response()->json([
                'success' => true,
                'message' => 'Đăng ký thành công',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'TaiKhoanID' => $tk->TaiKhoanID,
                        'Email' => $tk->Email,
                        'SoDienThoai' => $tk->SoDienThoai,
                        'HoTen' => $hoTen,
                        'VaiTro' => $vaiTro,
                        'VaiTroID' => $vaiTroId
                    ]
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            // Handle duplicate entry
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                $existing = TaiKhoan::where('Email', $payload['Email'])->first();
                if ($existing) {
                    Cache::forget($cacheKey);

                    $existing->load(['phanquyen.vaitro', 'khachhang']);
                    $token = $existing->createToken('api-token')->plainTextToken;
                    $vaiTroId = $existing->phanquyen->VaiTroID ?? null;
                    $vaiTro = $existing->phanquyen?->vaitro?->TenVaiTro ?? 'Khach hang';
                    $hoTen = $existing->khachhang?->HoTen ?? 'User';

                    return response()->json([
                        'success' => true,
                        'message' => 'Đăng ký thành công',
                        'data' => [
                            'token' => $token,
                            'user' => [
                                'TaiKhoanID' => $existing->TaiKhoanID,
                                'Email' => $existing->Email,
                                'SoDienThoai' => $existing->SoDienThoai,
                                'HoTen' => $hoTen,
                                'VaiTro' => $vaiTro,
                                'VaiTroID' => $vaiTroId
                            ]
                        ]
                    ], 200);
                }
            }

            Log::error('Registration finalize failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Tạo tài khoản thất bại: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Resend registration OTP
     */
    public function resendRegistrationOtp(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'Email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $cacheKey = 'registration_otp:' . strtolower(trim($req->Email));
        $data = Cache::get($cacheKey);

        if (!$data || !isset($data['payload'])) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy yêu cầu đăng ký. Vui lòng đăng ký lại'
            ], 404);
        }

        // Generate new OTP
        $code = random_int(100000, 999999);

        // Update cache with new OTP, keep same payload
        Cache::put($cacheKey, [
            'code' => (string)$code,
            'payload' => $data['payload']
        ], now()->addMinutes(config('registration.otp_ttl_minutes')));

        // Send new OTP email
        try {
            Notification::route('mail', $req->Email)->notify(new RegistrationOtpNotification((string)$code, 'registration'));

            return response()->json([
                'success' => true,
                'message' => 'Đã gửi lại mã OTP'
            ]);
        } catch (\Exception $e) {
            Log::error('Resend OTP failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi mã OTP: ' . $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'Email' => 'required|email',
            'MatKhau' => 'required'
        ]);

        if ($validator->fails()) {
            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // API request - JSON response
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $tk = TaiKhoan::with(['phanquyen.vaitro', 'khachhang', 'nhanvien'])
            ->where('Email', $req->Email)
            ->first();

        // Check if email exists
        if (!$tk) {
            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->back()->with('error', 'Tài khoản chưa được đăng ký')->withInput();
            }
            // API request - JSON response
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản chưa được đăng ký'
            ], 404);
        }

        // Check password
        if (!Hash::check($req->MatKhau, $tk->MatKhauHash)) {
            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->back()->with('error', 'Tài khoản hoặc mật khẩu sai, vui lòng kiểm tra lại')->withInput();
            }
            // API request - JSON response
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản hoặc mật khẩu sai, vui lòng kiểm tra lại'
            ], 401);
        }

        // Check if account is verified (email_verified_at must not be null)
        if ($tk->email_verified_at === null) {
            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->back()->with('error', 'Tài khoản chưa được xác thực. Vui lòng kiểm tra email')->withInput();
            }
            // API request - JSON response
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản chưa được xác thực. Vui lòng kiểm tra email',
                'need_otp' => true
            ], 403);
        }

        // Check if account is active
        if ($tk->TrangThai != 1) {
            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->back()->with('error', 'Tài khoản đã bị khóa')->withInput();
            }
            // API request - JSON response
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản đã bị khóa'
            ], 403);
        }

        // For web requests, use session-based auth
        if ($req->expectsJson() === false) {
            $remember = $req->has('remember') && $req->remember == 'on';

            // Regenerate session ID for security BEFORE login to avoid conflicts
            $req->session()->regenerate();

            // Login with remember option (this will set remember cookie if $remember is true)
            Auth::login($tk, $remember);

            // If remember me is checked, save email to cookie for auto-fill
            if ($remember) {
                $cookie = cookie('remember_email', $tk->Email, 60 * 24 * 30); // 30 days
                $response = null;
            } else {
                // If not remember, remove the cookie if exists
                $cookie = cookie()->forget('remember_email');
                $response = null;
            }

            // If a redirect param was provided (from login link), honor it
            $redirectUrl = $req->input('redirect');
            if ($redirectUrl) {
                if ($remember) {
                    return redirect()->to($redirectUrl)->withCookie($cookie);
                }
                return redirect()->to($redirectUrl);
            }

            // Redirect based on role
            $vaiTroId = $tk->phanquyen->VaiTroID ?? 4;
            if ($vaiTroId == 1 || $vaiTroId == 2 || $vaiTroId == 3) { // Admin, Bác sĩ hoặc Nhân viên
                if ($remember) {
                    return redirect()->intended(route('layouts.admin'))->withCookie($cookie);
                }
                return redirect()->intended(route('layouts.admin'));
            }
            if ($remember) {
                return redirect()->intended(route('home'))->withCookie($cookie);
            }
            return redirect()->intended(route('home'));
        }

        // For API requests, create token
        $token = $tk->createToken('api-token')->plainTextToken;
        $vaiTroId = $tk->phanquyen->VaiTroID ?? null;
        $vaiTro = $tk->phanquyen?->vaitro?->TenVaiTro ?? 'Khach hang';
        $hoTen = $tk->khachhang?->HoTen ?? $tk->nhanvien?->HoTen ?? 'User';

        return response()->json([
            'success' => true,
            'message' => 'Đăng nhập thành công',
            'data' => [
                'token' => $token,
                'user' => [
                    'TaiKhoanID' => $tk->TaiKhoanID,
                    'Email' => $tk->Email,
                    'SoDienThoai' => $tk->SoDienThoai,
                    'HoTen' => $hoTen,
                    'VaiTro' => $vaiTro,
                    'VaiTroID' => $vaiTroId
                ]
            ]
        ]);
    }
    public function logout(Request $req)
    {
        // Web request - session logout
        if ($req->expectsJson() === false) {
            Auth::logout();
            $req->session()->invalidate();
            $req->session()->regenerateToken();
            return redirect()->route('home')->with('success', 'Đăng xuất thành công');
        }

        // API request - delete token
        if ($req->user()) {
            $req->user()->currentAccessToken()->delete();
        }
        return response()->json([
            'success' => true,
            'message' => 'Đăng xuất thành công'
        ]);
    }

    /**
     * Check if current token is still valid
     * Used for cross-platform logout when password is changed
     */
    public function checkToken(Request $req)
    {
        $user = $req->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => 'Token không hợp lệ'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'valid' => true,
            'user_id' => $user->TaiKhoanID
        ]);
    }

    public function getProfile(Request $req)
    {
        $user = $req->user();
        $khachHang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        $nhanVien = NhanVien::where('TaiKhoanID', $user->TaiKhoanID)->first();

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin thành công',
            'data' => [
                'TaiKhoanID' => $user->TaiKhoanID,
                'Email' => $user->Email,
                'SoDienThoai' => $user->SoDienThoai,
                'HoTen' => $khachHang?->HoTen ?? $nhanVien?->HoTen ?? '',
                'DiaChiGiaoHang' => $khachHang?->DiaChiGiaoHang ?? '',
                'VaiTro' => $user->phanquyen?->vaitro?->TenVaiTro ?? 'Khach hang',
                'VaiTroID' => $user->phanquyen?->VaiTroID,
            ]
        ]);
    }

    public function updateProfile(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'HoTen' => 'required|string|max:255',
            'SoDienThoai' => 'nullable|string|max:20',
            'DiaChiGiaoHang' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // API request
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Normalize phone number: remove all spaces, dashes, parentheses
            $normalizedPhone = null;
            if (!empty($req->SoDienThoai)) {
                $normalizedPhone = preg_replace('/[\s\-\(\)]/', '', trim($req->SoDienThoai));
                // If empty after normalization, set to null
                if (empty($normalizedPhone)) {
                    $normalizedPhone = null;
                }
            }

            $user = $req->user();
            $user->SoDienThoai = $normalizedPhone;
            $user->save();

            $khachHang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
            if (!$khachHang) {
                $khachHang = new KhachHang();
                $khachHang->TaiKhoanID = $user->TaiKhoanID;
            }
            $khachHang->HoTen = $req->HoTen;
            $khachHang->DiaChiGiaoHang = $req->DiaChiGiaoHang;
            $khachHang->save();

            DB::commit();

            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->route('profile')->with('success', 'Cập nhật thông tin thành công');
            }

            // API request
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thông tin thành công',
                'data' => [
                    'TaiKhoanID' => $user->TaiKhoanID,
                    'Email' => $user->Email,
                    'SoDienThoai' => $user->SoDienThoai,
                    'HoTen' => $khachHang->HoTen,
                    'DiaChiGiaoHang' => $khachHang->DiaChiGiaoHang,
                    'VaiTro' => $user->phanquyen?->vaitro?->TenVaiTro ?? 'Khach hang',
                    'VaiTroID' => $user->phanquyen?->VaiTroID,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            // Web request - redirect back
            if ($req->expectsJson() === false) {
                return redirect()->back()->with('error', 'Cập nhật thất bại: ' . $e->getMessage())->withInput();
            }

            // API request
            return response()->json([
                'success' => false,
                'message' => 'Cập nhật thất bại: ' . $e->getMessage()
            ], 500);
        }
    }

    public function changePassword(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'MatKhauCu' => 'required',
            'MatKhauMoi' => 'required|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            // Web request
            if ($req->expectsJson() === false) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // API request
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $req->user();

        if (!Hash::check($req->MatKhauCu, $user->MatKhauHash)) {
            // Web request
            if ($req->expectsJson() === false) {
                return redirect()->back()->with('error', 'Mật khẩu cũ không đúng')->withInput();
            }
            // API request
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu cũ không đúng'
            ], 400);
        }

        $user->MatKhauHash = bcrypt($req->MatKhauMoi);
        $user->save();

        // Web request - Logout and redirect to login
        if ($req->expectsJson() === false) {
            // Logout the user
            Auth::logout();

            // Invalidate the session
            $req->session()->invalidate();
            $req->session()->regenerateToken();

            return redirect()->route('login')->with('success', 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại với mật khẩu mới.');
        }

        // API request
        return response()->json([
            'success' => true,
            'message' => 'Đổi mật khẩu thành công'
        ]);
    }

    /**
     * Send OTP to currently authenticated user's email for change-password flow.
     * Expects: MatKhauCu, MatKhauMoi, MatKhauMoi_confirmation
     * Returns JSON { need_otp: true } on success.
     */
    public function sendChangePasswordOtp(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'MatKhauCu' => 'required',
            'MatKhauMoi' => 'required|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $req->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Người dùng không hợp lệ'], 401);
        }

        if (!Hash::check($req->MatKhauCu, $user->MatKhauHash)) {
            return response()->json(['success' => false, 'message' => 'Mật khẩu cũ không đúng'], 400);
        }

        try {
            $code = random_int(100000, 999999);
            $cacheKey = 'change_password_otp:' . $user->TaiKhoanID;

            // store bcrypt of new password (so we don't keep plain password)
            $newPasswordHash = bcrypt($req->MatKhauMoi);

            Cache::put($cacheKey, [
                'code' => (string)$code,
                'new_password_hash' => $newPasswordHash
            ], now()->addMinutes(config('registration.otp_ttl_minutes')));

            // Send OTP to user's email (not SMTP email)
            Notification::route('mail', $user->Email)->notify(new RegistrationOtpNotification((string)$code, 'change_password'));

            return response()->json([
                'success' => true,
                'need_otp' => true,
                'message' => 'Mã OTP đã được gửi tới email của bạn'
            ]);
        } catch (\Exception $e) {
            Log::error('Send change-password OTP failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => 'Không thể gửi mã OTP'], 500);
        }
    }

    /**
     * Verify OTP for change-password and finalize the password change.
     * Logs out the user and returns success.
     */
    public function verifyChangePasswordOtp(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'code' => 'required|digits:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $req->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Người dùng không hợp lệ'], 401);
        }

        $cacheKey = 'change_password_otp:' . $user->TaiKhoanID;
        $data = Cache::get($cacheKey);
        if (!$data || ($data['code'] ?? null) !== (string)$req->code) {
            return response()->json(['success' => false, 'message' => 'Mã OTP không đúng hoặc đã hết hạn'], 400);
        }

        if (!isset($data['new_password_hash'])) {
            Log::error('Change password OTP data missing new_password_hash', [
                'user_id' => $user->TaiKhoanID,
                'cache_key' => $cacheKey
            ]);
            return response()->json(['success' => false, 'message' => 'Dữ liệu OTP không hợp lệ'], 400);
        }

        try {
            // Update password
            $user->MatKhauHash = $data['new_password_hash'];
            $saved = $user->save();

            if (!$saved) {
                Log::error('Failed to save new password', [
                    'user_id' => $user->TaiKhoanID
                ]);
                return response()->json(['success' => false, 'message' => 'Không thể cập nhật mật khẩu'], 500);
            }

            Cache::forget($cacheKey);

            // Revoke all tokens for API (Sanctum) or logout session for web
            if ($req->expectsJson() || $req->wantsJson()) {
                // API request - revoke all tokens
                try {
                    if ($req->user() && method_exists($req->user(), 'tokens')) {
                        $req->user()->tokens()->delete();
                    }
                } catch (\Exception $tokenException) {
                    // Log but don't fail the request
                    Log::warning('Failed to revoke tokens: ' . $tokenException->getMessage());
                }
            }

            // ALWAYS logout web session regardless of request type
            // This ensures that even if the request comes via AJAX, the session is invalidated
            try {
                if (Auth::check()) {
                    Auth::logout();
                }

                // Force session invalidation
                if ($req->hasSession()) {
                    $req->session()->invalidate();
                    $req->session()->regenerateToken();
                }
            } catch (\Exception $sessionException) {
                // Log but don't fail the request
                Log::warning('Failed to logout session: ' . $sessionException->getMessage());
            }

            return response()->json(['success' => true, 'message' => 'Đổi mật khẩu thành công']);
        } catch (\Exception $e) {
            Log::error('Finalize change-password failed: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => $user->TaiKhoanID ?? null,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Không thể đổi mật khẩu: ' . $e->getMessage()
            ], 500);
        }
    }

    public function forgotPassword(Request $req)
    {
        // This method now acts as the "send OTP" step for forgot-password flow.
        $validator = Validator::make($req->all(), [
            'Email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $tk = TaiKhoan::where('Email', $req->Email)->first();
        if (!$tk) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản'
            ], 404);
        }

        try {
            $code = random_int(100000, 999999);
            $cacheKey = 'forgot_password_otp:' . strtolower(trim($req->Email));

            Cache::put($cacheKey, [
                'code' => (string)$code,
                'tai_khoan_id' => $tk->TaiKhoanID,
                'verified' => false
            ], now()->addMinutes(config('registration.otp_ttl_minutes')));

            // Send OTP to user's email
            Notification::route('mail', $req->Email)->notify(new RegistrationOtpNotification((string)$code, 'forgot_password'));

            return response()->json([
                'success' => true,
                'need_otp' => true,
                'message' => 'Mã OTP đã được gửi'
            ]);
        } catch (\Exception $e) {
            Log::error('Send forgot-password OTP failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => 'Không thể gửi mã OTP'], 500);
        }
    }

    /**
     * Verify OTP for forgot-password flow. Marks the cached entry verified so client may show reset fields.
     * Expects: Email, code
     */
    public function verifyForgotPasswordOtp(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'Email' => 'required|email',
            'code' => 'required|digits:6'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $cacheKey = 'forgot_password_otp:' . strtolower(trim($req->Email));
        $data = Cache::get($cacheKey);
        if (!$data || ($data['code'] ?? null) !== (string)$req->code) {
            return response()->json(['success' => false, 'message' => 'Mã OTP không đúng hoặc đã hết hạn'], 400);
        }

        // mark as verified (extend TTL a bit)
        Cache::put($cacheKey, array_merge($data, ['verified' => true]), now()->addMinutes(config('registration.otp_ttl_minutes')));

        return response()->json(['success' => true, 'message' => 'Xác thực thành công']);
    }

    public function resetPassword(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'Email' => 'required|email',
            'MatKhau' => 'required|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $tk = TaiKhoan::where('Email', $req->Email)->first();
        if (!$tk) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy tài khoản'], 404);
        }

        $cacheKey = 'forgot_password_otp:' . strtolower(trim($req->Email));
        $data = Cache::get($cacheKey);
        if (!$data || empty($data['verified'])) {
            return response()->json(['success' => false, 'message' => 'Bạn chưa xác thực mã OTP hoặc đã hết hạn'], 400);
        }

        try {
            $tk->MatKhauHash = bcrypt($req->MatKhau);
            $tk->save();

            Cache::forget($cacheKey);

            return response()->json(['success' => true, 'message' => 'Đặt lại mật khẩu thành công']);
        } catch (\Exception $e) {
            Log::error('Reset password failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => 'Không thể đặt lại mật khẩu'], 500);
        }
    }

    // ============================================
    // WEB ROUTES - View Methods
    // ============================================

    /**
     * Show login form
     */
    public function showLogin()
    {
        // If user is already authenticated via remember token, redirect to home
        if (Auth::check()) {
            $user = Auth::user();
            $vaiTroId = $user->phanquyen->VaiTroID ?? 4;
            if ($vaiTroId == 1 || $vaiTroId == 2 || $vaiTroId == 3) {
                return redirect()->route('layouts.admin');
            }
            return redirect()->route('home');
        }

        // Get remembered email from cookie
        $rememberedEmail = request()->cookie('remember_email');
        $hasRememberCookie = !empty($rememberedEmail);

        return view('auth.login', [
            'rememberedEmail' => $rememberedEmail,
            'hasRememberCookie' => $hasRememberCookie
        ]);
    }

    /**
     * Show register form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Show profile page
     */
    public function showProfile()
    {
        $user = Auth::user();
        $khachHang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        $nhanVien = NhanVien::where('TaiKhoanID', $user->TaiKhoanID)->first();

        // If user has customer role but KhachHang record doesn't exist, create a new one
        if (!$khachHang && !$nhanVien) {
            $phanQuyen = PhanQuyen::where('TaiKhoanID', $user->TaiKhoanID)->with('vaitro')->first();
            $isCustomer = $phanQuyen && $phanQuyen->vaitro && (
                str_contains(strtolower($phanQuyen->vaitro->TenVaiTro), 'khách hàng') ||
                str_contains(strtolower($phanQuyen->vaitro->TenVaiTro), 'customer')
            );

            if ($isCustomer) {
                // Create a new KhachHang record if it doesn't exist
                // Use email username as default HoTen if not provided
                $defaultHoTen = 'Khách hàng ' . explode('@', $user->Email)[0];
                $khachHang = KhachHang::create([
                    'TaiKhoanID' => $user->TaiKhoanID,
                    'HoTen' => $defaultHoTen,
                    'DiaChiGiaoHang' => '',
                    'DiemTichLuy' => 0
                ]);
            }
        }

        return view('auth.profile', [
            'user' => $user,
            'khachHang' => $khachHang,
            'nhanVien' => $nhanVien
        ]);
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        $user = Auth::user();
        return view('auth.change-password', ['userEmail' => $user->Email ?? '']);
    }

    /**
     * Admin Profile - Show
     */
    public function adminProfile()
    {
        $user = Auth::user();
        $nhanVien = NhanVien::where('TaiKhoanID', $user->TaiKhoanID)->first();

        return view('admin.profile', [
            'user' => $user,
            'nhanVien' => $nhanVien
        ]);
    }

    /**
     * Admin Profile - Update
     */
    public function updateAdminProfile(Request $request)
    {
        /** @var \App\Models\TaiKhoan $user */
        $user = Auth::user();

        // Kiểm tra nếu là nhân viên hoặc bác sĩ thì không cho phép cập nhật
        if ($user->phanquyen?->VaiTroID == 2 || $user->phanquyen?->VaiTroID == 3) {
            return redirect()->back()->with('error', 'Bác sĩ và Nhân viên không có quyền chỉnh sửa thông tin. Vui lòng liên hệ Admin.');
        }

        $validator = Validator::make($request->all(), [
            'HoTen' => 'required|string|max:255',
            'SoDienThoai' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $user->SoDienThoai = $request->SoDienThoai;
            $user->save();

            $nhanVien = NhanVien::where('TaiKhoanID', $user->TaiKhoanID)->first();
            if ($nhanVien) {
                $nhanVien->HoTen = $request->HoTen;
                $nhanVien->save();
            }

            DB::commit();

            return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Admin Change Password - Show Form
     */
    public function adminChangePasswordForm()
    {
        // Kiểm tra nếu là nhân viên hoặc bác sĩ thì không cho phép đổi mật khẩu
        if (Auth::user()->phanquyen?->VaiTroID == 2 || Auth::user()->phanquyen?->VaiTroID == 3) {
            return redirect()->route('admin.profile')->with('error', 'Bác sĩ và Nhân viên không có quyền đổi mật khẩu. Vui lòng liên hệ Admin.');
        }

        return view('admin.change-password');
    }

    /**
     * Admin Change Password - Update
     */
    public function updateAdminPassword(Request $request)
    {
        // Kiểm tra nếu là nhân viên hoặc bác sĩ thì không cho phép đổi mật khẩu
        if (Auth::user()->phanquyen?->VaiTroID == 2 || Auth::user()->phanquyen?->VaiTroID == 3) {
            return redirect()->route('admin.profile')->with('error', 'Bác sĩ và Nhân viên không có quyền đổi mật khẩu. Vui lòng liên hệ Admin.');
        }
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        /** @var \App\Models\TaiKhoan $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->MatKhauHash)) {
            return redirect()->back()->with('error', 'Mật khẩu hiện tại không đúng!');
        }

        $user->MatKhauHash = bcrypt($request->new_password);
        $user->save();

        // Log out the admin so they must re-authenticate with the new password
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại.');
    }
}
