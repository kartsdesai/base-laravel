@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="page-title">
        <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Users</h6>
                            <h3 class="mb-0">{{ \App\Models\User::count() }}</h3>
                        </div>
                        <i class="bi bi-people" style="font-size: 32px; color: #0d6efd; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Roles</h6>
                            <h3 class="mb-0">{{ \App\Models\Role::count() }}</h3>
                        </div>
                        <i class="bi bi-shield" style="font-size: 32px; color: #198754; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Active Notifications</h6>
                            <h3 class="mb-0">{{ \App\Models\Notification::active()->count() }}</h3>
                        </div>
                        <i class="bi bi-bell" style="font-size: 32px; color: #ffc107; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Email Templates</h6>
                            <h3 class="mb-0">{{ \App\Models\EmailTemplate::count() }}</h3>
                        </div>
                        <i class="bi bi-envelope" style="font-size: 32px; color: #dc3545; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Welcome, {{ auth()->user()->name }}!</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">You are logged in to the admin panel. Use the sidebar navigation to manage users, roles, notifications, and email templates.</p>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> Built with SOLID principles</li>
                <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> Repository pattern for data access</li>
                <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> Service layer for business logic</li>
                <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> Role-based access control</li>
            </ul>
        </div>
    </div>
@endsection
