
<div class="bg-white sticky-top shadow-sm">
  <div class="container">
        @php
            $appSetting = application();
            $mainLogoFile = $appSetting->main_logo ?? null;
            $mainLogoUrl = ($mainLogoFile && file_exists(public_path('images/application/' . $mainLogoFile)))
                ? asset('images/application/' . $mainLogoFile)
                : asset('img/Padma_logo.jpg');
        @endphp
    <nav class="navbar navbar-expand-lg navbar-light py-2">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                        <img src="{{ $mainLogoUrl }}" alt="PADMA Logo" style="height: 40px; width: auto; object-fit: contain;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarNav" aria-labelledby="navbarNavLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="navbarNavLabel">Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Home -->
                    <li class="nav-item">
                        <a href="{{ url('/') }}" class="nav-link fw-bold text-dark px-3 {{ request()->is('/') ? 'active text-primary' : '' }}">HOME</a>
                    </li>

                    <!-- About us -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold text-dark px-3" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            ABOUT US
                        </a>
                        <ul class="dropdown-menu shadow border-0" aria-labelledby="aboutDropdown">
                            <li><a class="dropdown-item py-2" href="{{ route('about.us') }}">About PADMA</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('about.objectives') }}">Objectives</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('vision.mission') }}">Mission, Vision & Values</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('team.members') }}">Members</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('cheif.message') }}">Message of the Executive</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('origin_affilation') }}">Legal Affiliation</a></li>
                        </ul>
                    </li>

                    <!-- Programs -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold text-dark px-3" href="#" id="programsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            PROGRAMS
                        </a>
                        <ul class="dropdown-menu shadow border-0" aria-labelledby="programsDropdown">
                            <li><a class="dropdown-item py-2" href="{{ route('programs.all') }}">Featured Programs</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('ongoing.project') }}">Ongoing Projects</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('project.archieve') }}">Project Archive</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('success.stories') }}">Success Stories</a></li>
                        </ul>
                    </li>

                    <!-- Get Involved -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold text-dark px-3" href="#" id="involvedDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            GET INVOLVED
                        </a>
                        <ul class="dropdown-menu shadow border-0" aria-labelledby="involvedDropdown">
                            <li><a class="dropdown-item py-2" href="{{ route('volunterr.opportunities') }}">Volunteer</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('donate') }}">Donate</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('invoked.career') }}">Career</a></li>
                        </ul>
                    </li>

                    <!-- News -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold text-dark px-3" href="#" id="newsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            NEWS/MEDIA
                        </a>
                        <ul class="dropdown-menu shadow border-0" aria-labelledby="newsDropdown">
                            <li><a class="dropdown-item py-2" href="{{ route('latest.news.all') }}">Latest News</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('publication') }}">Publications</a></li>
                        </ul>
                    </li>

                    <!-- Contact -->
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" class="nav-link fw-semibold text-dark px-3">CONTACT</a>
                    </li>
                    
                    <!-- Donate Button -->
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="{{ route('donate') }}" class="btn btn-logo text-white fw-bold px-4 rounded-pill shadow-sm">DONATE</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
  </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function(){
    // make it as accordion for smaller screens
    if (window.innerWidth > 992) {
        document.querySelectorAll('.navbar .nav-item').forEach(function(everyitem){
            everyitem.addEventListener('mouseover', function(e){
                let el_link = this.querySelector('a[data-bs-toggle]');
                if(el_link != null){
                    let nextEl = el_link.nextElementSibling;
                    el_link.classList.add('show');
                    nextEl.classList.add('show');
                }
            });
            everyitem.addEventListener('mouseleave', function(e){
                let el_link = this.querySelector('a[data-bs-toggle]');

                if(el_link != null){
                    let nextEl = el_link.nextElementSibling;
                    el_link.classList.remove('show');
                    nextEl.classList.remove('show');
                }
            })
        });
        }
    });
</script>
