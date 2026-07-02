```blade
<x-app-layout>
<div class="container py-4">

    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fa-solid fa-user me-2"></i>
                Technician Details
            </h4>
        </div>

        <div class="card-body">

            <div class="text-center mb-4">

                @if($technician->profile_photo)
                    <img src="{{ asset('storage/'.$technician->profile_photo) }}"
                         class="rounded-circle border shadow"
                         width="150" height="150">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($technician->name) }}"
                         class="rounded-circle border shadow">
                @endif

            </div>

            <table class="table table-bordered">

                <tr>
                    <th width="200">Technician ID</th>
                    <td>{{ $technician->technician_id }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $technician->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $technician->email }}</td>
                </tr>

                <tr>
                    <th>Contact</th>
                    <td>{{ $technician->contact }}</td>
                </tr>

                <tr>
                    <th>Specialization</th>
                    <td>{{ $technician->specialization }}</td>
                </tr>

            </table>

            <a href="{{ route('technicians.index') }}"
               class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('technicians.edit',$technician->technician_id) }}"
               class="btn btn-warning">
                Edit Technician
            </a>

        </div>
    </div>

</div>
</x-app-layout>
```
