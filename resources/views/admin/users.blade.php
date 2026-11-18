@extends('layouts.account')
@section('title', 'Manage users')
@section('content')
<h1>Manage users</h1>
<p class="muted">Control access to SecureScope. Administrator accounts cannot be deactivated here.</p>
<section class="card table-wrap">
    <table>
        <caption>User accounts</caption>
        <thead><tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td><td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                <td>@if($user->role !== 'admin')
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="is_active" value="{{ $user->is_active ? '0' : '1' }}">
                        <button type="submit" aria-label="{{ $user->is_active ? 'Deactivate' : 'Activate' }} {{ $user->email }}">{{ $user->is_active ? 'Deactivate' : 'Activate' }}</button>
                    </form>
                @else Protected @endif</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <nav class="pagination" aria-label="User list pages">
        @if($users->previousPageUrl())<a href="{{ $users->previousPageUrl() }}">Previous</a>@endif
        <span>Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
        @if($users->nextPageUrl())<a href="{{ $users->nextPageUrl() }}">Next</a>@endif
    </nav>
</section>
@endsection
