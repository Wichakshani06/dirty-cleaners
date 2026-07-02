<x-app-layout>
<!-- Bootstrap 5, FontAwesome සහ Google Fonts -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    .dashboard-body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6f9 !important; min-height: 100vh; color: #2d3748; }
    .main-card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); background-color: #ffffff !important; }
    .header-panel { background-color: #ffffff !important; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); }
    .table th { font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; background-color: #f8fafc !important; color: #64748b !important; padding: 16px; }
    .table td { padding: 16px; vertical-align: middle; color: #334155 !important; }
    .badge-instock { background-color: #dcfce7 !important; color: #15803d !important; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 13px; }
    .badge-lowstock { background-color: #fee2e2 !important; color: #b91c1c !important; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 13px; animation: pulse 2s infinite; }
    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.6; } 100% { opacity: 1; } }
</style>

<div class="dashboard-body py-4 px-4">
    
    <!-- Header -->
    <div class="header-panel d-flex justify-content-between align-items-center p-4 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-boxes-stacked text-primary me-2"></i>Inventory Control</h4>
            <p class="text-muted small mb-0">Monitor stock levels, manage products, and auto-detect low stock items.</p>
        </div>
        <a href="{{ route('inventory.create') }}" class="btn btn-primary px-4 py-2 fw-semibold rounded-3 text-white text-decoration-none" style="background-color: #0d6efd !important; border:none;">
            <i class="fa-solid fa-plus me-2"></i>Add New Product
        </a>
    </div>

    <!-- Success Msg -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Table Card -->
    <div class="card main-card p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>SKU / ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th class="text-center">Stock Qty</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($products) && $products->count() > 0)
                        @foreach($products as $product)
                            <tr class="border-bottom">
                                <td class="font-monospace fw-bold text-secondary">PROD-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="fw-bold text-dark">{{ $product->name }}</td>
                                <td class="text-muted">{{ $product->category }}</td>
                                <td class="fw-semibold">LKR {{ number_format($product->price, 2) }}</td>
                                
                                <!-- Stock Qty Column -->
                                <td class="text-center fw-bold {{ $product->quantity <= 5 ? 'text-danger' : 'text-dark' }}">
                                    {{ $product->quantity }}
                                </td>
                                
                                <!-- ⚠️ Dynamic Alert Status (Quantity 5 හෝ අඩු නම් Low Stock Alert එකක් පෙන්වයි) -->
                                <td>
                                    @if($product->quantity <= 5)
                                        <span class="badge-lowstock"><i class="fa-solid fa-triangle-exclamation me-1"></i> Low Stock</span>
                                    @else
                                        <span class="badge-instock"><i class="fa-solid fa-check-circle me-1"></i> In Stock</span>
                                    @endif
                                </td>
                                
                                <!-- Actions -->
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('inventory.edit', $product->id) }}" class="btn btn-sm btn-light text-warning border" title="Edit" style="border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('inventory.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger border" title="Delete" style="border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fa-3x text-secondary mb-3"></i>
                                <h6 class="fw-bold">No Products In Inventory</h6>
                                <p class="small text-muted">Click "Add New Product" to stock up your warehouse.</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Bootstrap 5 JS (Alert එක close වෙන්න මේක අනිවාර්යයෙන්ම ඕනේ) 👇 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout> 