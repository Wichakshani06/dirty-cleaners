<x-app-layout>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    .dashboard-body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6f9 !important; min-height: 100vh; color: #2d3748; }
    .header-panel { background-color: #ffffff !important; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); }
    .report-card { background-color: #ffffff !important; border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); transition: transform 0.3s ease; }
    .report-card:hover { transform: translateY(-3px); box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08); }
    .table-light-custom th { background-color: #f8fafc !important; color: #64748b !important; font-weight: 600; text-transform: uppercase; font-size: 11px; padding: 12px; border-bottom: 1px solid #e2e8f0; }
    .table-light-custom td { padding: 12px; border-bottom: 1px solid #f1f5f9; color: #334155 !important; font-size: 13px; }
    .status-badge { padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; }
</style>

<div class="dashboard-body py-4 px-4">
    
    <!-- Top Header -->
    <div class="header-panel d-flex justify-content-between align-items-center p-4 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-chart-line text-primary me-2"></i>Dirty Cleaners Analytics</h4>
            <p class="text-muted small mb-0">Real-time Service Status, Financial Reports, and Inventory Audits.</p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm px-3 py-2 fw-semibold rounded-3"><i class="fa-solid fa-print me-1"></i> Print Summary</button>
    </div>

    <!-- SECTION 1: LIVE SERVICE STATUS & PAYMENTS (NEW) -->
    <div class="row g-3 mb-4">
        <!-- Service Status Widget -->
        <div class="col-md-6">
            <div class="card report-card p-4">
                <h6 class="fw-bold text-secondary mb-3"><i class="fa-solid fa-car-wash text-primary me-2"></i>Active Service Status</h6>
                <div class="d-flex justify-content-between text-center">
                    <div class="bg-light p-3 rounded-3 flex-fill mx-1">
                        <span class="text-warning small d-block fw-bold">Pending</span>
                        <h4 class="fw-bold text-dark mb-0 mt-1">{{ $pendingServices }}</h4>
                    </div>
                    <div class="bg-light p-3 rounded-3 flex-fill mx-1">
                        <span class="text-info small d-block fw-bold">Ongoing</span>
                        <h4 class="fw-bold text-dark mb-0 mt-1">{{ $ongoingServices }}</h4>
                    </div>
                    <div class="bg-light p-3 rounded-3 flex-fill mx-1">
                        <span class="text-success small d-block fw-bold">Completed</span>
                        <h4 class="fw-bold text-dark mb-0 mt-1">{{ $completedServices }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Reports Widget -->
        <div class="col-md-6">
            <div class="card report-card p-4">
                <h6 class="fw-bold text-secondary mb-3"><i class="fa-solid fa-file-invoice-dollar text-success me-2"></i>Payment & Revenue Summary</h6>
                <div class="d-flex justify-content-between">
                    <div class="p-2">
                        <span class="text-muted small d-block">Total Revenue Generated</span>
                        <h4 class="fw-bold text-success mb-0">LKR {{ number_format($totalEarnings, 2) }}</h4>
                    </div>
                    <div class="p-2 text-end">
                        <span class="text-muted small d-block">Pending Payments</span>
                        <h4 class="fw-bold text-danger mb-0">LKR {{ number_format($pendingPayments, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: INVENTORY OVERVIEW (EXISTING) -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card report-card p-3 d-flex flex-row align-items-center">
                <div class="p-3 rounded-3 me-3" style="background-color: rgba(25, 135, 84, 0.1);"><i class="fa-solid fa-wallet text-success fa-lg"></i></div>
                <div>
                    <span class="text-muted small d-block">Estimated Stock Value</span>
                    <h5 class="fw-bold mb-0 text-dark">LKR {{ number_format($totalStockValue, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card report-card p-3 d-flex flex-row align-items-center">
                <div class="p-3 rounded-3 me-3" style="background-color: rgba(13, 110, 253, 0.1);"><i class="fa-solid fa-box text-primary fa-lg"></i></div>
                <div>
                    <span class="text-muted small d-block">Total Product Types</span>
                    <h5 class="fw-bold mb-0 text-dark">{{ $totalProductTypes }} Items</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card report-card p-3 d-flex flex-row align-items-center">
                <div class="p-3 rounded-3 me-3" style="background-color: rgba(220, 53, 69, 0.1);"><i class="fa-solid fa-triangle-exclamation text-danger fa-lg"></i></div>
                <div>
                    <span class="text-muted small d-block">Critical Stock Alerts</span>
                    <h5 class="fw-bold mb-0 text-danger">{{ $criticalAlertsCount }} Products</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 3: DETAILED TABLES (SERVICE LOGS & STOCKS) -->
    <div class="row g-4">
        <!-- Service Reports Table -->
        <div class="col-lg-7">
            <div class="card report-card p-4 h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-receipt text-primary me-2"></i>Recent Service Reports</h6>
                <div class="table-responsive">
                    <table class="table table-light-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Vehicle / Job</th>
                                <th>Service Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        
                            <!-- Sample Dynamic Rows (Later fetch from Bookings Table) -->
                           <tbody>
                            @forelse($recentServices as $service)
                                <tr>
                                    <!-- 💡 ඔයාගේ DB Column Names අනුව (vehicle_no, service_type, price) මේවා වෙනස් කරන්න -->
                                    <td class="fw-bold">{{ $service->vehicle_no ?? 'N/A' }}</td>
                                    <td>{{ $service->service_type ?? 'General Service' }}</td>
                                    <td class="fw-semibold">LKR {{ number_format($service->total_price ?? 0, 2) }}</td>
                                    <td>
                                        @if(($service->status ?? '') == 'ongoing')
                                            <span class="status-badge bg-info bg-opacity-20 text-info">Ongoing</span>
                                        @elseif(($service->status ?? '') == 'completed')
                                            <span class="status-badge bg-success bg-opacity-20 text-success">Completed</span>
                                        @else
                                            <span class="status-badge bg-warning bg-opacity-20 text-warning">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
            <td colspan="4" class="text-center text-muted py-3">No recent services found.</td>
        </tr>
    @endforelse
</tbody>
                       
                    </table>
                </div>
            </div>
        </div>

        <!-- Low Stock Alerts Box -->
        <div class="col-lg-5">
            <div class="card report-card p-4 h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-bell text-danger me-2"></i>Stock Attention Required</h6>
                @forelse($lowStockProducts as $lowProd)
                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded-3 border mb-2">
                        <div>
                            <div class="fw-bold text-dark small">{{ $lowProd->name }}</div>
                            <span class="text-muted" style="font-size: 11px;">Category: {{ $lowProd->category }}</span>
                        </div>
                        <span class="badge bg-danger text-white px-2 py-1 rounded small fw-bold">{{ $lowProd->quantity }} Left</span>
                    </div>
                @empty
                    <div class="text-center py-4 bg-light rounded-3 border border-dashed">
                        <i class="fa-solid fa-shield-heart text-success fa-xl mb-1"></i>
                        <div class="text-dark small fw-bold">All Stocks Secured</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

<!-- Auto-Refresh Every 15 seconds -->
<script>
    setTimeout(function(){ location.reload(); }, 15000);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>