@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/slider/slider-1.jpg') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">About Us</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">About PADMA</h2>
      <p class="text-light">A legacy of service, a future of hope.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Contact Section ======= -->
  <section id="about" class="contact bg-light py-5">
    <div class="container bg-white shadow rounded p-5" data-aos="fade-up">

      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
             <img src="{{ asset('img/about-padma.jpg') }}" onerror="this.src='{{ asset('img/slider/slider-1.jpg') }}'" class="img-fluid rounded shadow" alt="About PADMA">
        </div>
        <div class="col-lg-6">
            <h6 class="text-uppercase text-danger fw-bold mb-2">Our Story</h6>
            <h2 class="fw-bold mb-4">Empowering Communities Since 1998</h2>
            <p class="lead text-secondary" style="text-align:justify;">
                {{ $about_us->description }}
            </p>
            <a href="{{ route('vision.mission') }}" class="btn btn-primary mt-3">Read Our Mission</a>
        </div>
      </div>

    </div>
  </section><!-- End Contact Section -->

@endsection
