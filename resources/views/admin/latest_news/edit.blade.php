@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
@endpush

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Edit Latest  News</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('update'))
                    <div class="alert alert-success">{{ session()->get('update') }}</div>
                @endif
                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('news.update',$news->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableTextEditor" checked>
                                <label class="form-check-label" for="enableTextEditor">Enable Text Editor</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ $news->title }}">
                            @error('title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">All Images:</label>
                            <div class="alert alert-info">
                                <small><i class="fas fa-info-circle"></i> The first image is your main/cover image. You can delete any image and upload new ones.</small>
                            </div>
                            <div class="row">
                                {{-- Main Image --}}
                                <div class="col-md-3 mb-3">
                                    <div class="border rounded p-2">
                                        <img src="{{ asset('images/news/'.$news->image) }}" alt="" class="img-thumbnail w-100" style="height: 150px; object-fit: cover;">
                                        <div class="mt-2">
                                            <span class="badge bg-primary">Main Image</span>
                                            <div class="form-check mt-1">
                                                <input class="form-check-input" type="checkbox" name="delete_main_image" value="1" id="delete_main">
                                                <label class="form-check-label small text-danger" for="delete_main">
                                                    <i class="fas fa-trash"></i> Delete
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Additional Images --}}
                                @if($news->images)
                                    @foreach(json_decode($news->images, true) as $index => $img)
                                    <div class="col-md-3 mb-3">
                                        <div class="border rounded p-2">
                                            <img src="{{ asset('images/news/'.$img) }}" alt="" class="img-thumbnail w-100" style="height: 150px; object-fit: cover;">
                                            <div class="mt-2">
                                                <span class="badge bg-secondary">Image {{ $index + 2 }}</span>
                                                <div class="form-check mt-1">
                                                    <input class="form-check-input" type="checkbox" name="delete_images[]" value="{{ $img }}" id="delete_{{ $index }}">
                                                    <label class="form-check-label small text-danger" for="delete_{{ $index }}">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <label for="image" class="form-label">Replace Main Image (Optional)</label>
                            <input type="file" name="image" class="form-control" id="image">
                            <span class="text-info">Upload a new main/cover image. Dimension: (725 X 375), Max: 300 KB.</span>
                        </div>
                        
                        <div class="col-md-12">
                            <label for="images" class="form-label">Add More Images (Optional)</label>
                            <input type="file" name="images[]" class="form-control" id="images" multiple>
                            <span class="text-info">You can select multiple images to add to the gallery. Image dimension should be (725 X 375).</span>
                        </div>
                        <div class="col-md-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control rich-editor @error('description') is-invalid @enderror" rows="6">{!! old('description', $news->description) !!}</textarea>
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
