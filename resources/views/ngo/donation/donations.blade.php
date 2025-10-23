@extends('layouts.ngo_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('ngo.ngo_dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Donations</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addDonationModal">
                    Add New Donation
                </button>
            </div>
        </div>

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

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="text-gray-300">ID</th>
                            <th class="text-gray-300">Donor Name</th>
                            <th class="text-gray-300">Phone</th>
                            <th class="text-gray-300">Email</th>
                            <th class="text-gray-300">Address</th>
                            <th class="text-gray-300">Donor Type</th>
                            <th class="text-gray-300">Campaign</th>
                            <th class="text-gray-300">Type</th>
                            <th class="text-gray-300">Amount</th>
                            <th class="text-gray-300">Status</th>
                            <th class="text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donations as $donation)
                            @php
                                $statusClass = match ($donation->status) {
                                    'approved' => 'bg-success text-white',
                                    'rejected' => 'bg-danger text-white',
                                    default => 'bg-warning text-dark',
                                };
                            @endphp
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $donation->id }}</span></td>

                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donation->user->name ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donation->user->contact ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donation->user->email ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donation->user->address ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donation->donor->type ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donation->campaign->title ?? 'N/A' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($donation->donation_type) }}
                                    </span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $donation->amount ?? '-' }}</span>
                                </td>
                                <td><span class="badge {{ $statusClass }}">{{ ucfirst($donation->status) }}</span></td>
                                <td class="d-flex gap-2">
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editDonationModal{{ $donation->id }}">Edit</button>
                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteDonationModal{{ $donation->id }}">Delete</button>
                                    <button
                                        class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewDonationModal{{ $donation->id }}">
                                        View
                                    </button>

                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editDonationModal{{ $donation->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form method="POST" action="{{ route('donations.update', $donation->id) }}">
                                        @csrf @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Donation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Donor</label>
                                                        <select name="all_donor_id" class="form-control">
                                                            @foreach ($donors as $d)
                                                                <option value="{{ $d->id }}"
                                                                    {{ $donation->all_donor_id == $d->id ? 'selected' : '' }}>
                                                                    {{ $d->type }} - {{ $d->contact }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Campaign</label>
                                                        <select name="campaign_id" class="form-control">
                                                            @foreach ($campaigns as $c)
                                                                <option value="{{ $c->id }}"
                                                                    {{ $donation->campaign_id == $c->id ? 'selected' : '' }}>
                                                                    {{ $c->title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Type</label>
                                                        <select name="donation_type" class="form-control">
                                                            <option value="Food"
                                                                {{ $donation->donation_type == 'Food' ? 'selected' : '' }}>
                                                                Food</option>
                                                            <option value="Money"
                                                                {{ $donation->donation_type == 'Money' ? 'selected' : '' }}>
                                                                Money</option>
                                                        </select>

                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Amount</label>
                                                        <input type="number" name="amount"
                                                            value="{{ $donation->amount }}" class="form-control">
                                                    </div>

                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Food Details</label>
                                                        <textarea name="food_details" class="form-control" rows="3">{{ $donation->food_details }}</textarea>
                                                    </div>
                                                    {{-- <div class="col-md-6 mb-3">
                                                        <label class="form-label">Quantity</label>
                                                        <input type="number" name="quantity"
                                                            value="{{ $donation->quantity ?? '' }}" class="form-control">
                                                    </div> --}}

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Status</label>
                                                        <select name="status" class="form-control">
                                                            <option value="pending"
                                                                {{ $donation->status == 'pending' ? 'selected' : '' }}>
                                                                Pending</option>
                                                            <option value="approved"
                                                                {{ $donation->status == 'approved' ? 'selected' : '' }}>
                                                                Approved</option>
                                                            <option value="rejected"
                                                                {{ $donation->status == 'rejected' ? 'selected' : '' }}>
                                                                Rejected</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update Donation</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteDonationModal{{ $donation->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('donations.destroy', $donation->id) }}">
                                        @csrf @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Donation</h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete this donation?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Delete Donation</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Donation Modal -->
        <div class="modal fade" id="addDonationModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form method="POST" action="{{ route('donations.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Donation</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Donor</label>
                                    <select name="all_donor_id" class="form-control">
                                        @foreach ($donors as $d)
                                            <option value="{{ $d->id }}">{{ $d->type }} -
                                                {{ $d->contact }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Campaign</label>
                                    <select name="campaign_id" class="form-control">
                                        @foreach ($campaigns as $c)
                                            <option value="{{ $c->id }}">{{ $c->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Type</label>
                                    <select name="donation_type" class="form-control">
                                        <option value="Food">Food</option>
                                        <option value="Money">Money</option>
                                    </select>

                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Food Details</label>
                                    <textarea name="food_details" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Donation</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- View Donation Modal -->
        @foreach ($donations as $donation)
            <div class="modal fade" id="viewDonationModal{{ $donation->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content p-4">
                        <div class="modal-header">
                            <h5 class="modal-title">Donation Details #{{ $donation->id }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <h6 class="mb-3">🧑 Donor Information</h6>
                            <p><strong>Name:</strong> {{ $donation->user->name ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ $donation->user->email ?? 'N/A' }}</p>
                            <p><strong>Phone:</strong> {{ $donation->user->contact ?? 'N/A' }}</p>
                            <p><strong>Address:</strong> {{ $donation->user->address ?? 'N/A' }}</p>

                            <hr>

                            <h6 class="mb-3">📌 Donation Details</h6>
                            <p><strong>Campaign:</strong> {{ $donation->campaign->title ?? 'N/A' }}</p>
                            <p><strong>Donor Type:</strong> {{ ucfirst($donation->donor->type ?? 'N/A') }}</p>
                            <p><strong>Donation Type:</strong> {{ ucfirst($donation->donation_type) }}</p>

                            @if ($donation->donation_type === 'Food')
                                <p><strong>Food Details:</strong> {{ $donation->food_details ?? 'N/A' }}</p>
                                <p><strong>Expiry Time:</strong>
                                    {{ $donation->expiry_time ? $donation->expiry_time->format('d M, Y h:i A') : 'N/A' }}
                                </p>
                                <p><strong>Pickup Option:</strong> {{ ucfirst($donation->pickup_option ?? 'N/A') }}</p>
                            @elseif ($donation->donation_type === 'Money')
                                <p><strong>Amount:</strong> Rs. {{ number_format($donation->amount, 2) }}</p>
                                <p><strong>Payment Method:</strong> {{ ucfirst($donation->payment_method ?? 'N/A') }}</p>
                                
                            @endif

                            <hr>

                            <h6 class="mb-3">📅 Status</h6>
                            @php
                                $statusClass = match ($donation->status) {
                                    'approved' => 'bg-success text-white',
                                    'rejected' => 'bg-danger text-white',
                                    default => 'bg-warning text-dark',
                                };
                            @endphp
                            <p><strong>Status:</strong>
                                <span class="badge {{ $statusClass }}">{{ ucfirst($donation->status) }}</span>
                            </p>
                            <p><strong>Date:</strong> {{ $donation->created_at->format('d M, Y h:i A') }}</p>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" onclick="printDonation({{ $donation->id }})">🖨
                                Print</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <script>
            function printDonation(donationId) {
                let modal = document.getElementById('viewDonationModal' + donationId);
                let printContents = modal.querySelector('.modal-body').innerHTML;
                let originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            }
        </script>


    </div>
@endsection
