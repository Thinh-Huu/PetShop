<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonHang;
use App\Models\ThanhToan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Khởi tạo thanh toán VNPay
     */
    public function vnpay_payment(Request $request)
    {
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = url('/payment/vnpay/callback');
        $vnp_TmnCode = "00H4J5J6"; //Mã website tại VNPAY 
        $vnp_HashSecret = "Y8WMAWVV6Y3RCKYYMRNK62F3IY7666K3"; //Chuỗi bí mật

        // Tạo mã giao dịch duy nhất bằng cách kết hợp order_id với timestamp
        // Format: OrderID_Timestamp (ví dụ: 123_20231127153045)
        $orderId = $request->input('order_id');
        $vnp_TxnRef = $orderId . '_' . date('YmdHis'); //Mã giao dịch duy nhất
        
        $vnp_OrderInfo = "ThanhToanDonHang#" . $orderId;
        $vnp_OrderType = "billpayment";
        $vnp_Amount = $request->input('amount') * 100;
        $vnp_Locale = "vn";
        // $vnp_BankCode = $request->input('bank_code', '');
        $vnp_BankCode = "NCB";
        $vnp_IpAddr = $request->ip();

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );

        if (isset($vnp_BankCode) && $vnp_BankCode != "") {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        // Log for debugging
        Log::info('VNPay Payment URL', [
            'hashdata' => $hashdata,
            'secure_hash' => $vnpSecureHash,
            'url' => $vnp_Url
        ]);

        $returnData = array(
            'code' => '00',
            'message' => 'success',
            'data' => $vnp_Url
        );

        if ($request->expectsJson()) {
            return response()->json($returnData);
        } else {
            return redirect($vnp_Url);
        }
    }

    /**
     * Xử lý callback từ VNPay
     */
    public function vnpayCallback(Request $request)
    {
        $vnp_HashSecret = "Y8WMAWVV6Y3RCKYYMRNK62F3IY7666K3";

        $vnp_SecureHash = $request->input('vnp_SecureHash');
        $inputData = array();
        foreach ($request->all() as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }

        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        $vnpTranId = $request->input('vnp_TransactionNo');
        $vnp_TxnRef = $request->input('vnp_TxnRef');
        $vnp_Amount = $request->input('vnp_Amount') / 100;
        $vnp_ResponseCode = $request->input('vnp_ResponseCode');

        // Trích xuất order_id từ vnp_TxnRef (format: OrderID_Timestamp)
        $orderIdParts = explode('_', $vnp_TxnRef);
        $orderId = $orderIdParts[0]; // Lấy phần OrderID

        try {
            // Kiểm tra checksum
            if ($secureHash == $vnp_SecureHash) {
                $order = DonHang::find($orderId);

                if ($order) {
                    if ($order->TongTien == $vnp_Amount) {
                        if ($vnp_ResponseCode == '00') {
                            // Thanh toán thành công
                            DB::beginTransaction();
                            try {
                                // Cập nhật trạng thái đơn hàng
                                $order->TrangThaiDonHang = 2; // Đang xử lý
                                $order->save();

                                // Tạo hoặc cập nhật bản ghi thanh toán
                                ThanhToan::updateOrCreate(
                                    ['DonHangID' => $order->DonHangID],
                                    [
                                        'HinhThucTT' => 'VNPay',
                                        'NgayThanhToan' => now(),
                                        'SoTienTT' => $vnp_Amount,
                                        'MaGiaoDichNgoai' => $vnpTranId . '|' . $vnp_TxnRef // Lưu cả transaction ID và TxnRef
                                    ]
                                );

                                DB::commit();

                                Log::info('VNPay payment success', [
                                    'order_id' => $orderId,
                                    'vnp_txnref' => $vnp_TxnRef,
                                    'amount' => $vnp_Amount,
                                    'transaction_id' => $vnpTranId
                                ]);

                                return redirect()->route('payment.success', ['order_id' => $orderId]);
                            } catch (\Exception $e) {
                                DB::rollBack();
                                Log::error('VNPay payment error', ['error' => $e->getMessage()]);
                                return redirect()->route('payment.failed', ['order_id' => $orderId, 'error' => 'update_failed']);
                            }
                        } else {
                            // Thanh toán thất bại
                            Log::warning('VNPay payment failed', [
                                'order_id' => $orderId,
                                'vnp_txnref' => $vnp_TxnRef,
                                'response_code' => $vnp_ResponseCode
                            ]);
                            return redirect()->route('payment.failed', ['order_id' => $orderId, 'code' => $vnp_ResponseCode]);
                        }
                    } else {
                        Log::error('VNPay amount mismatch', [
                            'order_amount' => $order->TongTien,
                            'vnpay_amount' => $vnp_Amount
                        ]);
                        return redirect()->route('payment.failed', ['order_id' => $orderId, 'error' => 'amount_mismatch']);
                    }
                } else {
                    Log::error('VNPay order not found', ['order_id' => $orderId, 'vnp_txnref' => $vnp_TxnRef]);
                    return redirect()->route('payment.failed', ['error' => 'order_not_found']);
                }
            } else {
                Log::error('VNPay invalid signature');
                return redirect()->route('payment.failed', ['error' => 'invalid_signature']);
            }
        } catch (\Exception $e) {
            Log::error('VNPay callback error', ['error' => $e->getMessage()]);
            return redirect()->route('payment.failed', ['error' => 'system_error']);
        }
    }

    /**
     * Trang thanh toán thành công
     */
    public function paymentSuccess(Request $request)
    {
        $orderId = $request->input('order_id');
        $order = DonHang::with(['chitietdonhang', 'thanhtoan'])->find($orderId);

        return view('payment.success', compact('order'));
    }

    /**
     * Trang thanh toán thất bại
     */
    public function paymentFailed(Request $request)
    {
        $orderId = $request->input('order_id');
        $errorCode = $request->input('code', $request->input('error', 'unknown'));

        $order = null;
        if ($orderId) {
            $order = DonHang::find($orderId);
        }

        return view('payment.failed', compact('order', 'errorCode'));
    }

    /**
     * Thanh toán lại đơn hàng
     */
    public function retryPayment(Request $request)
    {
        $orderId = $request->input('order_id');
        $order = DonHang::find($orderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        // Chỉ cho phép thanh toán lại nếu đơn hàng chưa thanh toán
        if ($order->TrangThaiDonHang > 2) {
            return response()->json([
                'success' => false,
                'message' => 'Đơn hàng đã được xử lý, không thể thanh toán lại'
            ], 400);
        }

        // Tạo request mới để gọi VNPay
        $paymentRequest = new Request([
            'order_id' => $order->DonHangID,
            'amount' => $order->TongTien
        ]);

        return $this->vnpay_payment($paymentRequest);
    }
}

// URL mẫu:
// https://sandbox.vnpayment.vn/paymentv2/vpcpay.html?vnp_Amount=1806000&vnp_Command=pay&vnp_CreateDate=20210801153333&vnp_CurrCode=VND&vnp_IpAddr=127.0.0.1&vnp_Locale=vn&vnp_OrderInfo=Thanh+toan+don+hang+%3A5&vnp_OrderType=other&vnp_ReturnUrl=https%3A%2F%2Fdomainmerchant.vn%2FReturnUrl&vnp_TmnCode=DEMOV210&vnp_TxnRef=5&vnp_Version=2.1.0&vnp_SecureHash=3e0d61a0c0534b2e36680b3f7277743e8784cc4e1d68fa7d276e79c23be7d6318d338b477910a27992f5057bb1582bd44bd82ae8009ffaf6d141219218625c42
