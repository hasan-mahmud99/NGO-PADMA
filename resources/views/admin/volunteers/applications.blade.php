@extends('layouts.admin')

@section('content')
<style>
    .app-actions {
        display: inline-flex;
        gap: 6px;
        align-items: center;
        justify-content: center;
    }
    .app-actions .btn {
        min-width: 36px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 0;
    }
    .app-actions .btn i {
        font-size: 18px;
        line-height: 1;
    }
    .app-actions .btn-warning {
        color: #1f2937 !important;
        background-color: #facc15;
    }
    .app-actions .btn-success,
    .app-actions .btn-danger {
        color: #ffffff !important;
    }
</style>
<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="mb-0 text-uppercase">Applications for: {{ $position->position_name }}</h6>
                <small class="text-muted">
                    <span class="badge {{ $position->status == 'open' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($position->status) }}
                    </span>
                </small>
            </div>
            <a href="{{ route('volunteers.index') }}" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Back to Positions
            </a>
        </div>
        <hr/>

        <!-- Position Description Card -->
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Position Description</h6>
                <p class="text-muted mb-0">{{ $position->description }}</p>
            </div>
        </div>

        <!-- Applications -->
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif
                
                @if($position->applications->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Applicant Name</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Applied On</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($position->applications as $app)
                            <tr>
                                <td>{{ $app->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center justify-content-center bg-light rounded-circle me-2" style="width:40px;height:40px;">
                                            <i class='bx bx-user text-primary' style="font-size:20px;"></i>
                                        </div>
                                        <strong>{{ $app->applicant_name }}</strong>
                                    </div>
                                </td>
                                <td><i class='bx bx-phone me-1'></i>{{ $app->phone }}</td>
                                <td>{{ Str::limit($app->address, 40) }}</td>
                                <td>{{ $app->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if($app->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($app->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="app-actions" role="group" aria-label="Application actions">
                                        @if($app->status == 'pending')
                                            <a href="{{ route('volunteers.applications.approve', $app->id) }}" 
                                               class="btn btn-sm btn-success" 
                                               onclick="return confirm('Approve this application?')"
                                               title="Approve">
                                                <i class='bx bx-check'></i>
                                            </a>
                                            <a href="{{ route('volunteers.applications.reject', $app->id) }}" 
                                               class="btn btn-sm btn-warning" 
                                               onclick="return confirm('Reject this application?')"
                                               title="Reject">
                                                <i class='bx bx-x'></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('volunteers.applications.delete', $app->id) }}" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Delete this application permanently?')"
                                           title="Delete">
                                            <i class='bx bx-trash'></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Statistics -->
                <div class="mt-4 p-3 bg-light rounded">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h4 class="fw-bold text-primary">{{ $position->applications->count() }}</h4>
                            <small class="text-muted">Total Applications</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="fw-bold text-warning">{{ $position->applications->where('status', 'pending')->count() }}</h4>
                            <small class="text-muted">Pending</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="fw-bold text-success">{{ $position->applications->where('status', 'approved')->count() }}</h4>
                            <small class="text-muted">Approved</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="fw-bold text-danger">{{ $position->applications->where('status', 'rejected')->count() }}</h4>
                            <small class="text-muted">Rejected</small>
                        </div>
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <i class='bx bx-user-x' style="font-size: 64px; color: #ccc;"></i>
                    <p class="text-muted mt-3">No applications received yet for this position.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
