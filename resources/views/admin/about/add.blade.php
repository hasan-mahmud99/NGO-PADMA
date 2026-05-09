@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
@endpush

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Add About PADMA Background</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('about.us.store') }}" method="post">
                        @csrf
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableTextEditor" checked>
                                <label class="form-check-label" for="enableTextEditor">Enable Text Editor</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="description" class="form-label">Background</label>
                            <textarea id="description" name="description" class="form-control rich-editor @error('description') is-invalid @enderror" rows="6">{!! old('description', $about->description ?? '') !!}</textarea>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-top border-0 border-4 border-info">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h6>Background:</h6>
                        <p class="text-justify">
                            {!! isset($about->description)?"$about->description":'' !!}
                        </p>
                    </div>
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
                    height: 220,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'blockquote']],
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
