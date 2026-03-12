@extends('layouts.admin')

@section('content')
<style>
    .project-summary-card {
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .08);
        background: #fff;
    }
    .project-mini-card {
        border: 1px solid #e7ebf0;
        border-radius: 12px;
        box-shadow: 0 6px 14px rgba(15, 23, 42, .08);
        background: #fff;
    }
    .project-mini-inner {
        border: 1px solid #edf2f7;
        border-radius: 8px;
        padding: 18px;
    }
    .option-trigger {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        background: #2563eb;
        color: #fff;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .option-trigger i {
        font-size: 18px;
        line-height: 1;
    }
</style>

<div class="row">
    <div class="col-md-12 mx-auto">
        <h6 class="mb-0 text-uppercase">All Impact Metrics</h6>
        <hr/>
        <div class="card project-summary-card">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Impact Metrics List</h6>
                    <a href="{{ route('impact.add') }}" class="btn btn-primary btn-sm">
                        <i class="bx bx-plus"></i> Add New Impact
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session()->get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <div class="row g-4">
                    @forelse ($data as $item)
                    <div class="col-md-4">
                        <div class="project-mini-card p-3 h-100">
                            <div class="project-mini-inner h-100 d-flex flex-column justify-content-between bg-white">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center justify-content-center rounded bg-light" style="width:60px;height:60px;">
                                        @if($item->icon)
                                            <i class="{{ $item->icon }}" style="font-size: 28px; color: #0d6efd;"></i>
                                        @else
                                            <span class="badge bg-secondary">No Icon</span>
                                        @endif
                                    </div>
                                    <div class="ms-3">
                                        <h4 class="mb-0" style="font-size:1.6rem;line-height:1.2;font-weight:700;color:#1f2937;">{{ $item->title }}</h4>
                                        <div class="mt-1">
                                            <span class="badge bg-primary" style="font-size: 14px;">{{ $item->metric_value }}</span>
                                            <small class="text-muted">{{ $item->metric_unit }}</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <small class="text-muted">Order: {{ $item->order }}</small>
                                    </div>
                                    <div class="dropdown d-inline-block">
                                        <button class="option-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Options">
                                            <i class='bx bx-dots-vertical-rounded'></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('impact.edit',$item->id) }}" title="Edit">
                                                    <i class="bx bx-edit me-1 text-primary"></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="{{ route('impact.delete',$item->id) }}" 
                                                   onclick="return confirm('Are you sure you want to delete this impact metric?')" title="Delete">
                                                    <i class="bx bx-trash-alt me-1"></i> Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bx bx-folder-open" style="font-size: 48px; color: #ccc;"></i>
                        <p class="text-muted mt-2">No impact metrics found. <a href="{{ route('impact.add') }}">Add one now</a></p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
