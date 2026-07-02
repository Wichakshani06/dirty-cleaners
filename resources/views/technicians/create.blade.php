<x-app-layout>
<!-- Bootstrap 5, FontAwesome සහ Google Fonts පිටුව ඇතුළටම ලෝඩ් කිරීම (CSS අවුල් ඔක්කොම ඉවරයි) -->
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
        background-color: #198754 !important;
        color: white !important;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-submit:hover {
        background-color: #157347 !important;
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
</style>

<div class="dashboard-body py-4 px-4">
    
    <!-- Top Header Panel -->
    <div class="header-panel d-flex justify-content-between align-items-center p-4 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-user-plus text-success me-2"></i>Register New Expert
            </h4>
            <p class="text-muted small mb-0">Add a new technician to your workshop roster.</p>
        </div>
        <a href="{{ route('technicians.index') }}" class="btn btn-sm btn-outline-secondary btn-cancel text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Roster
        </a>
    </div>

    <!-- Main Form Card Section -->
    <div class="card form-card p-4 mx-auto mt-2">
        <form action="{{ route('technicians.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Full Name -->
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="name" class="form-control form-control-with-icon" placeholder="e.g., Sunil Perera" required>
                </div>
            </div>

            <!-- Contact Number -->
            <div class="mb-3">
                <label class="form-label">Contact Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                    <input type="text" name="phone" class="form-control form-control-with-icon" placeholder="e.g., 0771234567" required>
                </div>
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control form-control-with-icon" placeholder="e.g., sunil@dirtycleaners.com" required>
                </div>
            </div>

            <!-- Specialization Dropdown -->
            <div class="mb-3">
                <label class="form-label">Expertise / Specialization</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-wrench"></i></span>
                    <select name="specialization" class="form-select form-control-with-icon" required>
                        <option value="">-- Select Skill --</option>
                        <option value="Mechanical Expert">Mechanical Expert</option>
                        <option value="Electrical Specialist">Electrical Specialist</option>
                        <option value="Hybrid Technician">Hybrid Technician</option>
                        <option value="A/C & Cooling Repairer">A/C & Cooling Repairer</option>
                        <option value="Body & Painting Artist">Body & Painting Artist</option>
                    </select>
                </div>
            </div>

            <!-- Profile Picture -->
            <div class="mb-4">
                <label class="form-label">Profile Picture (Photo Attachment)</label>
                <input type="file" name="profile_photo" class="form-control" accept="image/*">
                <div class="form-text text-muted" style="font-size: 11px;">Supports JPG, PNG formats up to 5MB.</div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
                <a href="{{ route('technicians.index') }}" class="btn btn-light btn-cancel border text-decoration-none">Cancel</a>
                <button type="submit" class="btn btn-success btn-submit">
                    <i class="fa-solid fa-circle-check me-1"></i> Register Crew
                </button>
            </div>
        </form>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>