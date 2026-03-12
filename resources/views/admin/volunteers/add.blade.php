@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Add Volunteer Position</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif
                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('volunteers.store') }}" method="post">
                        @csrf
                        <div class="col-md-12">
                            <label for="position_name" class="form-label">Position Name <span class="text-danger">*</span></label>
                            <input type="text" name="position_name" class="form-control @error('position_name') is-invalid @enderror" id="position_name" placeholder="e.g., Field Worker, Teacher, Medical Assistant" value="{{ old('position_name') }}">
                            @error('position_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="description" class="form-label">Job Description <span class="text-danger">*</span></label>
                            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="6" placeholder="Describe responsibilities, requirements, and what the volunteer will do">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>Open - Accepting Applications</option>
                                <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed - Not Accepting</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit"><i class='bx bx-save'></i> Create Position</button>
                            <a href="{{ route('volunteers.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
