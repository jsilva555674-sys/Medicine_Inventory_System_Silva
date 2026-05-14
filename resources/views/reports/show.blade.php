<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Medicine Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <p><strong>Medicine Name:</strong> {{ $medicine->medicine_name }}</p>
                    <p><strong>Generic Name:</strong> {{ $medicine->generic_name }}</p>
                    <p><strong>Category:</strong> {{ $medicine->category }}</p>
                    <p><strong>Quantity:</strong> {{ $medicine->quantity }}</p>
                    <p><strong>Expiration Date:</strong> {{ $medicine->expiration_date }}</p>
                    <p><strong>Price:</strong> ₱{{ number_format($medicine->price, 2) }}</p>
                    <p><strong>Status:</strong> 
                        @if($medicine->status)
                            <span class="bg-green-500 text-white px-2 py-1 rounded">Available</span>
                        @else
                            <span class="bg-red-500 text-white px-2 py-1 rounded">Not Available</span>
                        @endif
                    </p>

                    <a href="{{ route('medicines.index') }}" class="inline-block bg-gray-500 text-white px-6 py-2 mt-4 rounded">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>