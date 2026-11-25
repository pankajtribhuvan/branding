<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\CustomerRefund;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    /**
     * Finance Overview
     */
    public function index(Request $request)
    {
        $defaultFromDate = now()->startOfMonth()->toDateString();
        $defaultToDate = now()->toDateString();

        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $fromDate = $validated['from_date'] ?? $defaultFromDate;
        $toDate = $validated['to_date'] ?? $defaultToDate;

        $totalCollection = DB::table('customer_payments')
            ->whereDate('payment_date', '>=', $fromDate)
            ->whereDate('payment_date', '<=', $toDate)
            ->sum('payment');

        $totalRefunds = DB::table('customer_refunds')
            ->whereDate('refund_date', '>=', $fromDate)
            ->whereDate('refund_date', '<=', $toDate)
            ->sum('amount');

        $netCollection = $totalCollection - $totalRefunds;

        return view('admin.finance.index', compact(
            'fromDate',
            'toDate',
            'totalCollection',
            'totalRefunds',
            'netCollection'
        ));
    }

    /**
     * Payments Collected Listing
     */
    public function payments(Request $request)
    {
        $filters = $this->paymentFilters($request);

        $payments = $this->paymentQuery($filters)
            ->latest('payment_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.finance.payments', compact(
            'payments',
            'filters'
        ));
    }

    /**
     * Download Payments Collected PDF
     */
    public function paymentPdf(Request $request)
    {
        $filters = $this->paymentFilters($request);

        $payments = $this->paymentQuery($filters)
            ->latest('payment_date')
            ->get();

        $pdf = Pdf::loadView('admin.finance.pdf.payments', compact(
            'payments',
            'filters'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('payments-collected.pdf');
    }

    /**
     * Refunds Listing
     */
    public function refunds(Request $request)
    {
        $filters = $this->refundFilters($request);

        $refunds = $this->refundQuery($filters)
            ->latest('refund_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.finance.refunds', compact(
            'refunds',
            'filters'
        ));
    }

    /**
     * Download Refunds PDF
     */
    public function refundPdf(Request $request)
    {
        $filters = $this->refundFilters($request);

        $refunds = $this->refundQuery($filters)
            ->latest('refund_date')
            ->get();

        $pdf = Pdf::loadView('admin.finance.pdf.refunds', compact(
            'refunds',
            'filters'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('refunds-report.pdf');
    }

    /**
     * Payment Filters
     */
    private function paymentFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'payment_method' => [
                'nullable',
                'in:upi,cash,bank_transfer',
            ],
        ]);
    }

    /**
     * Refund Filters
     */
    private function refundFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'refund_method' => [
                'nullable',
                'in:upi,cash,bank_transfer',
            ],
        ]);
    }

    /**
     * Reusable Payments Query
     */
    private function paymentQuery(array $filters): Builder
    {
        return CustomerPayment::query()
            ->with([
                'customer.user',
                'plan',
                'refund'
            ])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->whereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where(function ($q) use ($search) {
                        $q->where('business_name', 'like', "%{$search}%")
                            ->orWhere('owner_name', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('mobile', 'like', "%{$search}%");
                            });
                    });
                });
            })
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('payment_date', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('payment_date', '<=', $date);
            })
            ->when($filters['payment_method'] ?? null, function ($query, $method) {
                $query->where('payment_method', $method);
            });
    }

    /**
     * Reusable Refunds Query
     */
    private function refundQuery(array $filters): Builder
    {
        return CustomerRefund::query()
            ->with([
                'payment.customer.user',
                'payment.plan',
                'subscription',
            ])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->whereHas('payment.customer', function ($customerQuery) use ($search) {
                    $customerQuery->where(function ($q) use ($search) {
                        $q->where('business_name', 'like', "%{$search}%")
                            ->orWhere('owner_name', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('mobile', 'like', "%{$search}%");
                            });
                    });
                });
            })
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('refund_date', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('refund_date', '<=', $date);
            })
            ->when($filters['refund_method'] ?? null, function ($query, $method) {
                $query->where('refund_method', $method);
            });
    }
}
