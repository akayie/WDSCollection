@extends('layouts.admin')
@section('content')

    <div class="container-fluid px-4">
        <div class="my-3">
            <h1 class="mt-4">Dresses</h1>
            <a href="{{route('backend.dresses.create')}}" class="btn btn-primary float-end">Add New Dress</a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Dresses</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Dresses List
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Image</th>
                            <th>Dress Name</th>
                            <th>Category</th>
                            <th>Gender</th>
                            <th>Price (Sale/Rental)</th>
                            <th>Size/Color</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- FIX 1: Use the built-in loop index combined with pagination math --}}
                        @foreach($dresses as $index => $dress)
                            <tr>
                                <td>{{ ($dresses->currentPage() - 1) * $dresses->perPage() + $index + 1 }}</td>
                                <td>
                                    <img src="{{ asset($dress->image) }}" alt="Dress" width="80" class="rounded border">
                                </td>
                                <td>{{$dress->name}}</td>

                                {{-- Optional: Use optional() or null coalescing to prevent errors if category is deleted --}}
                                <td>{{ $dress->category->name ?? 'N/A' }}</td>
                                <td>{{$dress->gender}}</td>
                                <td>
                                    <span class="badge bg-success">S: {{ number_format($dress->price) }}</span><br>
                                    <span class="badge bg-info text-dark">R: {{ number_format($dress->rental_price) }}</span>
                                </td>
                                <td>
                                    Size: <strong>{{$dress->size}}</strong> <br>
                                    Color: <strong>{{$dress->color}}</strong>
                                </td>
                                <td>
                                    <a href="{{route('backend.dresses.edit', $dress->id)}}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <button class="btn btn-sm btn-danger delete" data-id="{{$dress->id}}">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- FIX 2: Explicitly use Bootstrap 5 styling for pagination links --}}
                <div class="mt-3 d-flex justify-content-center">
                    {{ $dresses->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-light">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="h5">Are you sure you want to delete this dress?</p>
                    <small class="text-danger">* This action cannot be undone.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Cancel</button>
                    {{-- FIX 3: Ensure the form ID is targeted correctly --}}
                    <form action="" method="post" id="deleteForm">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Yes, Delete It</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        $(document).ready(function(){
            $('tbody').on('click', '.delete', function(){
                let id = $(this).data('id');

                // FIX 4: Use a dynamic URL construction.
                // Assumes your route is something like /admin/dresses/{id}
                let url = "{{ url('admin/dresses') }}/" + id;

                $('#deleteForm').attr('action', url);
                $('#deleteModal').modal('show');
            });
        });
    </script>
@endsection
