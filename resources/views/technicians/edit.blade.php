<x-app-layout>
<!-- Bootstrap 5, FontAwesome සහ Google Fonts පිටුව ඇතුළටම ලෝඩ් කිරීම (CSS ප්‍රශ්න ඔක්කොම ඉවරයි) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Premium Dashboard Custom Styles */
    .dashboard-body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f4f6f9 !important;
        min-height: 100vh;
        color: #2d3748;
    }
    .header-panel {
        background-color: #ffffff !important;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    .form-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
        background-color: #ffffff !important;
        max-width: 650px;
    }
    .form-label {
        font-weight: 600;
        color: #475569;
        font-size: 13px;
        margin-bottom: 6px;
    }
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 10px 14px;
        font-size: 14px;
        color: #334155;
        transition: all 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
    }
    .btn-submit {
        background-color: #0d6efd !important;
        color: white !important;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-submit:hover {
        background-color: #0b5ed7 !important;
        transform: translateY(-1px);
    }
    .btn-cancel {
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
    }
    .input-group-text {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
        color: #64748b;
    }
    .form-control-with-icon {
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }
    .current-avatar {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
    }
</style>

<div class="dashboard-body py-4 px-4">
    
    <!-- Top Header Panel -->
    <div class="header-panel d-flex justify-content-between align-items-center p-4 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-pen-to-square text-warning me-2"></i>Edit Technician Profile
            </h4>
            <p class="text-muted small mb-0">Modify expert details, contact numbers, and workshop role allocations.</p>
        </div>
        <a href="{{ route('technicians.index') }}" class="btn btn-sm btn-outline-secondary btn-cancel text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Roster
        </a>
    </div>

    <!-- Main Form Card Section -->
    <div class="card form-card p-4 mx-auto mt-2">
        <!-- ⚠️ Route එක සහ Method එක නිවැරදිව Update කර ඇත -->
        <form action="{{ route('technicians.update', $technician->technician_id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Full Name -->
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="name" class="form-control form-control-with-icon" value="{{ old('name', $technician->name) }}" required>
                </div>
            </div>

            <!-- Contact Number -->
            <div class="mb-3">
                <label class="form-label">Contact Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                    <input type="text" name="contact" class="form-control form-control-with-icon" value="{{ old('contact', $technician->contact) }}" required>
                </div>
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control form-control-with-icon" value="{{ old('email', $technician->email) }}" required>
                </div>
            </div>

            <!-- Specialization Dropdown -->
            <div class="mb-3">
                <label class="form-label">Expertise / Specialization</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-wrench"></i></span>
                    <select name="specialization" class="form-select form-control-with-icon" required>
                        <option value="">-- Select Skill --</option>
                        <option value="Mechanical Expert" {{ old('specialization', $technician->specialization) == 'Mechanical Expert' ? 'selected' : '' }}>Mechanical Expert</option>
                        <option value="Electrical Specialist" {{ old('specialization', $technician->specialization) == 'Electrical Specialist' ? 'selected' : '' }}>Electrical Specialist</option>
                        <option value="Hybrid Technician" {{ old('specialization', $technician->specialization) == 'Hybrid Technician' ? 'selected' : '' }}>Hybrid Technician</option>
                        <option value="A/C & Cooling Repairer" {{ old('specialization', $technician->specialization) == 'A/C & Cooling Repairer' ? 'selected' : '' }}>A/C & Cooling Repairer</option>
                        <option value="Body & Painting Artist" {{ old('specialization', $technician->specialization) == 'Body & Painting Artist' ? 'selected' : '' }}>Body & Painting Artist</option>
                    </select>
                </div>
            </div>

            <!-- Profile Picture Upload Section -->
            <div class="mb-4">
                <label class="form-label d-block">Profile Picture (Photo Attachment)</label>
                <div class="d-flex align-items-center gap-3 bg-light p-3 rounded-3 border">
                    @if($technician->profile_photo)
                        <img src="{{ asset('storage/' . $technician->profile_photo) }}" alt="Current Photo" class="current-avatar shadow-sm">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($technician->name) }}&background=0d6efd&color=fff&size=55" alt="Default Avatar" class="current-avatar shadow-sm">
                    @endif
                    <div class="flex-grow-1">
                        <input type="file" name="profile_photo" class="form-control" accept="image/*">
                        <div class="form-text text-muted mb-0" style="font-size: 11px;">Upload a new image to overwrite, or leave empty.</div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
                <a href="{{ route('technicians.index') }}" class="btn btn-light btn-cancel border text-decoration-none">Cancel</a>
                <button type="submit" class="btn btn-primary btn-submit">
                    <i class="fa-solid fa-circle-check me-1"></i> Update Technician
                </button>
            </div>
        </form>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>