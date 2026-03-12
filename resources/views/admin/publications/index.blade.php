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
        <h6 class="mb-0 text-uppercase">All Publications</h6>
        <hr/>
        <div class="card project-summary-card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                <div class="mb-3">
                    <a href="{{ route('publications.add') }}" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Add New Publication
                    </a>
                </div>

                <div class="row g-4">
                    @forelse ($publications as $publication)
                    <div class="col-md-4">
                        <div class="project-mini-card p-3 h-100">
                            <div class="project-mini-inner h-100 d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center">
                                    @if ($publication->thumbnail)
                                        <img src="{{ asset('images/publications/thumbnails/'.$publication->thumbnail) }}" alt="{{ $publication->title }}" width="60" style="border-radius:4px;object-fit:cover;">
                                    @else
                                        <div style="width:60px;height:60px;background:#f3f4f6;border-radius:4px;display:flex;align-items:center;justify-content:center;">
                                            <i class='bx bx-book-alt' style="font-size:24px;color:#9ca3af;"></i>
                                        </div>
                                    @endif
                                    <h4 class="mb-0 ms-2" style="font-size:1.6rem;line-height:1.2;font-weight:700;color:#1f2937;">{{ Str::limit($publication->title, 40) }}</h4>
                                </div>

                                <div class="mt-3">
                                    <p class="mb-0 text-muted">{{ Str::limit($publication->description, 60, '...') }}</p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        @if ($publication->pdf_file)
                                            <a href="{{ asset('images/publications/pdfs/'.$publication->pdf_file) }}" target="_blank" class="text-primary" style="font-size:0.9rem;">
                                                <i class="bx bx-download"></i> PDF
                                            </a>
                                        @endif
                                    </div>
                                    <div class="dropdown d-inline-block">
                                        <button class="option-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Options">
                                            <i class='bx bx-dots-vertical-rounded'></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('publications.edit', $publication->id) }}">
                                                    <i class='bx bx-edit-alt me-1 text-primary'></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="{{ route('publications.delete', $publication->id) }}" onclick="return confirm('Are you sure you want to delete this publication?')">
                                                    <i class='bx bx-trash me-1'></i> Delete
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
                        <i class='bx bx-book-open text-muted' style="font-size: 48px;"></i>
                        <p class="mt-2 text-muted">No publications found.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection