@extends('layouts.admin')

@section('content')
<style>
    .volunteer-card {
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .08);
        background: #fff;
        transition: transform 0.2s;
    }
    .volunteer-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .12);
    }
    .position-card {
        border: 1px solid #e7ebf0;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
        background: #fff;
        transition: all 0.3s;
    }
    .position-card:hover {
        box-shadow: 0 6px 18px rgba(15, 23, 42, .1);
    }
    .option-trigger {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        background: #14b8a6;
        color: #fff;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .option-trigger:hover {
        background: #0f9688;
    }
</style>

<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 text-uppercase">Volunteer Positions</h6>
            <a href="{{ route('volunteers.add') }}" class="btn btn-primary">
                <i class='bx bx-plus'></i> Add New Position
            </a>
        </div>
        <hr/>
        <div class="card volunteer-card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif
                @if (session()->has('update'))
                    <div class="alert alert-info">{{ session()->get('update') }}</div>
                @endif
                
                @if($data->count() > 0)
                <div class="row g-4">
                    @foreach ($data as $item)
                    <div class="col-md-6">
                        <div class="position-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold mb-2" style="color: #14b8a6;">{{ $item->position_name }}</h5>
                                    <span class="badge {{ $item->status == 'open' ? 'bg-success' : 'bg-secondary' }}">
                                        <i class='bx bx-{{ $item->status == "open" ? "check-circle" : "x-circle" }}'></i>
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                                <div class="dropdown">
                                    <button class="option-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class='bx bx-dots-vertical-rounded'></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('volunteers.edit',$item->id) }}">
                                                <i class='bx bx-edit-alt me-1 text-primary'></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="{{ route('volunteers.delete',$item->id) }}" onclick="return confirm('Delete this position and all applications?')">
                                                <i class='bx bx-trash me-1'></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <p class="text-muted mb-3" style="line-height: 1.6;">
                                {{ Str::limit($item->description, 120) }}
                            </p>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class='bx bx-user me-1'></i>
                                        <strong>{{ $item->applications_count ?? 0 }}</strong> Total Applications
                                    </small>
                                    @if($item->pending_count > 0)
                                    <span class="badge bg-warning text-dark ms-2">
                                        {{ $item->pending_count }} Pending
                                    </span>
                                    @endif
                                </div>
                                <a href="{{ route('volunteers.applications', $item->id) }}" class="btn btn-sm btn-primary">
                                    <i class='bx bx-list-ul me-1'></i>View Applications
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class='bx bx-briefcase' style="font-size: 64px; color: #ccc;"></i>
                    <p class="text-muted mt-3">No volunteer positions posted yet.</p>
                    <a href="{{ route('volunteers.add') }}" class="btn btn-primary">Post Your First Position</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
