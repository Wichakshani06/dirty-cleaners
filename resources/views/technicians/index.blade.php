<x-app-layout>
<!-- Bootstrap 5, FontAwesome සහ Google Fonts පිටුව ඇතුළටම ලෝඩ් කිරීම (CSS ප්‍රශ්න ඔක්කොම ඉවරයි) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* මුළු පිටුවේම පෙනුම සුපිරියටම වෙනස් කරන Custom Styles */
    .dashboard-body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f4f6f9 !important;
        min-height: 100vh;
        color: #2d3748;
    }
    .main-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background-color: #ffffff !important;
    }
    .header-panel {
        background-color: #ffffff !important;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        background-color: #f8fafc !important;
        color: #64748b !important;
        padding: 16px;
    }
    .table td {
        padding: 16px;
        vertical-align: middle;
        color: #334155 !important;
    }
    .badge-skill {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
    }
    .badge-status {
        background-color: #dcfce7 !important;
        color: #15803d !important;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
    }
    .btn-add-new {
        background-color: #0d6efd !important;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-add-new:hover {
        background-color: #0b5ed7 !important;
        transform: translateY(-2px);
    }
    .search-input {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        max-width: 300px;
    }
</style>

<div class="dashboard-body py-4 px-4">
    
    <!-- Top Header Panel -->
    <div class="header-panel d-flex justify-content-between align-items-center p-4 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-user-gear text-primary me-2"></i>Technicians Management
            </h4>
            <p class="text-muted small mb-0">Manage all workshop technicians and monitor workforce performance.</p>
        </div>
        <!-- Error එන්නේ නැති වෙන්න සරලව ලින්ක් එක හැදුවා 👇 -->
        <a href="{{ route('technicians.create') }}" class="btn btn-primary btn-add-new shadow-sm text-white text-decoration-none">
            <i class="fa-solid fa-plus me-2"></i>Add Technician
        </a>
    </div>

    <!-- Live Data Analytics Mini Widgets -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card main-card p-3 d-flex flex-row align-items-center">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3 me-3">
                    <i class="fa-solid fa-users fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">Total Technicians</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ isset($technicians) ? $technicians->count() : 0 }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card main-card p-3 d-flex flex-row align-items-center">
                <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-3 me-3">
                    <i class="fa-solid fa-wrench fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">Specializations</span>
                    <h4 class="fw-bold mb-0 text-dark">Active</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card main-card p-3 d-flex flex-row align-items-center">
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3 me-3">
                    <i class="fa-solid fa-circle-check fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">Available Staff</span>
                    <h4 class="fw-bold mb-0 text-dark">Ready</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card Section -->
    <div class="card main-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-dark mb-0">Technician Directory</h5>
            <input type="text" class="form-control search-input" placeholder="Search Technician...">
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Profile</th>
                        <th>Name & ID</th>
                        <th>Email Address</th>
                        <th>Contact No</th>
                        <th>Specialization</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($technicians) && $technicians->count() > 0)
                        @foreach($technicians as $tech)
                            <tr class="border-bottom">
                                <!-- Profile Photo -->
                                <td>
                                    @if($tech->profile_photo)
                                        <img src="{{ asset('storage/' . $tech->profile_photo) }}" alt="Avatar" class="rounded-circle border" style="width: 45px; height: 45px; object-fit: cover;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($tech->name) }}&background=0d6efd&color=fff&size=45" alt="Avatar" class="rounded-circle" style="width: 45px; height: 45px;">
                                    @endif
                                </td>
                                
                                <!-- Name & ID -->
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 15px;">{{ $tech->name }}</div>
                                    <span class="text-muted font-monospace" style="font-size: 11px;">TECH-00{{ $tech->technician_id }}</span>
                                </td>
                                
                                <!-- Email -->
                                <td class="text-muted">{{ $tech->email }}</td>
                                
                                <!-- Contact -->
                                <td class="fw-medium text-dark">{{ $tech->contact }}</td>
                                
                                <!-- Specialization Badge -->
                                <td>
                                    <span class="badge-skill">
                                        {{ $tech->specialization }}
                                    </span>
                                </td>

                                <!-- Status Badge -->
                                <td>
                                    <span class="badge-status">
                                        <i class="fa-solid fa-circle fa-2xs me-1"></i> Available
                                    </span>
                                </td>
                                <!-- Action Buttons Column (Show, Edit, Delete තුනම modern විදිහට) 👇 -->
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <!-- 👁️ View/Show Button -->
                                <a href="{{ route('technicians.show', $tech->technician_id) }}" class="btn btn-sm btn-light text-info border" title="View Profile" style="border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <!-- 📝 Edit Button -->
                                <a href="{{ route('technicians.edit', $tech->technician_id) }}" class="btn btn-sm btn-light text-warning border" title="Edit Details" style="border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <!-- 🗑️ Delete Button -->
                                <form action="{{ route('technicians.destroy', $tech->technician_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this technician?');" class="d-inline">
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
                        <!-- තාම ඩේටා නැතිනම් පෙනෙන ලස්සන Empty Layout එක -->
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="mb-3">
                                    <i class="fa-solid fa-users-slash fa-3x text-secondary bg-light p-3 rounded-circle"></i>
                                </div>
                                <h6 class="fw-bold text-secondary">No Technicians Registered Yet</h6>
                                <p class="text-muted small">Click the "Add Technician" button above to onboard your staff.</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS (පිටුව ඇතුළටම ලෝඩ් කර ඇත) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>