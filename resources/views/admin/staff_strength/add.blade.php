@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Add Staff</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif

                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('staff.store') }}" method="post">
                        @csrf

                        <div class="col-md-12">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <input type="text" name="category" id="category" value="{{ old('category') }}" class="form-control @error('category') is-invalid @enderror" placeholder="e.g. Regular, Part-time">
                            @error('category')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="male" class="form-label">Male <span class="text-danger">*</span></label>
                            <input type="number" name="male" id="male" value="{{ old('male', 0) }}" class="form-control @error('male') is-invalid @enderror" min="0">
                            @error('male')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="female" class="form-label">Female <span class="text-danger">*</span></label>
                            <input type="number" name="female" id="female" value="{{ old('female', 0) }}" class="form-control @error('female') is-invalid @enderror" min="0">
                            @error('female')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="total" class="form-label">Total <span class="text-danger">*</span></label>
                            <input type="number" name="total" id="total" value="{{ old('total', 0) }}" class="form-control @error('total') is-invalid @enderror" min="0">
                            @error('total')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12">
                            <label for="order" class="form-label">Order</label>
                            <input type="number" name="order" id="order" value="{{ old('order', 0) }}" class="form-control" min="0">
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
