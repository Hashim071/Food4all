{{-- resources/views/ngo/booking/bookings.blade.php --}}
@extends('layouts.ngo_layout')

@section('content')
    <div class="dashboard-body">

        <!-- Breadcrumb + (no extra buttons for bookings) -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li>
                        <a href="{{ route('ngo.ngo_dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a>
                    </li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Bookings</span></li>
                </ul>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Bookings Table (styled like All Categories) -->
        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="text-gray-300">ID</th>
                            <th class="text-gray-300">Campaign</th>
                            <th class="text-gray-300">Donor</th>
                            <th class="text-gray-300">Servings</th>
                            <th class="text-gray-300">Meal</th>
                            <th class="text-gray-300">Status</th>
                            <th class="text-gray-300">Booked At</th>
                            <th class="text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            @php
                                $statusClass = match ($booking->status) {
                                    'pending' => 'badge bg-warning text-dark',
                                    'confirmed' => 'badge bg-success',
                                    'cancelled' => 'badge bg-danger',
                                    'completed' => 'badge bg-primary',
                                    default => 'badge bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $booking->id }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $booking->campaign->title ?? '—' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $booking->donor->name ?? '—' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $booking->servings }}</span></td>
                                @php
                                    $mealClass = match ($booking->campaign->meal_type ?? null) {
                                        'breakfast' => 'bg-warning text-dark',
                                        'lunch' => 'bg-info text-white',
                                        'dinner' => 'bg-success text-white',
                                        default => 'bg-secondary text-white',
                                    };
                                @endphp

                                <td>
                                    <span class="badge {{ $mealClass }} text-capitalize">
                                        {{ $booking->campaign->meal_type ?? '—' }}
                                    </span>
                                </td>

                                <td><span class="{{ $statusClass }}">{{ ucfirst($booking->status) }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $booking->booked_at?->format('d M Y h:i A') ?? '—' }}</span>
                                </td>
                                <td class="d-flex gap-2">
                                    <!-- View -->
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewBookingModal{{ $booking->id }}">
                                        View
                                    </button>

                                    <!-- Delete -->
                                    <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            onclick="return confirm('Delete this booking?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- View Modal (Improved UI) -->
                            <div class="modal fade" id="viewBookingModal{{ $booking->id }}" tabindex="-1"
                                aria-labelledby="viewBookingModalLabel{{ $booking->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content shadow-lg border-0 rounded-3">
                                        <div class="modal-header bg-light border-0">
                                            <h5 class="modal-title fw-bold text-main-600">
                                                <i class="ph ph-receipt text-main-600 me-2"></i> Booking
                                                #{{ $booking->id }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="row g-4">

                                                <!-- Campaign & Donor -->
                                                <div class="col-md-6">
                                                    <div class="p-3 rounded bg-main-50 h-100">
                                                        <label class="form-label fw-semibold text-main-600">Campaign</label>
                                                        <div class="h6 mb-0 text-gray-700">
                                                            {{ $booking->campaign->title ?? '—' }}</div>
                                                        @php
                                                            $mealClass = match ($booking->campaign->meal_type ?? null) {
                                                                'breakfast' => 'bg-warning text-dark',
                                                                'lunch' => 'bg-info text-white',
                                                                'dinner' => 'bg-success text-white',
                                                                default => 'bg-secondary text-white',
                                                            };
                                                        @endphp
                                                        <span class="badge {{ $mealClass }} mt-2 text-capitalize">
                                                            {{ $booking->campaign->meal_type ?? '—' }}
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="p-3 rounded bg-main-50 h-100">
                                                        <label class="form-label fw-semibold text-main-600">Donor</label>
                                                        <div class="h6 mb-0 text-gray-700">
                                                            {{ $booking->donor->name ?? '—' }}</div>
                                                        <small
                                                            class="text-muted">{{ $booking->contact ?? 'No contact provided' }}</small>
                                                    </div>
                                                </div>

                                                <!-- Servings, Status, Booked At -->
                                                <div class="col-md-4">
                                                    <div class="p-3 rounded bg-light border h-100">
                                                        <label class="form-label fw-semibold">Servings</label>
                                                        <div class="h6 mb-0">{{ $booking->servings }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="p-3 rounded bg-light border h-100">
                                                        <label class="form-label fw-semibold">Status</label>
                                                        <div>
                                                            <span
                                                                class="{{ $statusClass }}">{{ ucfirst($booking->status) }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="p-3 rounded bg-light border h-100">
                                                        <label class="form-label fw-semibold">Booked At</label>
                                                        <div class="h6 mb-0 text-gray-700">
                                                            {{ $booking->booked_at?->format('d M Y h:i A') ?? '—' }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Notes -->
                                                <div class="col-md-12">
                                                    <div class="p-3 rounded bg-light border">
                                                        <label class="form-label fw-semibold">Notes</label>
                                                        <div class="text-gray-700">
                                                            {{ $booking->notes ?? 'No additional notes.' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light border-0">
                                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                                Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-3">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
