@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/slider/slider-1.jpg') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li><a href="{{ route('about.us') }}" class="text-white">About Us</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Objectives</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Objectives of PADMA</h2>
      <p class="text-light">Our guiding goals for community development.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  <!-- ======= Objectives Section ======= -->
  <section id="objectives" class="bg-light py-5">
    <div class="container" data-aos="fade-up">

      <div class="row justify-content-center mb-4">
        <div class="col-lg-8 text-center">
          <h6 class="text-uppercase text-danger fw-bold">What We Aim For</h6>
          <h2 class="fw-bold">Organizational Objectives</h2>
          <p class="text-muted">PADMA is guided by the following core objectives in all its programs and activities.</p>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-9">
          @forelse ($objectives as $index => $obj)
          <div class="d-flex align-items-start mb-4 p-4 bg-white shadow-sm rounded" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
            <div class="flex-shrink-0 me-3">
              <span class="d-flex align-items-center justify-content-center rounded-circle bg-danger text-white fw-bold"
                    style="width:42px; height:42px; font-size:1rem;">
                {{ $loop->iteration }}
              </span>
            </div>
            <div>
              <p class="mb-0 text-secondary" style="font-size:1.05rem; line-height:1.7;">{{ $obj->objective }}</p>
            </div>
          </div>
          @empty
          <div class="alert alert-info text-center">No objectives are currently listed.</div>
          @endforelse
        </div>
      </div>

    </div>
  </section>
  <!-- End Objectives Section -->

@endsection
