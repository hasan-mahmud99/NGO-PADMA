@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Add Ongoing Project</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif
                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('project.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12">
                            <label for="program_id" class="form-label">Program (Optional)</label>
                            <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror">
                                <option value="">-- No Program --</option>
                                @foreach(($programs ?? []) as $program)
                                    <option value="{{ $program->id }}" {{ (string)old('program_id') === (string)$program->id ? 'selected' : '' }}>
                                        {{ $program->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('program_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="" placeholder="Enter Title">
                            @error('title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="img" class="form-label">Main Image<span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="img" required>
                            <span class="text-info">Image Dimension Must be (725 X 375) and maximum size 300 kb.</span>
                            @error('image')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="images" class="form-label">Additional Images (Optional)</label>
                            <input type="file" name="images[]" class="form-control @error('images.*') is-invalid @enderror" id="images" multiple>
                            <span class="text-info">You can select multiple images. Max 5MB per image.</span>
                            @error('images.*')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="end_date" class="form-label">End Date (Optional)</label>
                            <input type="date" name="end_date" class="form-control" id="end_date">
                            <div class="form-text">The project will automatically move to archive after this date.</div>
                        </div>

                        <div class="col-md-12">
                            <label for="partner" class="form-label">Partner/Donor <span class="text-muted small">(Optional)</span></label>
                            <input type="text" name="partner" class="form-control" id="partner" value="{{ old('partner') }}" placeholder="e.g. BRAC, UNICEF, EU">
                        </div>

                        <div class="col-md-12">
                            <label for="description" class="form-label">Description<span class="text-danger">*</span></label>
                            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3">

                            </textarea>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
