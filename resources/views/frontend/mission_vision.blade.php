@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/mission.jpg') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">About Us</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Mission, Vision & Values</h2>
      <p class="text-light">Guiding principles that drive our impact.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Content Section ======= -->
  <section id="mission-vision" class="contact bg-light py-5">
    <div class="container" data-aos="fade-up">
        
        <!-- Intro Section -->
        <div class="row align-items-center mb-5 bg-white shadow rounded overflow-hidden">
             <div class="col-lg-6 p-0">
                 <img src="{{ asset('img/mission.jpg') }}" class="img-fluid" alt="Mission" style="width:100%; height:400px; object-fit:cover;">
             </div>
             <div class="col-lg-6 p-5">
                 <h6 class="text-uppercase text-danger fw-bold mb-2">Who We Are</h6>
                 <h2 class="fw-bold mb-3">Driven by Purpose, United by Values</h2>
                 <p class="text-secondary lead">
                     At PADMA, everything we do is rooted in our core mission to serve vulnerable communities. Our vision guides our long-term goals, while our values define how we work every single day.
                 </p>
             </div>
        </div>

        <div class="row g-4 d-flex align-items-stretch">
            <!-- Mission Card -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-effect text-center p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="fa-stack fa-2x">
                              <i class="fas fa-circle fa-stack-2x text-danger opacity-25"></i>
                              <i class="fas fa-bullseye fa-stack-1x text-danger"></i>
                            </span>
                        </div>
                        <h3 class="card-title fw-bold mb-3">Our <span class="text-danger">Mission</span></h3>
                         <p class="card-text text-muted" style="text-align: justify;">
                            {!! $mission_vision->mission ?? 'To empower communities through sustainable development, education, and disaster resilience.' !!}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Vision Card -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-effect text-center p-4">
                     <div class="card-body">
                        <div class="mb-3">
                            <span class="fa-stack fa-2x">
                              <i class="fas fa-circle fa-stack-2x text-info opacity-25"></i>
                              <i class="fas fa-eye fa-stack-1x text-info"></i>
                            </span>
                        </div>
                        <h3 class="card-title fw-bold mb-3">Our <span class="text-info">Vision</span></h3>
                        <p class="card-text text-muted" style="text-align: justify;">
                                {!! $mission_vision->vision ?? 'A resilient society where every individual has equal opportunity and lives with dignity.' !!}
                        </p>
                    </div>
                </div>
            </div>

             <!-- Values Card -->
             <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-effect text-center p-4">
                     <div class="card-body">
                        <div class="mb-3">
                           <span class="fa-stack fa-2x">
                              <i class="fas fa-circle fa-stack-2x text-success opacity-25"></i>
                              <i class="fas fa-gem fa-stack-1x text-success"></i>
                            </span>
                        </div>
                        <h3 class="card-title fw-bold mb-3">Our <span class="text-success">Values</span></h3>
                        @php
                            $valuesText = $mission_vision->values ?? '';
                            $hasHtmlValues = $valuesText && $valuesText !== strip_tags($valuesText);
                        @endphp
                        @if($hasHtmlValues)
                            <div class="text-muted text-start" style="text-align: justify;">
                                {!! $valuesText !!}
                            </div>
                        @else
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @if(isset($mission_vision->values))
                                @foreach(array_filter(preg_split('/[\r\n,]+/', $mission_vision->values)) as $value)
                                    <span class="badge bg-light text-dark border border-success rounded-pill px-3 py-2">{{ trim($value) }}</span>
                                @endforeach
                            @else
                                <span class="badge bg-light text-dark border border-success rounded-pill px-3 py-2">Integrity</span>
                                <span class="badge bg-light text-dark border border-success rounded-pill px-3 py-2">Compassion</span>
                                <span class="badge bg-light text-dark border border-success rounded-pill px-3 py-2">Innovation</span>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>
  </section>

@endsection
