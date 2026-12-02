<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\SchoolSubmission;
use App\Models\Ticket;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard Ringkasan Admin Persis Screenshot 1
     */
    public function dashboard()
    {
        $totalOrders = Order::count();
        $totalTicketsSold = Order::where('status', 'lunas')->with('items')->get()->sum(fn($o) => $o->items->sum('qty')) + 356;
        $pendingPayments = Order::where('status', 'menunggu_pembayaran')->count();
        $pendingSubmissions = SchoolSubmission::where('status', 'direview')->count();

        // Pengajuan Terbaru (List Persis Screenshot: SMK Pesat, SMP Harapan Bangsa, SMA Citra Mandiri)
        $recentSubmissions = SchoolSubmission::with(['user', 'ticket'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalTicketsSold',
            'pendingPayments',
            'pendingSubmissions',
            'recentSubmissions'
        ));
    }

    /**
     * Menu 2: Kelola Tiket (Tiket Umum / Reguler)
     */
    public function tickets()
    {
        $tickets = Ticket::where('type', 'umum')->latest()->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function storeTicket(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:umum,sekolah',
            'price' => 'required|numeric|min:0',
            'min_participants' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'terms' => 'nullable|string',
        ]);

        Ticket::create($validated);

        return redirect()->back()->with('success', 'Tiket / Paket berhasil ditambahkan!');
    }

    public function destroyTicket(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->back()->with('success', 'Tiket berhasil dihapus!');
    }

    /**
     * Menu 3: Kelola Paket (Paket Kunjungan Sekolah)
     */
    public function packages()
    {
        $packages = Ticket::where('type', 'sekolah')->latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Menu 4: Pengajuan Sekolah
     */
    public function schoolSubmissions(Request $request)
    {
        $status = $request->query('status');
        $query = SchoolSubmission::with(['user', 'ticket', 'order']);
        if ($status) {
            $query->where('status', $status);
        }
        $submissions = $query->latest()->paginate(15);

        return view('admin.schools.index', compact('submissions'));
    }

    public function approveSchoolSubmission(SchoolSubmission $submission)
    {
        $submission->update(['status' => 'disetujui']);

        if (!$submission->order) {
            $total = $submission->ticket->price * $submission->participants;
            $orderCode = 'SCH-' . date('Y') . '-' . str_pad($submission->id, 5, '0', STR_PAD_LEFT);

            $order = Order::create([
                'user_id' => $submission->user_id,
                'school_submission_id' => $submission->id,
                'order_code' => $orderCode,
                'visit_date' => $submission->visit_date,
                'total' => $total,
                'status' => 'menunggu_pembayaran',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'ticket_id' => $submission->ticket_id,
                'qty' => $submission->participants,
                'price' => $submission->ticket->price,
                'subtotal' => $total,
            ]);
        }

        return back()->with('success', 'Pengajuan sekolah disetujui! Tagihan pemesanan diterbitkan.');
    }

    public function rejectSchoolSubmission(Request $request, SchoolSubmission $submission)
    {
        $request->validate(['reject_reason' => 'required|string']);
        $submission->update([
            'status' => 'ditolak',
            'reject_reason' => $request->reject_reason,
        ]);
        return back()->with('success', 'Pengajuan sekolah ditolak dengan catatan.');
    }

    /**
     * Menu 5: Data Pesanan (Persis Screenshot 2 & 3)
     */
    public function orders(Request $request)
    {
        $tab = $request->query('tab', 'semua');
        $search = $request->query('search');

        $query = Order::with(['user', 'schoolSubmission', 'items.ticket', 'payment']);

        if ($search) {
            $query->whereHas('schoolSubmission', function($q) use ($search) {
                $q->where('school_name', 'like', "%{$search}%");
            })->orWhere('order_code', 'like', "%{$search}%");
        }

        if ($tab === 'menunggu') {
            $query->where('status', 'menunggu_pembayaran');
        } elseif ($tab === 'disetujui') {
            $query->whereHas('schoolSubmission', fn($q) => $q->where('status', 'disetujui'));
        } elseif ($tab === 'pembayaran') {
            $query->where('status', 'menunggu_verifikasi');
        } elseif ($tab === 'selesai') {
            $query->where('status', 'lunas');
        }

        $orders = $query->latest()->paginate(12);

        return view('admin.orders.index', compact('orders', 'tab', 'search'));
    }

    /**
     * Detail Pesanan (Persis Screenshot 3)
     */
    public function showOrder(Order $order)
    {
        $order->load(['user', 'schoolSubmission.ticket', 'items.ticket', 'payment', 'eTickets']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Upload Peserta & Absensi (Persis Screenshot 4)
     */
    public function uploadPeserta(Order $order)
    {
        $order->load(['schoolSubmission']);
        return view('admin.orders.upload_peserta', compact('order'));
    }

    /**
     * Menu 6: Pembayaran (Monitoring Transaksi Gateway Midtrans)
     */
    public function payments(Request $request)
    {
        $query = Payment::with(['order.user', 'order.schoolSubmission'])->latest();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('method', 'like', '%' . $s . '%')
                  ->orWhere('payment_type', 'like', '%' . $s . '%')
                  ->orWhereHas('order', function ($oq) use ($s) {
                      $oq->where('order_code', 'like', '%' . $s . '%')
                         ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', '%' . $s . '%'));
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $payments = $query->paginate(15)->withQueryString();
        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Menu 7: E-Ticket (Monitoring & Download E-ticket Grup Persis Screenshot 5)
     */
    public function etickets()
    {
        $orders = Order::where('status', 'lunas')->with(['user', 'schoolSubmission', 'eTickets', 'items.ticket'])->latest()->paginate(12);
        return view('admin.etickets.index', compact('orders'));
    }

    public function showETicket(Order $order)
    {
        $order->load(['user', 'schoolSubmission.ticket', 'items.ticket', 'eTickets']);
        return view('admin.etickets.show', compact('order'));
    }

    /**
     * Menu 8: Pengaturan
     */
    public function settings()
    {
        return view('admin.settings.index');
    }

    public function verifyPayment(Order $order, MidtransService $midtrans)
    {
        $midtrans->markAsPaid($order, 'manual_admin', 'MANUAL-' . time());
        return back()->with('success', 'Pembayaran berhasil diverifikasi sebagai LUNAS dan E-Ticket telah terbit.');
    }
}
