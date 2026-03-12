@extends('main')

@section('content')

  <!-- Breadcrumbs -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}') center/cover no-repeat;">
    <div class="container text-center">
      <ol class="breadcrumb justify-content-center text-uppercase">
        <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
        <li><span class="text-white mx-2">/</span></li>
        <li class="text-warning">Partners & Donors</li>
      </ol>
      <h2 class="text-white fw-bold">Our Partners & Donors</h2>
      <p class="text-light">Organisations that trust and support our mission.</p>
    </div>
  </section>

  <!-- Partners Logo Grid -->
  <section class="py-5 bg-white">
    <div class="container" data-aos="fade-up">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Trusted Partners of PADMA</h2>
        <p class="text-secondary">We are grateful for the support of our partners and donors who make our work possible.</p>
      </div>

      <div class="row justify-content-center g-4">
        @forelse($partners as $partner)
        <div class="col-6 col-md-3 col-lg-2 d-flex align-items-center justify-content-center">
          <div class="partner-logo-card text-center p-3 border rounded h-100 w-100 d-flex flex-column align-items-center justify-content-center">
            @if($partner->image)
            <img src="{{ asset('images/partner/'.$partner->image) }}"
                 alt="{{ $partner->name }}"
                 class="img-fluid mb-2"
                 style="max-height:80px;max-width:140px;object-fit:contain;filter:grayscale(30%);transition:filter .3s;"
                 onmouseover="this.style.filter='none'" onmouseout="this.style.filter='grayscale(30%)'">
            @else
            <div class="mb-2 d-flex align-items-center justify-content-center rounded-circle bg-light"
                 style="width:70px;height:70px;">
              <i class="fas fa-building text-secondary" style="font-size:1.8rem;"></i>
            </div>
            @endif
            <p class="mb-0 small fw-semibold text-secondary">{{ $partner->name }}</p>
          </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">No partners listed yet.</div>
        @endforelse
      </div>
    </div>
  </section>

  <style>
    .partner-logo-card {
      transition: box-shadow .2s, transform .2s;
      min-height: 130px;
    }
    .partner-logo-card:hover {
      box-shadow: 0 6px 24px rgba(0,0,0,.12) !important;
      transform: translateY(-3px);
    }
  </style>

@endsection
