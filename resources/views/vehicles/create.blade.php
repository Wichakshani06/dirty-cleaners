<x-app-layout>
    <div class="p-8 text-white max-w-2xl mx-auto">
        <h2 class="text-3xl font-bold text-yellow-500 mb-6">Add New Vehicle</h2>
        
        <form action="{{ route('vehicles.store') }}" method="POST" class="bg-slate-900 p-6 rounded-lg border border-slate-700">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Register Number:</label>
                    <input type="text" name="vehicle_number" required class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Make:</label>
                    <input type="text" name="make" required class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Model:</label>
                    <input type="text" name="model" required class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Year:</label>
                    <input type="number" name="year" required class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Color:</label>
                    <input type="text" name="color" class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Owner Name:</label>
                    <input type="text" name="owner_name" required class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Owner Phone:</label>
                    <input type="text" name="owner_phone" required class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                </div>
            </div>
            
            <div class="mt-6">
                <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 rounded-lg">
                    SAVE VEHICLE
                </button>
            </div>
        </form>
    </div>
</x-app-layout>