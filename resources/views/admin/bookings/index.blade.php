@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="my-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-0">
                <i class="fas fa-calendar-alt me-2 text-primary"></i>
                @if(Request::is('backend/bookings/accepted')) Accepted Bookings
                @elseif(Request::is('backend/bookings/completed')) Completed Bookings
                @elseif(Request::is('backend/bookings/pending')) Pending Bookings
                @else All Bookings @endif
            </h3>
            <p class="text-muted small mb-0">Manage rental reservations and customer pickups.</p>
        </div>

        <div class="btn-group shadow-sm">
            <a href="{{route('backend.bookings.index')}}" class="btn btn-sm {{ Request::is('backend/bookings') ? 'btn-secondary' : 'btn-outline-secondary' }}">All</a>
            <a href="{{route('backend.bookings.pending')}}" class="btn btn-sm {{ Request::is('backend/bookings/pending') ? 'btn-warning' : 'btn-outline-warning' }}">Pending</a>
            <a href="{{route('backend.bookings.accepted')}}" class="btn btn-sm {{ Request::is('backend/bookings/accepted') ? 'btn-primary' : 'btn-outline-primary' }}">Accepted</a>
            <a href="{{route('backend.bookings.completed')}}" class="btn btn-sm {{ Request::is('backend/bookings/completed') ? 'btn-success' : 'btn-outline-success' }}">Completed</a>
        </div>
    </div>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Reserved Items & Payment</th>
                            <th>Status</th>
                            <th>Rental Period</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $key => $booking)
                            <tr>
                                <td class="ps-4 text-muted">{{ $bookings->firstItem() + $key }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-bold">
                                        #BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $booking->customer_name }}</div>
                                    <div class="text-muted small"><i class="fas fa-envelope fa-xs me-1"></i> {{ $booking->customer_email }}</div>
                                </td>
                                <td>
                                    @if($booking->dress)
                                        <div class="mb-1 small font-weight-bold text-primary">{{ $booking->dress->name }}</div>
                                    @endif
                                    <div class="mt-1 small">
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                            <i class="fas fa-key me-1"></i> Trx ID: {{ $booking->transaction_id ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $booking->status_badge }} px-3 py-2 text-uppercase" style="font-size: 0.7rem;">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small">
                                 <span class="text-muted">In:</span> {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}<br>
<span class="text-muted">Out:</span> {{ $booking->return_date ? \Carbon\Carbon::parse($booking->return_date)->format('d M Y') : '---' }}</div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        @if($booking->status == 'pending')
                                            <form action="{{ route('backend.bookings.status', $booking->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" class="btn btn-sm btn-success shadow-sm" title="Verify & Send Receipt">
                                                    <i class="fas fa-check-circle"></i> Verify
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('backend.bookings.detail', $booking->id) }}" class="btn btn-sm btn-outline-primary ms-1" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <form action="{{ route('backend.bookings.destroy', $booking->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this record?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger ms-1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-5">No reservations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
