<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medicines') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Code Here -->
                     <a class="bg-blue-500 text-white px-6 py-2 mb-4 rounded" href="{{ route('medicines.create') }}">Add Medicine</a><br><br><hr>

                     <!-- Table -->
                    <table class="w-full rounded border">
                        <tr class="bg-gray-500 px-6 py-2">
                            <th class="text-white px-6 py-2">ID</th>
                            <th class="text-white px-6 py-2">Medicine Name</th>
                            <th class="text-white px-6 py-2">Generic Name</th>
                            <th class="text-white px-6 py-2">Category</th>
                            <th class="text-white px-6 py-2">Quantity</th>
                            <th class="text-white px-6 py-2">Expiration Date</th>
                            <th class="text-white px-6 py-2">Price</th>
                            <th class="text-white px-6 py-2">Status</th>
                            <th class="text-white px-6 py-2">Action</th>
                        </tr>
                        @foreach ($medicines as $medicine)
                        <tr>
                            <td class="px-6 py-2">{{ $medicine->id }}</td>
                            <td class="px-6 py-2">{{ $medicine->medicine_name }}</td>
                            <td class="px-6 py-2">{{ $medicine->generic_name }}</td>
                            <td class="px-6 py-2">{{ $medicine->category }}</td>
                            <td class="px-6 py-2">{{ $medicine->quantity }}</td>
                            <td class="px-6 py-2">{{ $medicine->expiration_date }}</td>
                            <td class="px-6 py-2">{{ $medicine->price }}</td>
                            <td class="px-6 py-4">
                                @if ($medicine->status)
                                    <span class="text-green-500 px-6 py-2 rounded" >Available</span>
                                @else
                                    <span class="text-red-500 px-6 py-2 rounded" >Not Available</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex gap-2 px-6 pt-3">
                                    <a class="inline-block bg-green-500 text-white px-6 py-2 mb-4 rounded" href="{{ route('medicines.edit', $medicine->id) }}">Edit</a>
                                    <form class="inline-block" action="{{ route('medicines.destroy', $medicine->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-block bg-red-500 text-white px-6 py-2 mb-4 rounded" type="submit">DELETE</button>
                                    </form>
                                </div>
                                
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
