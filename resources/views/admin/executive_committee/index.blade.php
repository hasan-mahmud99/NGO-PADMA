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
        <h6 class="mb-0 text-uppercase">All Executive Committee Members</h6>
        <hr/>
        <div class="card project-summary-card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                @if (session()->has('update'))
                    <div class="alert alert-info">
                        {{ session()->get('update') }}
                    </div>
                @endif
                
                <div class="row g-4">
                    @foreach ($data as $item)
                    <div class="col-md-4">
                        <div class="project-mini-card p-3 h-100">
                            <div class="project-mini-inner h-100 d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('images/executive_committee/'.$item->photo) }}" alt="" width="74" height="74" style="border-radius:50%;object-fit:cover;">
                                    <div class="ms-3">
                                        <h4 class="mb-0" style="font-size:1.8rem;line-height:1.1;font-weight:700;color:#1f2937;">{{ $item->name }}</h4>
                                        <small class="text-muted">{{ $item->designation }}</small>
                                        @if($item->educational_qualification)
                                        <div><small class="text-secondary">{{ $item->educational_qualification }}</small></div>
                                        @endif
                                        @if($item->occupation)
                                        <div><small class="text-secondary">{{ $item->occupation }}</small></div>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <span class="badge bg-light text-dark">Order: {{ $item->order }}</span>
                                    </div>
                                    <div class="dropdown d-inline-block">
                                        <button class="option-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Options">
                                            <i class='bx bx-dots-vertical-rounded'></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('executive.edit',$item->id) }}">
                                                    <i class='bx bx-edit-alt me-1 text-primary'></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="{{ route('executive.delete',$item->id) }}">
                                                    <i class='bx bx-trash me-1'></i> Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
