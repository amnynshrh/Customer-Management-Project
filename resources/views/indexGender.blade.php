<!DOCTYPE html>
<html>
<head>
    <title>Filtered Customer Database</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body>

<div class='container mt-4'>
    <h1 class='mb-3'>Sorted Data Customer by Gender</h1>

     <div class="mb-3">
    <a href="{{ route('customers.all') }}" class="btn btn-primary">All Customers</a>
    <a href="{{ route('customers.aftersortgender') }}" class="btn btn-success">Sort by Gender</a>
    <a href="{{ route('customers.afterfilterbirthday') }}" class="btn btn-success">Sort by Birthday (after 2000)</a>
    <a href="{{ route('customers.afterfilterandsort') }}" class="btn btn-success">Filtered by Gender and Birthday (after 2000)</a>
</div>
    <table class='table table-bordered table-striped'>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th>Gender</th>
                <th>Birthday</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data_customer as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->address }}</td>
                <td>{{ $customer->phoneNumber }}</td>
                <td>{{ $customer->gender }}</td>
                <td>{{ $customer->birthday }}</td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'></script>

</body>
</html>
