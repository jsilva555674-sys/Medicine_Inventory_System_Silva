<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Medicines') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('medicines.update', $medicine) }}">
                        @csrf
                        @method('PUT')

                        <label>Medicine Name</label>
                        <input value="{{ $medicine->medicine_name }}" name="medicine_name" type="text" class="w-full rounded mb-2" required>

                        <label>Generic Name</label>
                        <input value="{{ $medicine->generic_name }}" name="generic_name" type="text" class="w-full rounded mb-2" required>

                        <label>Category</label>
                        <input value="{{ $medicine->category }}" name="category" type="text" class="w-full rounded mb-2" required>

                        <label>Quantity</label>
                        <input value="{{ $medicine->quantity }}" name="quantity" type="number" class="w-full rounded mb-2" required>

                        <label>Expiration Date</label>
                        <input value="{{ $medicine->expiration_date }}" name="expiration_date" type="date" class="w-full rounded mb-2" required>

                        <label>Price</label>
                        <input value="{{ $medicine->price }}"name="price" type="number" step="0.01" class="w-full rounded mb-2" required>

                        <label>Status</label>
                        <select name="status" class="w-full rounded mb-2">
                            <option value="0" {{ $medicine->status == 0 ? 'selected' : '' }}>Not Available</option>
                            <option value="1" {{ $medicine->status == 1 ? 'selected' : '' }}>Available</option>
                        </select><br><br>
            
                        <a href="{{ route('medicines.index') }}" class="inline-block bg-gray-500 text-white px-6 py-2 mb-4 rounded">Cancel</a>
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 mb-4 rounded">Save</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
