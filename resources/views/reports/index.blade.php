<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medicines Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Code Here -->
                    <!-- filter -->
                    <form method="GET" action="{{ route('reports.index') }}">
                        <label>Category</label>
                        <select class="w-full px-6 py-2 mb-2 rounded" name="category_filter">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->category }}">{{ $category->category }}</option>
                            @endforeach
                        </select>

                        <label>Expiration Status</label>
                        <select class="w-full px-6 py-2 mb-2 rounded" name="expiration_filter">
                            <option value="">All Expiration</option>
                            <option value="expired">Expired</option>
                            <option value="valid">Valid</option>
                        </select>

                        <label>Report Type</label>
                        <select class="w-full px-6 py-2 mb-2 rounded" name="report_type">
                            <option value="">All Report Type</option>
                            <option value="expired">Expired</option>
                            <option value="available">Available</option>
                            <option value="lowStock">Low Stock Medicines</option>
                        </select>
                        <a class="inline-block bg-gray-500 text-white px-6 py-2 rounded" href="{{ route('reports.index') }}">Reset</a>
                        <button class="bg-blue-500 text-white px-6 py-2 rounded" type="submit">Filter</button>
                    </form>
                    <br>
                    <!-- button -->
                     <a class="w-full bg-red-500 text-white px-6 py-2 rounded" href="{{ route('reports.exportPdf') }}">Export</a><br><br>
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
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
