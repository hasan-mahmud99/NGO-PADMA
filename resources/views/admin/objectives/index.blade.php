@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-10 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0 text-uppercase">All Objectives</h6>
            <a href="{{ route('objectives.create') }}" class="btn btn-primary btn-sm">+ Add Objective</a>
        </div>
        <hr/>

        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session()->get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>Objective</th>
                                <th style="width:100px;">Order</th>
                                <th style="width:130px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($objectives as $obj)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $obj->objective }}</td>
                                <td>{{ $obj->order }}</td>
                                <td>
                                    <a href="{{ route('objectives.edit', $obj->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="{{ route('objectives.delete', $obj->id) }}"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this objective?')">Delete</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No objectives found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
