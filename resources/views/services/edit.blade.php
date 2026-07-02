<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 p-8 rounded-2xl shadow-2xl border border-slate-700">
                <h2 class="text-3xl font-extrabold text-white mb-6 text-center">Edit Service</h2>
                
                <form action="{{ route('services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-5">
                        <label class="block text-gray-300 font-semibold mb-2">Service Name</label>
                        <input type="text" name="name" value="{{ old('name', $service->name) }}" required 
                            class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-300 font-semibold mb-2">Category</label>
                        <input type="text" name="category" value="{{ old('category', $service->category) }}" required 
                            class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-300 font-semibold mb-2">Price (Rs.)</label>
                        <input type="number" name="price" value="{{ old('price', $service->price) }}" required 
                            class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-300 font-semibold mb-2">Status</label>
                        <select name="status" class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="Active" {{ $service->status == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ $service->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition shadow-lg">
                            Update Service
                        </button>
                        <a href="{{ route('services.index') }}" 
                            class="flex-1 text-center bg-gray-600 text-white font-bold py-3 rounded-lg hover:bg-gray-700 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>