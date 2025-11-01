@extends('layouts.app')



@section('content')

    {{-- Show session value name --}}
    <h1>Dashboard</h1>
    <h3>Welcome, {{ session('name', 'Guest') }}</h3>
    <h3>Your Email: {{ session('email', 'No Email Provided') }}</h3>


    <!-- Conditional Display of Contacts -->
    @php
        $contacts = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
        ];
    @endphp
    <h2>Contacts List:</h2>
    @if (count($contacts) > 0)
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Name</th>
                <th>Email</th>
            </tr>
            @foreach ($contacts as $contact)
                <tr>
                    <td>{{ $contact['name'] }}</td>
                    <td>{{ $contact['email'] }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No Contacts Found</p>
    @endif


@endsection
