<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-white">Services</h1>
                <a href="{{ route('services.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    + Add New Service
                </a>
            </div>

            <div class="bg-slate-800 shadow-md rounded-lg overflow-hidden">
                <table class="w-full text-left text-white">
                    <thead class="bg-slate-700 border-b border-slate-600">
                        <tr>
                            <th class="p-4">Service Name</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                        <tr class="border-b border-slate-700 hover:bg-slate-700 transition">
                            <td class="p-4 flex items-center gap-3">
                                {{ $service->name }}
                            </td>
                            <td class="p-4">{{ $service->category }}</td>
                            <td class="p-4">Rs. {{ number_format($service->price, 2) }}</td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded text-sm {{ $service->status == 'Active' ? 'bg-green-500' : 'bg-gray-500' }}">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <a href="{{ route('services.edit', $service->id) }}" class="text-blue-400 hover:text-blue-300 mx-2">Edit</a>
                                <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-4">
                    {{ $services->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>