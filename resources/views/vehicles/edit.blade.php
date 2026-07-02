<x-app-layout>
    <div class="p-8 text-white max-w-2xl mx-auto">
        <h2 class="text-3xl font-bold text-yellow-500 mb-6">Edit Vehicle</h2>
        
        <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST" class="bg-slate-900 p-6 rounded-lg border border-slate-700">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Register Number:</label>
                    
<input type="text" name="vehicle_number" value="{{ $vehicle->reg_no }}" class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Make:</label>
                    <input type="text" name="make" value="{{ $vehicle->make }}" class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Model:</label>
                    <input type="text" name="model" value="{{ $vehicle->model }}" class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Year:</label>
                    <input type="number" name="year" value="{{ $vehicle->year }}" class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
            </div>
            <button type="submit" class="mt-6 w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded">
                UPDATE VEHICLE
            </button>
        </form>

         <a href="{{ route('vehicles.index') }}" class="mt-8 block text-center bg-slate-700 hover:bg-slate-600 text-white py-2 rounded">
                BACK TO LIST
            </a>
    </div>
</x-app-layout>