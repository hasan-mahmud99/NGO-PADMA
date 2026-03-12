@extends('main')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ url('/') }}">Home</a></li>
        <li>Programs</li>
      </ol>
      <h2>Featured Programs</h2>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  {{-- Featured Program Single View --}}
  <section class="py-5 bg-light">
    <div class="container" data-aos="fade-up">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="row g-0">
                    <!-- Image Sidebar -->
                    <div class="col-lg-5">
                        <div class="position-sticky" style="top: 20px;">
                            @if($program->image)
                                <img src="{{ asset('images/programs/'.$program->image) }}" 
                                     alt="{{ $program->title }}" 
                                     class="img-fluid w-100 rounded-start"
                                     style="height: 100%; min-height: 400px; object-fit: cover;">
                            @else
                                <img src="https://images.pexels.com/photos/1371360/pexels-photo-1371360.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940" 
                                     alt="Program Image" 
                                     class="img-fluid w-100 rounded-start"
                                     style="height: 100%; min-height: 400px; object-fit: cover;">
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="col-lg-7">
                        <div class="p-4 p-lg-5">
                            <!-- Header -->
                            <div class="mb-4 pb-3 border-bottom">
                                <h1 class="fw-bold mb-3" style="color: #14b8a6; line-height: 1.3;">{{ $program->title }}</h1>
                                
                                @if($program->status)
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <span class="badge {{ $program->status == 'active' ? 'bg-success' : 'bg-secondary' }} px-3 py-2 fs-6">
                                        <i class="fas fa-circle fa-xs me-2"></i>{{ ucfirst($program->status) }}
                                    </span>
                                    @if($program->start_date)
                                    <span class="text-muted">
                                        <i class="far fa-calendar-alt me-2"></i>Started: {{ \Carbon\Carbon::parse($program->start_date)->format('F Y') }}
                                    </span>
                                    @endif
                                </div>
                                @endif
                            </div>

                            <!-- Description -->
                            <div class="program-content">
                                <h5 class="fw-bold mb-3">About This Program</h5>
                                <div class="text-secondary" style="text-align: justify; line-height: 1.8; font-size: 1.05rem;">
                                    {!! nl2br(e($program->description)) !!}
                                </div>
                            </div>

                            @if(!empty($projects) && count($projects) > 0)
                            <div class="mt-5 pt-4 border-top">
                                <h5 class="fw-bold mb-3">Projects Under This Program</h5>
                                <div class="row row-cols-1 row-cols-md-2 g-4">
                                    @foreach($projects as $proj)
                                    <div class="col">
                                        <div class="card h-100 border-0 shadow-sm">
                                            <div class="position-relative overflow-hidden">
                                                <img src="{{ asset('images/project/'.$proj->image) }}" class="card-img-top" alt="{{ $proj->title }}" style="height: 200px; object-fit: cover;">
                                            </div>
                                            <div class="card-body p-4 d-flex flex-column">
                                                <h6 class="card-title fw-bold mb-3">
                                                    <a href="{{ route('ongoing.project.view', $proj->id) }}" class="text-dark text-decoration-none">
                                                        {{ \Illuminate\Support\Str::limit($proj->title, 60, '...') }}
                                                    </a>
                                                </h6>
                                                <p class="card-text text-secondary mb-0">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($proj->description), 110, '...') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <!-- Back Button -->
                            <div class="mt-5 pt-4 border-top">
                                <a href="{{ route('programs.all') }}" class="btn btn-outline-primary rounded-pill px-4 py-2">
                                    <i class="fa fa-angle-left me-2"></i>Back to All Programs
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>
  {{-- End of Featured Program Single View --}}


@endsection
