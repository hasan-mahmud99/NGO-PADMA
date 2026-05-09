{{-- Footer started --}}
@php
    $appSetting = application();
    $mainLogoFile = $appSetting->main_logo ?? null;
    $mainLogoUrl = ($mainLogoFile && file_exists(public_path('images/application/' . $mainLogoFile)))
        ? asset('images/application/' . $mainLogoFile)
        : asset('images/application/padma-logo.svg');

    $footerContact = footer_contact();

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
<footer class="pt-5 pb-3" style="background-color: #0f4c59; color: #fff;">
    <div class="container">
        <div class="row gy-4">
            {{-- logo and short description --}}
            <div class="col-lg-3 col-md-6">
                <div class="mb-3">
                    <img src="{{ $mainLogoUrl }}" alt="Logo" style="height: 60px; width: auto; background: #fff; padding: 5px; border-radius: 4px;">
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
                        <span>{{ $footerContact->address ?? '' }}</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="fas fa-phone-alt mt-1 me-2" style="color:#f87171;"></i>
                        <span>{{ $footerContact->mobile ?? '' }}</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="fas fa-thin fa-envelope mt-1 me-2" style="color:#f87171;"></i>
                        <span>{{ $footerContact->email ?? '' }}</span>
                    </li>
                </ul>
                @if($socialLinks['facebook'] || $socialLinks['twitter'] || $socialLinks['instagram'] || $socialLinks['youtube'])
                <div class="mt-3 d-flex align-items-center gap-3">
                    @if($socialLinks['facebook'])
                        <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="noopener noreferrer" class="text-white footer-social" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if($socialLinks['twitter'])
                        <a href="{{ $socialLinks['twitter'] }}" target="_blank" rel="noopener noreferrer" class="text-white footer-social" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    @endif
                    @if($socialLinks['instagram'])
                        <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="noopener noreferrer" class="text-white footer-social" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if($socialLinks['youtube'])
                        <a href="{{ $socialLinks['youtube'] }}" target="_blank" rel="noopener noreferrer" class="text-white footer-social" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    @endif
                </div>
                @endif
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
