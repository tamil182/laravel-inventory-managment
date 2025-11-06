@extends('layouts.master')

@section('title', 'View Message')

@section('content')
<div class="container py-5">
    <h2>Message Details</h2>

    @if ($message)
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td>{{ $message->id }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $message->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $message->email }}</td>
            </tr>
            <tr>
                <th>Subject</th>
                <td>{{ $message->subject ?? 'No Subject' }}</td>
            </tr>
            <tr>
                <th>Message</th>
                <td>{{ $message->message }}</td>
            </tr>
            <tr>
                <th>Visible To</th>
                <td>{{ $message->visible_to ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Seen</th>
                <td>{{ $message->seen ? 'Yes' : 'No' }}</td>
            </tr>
        </table>

        <a href="{{ route('admin.contact.messages') }}" class="btn btn-secondary">Back</a>
    @else
        <p>No data found.</p>
    @endif
</div>
@endsection
