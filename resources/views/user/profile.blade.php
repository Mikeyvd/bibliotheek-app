@extends('layouts.app')

@section('content')
<div class="container">
    <h1>User Profile</h1>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Personal Information</div>
                <div class="card-body">
                    <table class="table">
                        <div class="row mt-3">
                            <div class="col-md-8">
                                <a href="/users/edit/{{ $user->id }}">Edit Profile</a>
                            </div>
                        </div>
                        <tbody>
                            <tr>
                                <th>First Name</th>
                                <td>{{ $user->first_name }}</td>
                            </tr>
                            <tr>
                                <th>Last Name</th>
                                <td>{{ $user->last_name }}</td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td>{{ $user->phonenumber }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th>Account Created At</th>
                                <td>{{ $user->created_at }}</td>
                            </tr>
                            <tr>
                                <th>Account Updated At</th>
                                <td>{{ $user->updated_at }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card mt-3">
    <div class="card-header">Loans & Reservations</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Loan Date</th>
                    <th>Return Date</th>
                    <th>Reservation Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($user->loans as $loan)
                <tr>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->return_date }}</td>
                    <td>{{ $loan->reservation_date }}</td>
                    <td>
                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#returnModal{{ $loan->id }}">Return/ Cancel</button>

                        <!-- Return modal -->
                        <div class="modal fade" id="returnModal{{ $loan->id }}" tabindex="-1" role="dialog" aria-labelledby="returnModalLabel{{ $loan->id }}" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="returnModalLabel{{ $loan->id }}">Confirm Return</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to return "{{ $loan->book->title }}"?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Return</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
</div>
@endsection