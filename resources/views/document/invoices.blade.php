<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parsed Invoices</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        .header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .task-badge {
            background: #4caf50;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
            margin-bottom: 15px;
        }
        .header h1 { color: #333; font-size: 28px; }
        .invoice-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        .invoice-id { font-size: 24px; font-weight: 700; color: #667eea; }
        .currency-badge {
            background: #4caf50;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .items-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #666;
        }
        .items-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        .total-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .total-amount {
            font-size: 28px;
            font-weight: 700;
            color: #4caf50;
        }
        .json-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .json-container {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            max-height: 500px;
            overflow-y: auto;
        }
        .actions {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-success { background: #4caf50; color: white; }
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="task-badge">✓ Task 2 Complete</div>
            <h1>🧾 Invoices Parsed Successfully!</h1>
            <p>Found {{ count($invoices) }} invoice(s)</p>
        </div>

        @foreach($invoices as $invoice)
            <div class="invoice-card">
                <div class="invoice-header">
                    <div class="invoice-id">{{ $invoice['invoice_id'] ?? 'N/A' }}</div>
                    <div class="currency-badge">{{ $invoice['currency'] ?? 'N/A' }}</div>
                </div>

                <p><strong>📧 Email:</strong> {{ $invoice['customer_email'] ?? 'N/A' }}</p>

                @if(count($invoice['items']) > 0)
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Description</th>
                                <th style="text-align: right;">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice['items'] as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item['description'] }}</td>
                                    <td style="text-align: right;">{{ number_format($item['price'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <div class="total-section">
                    <span style="font-size: 18px; font-weight: 600;">Total:</span>
                    <span class="total-amount">{{ $invoice['currency'] ?? '' }} {{ number_format($invoice['total_amount'] ?? 0, 2) }}</span>
                </div>
            </div>
        @endforeach

        <div class="json-section">
            <h2 style="margin-bottom: 20px;">📄 JSON Output</h2>
<pre class="json-container">{{ $invoicesJson }}</pre>
        </div>

        <form action="{{ route('document.download') }}" method="POST">
            @csrf
            <input type="hidden" name="invoices" value="{{ $invoicesJson }}">

            <div class="actions">
                <button type="submit" class="btn btn-success">💾 Download JSON</button>
                <a href="{{ route('document.index') }}" class="btn btn-secondary">🔄 New Document</a>
            </div>
        </form>
    </div>
</body>
</html>
