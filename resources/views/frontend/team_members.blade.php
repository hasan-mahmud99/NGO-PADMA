@extends('main')

@section('content')

<section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/map.png') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
        <div class="d-flex justify-content-center">
            <ol class="breadcrumb justify-content-center text-uppercase">
                <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
                <li><span class="text-white mx-2">/</span></li>
                <li class="text-warning">About Us</li>
            </ol>
        </div>
        <h2 class="text-white fw-bold">Our People</h2>
        <p class="text-light">Executive Committee, Advisory Committee, and staff overview.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container" data-aos="fade-up">

        <div class="section-title mb-4 text-center">
            <h2>Executive Committee</h2>
            <p class="text-secondary">Leadership team guiding PADMA's strategic direction.</p>
        </div>

        <div class="row g-4 mb-5">
            @forelse($committee as $member)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="pt-3">
                            @if($member->photo)
                                <img src="{{ asset('images/executive_committee/'.$member->photo) }}" alt="{{ $member->name }}" class="rounded-circle" width="120" height="120" style="object-fit:cover;">
                            @else
                                <img src="{{ asset('img/testimonial.jpg') }}" alt="{{ $member->name }}" class="rounded-circle" width="120" height="120" style="object-fit:cover;">
                            @endif
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $member->name }}</h6>
                            <div class="text-primary small fw-semibold">{{ $member->designation }}</div>
                            @if($member->educational_qualification)
                                <div class="small text-muted">{{ $member->educational_qualification }}</div>
                            @endif
                            @if($member->occupation)
                                <div class="small text-muted">{{ $member->occupation }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">No executive committee members available.</div>
            @endforelse
        </div>

        <div class="section-title mb-4 text-center">
            <h2>Advisory Committee</h2>
            <p class="text-secondary">Senior advisors supporting policy and program quality.</p>
        </div>

        <div class="row g-4 mb-5">
            @forelse($advisory as $member)
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="pt-3">
                            @if($member->photo)
                                <img src="{{ asset('images/advisory_committee/'.$member->photo) }}" alt="{{ $member->name }}" class="rounded-circle" width="130" height="130" style="object-fit:cover;">
                            @else
                                <img src="{{ asset('img/testimonial.jpg') }}" alt="{{ $member->name }}" class="rounded-circle" width="130" height="130" style="object-fit:cover;">
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">{{ $member->name }}</h5>
                            @if($member->designation)
                                <div class="text-primary fw-semibold">{{ $member->designation }}</div>
                            @endif
                            @if($member->organization)
                                <div class="text-muted mt-2">{{ $member->organization }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">No advisory committee members available.</div>
            @endforelse
        </div>

        <div class="section-title mb-4 text-center">
            <h2>Staff</h2>
            <p class="text-secondary">Category-wise staffing overview.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="table-responsive bg-white shadow-sm rounded">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Type of Staff</th>
                                <th class="text-center">Male</th>
                                <th class="text-center">Female</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staffStrength as $row)
                                <tr>
                                    <td>{{ $row->category }}</td>
                                    <td class="text-center">{{ $row->male }}</td>
                                    <td class="text-center">{{ $row->female }}</td>
                                    <td class="text-center fw-bold">{{ $row->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No staff data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
