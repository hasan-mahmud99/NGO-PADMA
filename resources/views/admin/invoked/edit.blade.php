@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Edit Career Post</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('invoked.update',$file->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12">
                            <label for="name" class="form-label">Title<span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ $file->name }}">
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Thumbnail Image</label>
                            @if(!empty($file->thumbnail))
                                <div class="mb-2">
                                    <img src="{{ asset('images/invoked/'.$file->thumbnail) }}" alt="Thumbnail" style="height:100px; object-fit:cover; border-radius:6px;">
                                    <small class="d-block text-muted mt-1">Current thumbnail. Upload a new one to replace it.</small>
                                </div>
                            @endif
                            <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="form-control">
                            @error('thumbnail')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="file" class="form-label">Upload PDF / File</label>
                            <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror">
                            <small class="text-muted">Current file: {{ $file->file }}. Leave blank to keep it.</small>
                            @error('file')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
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
