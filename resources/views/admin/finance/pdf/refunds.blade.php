
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Refunds Report</title>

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
            color: #dc2626;
            white-space: nowrap;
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
        <h1>Refunds Report</h1>
        <p>Branding - Finance Management</p>
    </div>

    {{-- Applied Filters --}}
    <div class="filters">
        <strong>Report Filters:</strong>

        &nbsp; From:
        {{ $filters['from_date'] ?? 'All Dates' }}

        &nbsp; To:
        {{ $filters['to_date'] ?? 'All Dates' }}

        &nbsp; Refund Method:
        {{ isset($filters['refund_method'])
            ? ucfirst(str_replace('_', ' ', $filters['refund_method']))
            : 'All Methods' }}

        @if (!empty($filters['search']))
            <br>
            <strong>Search:</strong> {{ $filters['search'] }}
        @endif
    </div>

    {{-- Summary --}}
    <div class="summary">
        <strong>Total Refund Records:</strong> {{ $refunds->count() }}

        &nbsp;&nbsp; | &nbsp;&nbsp;

        <strong>Total Refund Amount:</strong>
        <span class="amount">
            ₹{{ number_format((float) $refunds->sum('amount'), 2) }}
        </span>
    </div>

    {{-- Refunds Table --}}
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Refund Date</th>
                <th>Business</th>
                <th>Owner</th>
                <th>Mobile</th>
                <th>Plan</th>
                <th>Original Payment</th>
                <th>Refund Amount</th>
                <th>Method</th>
                <th>Transaction Ref.</th>
                <th>Reason</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($refunds as $index => $refund)

                @php
                    $methodLabels = [
                        'upi' => 'UPI',
                        'cash' => 'Cash',
                        'bank_transfer' => 'Bank Transfer',
                    ];
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $refund->refund_date?->format('d-m-Y') ?? '-' }}
                    </td>

                    <td>
                        {{ $refund->payment?->customer?->business_name ?? '-' }}
                    </td>

                    <td>
                        {{ $refund->payment?->customer?->owner_name ?? '-' }}
                    </td>

                    <td>
                        {{ $refund->payment?->customer?->user?->mobile ?? '-' }}
                    </td>

                    <td>
                        {{ $refund->payment?->plan?->plan ?? '-' }}
                    </td>

                    <td>
                        ₹{{ number_format((float) ($refund->payment?->payment ?? 0), 2) }}
                    </td>

                    <td class="amount">
                        ₹{{ number_format((float) $refund->amount, 2) }}
                    </td>

                    <td>
                        {{ $methodLabels[$refund->refund_method] ?? ucfirst(str_replace('_', ' ', $refund->refund_method ?? '')) }}
                    </td>

                    <td>
                        {{ $refund->transaction_reference ?: '-' }}
                    </td>

                    <td>
                        {{ $refund->reason ?: '-' }}

                        @if ($refund->remarks)
                            <br>
                            <span class="muted">
                                Remarks: {{ $refund->remarks }}
                            </span>
                        @endif
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="11" style="text-align: center;">
                        No refund records found.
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
