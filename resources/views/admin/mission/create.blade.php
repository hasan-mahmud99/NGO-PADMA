@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
@endpush

@section('content')
<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Add Mission and Vision </h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                <div class="p-4 border rounded">
                    <form class="row g-3" action="{{ route('mission.vision.store') }}" method="post">
                        @csrf
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableTextEditor" checked>
                                <label class="form-check-label" for="enableTextEditor">Enable Text Editor</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="vision" class="form-label">Vision</label>
                            <textarea id="vision" name="vision" class="form-control rich-editor @error('vision') is-invalid @enderror" rows="5">{!! old('vision', $mission->vision ?? '') !!}</textarea>
                            @error('vision')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="mission" class="form-label">Mission</label>
                            <textarea id="mission" name="mission" class="form-control rich-editor @error('mission') is-invalid @enderror" rows="5">{!! old('mission', $mission->mission ?? '') !!}</textarea>
                            @error('mission')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="values" class="form-label">Our Values</label>
                            <textarea id="values" name="values" class="form-control rich-editor @error('values') is-invalid @enderror" rows="5">{!! old('values', $mission->values ?? '') !!}</textarea>
                            @error('values')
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
                        <h6>Vision:</h6>
                        <p class="text-justify">
                            {!! isset($mission->vision)? $mission->vision:'' !!}
                        </p>
                    </div>
                    <div class="col-md-12">
                        <h6>Mission:</h6>
                        <p class="text-justify">
                            {!! isset($mission->mission)? $mission->mission:'' !!}
                        </p>
                    </div>
                    <div class="col-md-12">
                        <h6>Our Values:</h6>
                        <p class="text-justify">
                            {!! isset($mission->values)? $mission->values:'' !!}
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
        function initEditors() {
            $('.rich-editor').each(function () {
                if (!$(this).next('.note-editor').length) {
                    $(this).summernote({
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
            });
        }

        function destroyEditors() {
            $('.rich-editor').each(function () {
                if ($(this).next('.note-editor').length) {
                    $(this).summernote('destroy');
                }
            });
        }

        initEditors();

        $('#enableTextEditor').on('change', function () {
            if ($(this).is(':checked')) {
                initEditors();
            } else {
                destroyEditors();
            }
        });
    });
</script>
@endpush
