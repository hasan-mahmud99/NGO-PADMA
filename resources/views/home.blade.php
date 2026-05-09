@extends('main')

@section('title')
PADMA
@endsection

@section('content')
{{-- slider removed --}}

{{-- Who we are --}}
<div class="bg-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <style>
                    .padma-letters { display:flex; gap:2px; align-items:baseline; }
                    .padma-l {
                        font-size: 3.6rem;
                        font-weight: 900;
                        color: #1e293b;
                        display: inline-block;
                        animation: padmaLetterIn 0.5s cubic-bezier(.34,1.56,.64,1) backwards;
                        animation-delay: var(--d);
                        transition: color .25s, transform .25s;
                        cursor: default;
                        line-height: 1;
                    }
                    .padma-l:hover { color: #22d3ee; transform: translateY(-5px) scale(1.12); }
                    @keyframes padmaLetterIn {
                        from { opacity:0; transform: translateY(-22px) scale(0.8); }
                        to   { opacity:1; transform: translateY(0) scale(1); }
                    }
                    .padma-fullform {
                        font-size: 1.05rem;
                        font-weight: 700;
                        line-height: 1.5;
                        animation: padmaFadeUp 0.7s ease backwards;
                        animation-delay: var(--d);
                    }
                    .padma-fullform .hl { color: #22d3ee; }
                    .padma-tagline {
                        animation: padmaFadeUp 0.7s ease backwards;
                        animation-delay: 0.9s;
                    }
                    @keyframes padmaFadeUp {
                        from { opacity:0; transform: translateY(10px); }
                        to   { opacity:1; transform: translateY(0); }
                    }
                </style>

                <div class="padma-brand mb-4">
                    <div class="padma-letters mb-2">
                        <span class="padma-l" style="--d:0s">P</span><span class="padma-l" style="--d:.1s">A</span><span class="padma-l" style="--d:.2s">D</span><span class="padma-l" style="--d:.3s">M</span><span class="padma-l" style="--d:.4s">A</span>
                    </div>
                    <div class="padma-fullform" style="--d:.55s;">
                        <span class="hl">P</span>olly
                        <span class="hl">A</span>dvancement &amp;
                        <span class="hl">D</span>isaster
                        <span class="hl">M</span>anagement
                        <span class="hl">A</span>ssociation
                    </div>
                </div>

                <p class="lead text-secondary mb-4 fst-italic padma-tagline">
                    The sole meaning of life is to serve humanity
                </p>

                <p class="text-secondary mb-3" style="line-height: 1.8; font-size: 1.1rem;">
                    {{ Str::limit(strip_tags(optional($about_us)->description ?? 'PADMA (Polly Advancement & Disaster Management Association) is a community-focused organization established to support vulnerable communities in disaster-prone and underserved areas of Bangladesh through inclusive development and disaster risk reduction.'), 330) }}
                </p>
                <a href="{{ route('about.us') }}" class="text-decoration-none fw-semibold d-inline-flex align-items-center mb-5" style="color:#0f766e;">
                    Read full background <i class="fa fa-arrow-right ms-2"></i>
                </a>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('programs.all') }}" class="btn btn-logo text-white fw-bold px-4 py-2 rounded-pill shadow-sm"><i class="fas fa-hand-holding-heart me-2"></i> Programs</a>
                    <a href="{{ route('invoked.career') }}" class="btn btn-teal text-white fw-bold px-4 py-2 rounded-pill shadow-sm"><i class="fas fa-users me-2"></i> Get Involved</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-dark fw-bold px-4 py-2 rounded-pill shadow-sm"><i class="fas fa-phone-alt me-2"></i> Contact Us</a>
                </div>
            </div>
            
            <div class="col-lg-6 position-relative">
                <style>
                    /* Slider Controls Hover Effect */
                    #carouselExampleIndicators .carousel-control-prev,
                    #carouselExampleIndicators .carousel-control-next {
                        opacity: 0;
                        transition: opacity 0.3s ease;
                    }
                    #carouselExampleIndicators:hover .carousel-control-prev,
                    #carouselExampleIndicators:hover .carousel-control-next {
                        opacity: 1;
                    }
                    /* Custom caption for side slider */
                    .side-slider-caption {
                        position: absolute;
                        bottom: 20px;
                        left: 20px;
                        right: 20px;
                        text-align: left;
                        background: rgba(0, 0, 0, 0.5); /* Semi-transparent background for readability */
                        padding: 15px;
                        border-radius: 5px;
                    }
                </style>
                <div class="position-relative">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary opacity-10 rounded-3" style="transform: translate(-15px, -15px); z-index: 0;"></div>
                    
                    {{-- Side Slider --}}
                    <div id="carouselExampleIndicators" class="carousel slide shadow-lg rounded-3 overflow-hidden position-relative hover-float" data-bs-ride="carousel" data-bs-interval="3000" style="z-index: 1;">
                        <div class="carousel-inner">
                            @foreach ($slider as $skey => $slide)
                            <div class="carousel-item @if($skey == 0) active @endif">
                                <img src="{{ asset('images/slider/'.$slide->image) }}" class="d-block w-100" alt="PADMA" style="height: 500px; object-fit: cover;">
                                @if($slide->title || $slide->description)
                                <div class="carousel-caption d-none d-md-block side-slider-caption">
                                    @if($slide->title)
                                    <h5 class="text-white fw-bold mb-1">{{ $slide->title }}</h5>
                                    @endif
                                    @if($slide->description)
                                    <p class="text-white small mb-0">{{ Str::limit($slide->description, 100) }}</p>
                                    @endif
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
{{-- End of who we are --}}

{{-- Mission Vision--}}
<div class="py-4 bg-white position-relative overflow-hidden">
    <!-- Decorative Circle in Background -->
    <div class="position-absolute top-0 end-0 rounded-circle opacity-10" 
         style="width: 400px; height: 400px; background: #22d3ee; transform: translate(30%, -30%); z-index: 0;"></div>

    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center">
            {{-- Left Side: Text Content --}}
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="display-6 fw-bold mb-4 ps-3 border-start border-5 border-info">Our Mission & Vision</h2>
                
                <div class="d-flex flex-column gap-4">
                    
                    {{-- Vision Item --}}
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow" 
                                 style="width: 60px; height: 60px; background: #0f766e;">
                                <i class="fas fa-eye fa-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">Vision</h4>
                            <p class="text-muted mb-0">
                                {{ strip_tags(optional($mission_vision)->vision ?? 'A resilient, educated and healthy haor region where communities are empowered, safe from disaster risks, and able to build sustainable livelihoods.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Mission Item --}}
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow" 
                                 style="width: 60px; height: 60px; background: #22d3ee;">
                                <i class="fas fa-bullseye fa-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">Mission</h4>
                            <p class="text-muted mb-0">
                                {{ strip_tags(optional($mission_vision)->mission ?? 'Support haor communities through inclusive education, disaster preparedness and response, health and WASH services, and sustainable livelihood initiatives.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Values Item --}}
                    @if(optional($mission_vision)->values)
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow" 
                                 style="width: 60px; height: 60px; background: #0d9488;">
                                <i class="fas fa-heart fa-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">Our Values</h4>
                            <p class="text-muted mb-0">
                                {{ strip_tags($mission_vision->values) }}
                            </p>
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            {{-- Right Side: Image with Curve --}}
            <div class="col-lg-6 position-relative">
                <div class="image-wrapper position-relative shadow-lg" 
                     style="border-radius: 200px 0 0 200px; overflow: hidden; height: 400px;">
                    <img src="{{ (optional($mission_vision)->image) ? asset('images/mission_vision/'.$mission_vision->image) : 'https://media.istockphoto.com/id/479986338/photo/mission-vision-values-signpost.jpg?s=612x612&w=0&k=20&c=pXvCqEIoKqY5wGk6OXQhZqA8kFjD7wJk_zWzCkKkKk0=' }}" 
                         alt="Mission Vision" 
                         class="w-100 h-100" 
                         style="object-fit: cover;">
                     <div class="position-absolute top-0 start-0 w-100 h-100" 
                          style="background: linear-gradient(to right, rgba(15, 118, 110, 0.2), transparent);"></div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End of Mission Vision --}}

{{-- Featured Programs --}}
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold">Our <span style="color:#22d3ee;">Focused Areas</span></h3>
            <p class="text-muted">Elevating Lives, Empowering Futures through our core interventions</p>
        </div>

        <div class="row g-4">
            @if(isset($programs) && count($programs) > 0)
                @foreach($programs as $program)
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border p-4 shadow-sm hover-float" 
                         style="border-radius: 12px; cursor: pointer; transition: all 0.3s ease;"
                         data-bs-toggle="modal" 
                         data-bs-target="#programModal{{ $program->id }}">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <div class="icon-box d-flex align-items-center justify-content-center bg-light rounded-circle" style="width: 60px; height: 60px;">
                                    @if($program->image)
                                        <img src="{{ asset('images/programs/'.$program->image) }}" alt="Icon" class="img-fluid rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <i class="fas fa-hand-holding-heart fa-2x" style="color: #22d3ee;"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0 text-dark">{{ $program->title }}</h6>
                            </div>
                            <div class="ms-auto">
                                <i class="far fa-heart text-muted hover-red"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="programModal{{ $program->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0">
                                <div class="modal-header border-bottom-0 pb-0">
                                    <h5 class="modal-title fw-bold">{{ $program->title }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-5 mb-3 mb-md-0">
                                            @if($program->image)
                                                <img src="{{ asset('images/programs/'.$program->image) }}" class="img-fluid rounded" alt="{{ $program->title }}">
                                            @else
                                                <img src="https://images.pexels.com/photos/1371360/pexels-photo-1371360.jpeg" class="img-fluid rounded" alt="Default">
                                            @endif
                                        </div>
                                        <div class="col-md-7">
                                            <p class="text-secondary" style="line-height: 1.8;">
                                                {{ $program->description }}
                                            </p>
                                            @if($program->status)
                                                <span class="badge {{ $program->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($program->status) }}
                                                </span>
                                            @endif
                                            <div class="mt-4">
                                                <a href="{{ route('programs.view', $program->id) }}" class="btn btn-sm btn-teal text-white rounded-pill px-4">
                                                    Read Full Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                {{-- Static/Demo Item if no programs exist --}}
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border p-4 shadow-sm hover-float" style="border-radius: 12px;">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fas fa-child fa-2x text-primary"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Child Welfare</h6>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="d-flex justify-content-center mt-5">
            <a href="{{ route('programs.all') }}" class="btn btn-outline-dark rounded-pill px-4"><i class="fas fa-th-large me-2"></i> View all Areas</a>
        </div>
    </div>
</div>
{{-- End of Featured Programs --}}

{{-- Ongoing Project --}}
<div class="bg-light">
    <div class="container bg-white px-2">
        <div class="pt-3 pb-3">
            <h3 class="text-center">Ongoing <span style="color:#22d3ee;">Projects</span></h3>
            <p class="text-center text-secondary">PADMAâ€™s ongoing projects address community needs and promote sustainable development.</p>
        </div>

        {{-- card --}}
        <div id="projectsCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                @php
                    $chunks = $project->chunk(3);
                @endphp
                @foreach($chunks as $chunkIndex => $chunk)
                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                    <div class="row row-cols-1 row-cols-md-3 g-3 px-3">
                        @foreach($chunk as $proj)
                        @php
                            $projectImages = [$proj->image];
                            if (!empty($proj->images)) {
                                $decodedProjectImages = json_decode($proj->images, true);
                                if (is_array($decodedProjectImages)) {
                                    $projectImages = array_merge($projectImages, $decodedProjectImages);
                                }
                            }
                            $projectImages = array_values(array_filter($projectImages));
                        @endphp
                        <div class="col">
                            <div class="card shadow border-0 h-100">
                                <img src="{{ asset('images/project/'.$proj->image) }}" class="card-img-top" alt="activity" width="100%" height="200px" style="object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#projectHomeModal{{ $proj->id }}">
                                <div class="card-body">
                                    <h4 class="card-title">
                                        {{ Str::limit($proj->title, 15, '...') }}
                                    </h4>
                                    <p class="text-secondary" style="font-size: 12px;">
                                        <i class="fas fa-calendar-minus"></i>
                                        {{ \Carbon\Carbon::parse($proj->created_at)->format('d/m/Y h:i a') }}
                                    </p>
                                    <hr>
                                    <p class="card-text py-1">
                                        {{ Str::limit($proj->description, 75,"...") }}
                                    </p>
                                    <a href="{{ route('ongoing.project.view',$proj->id) }}" style="color:#2563eb;"><i class="fa fa-arrow-right" aria-hidden="true"></i> Read More</a>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="projectHomeModal{{ $proj->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content bg-transparent border-0 shadow-none" style="background: transparent !important;">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" onclick="bootstrap.Modal.getOrCreateInstance(document.getElementById('projectHomeModal{{ $proj->id }}')).hide()" aria-label="Close" style="z-index: 3000; background-color: rgba(0,0,0,0.55); border-radius: 50%;"></button>
                                    <div class="modal-body d-flex align-items-center justify-content-center p-0" style="min-height: 100vh; overflow: hidden;">
                                        @if(count($projectImages) > 1)
                                            <div id="projectHomeCarousel{{ $proj->id }}" class="carousel slide w-100 h-100" data-bs-ride="false" data-bs-touch="true" data-bs-interval="false" data-bs-wrap="true">
                                                <div class="carousel-inner h-100">
                                                    @foreach($projectImages as $projectImageIndex => $projectImage)
                                                        <div class="carousel-item h-100 @if($projectImageIndex == 0) active @endif">
                                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                                <img src="{{ asset('images/project/'.$projectImage) }}" class="img-fluid" style="max-width: 100%; max-height: 95vh; height: auto; object-fit: contain;" alt="{{ $proj->title }}">
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#projectHomeCarousel{{ $proj->id }}" data-bs-slide="prev" style="width: 14%; z-index: 1500;">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: drop-shadow(2px 2px 8px rgba(0,0,0,0.9)); width: 3rem; height: 3rem;"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#projectHomeCarousel{{ $proj->id }}" data-bs-slide="next" style="width: 14%; z-index: 1500;">
                                                    <span class="carousel-control-next-icon" aria-hidden="true" style="filter: drop-shadow(2px 2px 8px rgba(0,0,0,0.9)); width: 3rem; height: 3rem;"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            </div>
                                        @else
                                            <img src="{{ asset('images/project/'.$proj->image) }}" class="img-fluid" style="max-width: 100%; max-height: 95vh; height: auto; object-fit: contain;" alt="{{ $proj->title }}">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            
            @if($chunks->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#projectsCarousel" data-bs-slide="prev" style="width: 5%;">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#projectsCarousel" data-bs-slide="next" style="width: 5%;">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            @endif
        </div>
        <div class="d-flex justify-content-center py-5">
            <a href="{{ route('ongoing.project') }}" class="btn btn-logo" style="border-radius:8px;"> <i class="fa-solid fa-eye"></i> VIEW ALL PROJECTS</a>
        </div>
        {{-- card --}}

    </div>
</div>

{{-- Partners & Donors Marquee --}}
@if($partners && count($partners) > 0)
<div class="py-4" style="background:#f8fafc;border-top:1px solid #e5e7eb;border-bottom:1px solid #e5e7eb;">
    <div class="container">
        <div class="text-center mb-3">
            <span class="text-uppercase fw-semibold text-secondary" style="letter-spacing:.12em;font-size:.8rem;">Trusted Partners &amp; Donors</span>
        </div>
    </div>
    <div class="partners-marquee-wrapper overflow-hidden position-relative" style="--speed:35s;">
        <div class="partners-marquee d-flex align-items-center gap-5">
            {{-- doubled for seamless loop --}}
            @foreach([$partners, $partners] as $pGroup)
            @foreach($pGroup as $partner)
            <div class="d-flex flex-column align-items-center justify-content-center partner-item" style="min-width:130px;">
                @if($partner->image)
                <img src="{{ asset('images/partner/'.$partner->image) }}"
                     alt="{{ $partner->name }}"
                     style="max-height:55px;max-width:120px;object-fit:contain;filter:grayscale(40%);opacity:.85;transition:all .3s;"
                     onmouseover="this.style.filter='none';this.style.opacity=1"
                     onmouseout="this.style.filter='grayscale(40%)';this.style.opacity='.85'">
                @else
                <span class="fw-semibold text-secondary small text-center">{{ $partner->name }}</span>
                @endif
            </div>
            @endforeach
            @endforeach
        </div>
    </div>
</div>
@endif
{{-- End Partners Marquee --}}

{{-- Latest News and Events --}}
<div class="bg-light">
    <div class="container bg-white pt-5">
        <div class="py-3">
            <h3 class="text-center">Latest News<span style="color:#22d3ee;"> & Events</span></h3>
            <p class="text-center text-secondary">The sole meaning of life is to serve humanity</p>
        </div>

        <div id="newsCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                @php
                    $newsChunks = $news->chunk(3);
                @endphp
                @foreach($newsChunks as $chunkIndex => $chunk)
                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                    <div class="row row-cols-1 row-cols-md-3 g-4 px-3">
                        @foreach($chunk as $data)
                        @php
                            $newsImages = [$data->image];
                            if (!empty($data->images)) {
                                $decodedNewsImages = json_decode($data->images, true);
                                if (is_array($decodedNewsImages)) {
                                    $newsImages = array_merge($newsImages, $decodedNewsImages);
                                }
                            }
                            $newsImages = array_values(array_filter($newsImages));
                        @endphp
                        <div class="col">
                            <div class="card border-0 shadow h-100">
                                @if($data->image)
                                    <img src="{{ asset('images/news/'.$data->image) }}" class="card-img-top" alt="activity" width="100%" height="200px" style="object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#newsHomeModal{{ $data->id }}">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light" style="height: 200px; width: 100%;">
                                        <i class="fas fa-newspaper fa-4x text-secondary opacity-50"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">{{ Str::limit($data->title, 50 , '...') }}</h5>
                                    <p class="text-secondary small mb-2">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ \Carbon\Carbon::parse($data->created_at ?? now())->format('d M, Y') }}
                                    </p>
                                    <p class="card-text text-muted mb-4 flex-grow-1">
                                        {{ Str::limit(strip_tags($data->description), 100, '...') }}
                                    </p>
                                    <a href="{{ route('latest.news.view',$data->id) }}" class="text-decoration-none fw-bold mt-auto" style="color:#2563eb;">
                                        Read More <i class="fa fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        @if($data->image)
                        <div class="modal fade" id="newsHomeModal{{ $data->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content bg-transparent border-0 shadow-none" style="background: transparent !important;">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" onclick="bootstrap.Modal.getOrCreateInstance(document.getElementById('newsHomeModal{{ $data->id }}')).hide()" aria-label="Close" style="z-index: 3000; background-color: rgba(0,0,0,0.55); border-radius: 50%;"></button>
                                    <div class="modal-body d-flex align-items-center justify-content-center p-0" style="min-height: 100vh; overflow: hidden;">
                                        @if(count($newsImages) > 1)
                                            <div id="newsHomeCarousel{{ $data->id }}" class="carousel slide w-100 h-100" data-bs-ride="false" data-bs-touch="true" data-bs-interval="false" data-bs-wrap="true">
                                                <div class="carousel-inner h-100">
                                                    @foreach($newsImages as $newsImageIndex => $newsImage)
                                                        <div class="carousel-item h-100 @if($newsImageIndex == 0) active @endif">
                                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                                <img src="{{ asset('images/news/'.$newsImage) }}" class="img-fluid" style="max-width: 100%; max-height: 95vh; height: auto; object-fit: contain;" alt="{{ $data->title }}">
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#newsHomeCarousel{{ $data->id }}" data-bs-slide="prev" style="width: 14%; z-index: 1500;">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: drop-shadow(2px 2px 8px rgba(0,0,0,0.9)); width: 3rem; height: 3rem;"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#newsHomeCarousel{{ $data->id }}" data-bs-slide="next" style="width: 14%; z-index: 1500;">
                                                    <span class="carousel-control-next-icon" aria-hidden="true" style="filter: drop-shadow(2px 2px 8px rgba(0,0,0,0.9)); width: 3rem; height: 3rem;"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            </div>
                                        @else
                                            <img src="{{ asset('images/news/'.$data->image) }}" class="img-fluid" style="max-width: 100%; max-height: 95vh; height: auto; object-fit: contain;" alt="{{ $data->title }}">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            
            @if($newsChunks->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#newsCarousel" data-bs-slide="prev" style="width: 5%;">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#newsCarousel" data-bs-slide="next" style="width: 5%;">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            @endif
        </div>
        <div class="d-flex justify-content-center py-5">
            <a href="{{ route('latest.news.all') }}" class="btn btn-logo" style="border-radius:8px;"><i class="fa-solid fa-eye"></i> View all News & Events</a>
        </div>
    </div>
</div>
{{-- End of Latest News and Events --}}


{{-- Volunteer part --}}
<div class="bg-light border-top border-bottom">
    <div class="container">
        <div class="row py-5 px-3">
            <div class="col-md-8 mx-auto text-center">
                <h3 class="text-uppercase text-dark fw-bold mb-3"><span style="color:#0ea5e9;">Become</span> a Volunteer</h3>
                <div class="mx-auto mb-4" style="width: 60px; height: 3px; background: #22d3ee;"></div>
                <p class="text-secondary lead mb-4">
                    Stand with PADMA as a volunteer and bring hope to communities through education, disaster response, health, and livelihood support.
                </p>
                <div>
                    <a href="{{ route('volunterr.opportunities') }}" class="btn btn-logo btn-lg px-5 py-3 fw-bold shadow" style="border-radius: 50px; text-transform: uppercase; letter-spacing: 1px;">
                        <i class="fa-solid fa-user-plus me-2"></i> Register Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- end of volunteer part --}}


{{-- Impact part --}}
<div style="background-image: linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.6)), url('{{asset('img/Impact.jfif')}}'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="container py-4">
        <div class="row align-items-center py-4">
            <div class="col-lg-5 mb-4 mb-lg-0 text-white">
                <h5 class="text-uppercase ls-2 mb-2" style="color: #22d3ee; letter-spacing: 2px; font-size: 0.9rem;">Our Impact</h5>
                <h2 class="display-6 fw-bold mb-3">People and Experience</h2>
                <p class="text-white-50 mb-3 small">
                    PADMA continues to serve communities with dedicated staff and long-term field experience.
                </p>
            </div>

            <div class="col-lg-7">
                <div class="row g-2">
                        <div class="col-md-6 col-12">
                            <div class="p-3 rounded-3 text-center h-100 hover-float" 
                                 style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1);">
                                <div class="mb-2 d-inline-block p-2 rounded-circle" style="background: rgba(34, 211, 238, 0.2);">
                                    <i class="fa-solid fa-users fa-lg" style="color: #22d3ee;"></i>
                                </div>
                                <h3 class="fw-bold text-white mb-0 h2">{{ $staff_total }}</h3>
                                <p class="text-white-50 mb-0 small text-uppercase fw-bold" style="font-size: 0.7rem">Staff</p>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="p-3 rounded-3 text-center h-100 hover-float" 
                                 style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1);">
                                <div class="mb-2 d-inline-block p-2 rounded-circle" style="background: rgba(245, 158, 11, 0.2);">
                                    <i class="fa-solid fa-calendar-check fa-lg" style="color: #f59e0b;"></i>
                                </div>
                                <h3 class="fw-bold text-white mb-0 h2">{{ $years_experience }}</h3>
                                <p class="text-white-50 mb-0 small text-uppercase fw-bold" style="font-size: 0.7rem">Years of Experience</p>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Impact part --}}

{{-- Photo Gallery --}}
<div class="bg-light">
    <div class="container bg-white">
        <div class="pt-5 pb-2">
            <h3 class="text-center">Photo <span style="color:#14b8a6;">Gallery</span></h3>
            <p class="text-center text-secondary">Explore highlights from PADMAâ€™s activities, events, and community engagements.</p>
        </div>

        {{-- photo --}}
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
            @foreach ($gallery as $key => $data)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden position-relative">
                            <div class="position-relative overflow-hidden" style="height: 250px; cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#galleryModalHome"
                                onclick="showHomeGallerySlide({{ $key }})"
                             onmouseenter="this.querySelector('img').style.transform='scale(1.1)'; this.querySelector('.hover-overlay-home').style.opacity='1';"
                             onmouseleave="this.querySelector('img').style.transform='scale(1)'; this.querySelector('.hover-overlay-home').style.opacity='0';">
                            <img src="{{ asset('images/'.$data['type'].'/'.$data['image']) }}" 
                                 class="w-100 h-100" 
                                 style="object-fit: cover; transition: transform 0.3s;"
                                 alt="{{ $data['title'] }}">
                            
                            <!-- Hover Overlay with Title and Zoom -->
                            <div class="hover-overlay-home position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center" 
                                 style="background: rgba(0,0,0,0.7); opacity: 0; transition: opacity 0.3s; pointer-events: none;">
                                <i class="fas fa-search-plus fa-3x text-white mb-3"></i>
                                <p class="text-white fw-bold px-3 text-center mb-1">{{ $data['title'] }}</p>
                                <small class="text-white-50">{{ ucfirst($data['type']) }}</small>
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>

        <div class="modal fade" id="galleryModalHome" tabindex="-1" aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content bg-transparent border-0 shadow-none" style="background: transparent !important;">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" onclick="bootstrap.Modal.getOrCreateInstance(document.getElementById('galleryModalHome')).hide()" aria-label="Close" style="z-index: 3000; background-color: rgba(0,0,0,0.55); border-radius: 50%;"></button>
                    <div class="modal-body d-flex align-items-center justify-content-center p-0" style="min-height: 100vh; overflow: hidden;">
                        <div id="homeGalleryCarousel" class="carousel slide w-100 h-100" data-bs-ride="false" data-bs-touch="true" data-bs-interval="false" data-bs-wrap="true">
                            <div class="carousel-inner h-100">
                                @foreach ($gallery as $key => $data)
                                    <div class="carousel-item h-100 @if($key == 0) active @endif">
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            <img src="{{ asset('images/'.$data['type'].'/'.$data['image']) }}" class="img-fluid" style="max-width: 98vw; max-height: 98vh; width: auto; height: auto; object-fit: contain;" alt="{{ $data['title'] }}">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if(count($gallery) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#homeGalleryCarousel" data-bs-slide="prev" style="width: 14%; z-index: 1500;">
                                <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: drop-shadow(2px 2px 8px rgba(0,0,0,0.9)); width: 3rem; height: 3rem;"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#homeGalleryCarousel" data-bs-slide="next" style="width: 14%; z-index: 1500;">
                                <span class="carousel-control-next-icon" aria-hidden="true" style="filter: drop-shadow(2px 2px 8px rgba(0,0,0,0.9)); width: 3rem; height: 3rem;"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- button --}}
        <div class="d-flex justify-content-center py-5">
            <a href="{{ route('photo.all') }}" class="btn btn-logo" style="border-radius:8px;"><i class="fa-solid fa-eye"></i> See all Photos</a>
        </div>
    </div>
</div>
{{-- End of Photo Gallery --}}

{{-- Success Stories --}}
<div class="stories-testimonial py-5" style="background: linear-gradient(135deg, #0b2538 0%, #134e6f 45%, #1e7ca0 100%);">
    <div class="container">
        <div class="text-center mb-5 text-white">
            <h3 class="fw-bold">Testimonial</h3>
            <p class="mb-0" style="color:#d9ecf8;">Real stories of transformation and hope from the communities we serve.</p>
        </div>

        @if($stories->count() > 0)
            <div id="homeStoriesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-touch="true" data-bs-pause="hover">
                <div class="carousel-inner">
                    @foreach($stories as $index => $story)
                        <div class="carousel-item @if($index === 0) active @endif">
                            <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
                                <div class="text-center px-3 py-4 py-lg-5 rounded-4 shadow border" style="max-width: 980px; background: rgba(255,255,255,0.94); border-color: rgba(14,165,233,0.35) !important;">
                                    <div class="d-flex justify-content-center mb-3">
                                        @if($story->image)
                                            <img src="{{ asset('images/stories/'.$story->image) }}" class="story-avatar" alt="{{ $story->title }}">
                                        @else
                                            <img src="{{ asset('img/testimonial.jpg') }}" class="story-avatar" alt="{{ $story->title }}">
                                        @endif
                                    </div>

                                    <h4 class="fw-bold mb-1" style="color:#0f172a;">{{ $story->beneficiary_name ?? 'Success Story' }}</h4>
                                    @if(!empty($story->date))
                                        <div class="text-secondary mb-3">{{ \Carbon\Carbon::parse($story->date)->format('M d, Y') }}</div>
                                    @else
                                        <div class="mb-3"></div>
                                    @endif

                                    <p class="fs-5" style="line-height: 1.9; color:#334155;">
                                        <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                                        {{ Str::limit(strip_tags($story->description), 300) }}
                                        <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#homeStoriesCarousel" data-bs-slide="prev" aria-label="Previous">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color:#ef233c; border-radius:50%; padding:20px;"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#homeStoriesCarousel" data-bs-slide="next" aria-label="Next">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="background-color:#ef233c; border-radius:50%; padding:20px;"></span>
                </button>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-heart fa-3x mb-3" style="color:#0f766e;"></i>
                <p class="text-secondary mb-0">No success stories available yet.</p>
            </div>
        @endif
    </div>
</div>
{{-- End of Success Stories --}}

{{-- subscription part --}}
<div class="py-5" style="background: linear-gradient(to right, #f8f9fa, #eef2ff);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white shadow-sm rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-paper-plane fa-2x" style="color: #22d3ee;"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Stay Connected <span style="color: #f59e0b;">With Us</span></h3>
                    <p class="text-muted">Subscribe to our newsletter to receive the latest updates, news, and impact stories directly to your inbox.</p>
                </div>

                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    @if (session()->has('success'))
                        <div class="alert alert-success text-center mb-4">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    <form id="subscribeForm" action="{{ route('user.subscribe') }}" method="post" class="row g-3 justify-content-center">
                        @csrf
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="far fa-user text-muted"></i></span>
                                <input type="text" name="name" class="form-control bg-light border-start-0 ps-0" placeholder="Your Name" value="{{ old('name') }}">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1 text-start">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5">
                             <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="far fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-start-0 ps-0" placeholder="Your Email Address" value="{{ old('email') }}">
                            </div>
                             @error('email')
                                <div class="text-danger small mt-1 text-start">{{ $message }}</div>
                            @enderror
                        </div>
                        <input type="hidden" name="g-recaptcha-response" id="subscribeRecaptchaToken">
                        <div class="col-12 text-center">
                            @error('g-recaptcha-response')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-logo w-100 fw-bold text-white shadow-sm" type="submit" style="border: none;">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- end of subscription part --}}
@endsection

@push('js')

<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>

<script>
    // Move all modals to body so they work even when inside hidden carousel slides
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.modal').forEach(function(modal) {
            document.body.appendChild(modal);
        });
    });

    function showHomeGallerySlide(index) {
        var carouselElement = document.getElementById('homeGalleryCarousel');
        if (!carouselElement) {
            return;
        }
        var carousel = bootstrap.Carousel.getOrCreateInstance(carouselElement, {
            interval: false,
            ride: false
        });
        carousel.to(index);
    }

    document.addEventListener('DOMContentLoaded', function() {
        var subscribeForm = document.getElementById('subscribeForm');
        if (!subscribeForm || typeof grecaptcha === 'undefined') {
            return;
        }

        subscribeForm.addEventListener('submit', function(e) {
            var tokenField = document.getElementById('subscribeRecaptchaToken');
            if (tokenField && tokenField.value) {
                return;
            }

            e.preventDefault();
            grecaptcha.ready(function() {
                grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'subscribe' }).then(function(token) {
                    if (tokenField) {
                        tokenField.value = token;
                    }
                    subscribeForm.submit();
                });
            });
        });
    });
</script>

@endpush
