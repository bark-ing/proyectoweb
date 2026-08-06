<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $salesByMonth = $this->salesByMonth();
        $salesByClient = $this->salesByClient();

        return view('admin.reports.index', compact('salesByMonth', 'salesByClient'));
    }

    public function salesByMonthPdf()
    {
        $salesByMonth = $this->salesByMonth();

        $pdf = Pdf::loadView('admin.reports.pdf.monthly', compact('salesByMonth'));

        return $pdf->download('reporte_ventas_por_mes.pdf');
    }

    public function salesByClientPdf()
    {
        $salesByClient = $this->salesByClient();

        $pdf = Pdf::loadView('admin.reports.pdf.client', compact('salesByClient'));

        return $pdf->download('reporte_ventas_por_cliente.pdf');
    }

    protected function salesByMonth()
    {
        return Order::selectRaw("strftime('%Y-%m', created_at) as month, count(*) as total_orders, sum(total) as total_sales")
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    protected function salesByClient()
    {
        return Order::selectRaw('user_id, count(*) as total_orders, sum(total) as total_sales')
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total_sales')
            ->get();
    }
}
