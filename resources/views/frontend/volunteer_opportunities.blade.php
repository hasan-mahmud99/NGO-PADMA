@extends('main')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ url('/') }}">Home</a></li>
        <li>Get Involved</li>
      </ol>
      <h2>Volunteer Opportunities</h2>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  <!-- Hero Section with Image -->
  <section class="py-5" style="background: linear-gradient(135deg, #14b8a6 0%, #0f9688 100%);">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 text-white">
          <h1 class="fw-bold mb-4">Join Our Team</h1>
          <p class="lead mb-4">We're looking for passionate volunteers to help us make a difference. Explore our open positions and apply today!</p>
        </div>
        <div class="col-lg-6 text-center">
          <img src="{{ asset('img/Volunteer-3.jfif') }}" alt="Volunteer Opportunities" class="img-fluid rounded shadow-lg" style="max-height: 400px; object-fit: cover;">
        </div>
      </div>
    </div>
  </section>

  <!-- Volunteer Positions Section -->
  <section class="py-5 bg-light">
    <div class="container" data-aos="fade-up">
      @if(isset($volunteers) && count($volunteers) > 0)
        <div class="row g-4">
          @foreach($volunteers as $volunteer)
          <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm" style="transition: all 0.3s;">
              <div class="card-body p-4">
                <!-- Position Header -->
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <h4 class="fw-bold mb-0" style="color: #14b8a6;">{{ $volunteer->position_name }}</h4>
                  <span class="badge bg-success px-3 py-2">
                    <i class="bx bx-check-circle me-1"></i>Open
                  </span>
                </div>

                <!-- Description -->
                <p class="text-secondary mb-4" style="line-height: 1.7;">
                  {{ $volunteer->description }}
                </p>

                <!-- Apply Button & Modal Trigger -->
                <button type="button" class="btn btn-primary w-100 rounded-pill apply-btn" 
                        data-bs-toggle="modal" 
                        data-bs-target="#applyModal{{ $volunteer->id }}"
                        onclick="event.preventDefault(); event.stopPropagation();">
                  <i class="bx bx-paper-plane me-2"></i>Apply for This Position
                </button>
              </div>
            </div>
          </div>

          <!-- Application Modal -->
          <div class="modal fade" id="applyModal{{ $volunteer->id }}" tabindex="-1" aria-labelledby="applyModalLabel{{ $volunteer->id }}" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header" style="background: #14b8a6; color: white;">
                  <h5 class="modal-title fw-bold" id="applyModalLabel{{ $volunteer->id }}">
                    <i class="bx bx-user-plus me-2"></i>Apply for {{ $volunteer->position_name }}
                  </h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                  <form action="{{ route('volunteer.apply', $volunteer->id) }}" method="POST" onsubmit="return validateForm{{ $volunteer->id }}();">
                    @csrf
                    <div class="mb-3">
                      <label for="applicant_name{{ $volunteer->id }}" class="form-label fw-bold">Your Name <span class="text-danger">*</span></label>
                      <input type="text" name="applicant_name" class="form-control @error('applicant_name') is-invalid @enderror" id="applicant_name{{ $volunteer->id }}" placeholder="Enter your full name" value="{{ old('applicant_name') }}" required>
                      @error('applicant_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="mb-3">
                      <label for="phone{{ $volunteer->id }}" class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                      <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" id="phone{{ $volunteer->id }}" placeholder="01XXXXXXXXX" value="{{ old('phone') }}" required>
                      @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="mb-4">
                      <label for="address{{ $volunteer->id }}" class="form-label fw-bold">Address <span class="text-danger">*</span></label>
                      <textarea name="address" class="form-control @error('address') is-invalid @enderror" id="address{{ $volunteer->id }}" rows="3" placeholder="Enter your full address" required>{{ old('address') }}</textarea>
                      @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="d-grid">
                      <button type="submit" class="btn btn-primary btn-lg rounded-pill">
                        <i class="bx bx-send me-2"></i>Submit Application
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <script>
          function validateForm{{ $volunteer->id }}() {
            const name = document.getElementById('applicant_name{{ $volunteer->id }}').value;
            const phone = document.getElementById('phone{{ $volunteer->id }}').value;
            const address = document.getElementById('address{{ $volunteer->id }}').value;
            
            if (!name || !phone || !address) {
              alert('Please fill in all required fields');
              return false;
            }
            return true;
          }
          </script>
          @endforeach
        </div>
      @else
        <div class="text-center py-5">
          <img src="{{ asset('img/Volunteer-3.jfif') }}" alt="Volunteers" class="img-fluid mb-4 rounded shadow" style="max-width: 400px;">
          <h3 class="text-secondary mb-3">No Open Positions Right Now</h3>
          <p class="text-muted">We don't have any volunteer positions available at the moment. Please check back soon!</p>
          <a href="{{ route('contact') }}" class="btn btn-primary btn-lg rounded-pill px-4 mt-3">
            <i class="bx bx-envelope me-2"></i>Contact Us for Future Opportunities
          </a>
        </div>
      @endif
    </div>
  </section>
  <!-- End Volunteer Positions Section -->

  <!-- Success Message Toast -->
  @if(session('success'))
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header bg-success text-white">
        <i class="bx bx-check-circle me-2"></i>
        <strong class="me-auto">Success!</strong>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body">
        {{ session('success') }}
      </div>
    </div>
  </div>
  @endif

  <style>
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    }
    .apply-btn {
      cursor: pointer;
    }
  </style>

  <script>
    // Ensure Bootstrap modals work correctly
    document.addEventListener('DOMContentLoaded', function() {
      // Force initialize all modals
      var modalElements = document.querySelectorAll('.modal');
      modalElements.forEach(function(modalEl) {
        // Check if Bootstrap 5 is available
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          new bootstrap.Modal(modalEl, {
            backdrop: 'static'
          });
        }
      });
    });
  </script>

@endsection
