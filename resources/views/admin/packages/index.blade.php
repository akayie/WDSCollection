@extends('layouts.admin')
@section('content')

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mt-4">Wedding Packages</h1>
        <a href="{{ route('backend.packages.create') }}" class="btn btn-primary shadow-sm mt-4">
            <i class="fas fa-plus-circle me-1"></i> Add New Package
        </a>
    </div>

    <ol class="breadcrumb mb-4 text-muted">
        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Packages</li>
    </ol>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 border-start border-success border-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3 d-flex align-items-center">
            <i class="fas fa-box-open me-2 text-warning"></i>
            <strong class="mb-0">Package Inventory</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle border" id="datatablesSimple">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Preview</th>
                            <th class="border-0">Package Name</th>
                            <th class="border-0 text-center">Category</th>
                            <th class="border-0">Pricing (MMK)</th>
                            <th class="border-0 text-center">Stock</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($packages as $package)
                        <tr>
                            <td style="width: 80px;">
                                <img src="{{ asset($package->image1) }}"
                                     class="rounded border shadow-sm"
                                     style="width: 60px; height: 60px; object-fit: cover; background: #f8f9fa;"
                                     onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $package->name }}</div>
                                <small class="text-muted">ID: #{{ str_pad($package->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td class="text-center">
                                @php
                                    $badgeClass = match($package->category_id) {
                                        1 => 'bg-info text-dark',   // Example: Bridal
                                        2 => 'bg-purple text-white', // Example: Pre-wedding
                                        3 => 'bg-warning text-dark', // Example: Full Package
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} px-3 py-2">
                                    {{ $package->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                @if($package->discount > 0)
                                    <div class="text-success fw-bold">{{ number_format($package->price - $package->discount) }}</div>
                                    <small class="text-decoration-line-through text-muted">{{ number_format($package->price) }}</small>
                                @else
                                    <div class="fw-bold text-primary">{{ number_format($package->price) }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($package->qty <= 5)
                                    <span class="badge bg-danger-light text-danger fw-bold border border-danger">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Low: {{ $package->qty }}
                                    </span>
                                @else
                                    <span class="text-dark fw-bold">{{ $package->qty }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $package->status == 'available' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($package->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('backend.packages.edit', $package->id) }}" class="btn btn-sm btn-white border" title="Edit">
                                        <i class="fas fa-edit text-primary"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-white border" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $package->id }}">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </div>

                                {{-- Delete Confirmation Modal --}}
                                <div class="modal fade" id="deleteModal{{ $package->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-light border-0">
                                                <h5 class="modal-title fw-bold">Confirm Deletion</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center py-4">
                                                <div class="mb-3">
                                                    <i class="fas fa-trash-alt fa-4x text-danger opacity-25"></i>
                                                </div>
                                                <h5 class="fw-bold mb-2">Are you sure?</h5>
                                                <p class="text-muted px-4">You are about to delete <strong>{{ $package->name }}</strong>. This action may be reversible if soft deletes are enabled.</p>
                                            </div>
                                            <div class="modal-footer border-0 justify-content-center pb-4">
                                                <button type="button" class="btn btn-light px-4 fw-bold" data-bs-dismiss="modal">No, Keep it</button>
                                                <form action="{{ route('backend.packages.destroy', $package->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger px-4 fw-bold">Yes, Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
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

<style>
    .bg-purple { background-color: #6f42c1 !important; }
    .bg-danger-light { background-color: #fceaea !important; }
    .btn-white { background-color: #ffffff; }
    .btn-white:hover { background-color: #f8f9fa; }
    .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.04); transition: 0.3s; }
    .badge { font-weight: 600; letter-spacing: 0.2px; font-size: 0.75rem; }
</style>

@endsection
