@extends('finalstemplate.main')
@section('title', 'Users')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('myusers.adduser') }}" class="btn btn-dark">Add user</a>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name or email...">
        </div>
        <div class="col-md-4">
            <select name="status_id" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                        {{ $status->name ?? $status->display_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle mb-0 bg-white">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Posts</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    @php
                        $statusName = $user->status->name ?? $user->status->display_name ?? 'No status';
                        $badgeClass = match (strtolower($statusName)) {
                            'active' => 'bg-success',
                            'inactive' => 'bg-secondary',
                            default => 'bg-light text-dark border',
                        };
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $badgeClass }}">{{ $statusName }}</span></td>
                        <td>{{ $user->blogs_count }} {{ Str::plural('post', $user->blogs_count) }}</td>
                        <td class="text-end">
                            <a href="{{ route('myusers.edituser', $user->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmModal"
                                data-action="{{ route('users.destroy', $user->id) }}"
                                data-method="DELETE"
                                data-title="Delete user?"
                                data-message="Are you sure you want to delete {{ $user->first_name }} {{ $user->last_name }}? This user will be moved to Trash and can be restored later.">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>

<x-delete />
@endsection