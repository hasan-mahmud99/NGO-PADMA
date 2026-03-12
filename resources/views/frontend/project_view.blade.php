@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Projects</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Ongoing Projects</h2>
      <p class="text-light">Discover our current initiatives making a difference.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  <!-- ======= Project Content Section ======= -->
  <section class="py-5 bg-light">
    <div class="container">
        <div class="card border-0 shadow-lg mb-4">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="{{ asset('images/project/'.$project->image) }}" 
                         class="img-fluid rounded-start w-100" 
                         style="height: 100%; object-fit: cover; min-height: 400px;" 
                         alt="{{ $project->title }}">
                </div>
                <div class="col-md-7">
                    <div class="card-body p-5">
                        <h1 class="fw-bold mb-3">{{ $project->title }}</h1>
                        
                        <div class="d-flex align-items-center text-muted mb-4">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <span>{{ \Carbon\Carbon::parse($project->created_at)->format('F d, Y') }}</span>
                        </div>

                        @if(!empty($program))
                        <div class="d-flex align-items-center text-muted mb-4">
                          <i class="fas fa-layer-group me-2"></i>
                          <span>
                            Program:
                            <a href="{{ route('programs.view', $program->id) }}" class="text-decoration-none">
                              {{ $program->title }}
                            </a>
                          </span>
                        </div>
                        @endif
                        
                        <div class="text-secondary" style="line-height: 1.8; text-align: justify;">
                            {!! nl2br(e($project->description)) !!}
                        </div>
                        
                        <div class="mt-5 pt-4 border-top">
                            <a href="{{ route('ongoing.project') }}" class="btn btn-outline-danger rounded-pill px-4">
                                <i class="fa fa-angle-left me-2" aria-hidden="true"></i> Back to Ongoing Projects
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @php
            $allImages = [$project->image];
            if($project->images) {
                $additionalImages = json_decode($project->images, true);
                if(is_array($additionalImages)) {
                    $allImages = array_merge($allImages, $additionalImages);
                }
            }
        @endphp
        
        @if(count($allImages) > 1)
        <div class="card border-0 shadow-lg">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Photo Gallery ({{ count($allImages) }} Images)</h4>
                <div class="row g-3">
                    @foreach($allImages as $index => $image)
                    <div class="col-md-3 col-sm-6">
                        <div class="position-relative overflow-hidden rounded hover-image-container" style="cursor: pointer;"
                             onclick="zoomPhoto('{{ asset('images/project/'.$image) }}')">
                            <img src="{{ asset('images/project/'.$image) }}" 
                                 class="img-fluid w-100" 
                                 style="height: 200px; object-fit: cover; transition: transform 0.3s;" 
                                 alt="Image {{ $index + 1 }}">
                            <div class="hover-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
                                 style="background: rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.3s;">
                                <i class="fas fa-search-plus text-white" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
  </section>
  <!-- End Project Content Section -->

  <!-- Photo Zoom Modal -->
  <div class="modal fade" id="photoZoomModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content border-0" style="background:rgba(0,0,0,0.92);">
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index:3000; background-color:rgba(0,0,0,0.55); border-radius:50%;"></button>
        <div class="modal-body d-flex align-items-center justify-content-center p-0" style="min-height:100vh;">
          <img id="zoomedPhoto" src="" class="img-fluid" style="max-width:100%; max-height:95vh; object-fit:contain;" alt="Photo">
        </div>
      </div>
    </div>
  </div>

  <style>
    .hover-image-container:hover img { transform: scale(1.1); }
    .hover-image-container:hover .hover-overlay { opacity: 1 !important; }
  </style>
  <script>
    function zoomPhoto(src) {
      document.getElementById('zoomedPhoto').src = src;
      bootstrap.Modal.getOrCreateInstance(document.getElementById('photoZoomModal')).show();
    }
  </script>

@endsection