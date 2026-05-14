<!DOCTYPE html>
<html>
<head><title>Medicines Report</title></head>
<body>
    <h1>Medicines Report</h1>
    <table border="1" width="100%">
        <tr>
            <th>Medicine Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
        @foreach($medicines as $medicine)
        <tr>
            <td>{{ $medicine->medicine_name }}</td>
            <td>{{ $medicine->category }}</td>
            <td>{{ $medicine->quantity }}</td>
            <td>{{ $medicine->price }}</td>
            <td>{{ $medicine->status ? 'Available' : 'Not Available' }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>