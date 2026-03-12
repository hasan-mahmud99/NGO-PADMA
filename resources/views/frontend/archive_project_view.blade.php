@extends('main')

@section('content')

  <!-- Breadcrumbs -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}') center/cover no-repeat;">
    <div class="container text-center">
      <ol class="breadcrumb justify-content-center text-uppercase">
        <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
        <li><span class="text-white mx-2">/</span></li>
        <li><a href="{{ route('project.archieve') }}" class="text-white">Project Archive</a></li>
        <li><span class="text-white mx-2">/</span></li>
        <li class="text-warning">{{ Str::limit($project->name, 30) }}</li>
      </ol>
      <h2 class="text-white fw-bold">Project Archive</h2>
      <p class="text-light">Completed projects that have made lasting impact.</p>
    </div>
  </section>

  <!-- Project Detail -->
  <section class="py-5 bg-light">
    <div class="container" data-aos="fade-up">
      <div class="card border-0 shadow-lg">
        <div class="row g-0">

          <!-- Image -->
          <div class="col-lg-5">
            @if($project->image)
              <img src="{{ asset('images/project/'.$project->image) }}"
                   alt="{{ $project->name }}"
                   class="img-fluid w-100 rounded-start"
                   style="height:100%; min-height:420px; object-fit:cover;">
            @else
              <div class="d-flex align-items-center justify-content-center bg-secondary rounded-start" style="min-height:420px;">
                <i class="fas fa-folder-open text-white" style="font-size:4rem;"></i>
              </div>
            @endif
          </div>

          <!-- Content -->
          <div class="col-lg-7">
            <div class="p-4 p-lg-5">

              <!-- Header -->
              <div class="mb-4 pb-3 border-bottom">
                <span class="badge bg-secondary text-uppercase mb-3">Archived Project</span>
                <h1 class="fw-bold" style="color:#0f4c59; line-height:1.3;">{{ $project->name }}</h1>
              </div>

              <!-- Meta -->
              <div class="d-flex flex-wrap gap-4 text-muted mb-4">
                @if($project->from_date || $project->to_date)
                <div>
                  <i class="far fa-calendar-alt me-2 text-success"></i>
                  <strong>Duration:</strong>
                  {{ $project->from_date ? \Carbon\Carbon::parse($project->from_date)->format('M Y') : '?' }}
                  &ndash;
                  {{ $project->to_date ? \Carbon\Carbon::parse($project->to_date)->format('M Y') : 'Ongoing' }}
                </div>
                @endif
                @if($project->partners)
                <div>
                  <i class="fas fa-handshake me-2 text-primary"></i>
                  <strong>Partner:</strong> {{ $project->partners }}
                </div>
                @endif
              </div>

              <!-- Description -->
              @if($project->description)
              <div class="text-secondary" style="line-height:1.85; text-align:justify; font-size:1.03rem;">
                {!! nl2br(e($project->description)) !!}
              </div>
              @else
              <p class="text-muted fst-italic">No detailed description available for this project.</p>
              @endif

              <!-- Back -->
              <div class="mt-5 pt-4 border-top">
                <a href="{{ route('project.archieve') }}" class="btn btn-outline-secondary rounded-pill px-4">
                  <i class="fa fa-angle-left me-2"></i>Back to Project Archive
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection
