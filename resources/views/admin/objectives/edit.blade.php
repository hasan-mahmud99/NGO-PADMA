@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0 text-uppercase">Edit Objective</h6>
            <a href="{{ route('objectives.index') }}" class="btn btn-secondary btn-sm">← Back to List</a>
        </div>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session()->get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('objectives.update', $objective->id) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="col-md-12">
                            <label for="objective" class="form-label">Objective <span class="text-danger">*</span></label>
                            <textarea id="objective" name="objective" rows="3"
                                class="form-control @error('objective') is-invalid @enderror">{{ old('objective', $objective->objective) }}</textarea>
                            @error('objective')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="order" class="form-label">Display Order</label>
                            <input type="number" id="order" name="order" class="form-control"
                                value="{{ old('order', $objective->order) }}" min="0">
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Update Objective</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
