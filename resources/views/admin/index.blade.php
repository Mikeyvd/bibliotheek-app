<!-- resources/views/admin/index.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Admin Panel</h1>

    <!-- Users Table -->
    <h2>Users</h2>
    <table class="table">
        <!-- Table headers -->
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phonenumber</th>
                <th>Role</th>
                <th>Edit</th>
                <th>Delete</th>
                <!-- Add more columns as needed -->
            </tr>
        </thead>
        <!-- Table body -->
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->first_name }}</td>
                <td>{{ $user->last_name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phonenumber }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <!-- Edit Button -->
                    <a href="{{ route('admin.edit', $user->id) }}" class="btn btn-primary">Edit</a>
                </td>
                <td>
                    <!-- Delete Button -->
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Loans Table -->
    <h2>Loans</h2>
    <table class="table">
        <!-- Table headers -->
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Book</th>
                <th>Reservation date (only if its reserved)</th>
                <th>Loan Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <!-- Add more columns as needed -->
            </tr>
        </thead>
        <!-- Table body -->
        <tbody>
            @foreach ($loans as $loan)
            <tr>
                <td>{{ $loan->id }}</td>
                <td>{{ $loan->user->first_name }}</td> <!-- Assuming 'name' is the user's display name -->
                <td>{{ $loan->book->title }}</td> <!-- Assuming 'title' is the book's title -->
                <td>{{ $loan->reservation_date}}</td>
                <td>{{ $loan->loan_date }}</td>
                <td>{{ $loan->return_date }}</td>
                <td>{{ $loan->status }}</td>
                <!-- Add more columns as needed -->
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection