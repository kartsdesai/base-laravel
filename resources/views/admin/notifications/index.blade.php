@extends('layouts.admin')

@section('title', 'Notifications')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Notifications</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="page-title">
        <h1><i class="bi bi-bell"></i> Notification Management</h1>
        <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Create Notification
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search notifications..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="info" {{ request('type') === 'info' ? 'selected' : '' }}>Info</option>
                        <option value="warning" {{ request('type') === 'warning' ? 'selected' : '' }}>Warning</option>
                        <option value="error" {{ request('type') === 'error' ? 'selected' : '' }}>Error</option>
                        <option value="success" {{ request('type') === 'success' ? 'selected' : '' }}>Success</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Published</th>
                            <th>Expires</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notifications as $notification)
                            <tr>
                                <td><strong>{{ $notification->title }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ match($notification->type) {
                                        'info' => 'info',
                                        'warning' => 'warning',
                                        'error' => 'danger',
                                        'success' => 'success',
                                    } }}">
                                        {{ ucfirst($notification->type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $notification->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($notification->status) }}
                                    </span>
                                </td>
                                <td>{{ $notification->published_at ? format_datetime($notification->published_at, 'd M Y') : 'Not published' }}</td>
                                <td>{{ $notification->expires_at ? format_datetime($notification->expires_at, 'd M Y') : 'Never' }}</td>
                                <td>
                                    <a href="{{ route('admin.notifications.edit', $notification) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No notifications found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($notifications->hasPages())
                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
