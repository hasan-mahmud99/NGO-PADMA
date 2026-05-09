@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
@endpush

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Add Latest News</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif
                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('news.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableTextEditor" checked>
                                <label class="form-check-label" for="enableTextEditor">Enable Text Editor</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="" placeholder="Enter News Title">
                            @error('title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="img" class="form-label">Main Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="img" required>
                            <span class="text-info">Image Dimension Must be (725 X 375) and maximum size 300 kb.</span>
                            @error('image')
                                <div class="text-danger">{{ $message }}</div>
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
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control rich-editor @error('description') is-invalid @enderror" rows="6">{!! old('description', '') !!}</textarea>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script>
    $(function () {
        function initEditor() {
            if (!$('#description').next('.note-editor').length) {
                $('#description').summernote({
                    height: 240,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'blockquote']],
                        ['view', ['codeview']]
                    ]
                });
            }
        }

        function destroyEditor() {
            if ($('#description').next('.note-editor').length) {
                $('#description').summernote('destroy');
            }
        }

        initEditor();

        $('#enableTextEditor').on('change', function () {
            if ($(this).is(':checked')) {
                initEditor();
            } else {
                destroyEditor();
            }
        });
    });
</script>
@endpush
