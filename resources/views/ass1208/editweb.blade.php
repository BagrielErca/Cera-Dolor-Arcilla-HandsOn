@extends('template2.main')
@section('title', 'User Page')
@section('content')
  
<div class="container">
@php
    $isEdit = isset($user) && $user;
@endphp

<h1>{{ $isEdit ? 'Edit user' : 'Add user' }}</h1>

<form method="POST" action="{{ $isEdit ? route('website.update', $user->user_id) : route('web.submit') }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row align-items-end">
        <div class="col-md-5 mb-3">
            <label for="name" class="form-label">Name</label>
            <input
                type="text"
                style="color:black"
                class="form-control @error('name') is-invalid border-danger @enderror"
                id="name"
                name="name"
                value="{{ old('name', $isEdit ? $user->name : '') }}"
                placeholder="John Doe"
            >
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-5 mb-3">
            <label for="email" class="form-label">Email address</label>
            <input
                type="email"
                style="color:black"
                class="form-control @error('email') is-invalid border-danger @enderror"
                id="email"
                name="email"
                value="{{ old('email', $isEdit ? $user->email : '') }}"
                placeholder="name@example.com"
                maxlength="45"
                required
            >
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-5 mb-3">
            <label for="status" class="form-label">Status</label>
            <select
                id="status"
                name="status"
                style="color:black"
                class="form-select @error('status') is-invalid border-danger @enderror"
                required
            >
                <option value="" disabled @selected(old('status', $isEdit ? $user->status : '') === '')>Choose a status</option>
                @foreach ($statuses as $status)
                    <option
                        value="{{ $status->id }}"
                        @selected((string) old('status', $isEdit ? $user->status : '') === (string) $status->id)
                    >
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3 d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary" style="background-color: black; border-color: green;">
                {{ $isEdit ? 'Save changes' : 'Save user' }}
            </button>
            <a href="{{ route('website.index') }}" class="btn btn-link text-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>

@endsection
