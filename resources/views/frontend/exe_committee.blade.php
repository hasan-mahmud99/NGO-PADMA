@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">About Us</li>
        </ol>
      </div>
       <h2 class="text-white fw-bold">Executive Committee</h2>
       <p class="text-light">Guiding our strategic vision and governance.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Executive Committee Section ======= -->
  <section id="committee" class="committee py-5 bg-light">
    <div class="container" data-aos="fade-up">

      <div class="section-title mb-5">
        <h2>Governance Structure</h2>
        <p class="text-secondary">
            PADMA is governed through an executive committee and supporting committees that provide strategic guidance, oversight, and accountability.
        </p>
         <div class="mt-4">
            <a href="{{ asset('frontend/file/AFAD_Organogram.pdf') }}" target="_blank" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fas fa-file-pdf me-2"></i>Download Organizational Structure</a>
        </div>
      </div>

      @if(isset($committee) && count($committee) > 0)
      <div class="row g-4 justify-content-center" data-aos="fade-up" data-aos-delay="200">
        @foreach($committee as $member)
        <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
             <div class="card border-0 shadow-sm w-100 text-center team-card hover-lift">
                 <div class="card-img-top overflow-hidden position-relative">
                     @if($member->photo)
                    <img src="{{ asset('images/executive_committee/'.$member->photo) }}" class="img-fluid w-100" alt="{{ $member->name }}" style="height: 300px; object-fit: cover;">
                    @else
                    <img src="{{ asset('img/testimonial.jpg') }}" class="img-fluid w-100" alt="{{ $member->name }}">
                    @endif
                 </div>
                
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">{{ $member->name }}</h5>
                    <span class="text-primary small d-block mb-3 text-uppercase fw-semibold">{{ $member->designation ?? 'Committee Member' }}</span>
                   @if($member->educational_qualification)
                  <p class="mb-1 small text-muted"><strong>Qualification:</strong> {{ $member->educational_qualification }}</p>
                   @endif
                   @if($member->occupation)
                  <p class="mb-2 small text-muted"><strong>Occupation:</strong> {{ $member->occupation }}</p>
                   @endif
                     @if($member->bio)
                    <p class="card-text text-muted small">{{ Str::limit($member->bio, 100) }}</p>
                     @endif
                </div>
            </div>
        </div>
        @endforeach
      </div>
      @else
        <div class="text-center py-5">
             <p class="text-muted fs-5">Executive committee information coming soon.</p>
        </div>
      @endif

    </div>
  </section>
@endsection
