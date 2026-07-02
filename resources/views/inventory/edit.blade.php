<x-app-layout>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

<div class="py-4 px-4 min-vh-100" style="background-color: #f4f6f9 !important; font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="d-flex justify-content-between align-items-center p-4 mb-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div>
            <h4 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Edit Product</h4>
            <p class="text-muted small mb-0">Update stock numbers and details for this product.</p>
        </div>
        <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary px-3 py-2 fw-semibold rounded-3 text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-sm p-4 mx-auto bg-white" style="border-radius: 16px; max-width: 600px;">
        <form action="{{ route('inventory.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Product Name</label>
                <input type="text" name="name" class="form-control py-2 rounded-3" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Category</label>
                <select name="category" class="form-select py-2 rounded-3" required>
                    <option value="Lubricants" {{ $product->category == 'Lubricants' ? 'selected' : '' }}>Lubricants / Oils</option>
                    <option value="Spare Parts" {{ $product->category == 'Spare Parts' ? 'selected' : '' }}>Spare Parts</option>
                    <option value="Tools" {{ $product->category == 'Tools' ? 'selected' : '' }}>Workshop Tools</option>
                    <option value="Cleaning" {{ $product->category == 'Cleaning' ? 'selected' : '' }}>Cleaning Chemicals</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Unit Price (LKR)</label>
                    <input type="number" step="0.01" name="price" class="form-control py-2 rounded-3" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Stock Qty</label>
                    <input type="number" name="quantity" class="form-control py-2 rounded-3" value="{{ old('quantity', $product->quantity) }}" required>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-3">
                <a href="{{ route('inventory.index') }}" class="btn btn-light px-4 border rounded-3">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 fw-semibold rounded-3 text-white" style="background-color: #0d6efd !important; border:none;">Update Item</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>