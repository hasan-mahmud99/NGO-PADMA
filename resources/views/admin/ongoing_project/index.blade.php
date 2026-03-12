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
        @php
            $projects = $project;
        @endphp
        <h6 class="mb-0 text-uppercase">All Project</h6>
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
                    @foreach ($projects as $item)
                    <div class="col-md-4">
                        <div class="project-mini-card p-3 h-100">
                            <div class="project-mini-inner h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('images/project/'.$item->image) }}" alt="" width="74" height="36" style="border-radius:4px;object-fit:cover;">
                                        <h4 class="mb-0 ms-2" style="font-size:2rem;line-height:1.1;font-weight:700;color:#1f2937;">{{ $item->title }}</h4>
                                    </div>
                                    
                                    @php
                                        $imageCount = 1; // Main image
                                        if($item->images) {
                                            $additionalImages = json_decode($item->images, true);
                                            if(is_array($additionalImages)) {
                                                $imageCount += count($additionalImages);
                                            }
                                        }
                                    @endphp
                                    
                                    <div class="mt-2">
                                        <span class="badge bg-info">
                                            <i class='bx bx-images'></i> {{ $imageCount }} {{ $imageCount == 1 ? 'Image' : 'Images' }}
                                        </span>
                                        @if(!empty($item->program_title))
                                            <span class="badge bg-success ms-2">
                                                <i class='bx bx-layer'></i> {{ $item->program_title }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <p class="mb-0" style="font-size:1.4rem;color:#5f6773;">{{ Str::limit($item->description,24,"...") }}</p>
                                    <div class="dropdown d-inline-block">
                                        <button class="option-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Options">
                                            <i class='bx bx-edit'></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('project.edit',$item->id) }}">
                                                    <i class='bx bx-edit-alt me-1 text-primary'></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="{{ route('project.delete',$item->id) }}">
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
