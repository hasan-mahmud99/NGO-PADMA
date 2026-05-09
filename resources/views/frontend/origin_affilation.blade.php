@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ url('/') }}">Home</a></li>
        <li>About us</li>
      </ol>
      <h2>Origin and Legal Affiliation</h2>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Legal Affiliation Section ======= -->
  <section id="contact" class="bg-light py-5">
    <div class="container" data-aos="fade-up">

      <div class="text-center mb-5">
        <h2 class="fw-bold">Origin and Legal Affiliation</h2>
        <p class="text-secondary mb-0">
            PADMA works in Bangladesh with the required registrations and affiliations with relevant authorities.
        </p>
      </div>

      <div class="row justify-content-center g-4">
        @forelse ($affilation as $key => $data)
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm h-100 text-center p-4" style="border-top:4px solid #14b8a6 !important;">
            <div class="mb-3">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width:64px;height:64px;background:rgba(20,184,166,.12);">
                <i class="fa-solid fa-file-pdf fs-2" style="color:#0f766e;"></i>
              </span>
            </div>
            <h5 class="fw-bold mb-3" style="line-height:1.45;">{{ $data->name }}</h5>
            <a href="{{ asset('images/legal_affilation/'.$data->file) }}"
               target="blank"
               class="btn rounded-pill px-4 fw-semibold"
               style="background:linear-gradient(90deg,#0f766e,#0891b2); color:#fff;">
              <i class="fa-solid fa-eye me-2"></i>View PDF
            </a>
          </div>
        </div>
        @empty
        <div class="col-12 text-center">
          <p class="text-muted mb-0">No certificates are currently displayed online.</p>
        </div>
        @endforelse
      </div>

    </div>
  </section>

@endsection
