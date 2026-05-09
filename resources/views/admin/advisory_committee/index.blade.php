@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h6 class="mb-0 text-uppercase">All Advisory Committee Members</h6>
        <hr/>

        <div class="card">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Organization</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($item->photo)
                                        <img src="{{ asset('images/advisory_committee/'.$item->photo) }}" width="60" height="60" style="object-fit:cover;border-radius:50%;">
                                    @else
                                        <img src="{{ asset('img/testimonial.jpg') }}" width="60" height="60" style="object-fit:cover;border-radius:50%;">
                                    @endif
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->designation }}</td>
                                <td>{{ $item->organization }}</td>
                                <td>{{ $item->order }}</td>
                                <td>
                                    <a href="{{ route('advisory.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="{{ route('advisory.delete', $item->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete this member?')">Delete</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No advisory members found.</td>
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
