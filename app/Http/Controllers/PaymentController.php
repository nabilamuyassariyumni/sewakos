<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function proses(Request $request, $id)
    {
        // 1. Ambil data booking
        $booking = Booking::with(['kos', 'pemilik', 'pencari'])->findOrFail($id);

        // 2. Keamanan
        if (Auth::id() !== $booking->pencari_id) {
            abort(403, 'Anda tidak memiliki akses ke tagihan ini.');
        }

        // 3. Jika status sudah berhasil, langsung tampilkan
        if ($booking->status_pembayaran === 'berhasil') {
            return view('pencari.booking.pembayaran', compact('booking'));
        }

        // 4. Cek retry
        $isRetry = $request->has('retry');

        // 5. Buat token jika belum ada atau retry
        if (!$booking->snap_token || $isRetry) {

            if ($isRetry) {
                $booking->update(['snap_token' => null, 'status_pembayaran' => 'belum_ada']);
            }

            $orderId = 'BOOKING-' . $booking->id . '-' . time() . '-' . rand(100, 999);
            $grossAmount = (int) $booking->total_harga;
            $itemId = (string) $booking->kos_id;
            $kosName = substr(preg_replace('/[^A-Za-z0-9 ]/', '', $booking->kos->nama_kos), 0, 50);

            if (empty($kosName)) {
                $kosName = 'Sewa Kos';
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $booking->pencari->name ?? 'Pencari',
                    'email' => $booking->pencari->email ?? 'pencari@example.com',
                ],
                'item_details' => [
                    [
                        'id' => $itemId,
                        'price' => $grossAmount,
                        'quantity' => 1,
                        'name' => $kosName,
                    ]
                ]
            ];

            try {
                $snapToken = $this->midtransService->getSnapToken($params);

                $booking->update([
                    'snap_token' => $snapToken,
                    'midtrans_order_id' => $orderId,
                    'status_pembayaran' => 'menunggu_pembayaran',
                ]);

                Log::info('Snap Token created for Booking #' . $booking->id . ': ' . $snapToken);
            } catch (\Exception $e) {
                Log::error('Midtrans Error for Booking #' . $booking->id . ': ' . $e->getMessage());

                return redirect()->back()->with('error', 'Gagal terhubung ke Midtrans. Silakan coba beberapa saat lagi.');
            }
        }

        // 6. Ambil data terbaru
        $booking = $booking->fresh();

        return view('pencari.booking.pembayaran', compact('booking'));
    }

    // Callback Midtrans
    public function callback(Request $request)
    {
        // Log semua request masuk (untuk audit)
        Log::info('Midtrans Callback Received', [
            'ip' => $request->ip(),
            'order_id' => $request->order_id,
            'status' => $request->transaction_status,
        ]);

        $orderId = $request->order_id;
        $transactionStatus = $request->transaction_status;
        $paymentType = $request->payment_type;
        $transactionId = $request->transaction_id;

        $booking = Booking::where('midtrans_order_id', $orderId)->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        if ($booking->status_pembayaran === 'berhasil' && $transactionStatus == 'settlement') {
            return response()->json(['message' => 'Already processed']);
        }

        if ($transactionStatus == 'settlement') {
            $booking->update([
                'status_pembayaran' => 'berhasil',
                'payment_type' => $paymentType,
                'midtrans_transaction_id' => $transactionId,
            ]);
        } elseif ($transactionStatus == 'pending') {
            $booking->update(['status_pembayaran' => 'menunggu_pembayaran']);
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            $booking->update(['status_pembayaran' => 'gagal']);
        }

        return response()->json(['message' => 'Callback received']);
    }
}
