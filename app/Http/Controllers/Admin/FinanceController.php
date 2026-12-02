<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = FinancialTransaction::with(['creator', 'order'])->latest('transaction_date')->latest('id');

        // Filter tipe (income / expense)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter kategori (pencarian parsial agar "pakan" cocok dengan "Pakan Satwa", dll)
        if ($request->filled('category')) {
            $cat = trim($request->category);
            $query->where(function ($q) use ($cat) {
                $q->where('category', 'like', '%' . $cat . '%')
                  ->orWhere('title', 'like', '%' . $cat . '%');
            });
        }

        // Filter tanggal mulai & selesai
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        // Pencarian judul / kode
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('transaction_code', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
            });
        }

        $transactions = $query->paginate(15)->withQueryString();

        // Hitung akumulasi
        $totalIncome = FinancialTransaction::where('type', 'income')->sum('amount');
        $totalExpense = FinancialTransaction::where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;

        // Data statistik bulan berjalan
        $thisMonthIncome = FinancialTransaction::where('type', 'income')
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');

        $thisMonthExpense = FinancialTransaction::where('type', 'expense')
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');

        return view('admin.finances.index', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'netBalance',
            'thisMonthIncome',
            'thisMonthExpense'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'payment_method' => 'required|string|max:100',
            'description' => 'nullable|string',
            'proof_attachment' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_attachment')) {
            $proofPath = $request->file('proof_attachment')->store('proofs', 'public');
        }

        FinancialTransaction::create([
            'type' => $request->type,
            'category' => $request->category,
            'title' => $request->title,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'payment_method' => $request->payment_method,
            'description' => $request->description,
            'proof_attachment' => $proofPath,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.finances.index')->with('success', 'Transaksi keuangan berhasil dicatat!');
    }

    public function destroy(FinancialTransaction $finance)
    {
        $finance->delete();
        return redirect()->route('admin.finances.index')->with('success', 'Catatan transaksi keuangan berhasil dihapus.');
    }
}
