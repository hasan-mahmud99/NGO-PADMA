@extends('main')

@section('content')

  <!-- Breadcrumbs -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}') center/cover no-repeat;">
    <div class="container text-center">
      <ol class="breadcrumb justify-content-center text-uppercase">
        <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
        <li><span class="text-white mx-2">/</span></li>
        <li class="text-warning">Project Archive</li>
      </ol>
      <h2 class="text-white fw-bold">Project Archive</h2>
      <p class="text-light">Completed projects that have made lasting impact.</p>
    </div>
  </section>

  <!-- Archive Card Grid -->
  <section class="py-5 bg-light">
    <div class="container" data-aos="fade-up">
      <div class="section-title mb-5 text-center">
        <h2>Completed Projects</h2>
        <p class="text-secondary">A record of our past initiatives and achievements.</p>
      </div>

      @if($project->isEmpty())
        <div class="text-center text-muted py-5">No archived projects yet.</div>
      @else
      <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($project as $proj)
        <div class="col">
          <div class="card h-100 border-0 shadow-sm">
            <div class="position-relative overflow-hidden">
              @if($proj->image)
                <img src="{{ asset('images/project/'.$proj->image) }}"
                     class="card-img-top"
                     alt="{{ $proj->name }}"
                     style="height:220px;object-fit:cover;">
              @else
                <div class="d-flex align-items-center justify-content-center bg-secondary"
                     style="height:220px;">
                  <i class="fas fa-folder-open text-white" style="font-size:3rem;"></i>
                </div>
              @endif
              <span class="badge bg-secondary position-absolute top-0 end-0 m-2">Archived</span>
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <h5 class="card-title fw-bold mb-2">
                <a href="{{ route('project.archieve.view', $proj->id) }}" class="text-dark text-decoration-none">{{ $proj->name }}</a>
              </h5>

              @if($proj->description)
              <p class="card-text text-secondary small flex-grow-1">
                {{ Str::limit(strip_tags($proj->description), 110, '...') }}
              </p>
              @else
              <div class="flex-grow-1"></div>
              @endif

              <div class="mt-3 pt-3 border-top d-flex flex-column gap-1">
                @if($proj->partners)
                <span class="small text-muted">
                  <i class="fas fa-handshake me-1 text-primary"></i>
                  <strong>Partner:</strong> {{ $proj->partners }}
                </span>
                @endif

                @if($proj->from_date || $proj->to_date)
                <span class="small text-muted">
                  <i class="far fa-calendar-alt me-1 text-success"></i>
                  {{ $proj->from_date ? \Carbon\Carbon::parse($proj->from_date)->format('M Y') : '?' }}
                  –
                  {{ $proj->to_date ? \Carbon\Carbon::parse($proj->to_date)->format('M Y') : 'Present' }}
                </span>
                @endif
              </div>
            </div>
            <div class="card-footer bg-white border-0 px-4 pb-4">
              <a href="{{ route('project.archieve.view', $proj->id) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                View Details <i class="fas fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      @endif

    </div>
  </section>

@endsection
