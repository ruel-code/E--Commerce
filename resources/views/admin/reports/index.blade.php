@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1b2559;">Reports</h2>
            <p class="text-muted fw-500">Simple KPIs.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6 col-lg-3">
            <div class="card-saas p-4">
                <div class="stat-card">
                    <div class="stat-icon-wrapper bg-light-primary">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Products</div>
                        <div class="stat-value">{{ $totalProducts ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card-saas p-4">
                <div class="stat-card">
                    <div class="stat-icon-wrapper bg-light-success">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value">{{ $totalOrders ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-saas mt-4">
        <div class="p-3">
            <h5 class="fw-bold">Report Demo</h5>
            <div class="text-muted small">Charts/filters can be added later.</div>
        </div>
    </div>
</div>
@endsection

