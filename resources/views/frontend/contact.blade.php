@extends('main')

@section('content')

  @php
    $appSetting = application();
    $socialLinks = [
      'facebook' => $appSetting->facebook ?? null,
      'twitter' => $appSetting->twitter ?? null,
      'instagram' => $appSetting->instagram ?? null,
      'youtube' => $appSetting->youtube ?? null,
    ];

    foreach ($socialLinks as $key => $url) {
      $url = is_string($url) ? trim($url) : null;
      if (!$url) {
        $socialLinks[$key] = null;
        continue;
      }
      $socialLinks[$key] = preg_match('/^https?:\/\//i', $url) ? $url : 'https://' . ltrim($url, '/');
    }
  @endphp

  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li style="color:#5eead4;">Contact Us</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Get In Touch</h2>
      <p class="text-light">We are here to answer any questions you may have.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  {{-- HEAD OFFICE (dark navy banner) --}}
  @if($head_office)
  <section class="py-5" style="background: linear-gradient(135deg, #0b2538 0%, #1a4a6b 100%);">
    <div class="container">
      <div class="text-center mb-4">
        <span class="d-inline-block text-uppercase fw-bold px-4 py-2 rounded-pill mb-3" style="background:#ef233c; color:#fff; letter-spacing:2px; font-size:0.78rem;">Our Location</span>
        <h2 class="fw-bold text-white">{{ $head_office->title ?: 'Head Office' }}</h2>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="card border-0 shadow-lg rounded-4" style="border-left:6px solid #ef233c !important;">
            <div class="card-body p-4 p-lg-5">
              <div class="row g-4 align-items-center">
                <div class="col-12 text-center mb-2">
                  <i class="fa-solid fa-location-dot fa-2x mb-2" style="color:#ef233c;"></i>
                  <p class="fs-5 mb-0">{{ $head_office->address }}</p>
                </div>
                @if($head_office->mobile || $head_office->mobile2)
                <div class="col-md-6">
                  <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:rgba(14,165,233,0.13);">
                      <i class="fa-solid fa-phone" style="color:#0ea5e9;"></i>
                    </span>
                    <div>
                      <div class="small fw-bold text-secondary text-uppercase" style="letter-spacing:1px;">Phone</div>
                      <div>{{ $head_office->mobile }}{{ $head_office->mobile2 ? ', '.$head_office->mobile2 : '' }}</div>
                    </div>
                  </div>
                </div>
                @endif
                @if($head_office->email || $head_office->email2)
                <div class="col-md-6">
                  <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:rgba(239,35,60,0.12);">
                      <i class="fa-solid fa-envelope" style="color:#ef233c;"></i>
                    </span>
                    <div>
                      <div class="small fw-bold text-secondary text-uppercase" style="letter-spacing:1px;">Email</div>
                      <div>{{ $head_office->email }}{{ $head_office->email2 ? ', '.$head_office->email2 : '' }}</div>
                    </div>
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  {{-- BRANCHES + PERSONS --}}
  @php $hasBranches = count($branches) > 0; $hasPersons = count($persons) > 0; @endphp
  @if($hasBranches || $hasPersons)
  <section class="py-5" style="background:#f1f5f9;">
    <div class="container">
      <div class="text-center mb-5">
        <span class="d-inline-block text-uppercase fw-bold px-4 py-2 rounded-pill mb-3" style="background:#0b2538; color:#fff; letter-spacing:2px; font-size:0.78rem;">Offices &amp; People</span>
        <h3 class="fw-bold">Branch Offices &amp; Contact Persons</h3>
        <div class="mx-auto mt-2" style="width:60px;height:4px;background:#ef233c;border-radius:2px;"></div>
      </div>
      <div class="row g-4 justify-content-center">
        @forelse ($branches as $branch)
        <div class="col-md-4 col-sm-6">
          <div class="card border-0 shadow h-100 rounded-3 overflow-hidden" style="border-top:5px solid #0ea5e9 !important;">
            <div class="card-body p-4 text-center">
              <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:54px;height:54px;background:rgba(14,165,233,0.12);">
                <i class="fa-solid fa-building fs-4" style="color:#0ea5e9;"></i>
              </div>
              <h5 class="fw-bold mb-2">{{ $branch->title ?: 'Branch Office' }}</h5>
              <p class="text-secondary small mb-2">{{ $branch->address }}</p>
              @if($branch->mobile || $branch->mobile2)
              <p class="mb-1 small"><i class="fa-solid fa-phone me-1" style="color:#0ea5e9;"></i>{{ $branch->mobile }}{{ $branch->mobile2 ? ', '.$branch->mobile2 : '' }}</p>
              @endif
              @if($branch->email || $branch->email2)
              <p class="mb-0 small"><i class="fa-solid fa-envelope me-1" style="color:#ef233c;"></i>{{ $branch->email }}{{ $branch->email2 ? ', '.$branch->email2 : '' }}</p>
              @endif
            </div>
          </div>
        </div>
        @empty
        @endforelse
        @forelse ($persons as $person)
        <div class="col-md-4 col-sm-6">
          <div class="card border-0 shadow h-100 rounded-3 overflow-hidden" style="border-top:5px solid #ef233c !important;">
            <div class="card-body p-4 text-center">
              <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:54px;height:54px;background:rgba(239,35,60,0.1);">
                <i class="fa-solid fa-user-tie fs-4" style="color:#ef233c;"></i>
              </div>
              <h5 class="fw-bold mb-2">{{ $person->title }}</h5>
              @if($person->name)<p class="fw-semibold mb-2 text-secondary">{{ $person->name }}</p>@endif
              <ul class="list-unstyled text-secondary small mb-0">
                @if($person->mobile || $person->mobile2)
                <li class="mb-1"><i class="fa-solid fa-phone me-1" style="color:#0ea5e9;"></i>{{ $person->mobile }}{{ $person->mobile2 ? ', '.$person->mobile2 : '' }}</li>
                @endif
                @if($person->email || $person->email2)
                <li class="mb-1"><i class="fa-solid fa-envelope me-1" style="color:#ef233c;"></i>{{ $person->email }}{{ $person->email2 ? ', '.$person->email2 : '' }}</li>
                @endif
                @if($person->whatsapp)
                <li><i class="fa-brands fa-whatsapp me-1 text-success"></i>{{ $person->whatsapp }}</li>
                @endif
              </ul>
            </div>
          </div>
        </div>
        @empty
        @endforelse
      </div>
    </div>
  </section>
  @endif

  {{-- MESSAGE FORM --}}
  <section class="py-5" style="background: linear-gradient(160deg, #0b2538 0%, #1e7ca0 100%);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="text-center mb-4">
            <span class="d-inline-block text-uppercase fw-bold px-4 py-2 rounded-pill mb-3" style="background:#ef233c; color:#fff; letter-spacing:2px; font-size:0.78rem;">Message Us</span>
            <h3 class="fw-bold text-white">Send Us a Message</h3>
            <p style="color:#bae6fd;">We respond within a short period of time. Thank you for reaching out.</p>
          </div>
          <div class="card border-0 shadow-lg rounded-4">
            <div class="card-body p-4 p-lg-5">
              @if (session()->has('success'))
                <div class="alert alert-success">{{ session()->get('success') }}</div>
              @endif
              <form id="contactForm" action="{{ route('message.store') }}" method="post" role="form" class="php-email-form row g-3">
                @csrf
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:0.5px;">Your Name</label>
                  <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" placeholder="Full name" value="{{ old('name') }}">
                  @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:0.5px;">Your Email</label>
                  <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email address" value="{{ old('email') }}">
                  @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:0.5px;">Subject</label>
                  <input type="text" name="subject" class="form-control form-control-lg @error('subject') is-invalid @enderror" placeholder="Message subject" value="{{ old('subject') }}">
                  @error('subject')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:0.5px;">Message</label>
                  <textarea name="message" class="form-control form-control-lg @error('message') is-invalid @enderror" rows="5" placeholder="Write your message here…">{{ old('message') }}</textarea>
                  @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <input type="hidden" name="g-recaptcha-response" id="contactRecaptchaToken">
                <div class="col-12 text-center">
                  @error('g-recaptcha-response')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 text-center pt-2">
                  <button class="btn btn-lg px-5 py-3 fw-bold text-white" style="background:#ef233c; border-radius:50px; letter-spacing:1px; border:none;" type="submit">
                    <i class="fa-solid fa-paper-plane me-2"></i> Send Message
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- MAP --}}
  <section class="py-5" style="background:#f1f5f9;">
    <div class="container">
      @if($socialLinks['facebook'] || $socialLinks['twitter'] || $socialLinks['instagram'] || $socialLinks['youtube'])
      <div class="text-center mb-4">
        <h5 class="fw-bold mb-3">Follow Us</h5>
        <div class="d-flex justify-content-center align-items-center gap-3 fs-4">
          @if($socialLinks['facebook'])
            <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none" style="color:#1877f2;" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
          @endif
          @if($socialLinks['twitter'])
            <a href="{{ $socialLinks['twitter'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none" style="color:#1da1f2;" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          @endif
          @if($socialLinks['instagram'])
            <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none" style="color:#e1306c;" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          @endif
          @if($socialLinks['youtube'])
            <a href="{{ $socialLinks['youtube'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none" style="color:#ff0000;" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          @endif
        </div>
      </div>
      @endif

      <div class="text-center mb-4">
        <h4 class="fw-bold">Office Location</h4>
        <div class="mx-auto mt-2" style="width:50px;height:4px;background:#0ea5e9;border-radius:2px;"></div>
      </div>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14559.655990364716!2d91.44837059999999!3d24.9149748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3750df340082eb51%3A0x14257680be89923!2sBirgaon%2C%20Sunamganj!5e0!3m2!1sen!2sbd!4v1739589000000!5m2!1sen!2sbd" width="100%" height="450" style="border:0; border-radius:12px; box-shadow:0 4px 24px rgba(0,0,0,.12);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </section>

@endsection

@push('js')
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var contactForm = document.getElementById('contactForm');
  if (!contactForm || typeof grecaptcha === 'undefined') {
    return;
  }

  contactForm.addEventListener('submit', function(e) {
    var tokenField = document.getElementById('contactRecaptchaToken');
    if (tokenField && tokenField.value) {
      return;
    }

    e.preventDefault();
    grecaptcha.ready(function() {
      grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'contact' }).then(function(token) {
        if (tokenField) {
          tokenField.value = token;
        }
        contactForm.submit();
      });
    });
  });
});
</script>
@endpush
