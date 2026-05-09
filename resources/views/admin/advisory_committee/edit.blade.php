@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Edit Advisory Committee Member</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif

                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('advisory.update', $member->id) }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="col-md-12">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $member->name) }}" class="form-control @error('name') is-invalid @enderror">
                            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12">
                            <label for="designation" class="form-label">Designation</label>
                            <input type="text" name="designation" id="designation" value="{{ old('designation', $member->designation) }}" class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label for="organization" class="form-label">Organization / Affiliation</label>
                            <input type="text" name="organization" id="organization" value="{{ old('organization', $member->organization) }}" class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                            @error('photo')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12">
                            <label for="order" class="form-label">Order</label>
                            <input type="number" name="order" id="order" value="{{ old('order', $member->order) }}" class="form-control" min="0">
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
