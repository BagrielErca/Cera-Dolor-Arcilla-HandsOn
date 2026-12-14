@extends('template2.main')
@section('title', 'User Page')
@section('content')
<div class="container">
<div class="row align-items-end">
    <div class="col-md-10 mb-3">
        <h1>USERS</h1>
    </div>
    <div class="col-md-2 mb-3">
        <a href="{{ route('add') }}" class="btn btn-primary"
           style="background-color: black; border-color: green;">Add User</a>
    </div>
</div>
 
<hr>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="GET" action="{{ url('/website') }}">
    <div class="row align-items-end">
        <div class="col-md-6 mb-3">
            <input type="text" style="color:black" class="form-control" name="search"
                   placeholder="Search by Name or Email" value="{{ request('search') }}">
        </div>

        <div class="col-md-2 mb-3">
            <select name="status" class="form-select" style="color:black">
                <option value="">All Status</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="col-md-2 mb-3">
            <button type="submit" class="btn btn-primary"
                    style="background-color: black; border-color: green;">Filter</button>
        </div>

        <div class="col-md-2 mb-3">
            @if (request()->hasAny(['search', 'status']))
                <a href="{{ url('/website') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </div>
</form>

<hr style="border: none; height: 1px; background-color: black;">

<table class="table">
    <thead>
        <tr>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Status</th>
            <th scope="col">Blogs</th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @if ((int) $user->status === 1)
                        <span class="badge rounded-pill bg-success">Active</span>
                    @elseif ((int) $user->status === 2)
                        <span class="badge rounded-pill bg-secondary">Inactive</span>
                    @else
                        <span class="badge rounded-pill bg-light text-dark">No status</span>
                    @endif
                </td>
                <td>{{ $user->blog_count }} {{ $user->blog_count === 1 ? 'post' : 'posts' }}</td>
                <td>
                    <a href="{{ route('website.edit', $user->user_id) }}">Edit</a>
                    |
                    <x-delete-confirmation
                        id="delete-user-{{ $user->user_id }}"
                        :action="route('website.destroy', $user->user_id)"
                        title="Delete User"
                        :message="'User ('.$user->name.') will be moved to Trash. Continue?'"
                    />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No users found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $users->links() }}
</div>
</div>
@endsection
