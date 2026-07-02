<x-app-layout>
    <div class="p-8 text-white max-w-xl mx-auto">
        <h2 class="text-3xl font-bold text-yellow-500 mb-6">Vehicle Details</h2>
        
        <div class="bg-slate-900 p-6 rounded-lg border border-slate-700 shadow-xl">
            <div class="space-y-4">
                <div class="border-b border-slate-700 pb-2">
                    <p class="text-slate-400 text-sm">Vehicle No</p>
                    <p class="text-xl font-semibold">{{ $vehicle->reg_no }}</p>
                </div>
                <div class="border-b border-slate-700 pb-2">
                    <p class="text-slate-400 text-sm">Owner Name</p>
                    <p class="text-xl font-semibold">{{ $vehicle->owner_name }}</p>
                </div>
                <div class="border-b border-slate-700 pb-2">
                    <p class="text-slate-400 text-sm">Owner Phone</p>
                    <p class="text-xl font-semibold">{{ $vehicle->owner_phone }}</p>
                </div>
                <div class="border-b border-slate-700 pb-2">
                    <p class="text-slate-400 text-sm">Make & Model</p>
                    <p class="text-xl font-semibold">{{ $vehicle->make }} - {{ $vehicle->model }}</p>
                </div>
                <div class="border-b border-slate-700 pb-2">
                    <p class="text-slate-400 text-sm">Year</p>
                    <p class="text-xl font-semibold">{{ $vehicle->year }}</p>
                </div>
            </div>
            
            <a href="{{ route('vehicles.index') }}" class="mt-8 block text-center bg-slate-700 hover:bg-slate-600 text-white py-2 rounded">
                BACK TO LIST
            </a>
        </div>
    </div>
</x-app-layout>