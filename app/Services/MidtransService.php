<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\ETicket;
use App\Models\FinancialTransaction;

class MidtransService
{
    public function __construct()
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized', true);
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds', true);
    }

    /**
     * Create Snap Token for an Order
     */
    public function getSnapToken(Order $order): string
    {
        // Jika sudah ada payment dengan snap_token yang valid, kembalikan
        if ($order->payment && $order->payment->snap_token) {
            return $order->payment->snap_token;
        }

        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->ticket_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->qty,
                'name' => substr($item->ticket->name ?? 'Tiket Wisata', 0, 50),
            ];
        }

        // Jika ada diskon voucher, tambahkan baris diskon (harga minus) agar klop dengan gross_amount
        if ($order->discount_amount > 0) {
            $items[] = [
                'id' => 'DISCOUNT',
                'price' => -(int) $order->discount_amount,
                'quantity' => 1,
                'name' => 'Diskon Voucher (' . ($order->coupon_code ?? 'PROMO') . ')',
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_code . '-' . time(), // unik di midtrans
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone ?? '081234567890',
            ],
            'item_details' => $items,
            'callbacks' => [
                'finish' => route('pelanggan.order.payment-finish', $order->id),
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'method' => 'Midtrans Payment Gateway',
                'amount' => $order->total,
                'snap_token' => $snapToken,
                'status' => 'pending',
            ]
        );

        return $snapToken;
    }

    /**
     * Handle Midtrans Payment Notification / Success update
     */
    public function markAsPaid(Order $order, string $paymentType = 'midtrans', ?string $transactionId = null)
    {
        $order->update(['status' => 'lunas']);

        $payment = $order->payment;
        if ($payment) {
            $payment->update([
                'status' => 'terverifikasi',
                'verified_at' => now(),
                'payment_type' => $paymentType,
                'midtrans_transaction_id' => $transactionId,
            ]);
        }

        // Generate E-Ticket jika belum dibuat
        if ($order->eTickets()->count() === 0) {
            ETicket::create([
                'order_id' => $order->id,
                'ticket_code' => 'NP-' . strtoupper(substr(md5($order->order_code . time()), 0, 8)),
            ]);
        }

        // Otomatis catat ke Keuangan (Financial Transactions) sebagai Pendapatan Kas / Income
        $existingTx = FinancialTransaction::where('order_id', $order->id)->first();
        if (!$existingTx) {
            FinancialTransaction::create([
                'type' => 'income',
                'category' => $order->school_submission_id ? 'Paket Sekolah' : 'Tiket Masuk',
                'title' => 'Pembayaran ' . $order->order_code . ' (' . ($order->user->name ?? 'Pengunjung') . ')',
                'amount' => $order->total,
                'transaction_date' => now()->toDateString(),
                'order_id' => $order->id,
                'payment_method' => 'Midtrans Gateway',
                'description' => 'Pembayaran online via Midtrans untuk pemesanan tiket wisata.',
                'created_by' => $order->user_id,
            ]);
        }
    }
}
