@extends('main')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Impact</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Success Stories</h2>
       <p class="text-light">Real stories of change and transformation.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  {{-- Success Stories (Slider) --}}
  <section id="stories" class="stories-testimonial p-0" style="background-image: linear-gradient(rgba(11, 58, 67, 0.86), rgba(11, 58, 67, 0.86)), url('{{ asset('img/testimonial_back.jpg') }}');">
    <div class="container py-5" data-aos="fade-up">
      <div class="text-center text-white mb-5">
        <h2 class="fw-bold mb-2">Voices of Change</h2>
        <p class="text-white-50 mb-0">Real stories of change and transformation.</p>
      </div>

      @if(isset($stories) && count($stories) > 0)
        <div id="storiesCarouselPage" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-touch="true" data-bs-pause="hover">
          <div class="carousel-inner">
            @foreach($stories as $index => $story)
              <div class="carousel-item @if($index === 0) active @endif">
                <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
                  <div class="text-center px-3" style="max-width: 980px;">
                    <div class="d-flex justify-content-center mb-3">
                      @if($story->image)
                        <img src="{{ asset('images/stories/'.$story->image) }}" class="story-avatar" alt="{{ $story->title }}">
                      @else
                        <img src="{{ asset('img/testimonial.jpg') }}" class="story-avatar" alt="{{ $story->title }}">
                      @endif
                    </div>

                    <h3 class="text-white fw-bold mb-1">{{ $story->beneficiary_name ?? 'Success Story' }}</h3>
                    @if(!empty($story->date))
                      <div class="text-white-50 mb-3">{{ \Carbon\Carbon::parse($story->date)->format('M d, Y') }}</div>
                    @else
                      <div class="mb-3"></div>
                    @endif

                    <p class="text-white fs-5" style="line-height: 1.9;">
                      <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                      {{ Str::limit(strip_tags($story->description), 320) }}
                      <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                    </p>

                    <div class="mt-4">
                      <a href="{{ route('success.stories.view', $story->id) }}" class="btn btn-outline-light rounded-pill px-4">Read Story</a>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#storiesCarouselPage" data-bs-slide="prev" aria-label="Previous">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#storiesCarouselPage" data-bs-slide="next" aria-label="Next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
      @else
        <div class="text-center py-5">
          <i class="fas fa-book-open fs-1 text-white opacity-75 mb-3"></i>
          <p class="text-white-50 fs-5 mb-0">No success stories available at the moment.</p>
        </div>
      @endif
    </div>
  </section>
  {{-- End of Success Stories --}}
@endsection
