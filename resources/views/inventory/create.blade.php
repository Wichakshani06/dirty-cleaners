<x-app-layout>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

<div class="py-4 px-4 min-vh-100" style="background-color: #f4f6f9 !important; font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="d-flex justify-content-between align-items-center p-4 mb-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div>
            <h4 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-plus text-success me-2"></i>Add Inventory Item</h4>
            <p class="text-muted small mb-0">Insert a new spare part or chemical product into stock.</p>
        </div>
        <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary px-3 py-2 fw-semibold rounded-3 text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-sm p-4 mx-auto bg-white" style="border-radius: 16px; max-width: 600px;">
        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Product Name</label>
                <input type="text" name="name" class="form-control py-2 rounded-3" placeholder="e.g., Engine Oil 20W-50" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Category</label>
                <select name="category" class="form-select py-2 rounded-3" required>
                    <option value="Lubricants">Lubricants / Oils</option>
                    <option value="Spare Parts">Spare Parts</option>
                    <option value="Tools">Workshop Tools</option>
                    <option value="Cleaning">Cleaning Chemicals</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Unit Price (LKR)</label>
                    <input type="number" step="0.01" name="price" class="form-control py-2 rounded-3" placeholder="3500.00" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Initial Stock Qty</label>
                    <input type="number" name="quantity" class="form-control py-2 rounded-3" placeholder="10" required>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-3">
                <a href="{{ route('inventory.index') }}" class="btn btn-light px-4 border rounded-3">Cancel</a>
                <button type="submit" class="btn btn-success px-4 fw-semibold rounded-3 text-white" style="background-color: #198754 !important; border:none;">Save Item</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout> 