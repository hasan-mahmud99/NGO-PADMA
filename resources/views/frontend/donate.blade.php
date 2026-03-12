@extends('main')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs" style="background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('img/donation.jpg') }}'); background-position: center; background-size: cover;">
    <div class="container text-center">
      <div class="d-flex justify-content-center">
        <ol class="breadcrumb justify-content-center text-uppercase">
            <li><a href="{{ url('/') }}" class="text-white">Home</a></li>
            <li><span class="text-white mx-2">/</span></li>
            <li class="text-warning">Get Involved</li>
        </ol>
      </div>
      <h2 class="text-white fw-bold">Make a Donation</h2>
      <p class="text-light">Your contribution can change a life today.</p>
    </div>
  </section>
  <!-- End Breadcrumbs -->

    <!-- ======= Donation Section ======= -->
  <section id="donate" class="contact bg-light py-5">
    <div class="container bg-white shadow rounded p-4" data-aos="fade-up">

        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <img src="{{ asset('img/donation.jpg') }}" class="img-fluid rounded shadow-lg" alt="Donation Cause" style="width:100%; object-fit: cover; height: 400px;">
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <h6 class="text-uppercase text-danger fw-bold mb-2">Join Our Mission</h6>
                <h2 class="fw-bold text-dark mb-4">We Need Your Support to Create Impact</h2>
                <p class="text-secondary lead">
                    Every donation, big or small, helps us provide essential resources to those in need. From education to disaster relief, your generosity fuels our efforts to build a better future for the community.
                </p>
                <div class="mt-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fa-solid fa-check-circle text-success fs-4 me-3"></i>
                        <span class="fs-5">Support Educational Programs</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fa-solid fa-check-circle text-success fs-4 me-3"></i>
                        <span class="fs-5">Disaster Relief & Rehabilitation</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-check-circle text-success fs-4 me-3"></i>
                        <span class="fs-5">Healthcare & Nutrition</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row py-5">
            {{-- Left Column: Payment Instructions --}}
            <div class="col-md-4 mb-4">
                <h4 class="text-danger border-bottom pb-2 mb-3">Payment Channels</h4>
                <div class="d-flex flex-column gap-3">
                    @if($paymentMethods->count() > 0)
                        @foreach($paymentMethods as $method)
                            <div class="card border-0 shadow-sm bg-light">
                                <div class="card-body p-3 d-flex align-items-center">
                                    <div class="me-3" style="width: 60px; text-align: center;">
                                        @if($method->icon_image)
                                            <img src="{{ asset('storage/'.$method->icon_image) }}" alt="{{ $method->type }}" class="img-fluid rounded">
                                        @elseif($method->type == 'bank')
                                            <i class="fa-solid fa-building-columns fa-2x text-secondary"></i>
                                        @elseif(in_array($method->type, ['bkash', 'nagad', 'rocket', 'upay', 'visa']))
                                            <img src="{{ asset('img/'.$method->type.'.png') }}" alt="{{ $method->type }}" class="img-fluid rounded">
                                        @else
                                            <i class="fa-solid fa-money-bill-wave fa-2x text-success"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-uppercase">{{ $method->type == 'bank' ? $method->account_name : $method->type }}</h6>
                                        <p class="mb-0 fs-5 text-dark font-monospace">{{ $method->account_number }}</p>
                                        @if($method->type == 'bank' && $method->bank_details)
                                            <div class="small text-muted mt-1">
                                                @if(isset($method->bank_details['bank_name']))
                                                    <div>{{ $method->bank_details['bank_name'] }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Payment methods will be available soon.</p>
                    @endif
                </div>
            </div>

            {{-- Right Column: Donation Form --}}
            <div class="col-md-8">
                 <div class="card border shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0"><i class="fa-solid fa-hand-holding-heart me-2"></i> Submit Donation Details</h4>
                    </div>
                    <div class="card-body p-4">
                        @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fa-solid fa-check-circle"></i> {{ session()->get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('donation.submit') }}" method="POST">
                            @csrf
                            
                            {{-- Payment Method Selection Grid --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold">Select Payment Method <span class="text-danger">*</span></label>
                                <div class="row row-cols-2 row-cols-md-4 g-3">
                                    @foreach($paymentMethods as $method)
                                    <div class="col">
                                        <input type="radio" class="btn-check" name="payment_method_id" id="method_{{ $method->id }}" value="{{ $method->id }}" {{ old('payment_method_id') == $method->id ? 'checked' : '' }} required>
                                        <label class="btn btn-outline-light text-dark border w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3 position-relative" for="method_{{ $method->id }}">
                                            <div style="height: 50px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                                                @if($method->icon_image)
                                                    <img src="{{ asset('storage/'.$method->icon_image) }}" alt="{{ $method->type }}" style="max-height: 40px; max-width: 100%;">
                                                @elseif($method->type == 'bank')
                                                    <i class="fa-solid fa-building-columns fa-2x text-secondary"></i>
                                                @elseif(in_array($method->type, ['bkash', 'nagad', 'rocket', 'upay', 'visa']))
                                                    <img src="{{ asset('img/'.$method->type.'.png') }}" alt="{{ $method->type }}" style="max-height: 40px; max-width: 100%;">
                                                @else
                                                    <i class="fa-solid fa-money-bill-wave fa-2x text-success"></i>
                                                @endif
                                            </div>
                                            <span class="small fw-bold text-uppercase">{{ $method->type }}</span>
                                            <div class="check-icon position-absolute top-0 end-0 p-1 text-danger" style="display: none;">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                @error('payment_method_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="donor_name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" name="donor_name" id="donor_name" 
                                           class="form-control @error('donor_name') is-invalid @enderror" 
                                           placeholder="Enter your full name" 
                                           value="{{ old('donor_name') }}" required>
                                    @error('donor_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="donor_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="donor_phone" id="donor_phone" 
                                           class="form-control @error('donor_phone') is-invalid @enderror" 
                                           placeholder="e.g., +8801XXXXXXXXX" 
                                           value="{{ old('donor_phone') }}" required>
                                    @error('donor_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Donation Amount (৳) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">৳</span>
                                        <input type="number" name="amount" id="amount" 
                                            class="form-control @error('amount') is-invalid @enderror" 
                                            placeholder="Enter amount" 
                                            min="1" step="0.01"
                                            value="{{ old('amount') }}" required>
                                    </div>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="transaction_id" class="form-label">Transaction ID / Reference <span class="text-danger">*</span></label>
                                    <input type="text" name="transaction_id" id="transaction_id" 
                                           class="form-control @error('transaction_id') is-invalid @enderror" 
                                           placeholder="Enter TrxID" 
                                           value="{{ old('transaction_id') }}" required>
                                    @error('transaction_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="fa-solid fa-triangle-exclamation me-2 fs-4"></i>
                                <div>
                                    Please send the money to the selected account number first, then copy the <strong>Transaction ID</strong> and paste it here to confirm your donation.
                                </div>
                            </div>

                            <button type="submit" class="btn btn-danger btn-lg w-100 py-3 fw-bold text-uppercase shadow-sm">
                                <i class="fa-solid fa-paper-plane me-2"></i> Confirm Donation
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .btn-check:checked + .btn {
                border-color: #dc3545 !important;
                background-color: #fff5f5 !important;
                box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
            }
            .btn-check:checked + .btn .check-icon {
                display: block !important;
            }
        </style>
      </div>
    </div>
  </section>
  <!-- End Project ArchievePartner and Donor Section -->

@endsection
