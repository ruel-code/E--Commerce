@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-1" style="color: #1b2559;">Dashboard Overview</h2>
            <p class="text-muted fw-500">Welcome back! Here's what's happening with your store today.</p>
        </div>
    </div>

    <!-- Modern Stats -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card-saas">
                <div class="stat-card">
                    <div class="stat-icon-wrapper bg-light-primary">
                        <i class="fa-solid fa-chart-simple"></i>
                    </div>
                    <div>
                        <div class="stat-label">TOTAL REVENUE</div>
                        <div class="stat-value">$37,802.00</div>
                        <div class="small text-success fw-bold">
                            <i class="fa-solid fa-arrow-trend-up"></i> +23% <span class="text-muted fw-normal">since last month</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card-saas">
                <div class="stat-card">
                    <div class="stat-icon-wrapper bg-light-success">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <div>
                        <div class="stat-label">NEW ORDERS</div>
                        <div class="stat-value">1,240</div>
                        <div class="small text-success fw-bold">
                            <i class="fa-solid fa-arrow-trend-up"></i> +12% <span class="text-muted fw-normal">since yesterday</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card-saas">
                <div class="stat-card">
                    <div class="stat-icon-wrapper bg-light-info">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="stat-label">TOTAL CUSTOMERS</div>
                        <div class="stat-value">8,342</div>
                        <div class="small text-danger fw-bold">
                            <i class="fa-solid fa-arrow-trend-down"></i> -2% <span class="text-muted fw-normal">since last week</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card-saas">
                <div class="stat-card">
                    <div class="stat-icon-wrapper bg-light-warning">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <div class="stat-label">ACTIVE PRODUCTS</div>
                        <div class="stat-value">432</div>
                        <div class="small text-muted fw-bold">
                            Active in store
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card-saas">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Sales Analytics</h5>
                    <select class="form-select form-select-sm border-0 bg-light" style="width: 120px;">
                        <option>This Year</option>
                        <option>Last Year</option>
                    </select>
                </div>
                <div style="height: 350px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-saas">
                <h5 class="fw-bold mb-4">Top Categories</h5>
                <div style="height: 300px;">
                    <canvas id="categoryChart"></canvas>
                </div>
                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-2 small fw-bold">
                        <span>Electronics</span>
                        <span>45%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar" style="width: 45%; background-color: var(--primary);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card-saas">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Transactions</h5>
                    <button class="btn btn-light btn-sm fw-bold px-3">View All</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-premium align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#ORD-84920</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=Alex+M&background=random" class="rounded-circle me-2" width="32">
                                        Alex Morgan
                                    </div>
                                </td>
                                <td>May 14, 2026</td>
                                <td class="fw-bold">$245.00</td>
                                <td><span class="status-badge status-success">Completed</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light rounded-pill px-3">Details</button>
                                </td>
                            </tr>
                            <tr>
                                <td>#ORD-84919</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=Sarah+K&background=random" class="rounded-circle me-2" width="32">
                                        Sarah Kim
                                    </div>
                                </td>
                                <td>May 14, 2026</td>
                                <td class="fw-bold">$1,200.00</td>
                                <td><span class="status-badge status-warning">Processing</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light rounded-pill px-3">Details</button>
                                </td>
                            </tr>
                            <tr>
                                <td>#ORD-84918</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=Mark+R&background=random" class="rounded-circle me-2" width="32">
                                        Mark Ruffalo
                                    </div>
                                </td>
                                <td>May 13, 2026</td>
                                <td class="fw-bold">$89.00</td>
                                <td><span class="status-badge status-danger">Cancelled</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light rounded-pill px-3">Details</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Sales Chart Styling
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const gradient = salesCtx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(67, 97, 238, 0.2)');
    gradient.addColorStop(1, 'rgba(67, 97, 238, 0)');

    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue',
                data: [3100, 4000, 2800, 5100, 4200, 10900, 10000, 12000, 15000, 14000, 18000, 22000],
                borderColor: '#4361ee',
                borderWidth: 4,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#4361ee',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f4f9', drawBorder: false },
                    ticks: { color: '#a3aed0', font: { weight: '600' }, callback: value => '$' + value }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { color: '#a3aed0', font: { weight: '600' } }
                }
            }
        }
    });

    // Category Chart
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: ['Electronics', 'Fashion', 'Home', 'Books'],
            datasets: [{
                data: [45, 25, 20, 10],
                backgroundColor: ['#4361ee', '#05cd99', '#ffab00', '#e63946'],
                hoverOffset: 4,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20, font: { weight: '600' } } }
            }
        }
    });
</script>
@endsection
