@extends('main')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Our Programs</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Featured Programs</h2>
       <p class="text-light">Discover the impactful programs we are running to make a difference.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  <section id="programs" class="programs py-5 bg-light">
    <div class="container" data-aos="fade-up">
      <div class="section-title mb-5">
        <h2>ChangeMakers in Action</h2>
         <p class="text-secondary">Explore our key initiatives designed to empower communities.</p>
      </div>

      <div class="row g-4">
        @if(isset($programs) && count($programs) > 0)
            @foreach($programs as $program)
             <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                <div class="card border-0 shadow-sm h-100 overflow-hidden program-card">
                     <div class="position-relative">
                        @if($program->image)
                            <img src="{{ asset('images/programs/'.$program->image) }}" class="card-img-top" alt="{{ $program->title }}" style="height: 250px; object-fit: cover;">
                        @else
                            <img src="{{ asset('img/default-program.jpg') }}" class="card-img-top" alt="{{ $program->title }}" style="height: 250px; object-fit: cover;">
                        @endif
                         <div class="position-absolute top-0 end-0 m-3">
                             <span class="badge bg-{{ $program->status == 'active' ? 'success' : ($program->status == 'completed' ? 'secondary' : 'info') }} rounded-pill px-3 py-2 shadow-sm text-uppercase" style="font-size: 0.75rem;">{{ ucfirst($program->status) }}</span>
                         </div>
                     </div>
                    
                    <div class="card-body p-4 d-flex flex-col flex-column">
                        <h5 class="card-title fw-bold mb-3"><a href="{{ route('programs.view', $program->id) }}" class="text-dark text-decoration-none hover-primary">{{ $program->title }}</a></h5>
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit(strip_tags($program->description), 120) }}</p>
                        <a href="{{ route('programs.view', $program->id) }}" class="btn btn-outline-primary mt-3 align-self-start rounded-pill px-4 btn-sm">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        @else
             <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                <p class="text-muted fs-5">No active programs available at the moment.</p>
            </div>
        @endif
      </div>
    </div>
  </section>
@endsection
