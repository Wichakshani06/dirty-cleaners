<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <!-- පෝරමය සහිත වර්ණවත් පෙට්ටිය -->
            <div class="bg-slate-800 p-8 rounded-2xl shadow-2xl border border-slate-700">
                <h2 class="text-3xl font-extrabold text-white mb-6 text-center">Add New Service</h2>
                
                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    
                    <!-- Service Name -->
                    <div class="mb-5">
                        <label class="block text-gray-300 font-semibold mb-2">Service Name</label>
                        <input type="text" name="name" required 
                            class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>

                    <!-- Category -->
                    <div class="mb-5">
                        <label class="block text-gray-300 font-semibold mb-2">Category</label>
                        <input type="text" name="category" required 
                            class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>

                    <!-- Price -->
                    <div class="mb-5">
                        <label class="block text-gray-300 font-semibold mb-2">Price (Rs.)</label>
                        <input type="number" name="price" required 
                            class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block text-gray-300 font-semibold mb-2">Status</label>
                        <select name="status" class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition shadow-lg">
                            Save Service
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