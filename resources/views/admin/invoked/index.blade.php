@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <h6 class="mb-0 text-uppercase">All Career Posts</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                <div class="p-4 border rounded table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>SL.</th>
                                <th>Thumbnail</th>
                                <th>Title</th>
                                <th>File</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($file as $key => $value)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>
                                        @if(!empty($value->thumbnail))
                                            <img src="{{ asset('images/invoked/'.$value->thumbnail) }}" style="height:55px;width:80px;object-fit:cover;border-radius:4px;">
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($value->name, 40, '...') }}</td>
                                    <td>
                                        {{ $value->file }}
                                    </td>
                                    <td>
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <a href="{{ route('invoked.edit',$value->id) }}" class="btn btn-sm btn-primary text-white text-center px-2 py-1" title="Edit">
                                                <i class="fadeIn animated bx bx-edit"></i>
                                            </a>
                                            <a href="{{ route('invoked.delete',$value->id) }}" class="btn btn-sm btn-danger text-white text-center px-2 py-1" title="Delete">
                                                <i class="fadeIn animated bx bx-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
