<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de ventas por mes - {{ config('app.name') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #212529; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 15px; }
        .muted { color: #6c757d; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #dee2e6; padding: 8px; text-align: left; }
        th { background: #212529; color: #fff; }
        td.num, th.num { text-align: right; }
        .total { font-weight: bold; background: #f8f9fa; }
        .footer { margin-top: 40px; text-align: center; color: #6c757d; font-size: 10px; }
    </style>
</head>
<body>
    <h1>{{ config('app.name') }}</h1>
    <h2>Reporte de ventas por mes</h2>
    <p class="muted">Generado el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Mes</th>
                <th class="num">Pedidos</th>
                <th class="num">Total vendido</th>
            </tr>
        </thead>
        <tbody>
            @php $granTotal = 0; @endphp
            @foreach ($salesByMonth as $row)
                @php $granTotal += $row->total_sales; @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('F Y') }}</td>
                    <td class="num">{{ $row->total_orders }}</td>
                    <td class="num">${{ number_format($row->total_sales, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td>Total general</td>
                <td class="num">{{ $salesByMonth->sum('total_orders') }}</td>
                <td class="num">${{ number_format($granTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} {{ config('app.name') }} - Reporte generado automáticamente.
    </div>
</body>
</html>
