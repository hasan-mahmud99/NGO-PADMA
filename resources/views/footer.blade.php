{{-- Footer started --}}
<footer class="pt-5 pb-3" style="background-color: #0f4c59; color: #fff;">
    <div class="container">
        <div class="row gy-4">
            {{-- logo and short description --}}
            <div class="col-lg-3 col-md-6">
                <div class="mb-3">
                    <img src="{{ asset('images/application/padma-logo.svg') }}" alt="Logo" style="height: 60px; width: auto; background: #fff; padding: 5px; border-radius: 4px;">
                </div>
                <p class="text-white-50 small text-justify">
                    PADMA (Polly Advancement & Disaster Management Association) is a community-focused organization working to improve lives in disaster-prone and underserved areas through education, disaster management, health & nutrition, and WASH initiatives.
                </p>
            </div>

            {{-- Who we are --}}
            <div class="col-lg-2 col-md-6 offset-lg-1">
                <h5 class="text-white mb-3 fw-bold">Who we are</h5>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-2"><a href="{{ route('about.us') }}" class="text-white-50 text-decoration-none hover-white">About PADMA</a></li>
                    <li class="mb-2"><a href="{{ route('vision.mission') }}" class="text-white-50 text-decoration-none hover-white">Mission & Vision</a></li>
                    <li class="mb-2"><a href="{{ route('origin_affilation') }}" class="text-white-50 text-decoration-none hover-white">Origin and legal Affiliation</a></li>
                    <li class="mb-2"><a href="{{ route('partner.donor') }}" class="text-white-50 text-decoration-none hover-white">Our Partners and Donor</a></li>
                </ul>
            </div>

            {{-- What we do --}}
            <div class="col-lg-2 col-md-6">
                <h5 class="text-white mb-3 fw-bold">What we do</h5>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-2"><a href="{{ route('ongoing.project') }}" class="text-white-50 text-decoration-none hover-white">Ongoing Project</a></li>
                    <li class="mb-2"><a href="{{ route('project.archieve') }}" class="text-white-50 text-decoration-none hover-white">Project Archive</a></li>
                    <li class="mb-2"><a href="{{ route('programs.all') }}" class="text-white-50 text-decoration-none hover-white">Programs</a></li>
                </ul>
            </div>

            {{-- HELP --}}
            <div class="col-lg-2 col-md-6">
                <h5 class="text-white mb-3 fw-bold">HELP</h5>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-2"><a href="{{ route('faq') }}" class="text-white-50 text-decoration-none hover-white">FAQ</a></li>
                    <li class="mb-2"><a href="{{ route('donate') }}" class="text-white-50 text-decoration-none hover-white">Donate</a></li>
                    <li class="mb-2"><a href="{{ route('policy.guideline') }}" class="text-white-50 text-decoration-none hover-white">Policy & Guideline</a></li>
                    <li class="mb-2"><a href="{{ route('volunterr.opportunities') }}" class="text-white-50 text-decoration-none hover-white">Volunteer Opportunities</a></li>
                </ul>
            </div>

            {{-- CONTACT --}}
            <div class="col-lg-2 col-md-6">
                <h5 class="text-white mb-3 fw-bold">CONTACT</h5>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-3 d-flex">
                        <i class="fas fa-map-marker-alt mt-1 me-2" style="color:#f87171;"></i>
                        <span>Birgaon Bazar, P.O: Birgaon Bazar-3001, P.S: Shantiganj, District: Sunamganj, Bangladesh</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="fas fa-phone-alt mt-1 me-2" style="color:#f87171;"></i>
                        <span>01712-330109</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="fas fa-thin fa-envelope mt-1 me-2" style="color:#f87171;"></i>
                        <span>sazzadpadma@gmail.com</span>
                    </li>
                </ul>
                <div class="mt-3">
                    <a href="{{ application()->facebook }}" target="_blank" class="text-white me-3 footer-social"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ application()->twitter }}" target="_blank" class="text-white me-3 footer-social"><i class="fab fa-twitter"></i></a>
                    <a href="{{ application()->instagram }}" target="_blank" class="text-white me-3 footer-social"><i class="fab fa-instagram"></i></a>
                    <a href="{{ application()->youtube }}" target="_blank" class="text-white footer-social"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

{{-- Back to top --}}
<a href="#" class="btn btn-logo shadow position-fixed bottom-0 end-0 m-3 rounded-circle text-white back-to-top" style="z-index: 1000; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
    <i class="fa fa-arrow-up"></i>
</a>

{{-- Copyright --}}
<div style="background: #0b3a43; border-top: 1px solid rgba(255,255,255,0.1);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
               <small class="text-white-50">Copyright © {{ date('Y') }} PADMA. All rights reserved.</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
               <small class="text-white-50">Developed By: <span style="color:#f87171;">Hope IT Solutions</span></small>
            </div>
        </div>
    </div>
</div>
