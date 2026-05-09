@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h6 class="mb-0 text-uppercase">Staff (Category-wise)</h6>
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
                                <th>Category</th>
                                <th>Male</th>
                                <th>Female</th>
                                <th>Total</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->category }}</td>
                                <td>{{ $item->male }}</td>
                                <td>{{ $item->female }}</td>
                                <td>{{ $item->total }}</td>
                                <td>{{ $item->order }}</td>
                                <td>
                                    <a href="{{ route('staff.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="{{ route('staff.delete', $item->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete this row?')">Delete</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No staff data found.</td>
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
