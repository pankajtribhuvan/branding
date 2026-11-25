
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Payments Collected Report</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0 0 5px;
        }

        .header p {
            color: #666;
            margin: 0;
        }

        .filters {
            margin-bottom: 15px;
            padding: 10px;
            background: #f3f4f6;
            border: 1px solid #ddd;
        }

        .summary {
            margin-bottom: 15px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: #fff;
            padding: 8px 5px;
            text-align: left;
            font-size: 9px;
        }

        td {
            padding: 7px 5px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .amount {
            font-weight: bold;
            white-space: nowrap;
        }

        .no-refund {
            color: #15803d;
            font-weight: bold;
        }

        .full-refund {
            color: #dc2626;
            font-weight: bold;
        }

        .partial-refund {
            color: #b45309;
            font-weight: bold;
        }

        .muted {
            color: #666;
            font-size: 8px;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <div class="header">
        <h1>Payments Collected Report</h1>
        <p>Branding - Finance Management</p>
    </div>

    {{-- Applied Filters --}}
    <div class="filters">
        <strong>Report Filters:</strong>

        &nbsp; From:
        {{ $filters['from_date'] ?? 'All Dates' }}

        &nbsp; To:
        {{ $filters['to_date'] ?? 'All Dates' }}

        &nbsp; Payment Method:
        {{ isset($filters['payment_method'])
            ? ucfirst(str_replace('_', ' ', $filters['payment_method']))
            : 'All Methods' }}

        @if (!empty($filters['search']))
            <br>
            <strong>Search:</strong> {{ $filters['search'] }}
        @endif
    </div>

    {{-- Summary --}}
    <div class="summary">
        <strong>Total Payment Records:</strong> {{ $payments->count() }}
        &nbsp;&nbsp; | &nbsp;&nbsp;
        <strong>Total Collection:</strong>
        ₹{{ number_format((float) $payments->sum('payment'), 2) }}

        &nbsp;&nbsp; | &nbsp;&nbsp;
        <strong>Total Refunded:</strong>
        ₹{{ number_format((float) $payments->sum(fn ($payment) => $payment->refund?->amount ?? 0), 2) }}
    </div>

    {{-- Payments Table --}}
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Payment Date</th>
                <th>Business</th>
                <th>Owner</th>
                <th>Mobile</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Refund Status</th>
                <th>Transaction Ref.</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($payments as $index => $payment)

                @php
                    $refundAmount = (float) ($payment->refund?->amount ?? 0);
                    $paymentAmount = (float) $payment->payment;

                    if (!$payment->refund) {
                        $refundStatus = 'No Refund';
                        $statusClass = 'no-refund';
                    } elseif ($refundAmount >= $paymentAmount) {
                        $refundStatus = 'Fully Refunded';
                        $statusClass = 'full-refund';
                    } else {
                        $refundStatus = 'Partially Refunded';
                        $statusClass = 'partial-refund';
                    }

                    $methodLabels = [
                        'upi' => 'UPI',
                        'cash' => 'Cash',
                        'bank_transfer' => 'Bank Transfer',
                    ];
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $payment->payment_date?->format('d-m-Y') ?? '-' }}
                    </td>

                    <td>
                        {{ $payment->customer?->business_name ?? '-' }}
                    </td>

                    <td>
                        {{ $payment->customer?->owner_name ?? '-' }}
                    </td>

                    <td>
                        {{ $payment->customer?->user?->mobile ?? '-' }}
                    </td>

                    <td>
                        {{ $payment->plan?->plan ?? '-' }}
                    </td>

                    <td class="amount">
                        ₹{{ number_format($paymentAmount, 2) }}
                    </td>

                    <td>
                        {{ $methodLabels[$payment->payment_method] ?? ucfirst(str_replace('_', ' ', $payment->payment_method ?? '')) }}
                    </td>

                    <td>
                        <span class="{{ $statusClass }}">
                            {{ $refundStatus }}
                        </span>

                        @if ($payment->refund)
                            <br>
                            <span class="muted">
                                ₹{{ number_format($refundAmount, 2) }} refunded
                            </span>
                        @endif
                    </td>

                    <td>
                        {{ $payment->transaction_reference ?: '-' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="10" style="text-align: center;">
                        No payment records found.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Generated on: {{ now()->format('d-m-Y h:i A') }}
    </div>

</body>
</html>
