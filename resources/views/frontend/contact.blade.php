@extends('main')

@section('content')

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Contact Us</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Get In Touch</h2>
      <p class="text-light">We are here to answer any questions you may have.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact bg-light py-5">
    <div class="container" data-aos="fade-up">

      {{-- HEAD OFFICE – centered, full-width, prominent --}}
      @if($head_office)
      <div class="text-center mb-5">
        <h2 class="fw-bold mb-1">Contact Information</h2>
        <p class="text-secondary mb-4">Reach out to us for any inquiries or support.</p>
        <div class="card border-0 shadow-sm mx-auto" style="max-width:600px;">
          <div class="card-body py-4 px-5">
            <div class="mb-3">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                    style="width:58px;height:58px;background:rgba(220,53,69,.1);">
                <i class="fa-solid fa-location-dot fs-3 text-danger"></i>
              </span>
            </div>
            <h4 class="fw-bold mb-2">{{ $head_office->title ?: 'Head Office' }}</h4>
            <p class="text-secondary mb-3">{{ $head_office->address }}</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
              @if($head_office->mobile || $head_office->mobile2)
              <span><i class="fa-solid fa-phone text-success me-1"></i>{{ $head_office->mobile }}{{ $head_office->mobile2 ? ', '.$head_office->mobile2 : '' }}</span>
              @endif
              @if($head_office->email || $head_office->email2)
              <span><i class="fa-solid fa-envelope text-primary me-1"></i>{{ $head_office->email }}{{ $head_office->email2 ? ', '.$head_office->email2 : '' }}</span>
              @endif
            </div>
          </div>
        </div>
      </div>
      @endif

      {{-- BRANCHES + PERSONS in responsive grid --}}
      @php $hasBranches = count($branches) > 0; $hasPersons = count($persons) > 0; @endphp
      @if($hasBranches || $hasPersons)
      <div class="row g-4 justify-content-center mb-5">
        @forelse ($branches as $branch)
        <div class="col-md-4 col-sm-6">
          <div class="card border-0 shadow-sm h-100 text-center p-4">
            <div class="mb-3">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width:50px;height:50px;background:rgba(13,110,253,.1);">
                <i class="fa-solid fa-building fs-4 text-primary"></i>
              </span>
            </div>
            <h5 class="fw-bold mb-2">{{ $branch->title ?: 'Branch Office' }}</h5>
            <p class="text-secondary small mb-2">{{ $branch->address }}</p>
            @if($branch->mobile || $branch->mobile2)
            <p class="mb-1 small"><i class="fa-solid fa-phone text-success me-1"></i>{{ $branch->mobile }}{{ $branch->mobile2 ? ', '.$branch->mobile2 : '' }}</p>
            @endif
            @if($branch->email || $branch->email2)
            <p class="mb-0 small"><i class="fa-solid fa-envelope text-primary me-1"></i>{{ $branch->email }}{{ $branch->email2 ? ', '.$branch->email2 : '' }}</p>
            @endif
          </div>
        </div>
        @empty
        @endforelse

        @forelse ($persons as $person)
        <div class="col-md-4 col-sm-6">
          <div class="card border-0 shadow-sm h-100 text-center p-4">
            <div class="mb-3">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width:50px;height:50px;background:rgba(255,193,7,.15);">
                <i class="fa-solid fa-user-tie fs-4 text-warning"></i>
              </span>
            </div>
            <h5 class="fw-bold mb-2">{{ $person->title }}</h5>
            @if($person->name)<p class="fw-semibold mb-2">{{ $person->name }}</p>@endif
            <ul class="list-unstyled text-secondary small mb-0">
              @if($person->mobile || $person->mobile2)
              <li><i class="fa-solid fa-phone me-1"></i>{{ $person->mobile }}{{ $person->mobile2 ? ', '.$person->mobile2 : '' }}</li>
              @endif
              @if($person->email || $person->email2)
              <li><i class="fa-solid fa-envelope me-1"></i>{{ $person->email }}{{ $person->email2 ? ', '.$person->email2 : '' }}</li>
              @endif
              @if($person->whatsapp)
              <li><i class="fa-brands fa-whatsapp me-1 text-success"></i>{{ $person->whatsapp }}</li>
              @endif
            </ul>
          </div>
        </div>
        @empty
        @endforelse
      </div>
      @endif

      {{-- MESSAGE FORM – centered heading, full-width centered form --}}
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-lg-5">
          <div class="text-center mb-4">
            <h3 class="fw-bold">Send Us a Message <i class="fa-regular fa-envelope text-danger ms-2"></i></h3>
            <p class="text-secondary">We respond within a short period of time. Thank you for reaching out.</p>
          </div>
          @if (session()->has('success'))
            <div class="alert alert-success">{{ session()->get('success') }}</div>
          @endif
          <form action="{{ route('message.store') }}" method="post" role="form" class="php-email-form row g-3 justify-content-center">
            @csrf
            <div class="col-md-5">
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Your Name" value="{{ old('name') }}">
              @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Your Email" value="{{ old('email') }}">
              @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-10">
              <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Subject" value="{{ old('subject') }}">
              @error('subject')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-10">
              <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" placeholder="Your message…">{{ old('message') }}</textarea>
              @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-10 text-center">
              <button class="btn btn-logo px-5" type="submit">Send Message</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </section>
  <!-- End Contact Section -->

  {{-- DONATION CTA – fund.jpg as background --}}
  <section style="background: linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)), url('{{ asset('img/fund.jpg') }}') center/cover no-repeat; padding: 90px 0;">
    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-lg-7 col-md-9">
          <p class="text-warning fw-semibold mb-2 text-uppercase letter-spacing-1">Make a Difference</p>
          <h2 class="text-white fw-bold mb-3" style="line-height:1.4;">Be a part of our mission to raise funds for impactful humanitarian causes.</h2>
          <p class="text-light mb-4" style="opacity:.85;">Every contribution, big or small, helps PADMA reach more families in the haor communities.</p>
          <a href="{{ route('donate') }}" class="btn btn-logo btn-lg px-5 py-3">
            <i class="fa-solid fa-sack-dollar me-2"></i>Donate Now
          </a>
        </div>
      </div>
    </div>
  </section>

  {{-- MAP --}}
  <section class="bg-light py-5">
    <div class="container">
      <div class="section-title mb-4 text-center">
        <h2>Office Location</h2>
      </div>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14559.655990364716!2d91.44837059999999!3d24.9149748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3750df340082eb51%3A0x14257680be89923!2sBirgaon%2C%20Sunamganj!5e0!3m2!1sen!2sbd!4v1739589000000!5m2!1sen!2sbd" width="100%" height="450" style="border:0; border-radius:10px; box-shadow:0 4px 24px rgba(0,0,0,.1);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </section>

@endsection
