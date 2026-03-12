@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Our Projects</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Ongoing Projects</h2>
      <p class="text-light">Current initiatives creating sustainable impact.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Ongoing Project Section ======= -->
  <section id="projects" class="projects py-5 bg-light">
    <div class="container" data-aos="fade-up">

      <div class="section-title mb-5">
        <h2>Active Development</h2>
         <p class="text-secondary">Explore the ongoing projects that are making a difference today.</p>
      </div>
      
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach ($project as $key=>$data)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="position-relative overflow-hidden">
                             <img src="{{ asset('images/project/'.$data->image) }}" class="card-img-top zoom-effect" alt="{{ $data->title }}" style="height: 220px; object-fit: cover;">
                             <div class="overlay-gradient position-absolute w-100 h-100 top-0 start-0 opacity-0 transition-all"></div>
                        </div>
                        
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-3 d-flex align-items-center text-muted small">
                                <i class="far fa-calendar-alt text-primary me-2"></i>
                                <span>{{ $data->created_at ? $data->created_at->format('M d, Y') : 'Ongoing' }}</span>
                            </div>
                            
                            <h5 class="card-title fw-bold mb-3"><a href="{{ route('ongoing.project.view',$data->id) }}" class="text-dark text-decoration-none hover-primary">{{ Str::limit($data->title, 50, '...') }}</a></h5>
                            
                            <p class="card-text text-secondary mb-4 flex-grow-1">
                                {{ Str::limit(strip_tags($data->description), 100, "...") }}
                            </p>
                            
                            <a href="{{ route('ongoing.project.view',$data->id) }}" class="btn btn-outline-primary btn-sm rounded-pill align-self-start px-4">Read Full Project <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $project->links() }}
        </div>
    </div>
  </section>

    </div>

    </div>
  </section><!-- End Ongoing Project Section -->

@endsection
