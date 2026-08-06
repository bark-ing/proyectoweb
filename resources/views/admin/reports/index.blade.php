@extends('layouts.app')

@section('title', 'Reportes de ventas')

@section('content')
<h1 class="h3 mb-4">Reportes de ventas</h1>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                <h2 class="h6 mb-0">Ventas por mes</h2>
                <a href="{{ route('admin.reports.sales-month.pdf') }}" class="btn btn-sm btn-warning">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Descargar PDF
                </a>
            </div>
            <div class="card-body">
                @forelse ($salesByMonth as $row)
                    <div class="border rounded p-3 mb-2 d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('F Y') }}</strong>
                            <div class="small text-secondary">{{ $row->total_orders }} pedido(s)</div>
                        </div>
                        <span class="fw-semibold price">${{ number_format($row->total_sales, 2) }}</span>
                    </div>
                @empty
                    <p class="text-secondary text-center py-3 mb-0">Aún no hay ventas registradas.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                <h2 class="h6 mb-0">Ventas por cliente</h2>
                <a href="{{ route('admin.reports.sales-client.pdf') }}" class="btn btn-sm btn-warning">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Descargar PDF
                </a>
            </div>
            <div class="card-body">
                @forelse ($salesByClient as $row)
                    <div class="border rounded p-3 mb-2 d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $row->user->name }}</strong>
                            <div class="small text-secondary">{{ $row->user->email }} - {{ $row->total_orders }} pedido(s)</div>
                        </div>
                        <span class="fw-semibold price">${{ number_format($row->total_sales, 2) }}</span>
                    </div>
                @empty
                    <p class="text-secondary text-center py-3 mb-0">Aún no hay ventas registradas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
