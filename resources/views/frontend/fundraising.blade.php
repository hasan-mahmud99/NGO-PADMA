@extends('main')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ url('/') }}">Home</a></li>
        <li>Get Involved</li>
      </ol>
      <h2>Fundraising</h2>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Project Archieve Section ======= -->
  <section id="contact" class="contact bg-light p-0">
    <div class="container bg-white py-5" data-aos="fade-up">
      <div class="section-title">
        <h2>Fundraising</h2>
        <div style="background-image: url('{{ asset('img/fund.jpg') }}'); background-size:cover;" class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-12 mx-auto text-center">
                        <h6 class="text-warning text-center">Together we can do more</h6>
                        <h1 class="text-white text-center">Join our fundraising effort to turn compassion into action and hope into lasting change.</h1>
                        <a href="{{ route('donate') }}" class="btn btn-primary mt-3"><i class="fa-solid fa-link"></i> Support This Campaign</a>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Project ArchievePartner and Donor Section -->

@endsection
