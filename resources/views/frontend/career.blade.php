@extends('main')

@section('content')

  <!-- Breadcrumbs -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}') center/cover no-repeat;">
    <div class="container text-center">
      <ol class="breadcrumb justify-content-center text-uppercase">
        <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
        <li><span class="text-white mx-2">/</span></li>
        <li class="text-warning">Career</li>
      </ol>
      <h2 class="text-white fw-bold">Career with PADMA</h2>
      <p class="text-light">Join our team and make a difference in the community.</p>
    </div>
  </section>

  <!-- Career Listings -->
  <section class="py-5 bg-light">
    <div class="container" data-aos="fade-up">

      <div class="section-title mb-5 text-center">
        <h2>Current Openings</h2>
        <p class="text-secondary">Download the circular to apply for available positions.</p>
      </div>

      @if($career->isEmpty())
        <div class="text-center py-5">
          <i class="fas fa-briefcase fs-1 text-muted mb-3"></i>
          <p class="text-muted fs-5">No career openings available at the moment. Please check back later.</p>
        </div>
      @else
      <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($career as $data)
        <div class="col">
          <div class="card h-100 border-0 shadow-sm overflow-hidden">

            {{-- Thumbnail --}}
            @if(!empty($data->thumbnail))
              <img src="{{ asset('images/invoked/'.$data->thumbnail) }}"
                   class="card-img-top"
                   alt="{{ $data->name }}"
                   style="height:220px; object-fit:cover;">
            @else
              <div class="d-flex align-items-center justify-content-center"
                   style="height:220px; background:linear-gradient(135deg,#0f4c59,#1a7a8a);">
                <i class="fas fa-briefcase text-white" style="font-size:3.5rem; opacity:0.6;"></i>
              </div>
            @endif

            <div class="card-body p-4 d-flex flex-column">
              <h5 class="card-title fw-bold mb-1">{{ $data->name }}</h5>

              @if($data->created_at)
              <p class="text-muted small mb-3">
                <i class="far fa-calendar-alt me-1"></i>
                Posted: {{ \Carbon\Carbon::parse($data->created_at)->format('d M Y') }}
              </p>
              @endif

              <div class="mt-auto">
                <a href="{{ asset('images/invoked/'.$data->file) }}"
                   target="_blank"
                   class="btn btn-outline-primary rounded-pill px-4 w-100">
                  <i class="fas fa-download me-2"></i>Download Circular
                </a>
              </div>
            </div>

          </div>
        </div>
        @endforeach
      </div>
      @endif

    </div>
  </section>

@endsection
