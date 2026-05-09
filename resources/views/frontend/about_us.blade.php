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

  <!-- ======= About Content ======= -->
  <section id="about" class="bg-light py-5">
    <div class="container" data-aos="fade-up">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="bg-white shadow-sm rounded-4 p-4 p-lg-5 border-top" style="border-color:#ef233c !important; border-top-width:5px !important;">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
              <h6 class="text-uppercase fw-bold mb-2 mb-lg-0" style="color:#ef233c; letter-spacing:.08em;">Background</h6>
              <a href="{{ route('about.objectives') }}" class="btn btn-outline-dark rounded-pill px-4">Read Objectives</a>
            </div>
            <h2 class="fw-bold mb-4">About PADMA</h2>
            <p class="lead text-secondary mb-0" style="text-align:justify; line-height:1.9;">
                {!! $about_us->description !!}
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection
