@extends('main')

@section('content')

  <style>
    .archive-shell {
      background: radial-gradient(circle at top right, rgba(14, 165, 233, 0.12), transparent 40%), #f8fafc;
    }
    .archive-card {
      border: 1px solid #e2e8f0;
      border-left: 4px solid #ef233c;
      border-radius: 14px;
      background: #ffffff;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .archive-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }
    .archive-icon {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #0ea5e9, #1e7ca0);
      color: #fff;
      flex-shrink: 0;
    }
    .archive-meta-chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      background: #f1f5f9;
      color: #475569;
    }
  </style>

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

  <!-- Archive List -->
  <section class="py-5 archive-shell">
    <div class="container" data-aos="fade-up">
      <div class="section-title mb-5 text-center">
        <h2>Completed Projects</h2>
        <p class="text-secondary">A record of our past initiatives and achievements.</p>
      </div>

      <div class="row g-3 mb-4 justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="bg-white border rounded-4 p-3 text-center h-100 shadow-sm">
            <div class="small text-uppercase text-secondary fw-bold">Total Archived</div>
            <div class="display-6 fw-bold" style="color:#0b2538;">{{ $project->count() }}</div>
          </div>
        </div>
        <div class="col-md-6 col-lg-5">
          <div class="bg-white border rounded-4 p-3 text-center h-100 shadow-sm">
            <div class="small text-uppercase text-secondary fw-bold">Collection Type</div>
            <div class="h5 fw-bold mb-0" style="color:#ef233c;">Project Archive</div>
          </div>
        </div>
      </div>

      @if($project->isEmpty())
        <div class="text-center text-muted py-5">No archived projects yet.</div>
      @else
      <div class="d-flex flex-column gap-3">
        @foreach($project as $proj)
        <div class="archive-card p-4">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-4">
            <div class="d-flex gap-3">
              <span class="archive-icon"><i class="fas fa-folder-check"></i></span>
              <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                  <span class="badge text-uppercase" style="background:#1e293b;">Archived</span>
                @if($proj->from_date || $proj->to_date)
                <span class="archive-meta-chip">
                  <i class="far fa-calendar-alt"></i>
                  {{ $proj->from_date ? \Carbon\Carbon::parse($proj->from_date)->format('M Y') : '?' }}
                  -
                  {{ $proj->to_date ? \Carbon\Carbon::parse($proj->to_date)->format('M Y') : 'Present' }}
                </span>
                @endif
                </div>

                <h5 class="fw-bold mb-2" style="color:#0f172a;">{{ $proj->name }}</h5>

                @if($proj->partners)
                <p class="small mb-2 text-muted"><strong>Partner:</strong> {{ $proj->partners }}</p>
                @endif

                @if($proj->description)
                <p class="text-secondary mb-0" style="line-height:1.7;">{{ Str::limit(strip_tags($proj->description), 220, '...') }}</p>
                @endif
              </div>
            </div>

            <div class="text-md-end">
              <a href="{{ route('project.archieve.view', $proj->id) }}" class="btn btn-sm rounded-pill px-4 mt-1 text-white" style="background:#ef233c; border:1px solid #ef233c;">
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
