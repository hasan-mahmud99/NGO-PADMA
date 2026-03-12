@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Gallery</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Photo Gallery</h2>
      <p class="text-light">Capturing moments of impact and community engagement.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Gallery Section ======= -->
  <section id="gallery" class="gallery py-5 bg-light">
    <div class="container" data-aos="fade-up">

        <div class="section-title mb-5 text-center">
            <h2>Our Moments</h2>
            <p class="text-secondary">A visual journey through our work and events.</p>
        </div>

        <div class="row g-3 mb-5">
            @foreach ($photos as $key => $data)
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="gallery-item position-relative overflow-hidden rounded shadow-sm" 
                         style="height: 280px; cursor: pointer; transition: all 0.3s ease;"
                         onclick="zoomPhoto('{{ asset('images/'.$data['type'].'/'.$data['image']) }}')"
                         onmouseenter="this.querySelector('img').style.transform='scale(1.05)'; this.querySelector('.hover-overlay').style.opacity='1'; this.querySelector('.zoom-icon').style.opacity='1';"
                         onmouseleave="this.querySelector('img').style.transform='scale(1)'; this.querySelector('.hover-overlay').style.opacity='0'; this.querySelector('.zoom-icon').style.opacity='0';"
                         title="{{ $data['title'] }}">
                        <img src="{{ asset('images/'.$data['type'].'/'.$data['image']) }}" 
                             class="w-100 h-100" 
                             style="object-fit: cover; transition: transform 0.3s ease;"
                             alt="{{ $data['title'] }}">
                        
                        <!-- Hover Overlay with Title -->
                        <div class="hover-overlay position-absolute bottom-0 start-0 w-100 p-3" 
                             style="background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); opacity: 0; transition: opacity 0.3s ease; pointer-events: none;">
                            <p class="text-white fw-bold mb-1">{{ $data['title'] }}</p>
                            <small class="text-white-50">{{ ucfirst($data['type']) }}</small>
                        </div>
                        
                        <!-- Zoom Icon -->
                        <div class="zoom-icon position-absolute top-50 start-50 translate-middle" 
                             style="opacity: 0; transition: opacity 0.3s ease; pointer-events: none;">
                            <i class="fas fa-search-plus text-white fa-3x" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8);"></i>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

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

        <div class="d-flex justify-content-center py-4">
            {{ $photos->links() }}
        </div>

      </div>
    </div>
  </section><!-- End Gallery Section -->

@endsection

@push('js')
<script>
function zoomPhoto(src) {
  document.getElementById('zoomedPhoto').src = src;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('photoZoomModal')).show();
}
</script>
@endpush
