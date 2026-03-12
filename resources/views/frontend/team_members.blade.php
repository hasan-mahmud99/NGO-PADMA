@extends('main')

@section('content')

  <!-- Breadcrumbs -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">About Us</li>
        </ol>
      </div>
       <h2 class="text-white fw-bold">Team Members</h2>
       <p class="text-light">Meet the dedicated people behind our mission.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

<!-- Team Section -->
  <section id="team" class="team py-5 bg-light">
     <div class="container" data-aos="fade-up">

        <div class="section-title mb-5 text-center">
             <h2>Meet Our Team</h2>
             <p class="text-secondary lead">We are a group of innovative, experienced, and proficient individuals working together to create impact.</p>
        </div>

        <div class="row g-4">
            {{-- Chief Executive Column --}}
            <div class="col-lg-4">
                @if(isset($chief_message))
                <div class="card border-0 shadow-lg h-100 rounded-3 overflow-hidden text-center position-relative" style="background: linear-gradient(145deg, #ffffff, #f3f4f6);">
                    <div class="card-header border-0 p-4" style="background: #0ea5e9;">
                         <div class="mx-auto rounded-circle overflow-hidden border border-4 border-white shadow-sm hover-scale" style="width: 150px; height: 150px; transition: transform 0.3s ease;">
                            <img src="{{ asset('images/chief_message/'.$chief_message->photo) }}" alt="{{ $chief_message->name }}" class="w-100 h-100" style="object-fit: cover;">
                         </div>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-dark mb-1">{{ $chief_message->name }}</h4>
                        <p class="text-info fw-semibold mb-4">{{ $chief_message->designation }}</p>

                        <div class="bg-light p-3 rounded-3 shadow-sm text-start">
                             <h6 class="fw-bold text-dark mb-2 border-bottom pb-2">Message from Executive</h6>
                                @if(isset($chief_message->message))
                                <p class="text-muted small mb-0 fst-italic" style="line-height: 1.6;">
                                    "{{ Str::limit(strip_tags($chief_message->message), 250) }}"
                                </p>
                                @endif
                            <div class="text-end mt-2">
                                <a href="{{ route('cheif.message') }}" class="text-decoration-none small text-primary fw-bold">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                {{-- Executive Committee (Moved here or kept below?) --}}
                {{-- If user wants ONLY Executive on Left and Team on Right, we can put Committee below Executive on left or mixed with Team. 
                     The prompt says "other members" on right. Usually Committee are senior. Let's put Committee top of right column, then Team below it? 
                     Or put Committee under Executive on Left? 
                     Prompt: "Right side will be for the other members."
                     I will stack Committee and Team on the right side column. 
                --}}
            </div>

            {{-- Team Members Column --}}
            <div class="col-lg-8">
                <div class="row g-3">
                    {{-- Executive Committee Members --}}
                    @if(isset($committee) && count($committee) > 0)
                        @foreach($committee as $member)
                        <div class="col-md-4 col-sm-6 d-flex align-items-stretch">
                            <div class="card border-0 shadow-sm w-100 text-center team-card hover-float">
                                <div class="card-img-top overflow-hidden position-relative">
                                    @if($member->photo)
                                    <img src="{{ asset('images/executive_committee/'.$member->photo) }}" class="img-fluid w-100" alt="{{ $member->name }}">
                                    @else
                                    <img src="{{ asset('img/testimonial.jpg') }}" class="img-fluid w-100" alt="{{ $member->name }}">
                                    @endif
                                </div>
                                
                                <div class="card-body p-3">
                                    <h6 class="fw-bold mb-1">{{ $member->name }}</h6>
                                    <span class="text-primary small d-block mb-1 text-uppercase fw-semibold">{{ $member->designation ?? 'Executive Member' }}</span>
                                    <span class="badge bg-secondary">Committee</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif

                    {{-- Regular Team Members --}}
                    @if(isset($team) && count($team) > 0)
                        @foreach($team as $member)
                        <div class="col-md-4 col-sm-6 d-flex align-items-stretch">
                             <div class="card border-0 shadow-sm w-100 text-center team-card hover-float">
                                <div class="card-img-top overflow-hidden position-relative">
                                    @if($member->photo)
                                    <img src="{{ asset('images/team_members/'.$member->photo) }}" class="img-fluid w-100" alt="{{ $member->name }}">
                                    @else
                                    <img src="{{ asset('img/testimonial.jpg') }}" class="img-fluid w-100" alt="{{ $member->name }}">
                                    @endif
                                </div>
                                
                                <div class="card-body p-3">
                                    <h6 class="fw-bold mb-1">{{ $member->name }}</h6>
                                    <span class="text-primary small d-block mb-1 text-uppercase fw-semibold">{{ $member->designation ?? 'Team Member' }}</span>
                                    @if($member->department)
                                    <small class="text-muted d-block">{{ $member->department }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif

                     @if((!isset($team) || count($team) == 0) && (!isset($committee) || count($committee) == 0))
                        <div class="col-12 text-center py-5">
                            <p class="text-muted fs-5">Team members list coming soon.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
  </section>
@endsection
