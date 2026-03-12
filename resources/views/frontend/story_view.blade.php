@extends('main')

@section('content')
  <!-- Breadcrumbs -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}') center/cover no-repeat;">
    <div class="container text-center">
      <ol class="breadcrumb justify-content-center text-uppercase">
        <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
        <li><span class="text-white mx-2">/</span></li>
        <li><a href="{{ route('success.stories') }}" class="text-white">Success Stories</a></li>
        <li><span class="text-white mx-2">/</span></li>
        <li class="text-warning">Story</li>
      </ol>
      <h2 class="text-white fw-bold">Success Story</h2>
      <p class="text-light">A story of change and transformation.</p>
    </div>
  </section>

  <!-- Story Detail -->
  <section class="py-5 bg-light">
    <div class="container" data-aos="fade-up">
      <div class="card border-0 shadow-lg">
        <div class="row g-0">

          <!-- Image -->
          <div class="col-lg-4">
            @if(!empty($story->image))
              <img src="{{ asset('images/stories/'.$story->image) }}"
                   alt="{{ $story->title }}"
                   class="img-fluid w-100 rounded-start"
                   style="height:100%; min-height:420px; object-fit:cover;">
            @else
              <img src="{{ asset('img/testimonial.jpg') }}"
                   alt="Story"
                   class="img-fluid w-100 rounded-start"
                   style="height:100%; min-height:420px; object-fit:cover;">
            @endif
          </div>

          <!-- Content -->
          <div class="col-lg-8">
            <div class="p-4 p-lg-5">

              <div class="mb-4 pb-3 border-bottom">
                <h1 class="fw-bold mb-2" style="color:#0f4c59; line-height:1.3;">{{ $story->title }}</h1>

                <div class="d-flex flex-wrap gap-4 text-muted mt-3">
                  @if(!empty($story->beneficiary_name))
                  <div><i class="fas fa-user me-2 text-primary"></i><strong>Beneficiary:</strong> {{ $story->beneficiary_name }}</div>
                  @endif
                  @if(!empty($story->date))
                  <div><i class="far fa-calendar-alt me-2 text-success"></i>{{ \Carbon\Carbon::parse($story->date)->format('F d, Y') }}</div>
                  @endif
                </div>
              </div>

              <div class="text-secondary" style="line-height:1.9; text-align:justify; font-size:1.03rem;">
                {!! nl2br(e($story->description)) !!}
              </div>

              <div class="mt-5 pt-4 border-top">
                <a href="{{ route('success.stories') }}" class="btn btn-outline-danger rounded-pill px-4">
                  <i class="fa fa-angle-left me-2"></i>Back to Stories
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection