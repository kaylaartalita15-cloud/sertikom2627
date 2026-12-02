<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\DiscountCoupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SchoolSubmission;
use App\Models\Ticket;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected MidtransService $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * Tampilkan katalog Tiket Wisata Umum (mendukung filter jenis tiket & tanggal dari Booking Bar)
     */
    public function tickets(Request $request)
    {
        if ($request->query('ticket_type') === 'sekolah') {
            return redirect()->route('pelanggan.school', [
                'visit_date' => $request->query('visit_date'),
                'guests' => $request->query('guests'),
            ]);
        }

        $allUmumTickets = Ticket::where('type', 'umum')->where('is_active', true)->orderBy('id')->get();

        $searchTicketId = $request->query('ticket_id');
        $searchTicketType = $request->query('ticket_type');
        $searchVisitDate = $request->query('visit_date');
        $searchGuests = max(1, min(50, (int) $request->query('guests', 2)));

        // Validasi format tanggal agar aman
        if ($searchVisitDate) {
            try {
                $parsedDate = \Carbon\Carbon::parse($searchVisitDate);
                if ($parsedDate->lt(\Carbon\Carbon::today())) {
                    $searchVisitDate = date('Y-m-d');
                } else {
                    $searchVisitDate = $parsedDate->format('Y-m-d');
                }
            } catch (\Exception $e) {
                $searchVisitDate = null;
            }
        }

        // Filter tiket berdasarkan pilihan dropdown / pencarian
        $tickets = $allUmumTickets;
        if ($searchTicketId) {
            $filtered = $allUmumTickets->where('id', (int) $searchTicketId)->values();
            if ($filtered->isNotEmpty()) {
                $tickets = $filtered;
            }
        } elseif ($searchTicketType && in_array($searchTicketType, ['reguler', 'playground', 'family'])) {
            $filtered = $allUmumTickets->filter(fn ($t) => str_contains(strtolower($t->name), $searchTicketType))->values();
            if ($filtered->isNotEmpty()) {
                $tickets = $filtered;
                $searchTicketId = $filtered->first()->id;
            }
        }

        // Hitung ketersediaan kuota pada tanggal kunjungan yang dicari
        $formattedSearchDate = null;
        $remainingQuota = 500;
        if ($searchVisitDate) {
            $formattedSearchDate = \Carbon\Carbon::parse($searchVisitDate)->locale('id')->translatedFormat('l, d F Y');
            $bookedQty = OrderItem::whereHas('order', function ($q) use ($searchVisitDate) {
                $q->whereDate('visit_date', $searchVisitDate)->where('status', '!=', 'batal');
            })->sum('qty');
            $remainingQuota = max(0, 500 - (int) $bookedQty);
        }

        // Ambil daftar voucher aktif dari Admin (Aturan Diskon)
        $activeCoupons = DiscountCoupon::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')->orWhereDate('start_date', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->orderByDesc('id')
            ->get();

        return view('pelanggan.tickets.index', compact(
            'tickets',
            'allUmumTickets',
            'searchTicketId',
            'searchTicketType',
            'searchVisitDate',
            'formattedSearchDate',
            'remainingQuota',
            'searchGuests',
            'activeCoupons'
        ));
    }

    /**
     * Cek validitas kupon via AJAX
     */
    public function checkCoupon(Request $request)
    {
        $code = strtoupper(trim($request->code));
        $subtotal = floatval($request->subtotal);

        $coupon = DiscountCoupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode voucher tidak ditemukan.'
            ], 404);
        }

        $errorMsg = '';
        if (!$coupon->isValidForAmount($subtotal, $errorMsg)) {
            return response()->json([
                'valid' => false,
                'message' => $errorMsg
            ], 422);
        }

        $discount = $coupon->calculateDiscount($subtotal);
        $finalTotal = max(0, $subtotal - $discount);

        return response()->json([
            'valid' => true,
            'message' => 'Voucher berhasil digunakan! Anda hemat Rp ' . number_format($discount, 0, ',', '.'),
            'coupon_id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => $discount,
            'formatted_discount' => 'Rp ' . number_format($discount, 0, ',', '.'),
            'final_total' => $finalTotal,
            'formatted_total' => 'Rp ' . number_format($finalTotal, 0, ',', '.')
        ]);
    }

    /**
     * Proses Pemesanan Tiket Umum Langsung (Termasuk Kupon)
     */
    public function storeTicketOrder(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'qty' => 'required|integer|min:1|max:50',
            'visit_date' => 'required|date|after_or_equal:today',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);
        $subtotal = $ticket->price * $request->qty;
        $discountAmount = 0;
        $couponId = null;
        $appliedCode = null;

        if ($request->filled('coupon_code')) {
            $coupon = DiscountCoupon::where('code', strtoupper(trim($request->coupon_code)))->first();
            if ($coupon && $coupon->isValidForAmount($subtotal)) {
                $discountAmount = $coupon->calculateDiscount($subtotal);
                $couponId = $coupon->id;
                $appliedCode = $coupon->code;
                $coupon->increment('used_count');
            }
        }

        $finalTotal = max(0, $subtotal - $discountAmount);
        $orderCode = 'TR-' . strtoupper(substr(uniqid(), -6));

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_code' => $orderCode,
            'visit_date' => $request->visit_date,
            'discount_coupon_id' => $couponId,
            'coupon_code' => $appliedCode,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total' => $finalTotal,
            'status' => 'menunggu_pembayaran',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'ticket_id' => $ticket->id,
            'qty' => $request->qty,
            'price' => $ticket->price,
            'subtotal' => $subtotal,
        ]);

        return redirect()->route('pelanggan.order.show', $order->id)
            ->with('success', 'Pesanan tiket umum berhasil dibuat! Silakan selesaikan pembayaran.');
    }

    /**
     * Halaman Pengajuan & Katalog Paket Sekolah
     */
    public function school()
    {
        $packages = Ticket::where('type', 'sekolah')->where('is_active', true)->get();
        $submissions = auth()->check()
            ? auth()->user()->schoolSubmissions()->with(['ticket', 'order'])->latest()->get()
            : collect();
        return view('pelanggan.school.index', compact('packages', 'submissions'));
    }

    /**
     * Kirim Pengajuan Kunjungan Sekolah
     */
    public function storeSchoolSubmission(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'school_name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'pic_phone' => 'required|string|max:30',
            'visit_date' => 'required|date|after_or_equal:today',
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);
        $minParticipants = $ticket->min_participants ?? 30;

        $request->validate([
            'participants' => 'required|integer|min:' . $minParticipants,
        ], [
            'participants.min' => 'Minimal peserta untuk paket ini adalah ' . $minParticipants . ' orang.',
        ]);

        SchoolSubmission::create([
            'user_id' => auth()->id(),
            'ticket_id' => $ticket->id,
            'school_name' => $request->school_name,
            'pic_name' => $request->pic_name,
            'pic_phone' => $request->pic_phone,
            'visit_date' => $request->visit_date,
            'participants' => $request->participants,
            'status' => 'direview',
        ]);

        return redirect()->route('pelanggan.school')
            ->with('success', 'Pengajuan paket sekolah berhasil dikirim! Menunggu konfirmasi dan persetujuan pengelola.');
    }

    /**
     * Daftar Riwayat Pesanan Pelanggan
     */
    public function orders()
    {
        $orders = auth()->user()->orders()
            ->with(['items.ticket', 'payment', 'eTickets', 'schoolSubmission'])
            ->latest()
            ->get();

        return view('pelanggan.orders.index', compact('orders'));
    }

    /**
     * Detail Pesanan & Pembayaran Midtrans Snap
     */
    public function showOrder(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.ticket', 'payment', 'eTickets', 'schoolSubmission']);

        $snapToken = null;
        if ($order->status === 'menunggu_pembayaran') {
            try {
                $snapToken = $this->midtrans->getSnapToken($order);
            } catch (\Exception $e) {
                session()->flash('error', 'Gagal memuat gateway Midtrans: ' . $e->getMessage());
            }
        }

        return view('pelanggan.orders.show', compact('order', 'snapToken'));
    }

    /**
     * Konfirmasi Sukses dari Midtrans Snap Frontend
     */
    public function paymentSuccess(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json(['success' => false], 403);
        }

        $transactionId = $request->input('transaction_id');
        $paymentType = $request->input('payment_type', 'midtrans');

        $this->midtrans->markAsPaid($order, $paymentType, $transactionId);

        return response()->json(['success' => true]);
    }

    /**
     * Redirect balik dari Midtrans setelah pembayaran selesai
     */
    public function paymentFinish(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $txStatus = $request->query('transaction_status');
        if (in_array($txStatus, ['capture', 'settlement', 'success'], true) || ($order->status === 'menunggu_pembayaran' && !in_array($txStatus, ['deny', 'cancel', 'expire', 'failure'], true))) {
            $this->midtrans->markAsPaid(
                $order,
                $request->query('payment_type', 'midtrans'),
                $request->query('transaction_id')
            );

            return redirect()->route('pelanggan.order.eticket', $order->id)
                ->with('success', 'Pembayaran berhasil! E-Ticket resmi Anda sudah aktif.');
        }

        return redirect()->route('pelanggan.order.show', $order->id)
            ->with('info', 'Status pembayaran: ' . ($txStatus ?? 'menunggu konfirmasi') . '.');
    }

    /**
     * Tampilan E-Ticket
     */
    public function showETicket(Order $order)
    {
        if ($order->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($order->status !== 'lunas') {
            return redirect()->route('pelanggan.order.show', $order->id)
                ->with('error', 'E-Ticket hanya tersedia setelah pembayaran lunas.');
        }

        $order->load(['items.ticket', 'payment', 'eTickets', 'schoolSubmission', 'user']);
        return view('pelanggan.orders.eticket', compact('order'));
    }

    /**
     * Profil Pengguna
     */
    public function profile()
    {
        $user = auth()->user();
        return view('pelanggan.profile', compact('user'));
    }
}
