@extends('layouts.ngo_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li>
                        <a href="{{ route('ngo.ngo_dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a>
                    </li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Donors</span></li>
                </ul>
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
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="text-gray-300">ID</th>
                            <th class="text-gray-300">User</th>
                            <th class="text-gray-300">Email</th>
                            <th class="text-gray-300">Contact</th>
                            <th class="text-gray-300">Address</th>
                            <th class="text-gray-300">Type</th>
                            <th class="text-gray-300">Status</th>
                            <th class="text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donors as $donor)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $donor->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $donor->user->name ?? 'N/A' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $donor->user->email ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donor->user->contact ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $donor->user->address ?? 'N/A' }}</span>
                                </td>
                                {{-- <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $donor->food_offered ?? '-' }}</span> --}}
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match ($donor->type) {
                                            'restaurant' => 'bg-success text-white',
                                            'hotel' => 'bg-primary text-white',
                                            'individual' => 'bg-warning text-dark',
                                            default => 'bg-light text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($donor->type) }}</span>
                                </td>

                                <td>
                                    @php
                                        $statusClass = match ($donor->status) {
                                            'approved' => 'bg-success text-white',
                                            'rejected' => 'bg-danger text-white',
                                            'pending' => 'bg-warning text-dark',
                                            default => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($donor->status) }}</span>
                                </td>
                                <td class="d-flex gap-2">
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editDonorModal{{ $donor->id }}">Edit</button>

                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteDonorModal{{ $donor->id }}">Delete</button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editDonorModal{{ $donor->id }}" tabindex="-1">
                                <div class="modal-dialog modal-md">
                                    <form method="POST" action="{{ route('all_donors.update', $donor->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Donor</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- existing fields ... -->

                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-control" required>
                                                        <option value="pending" @selected($donor->status == 'pending')>Pending
                                                        </option>
                                                        <option value="approved" @selected($donor->status == 'approved')>Approved
                                                        </option>
                                                        <option value="rejected" @selected($donor->status == 'rejected')>Rejected
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update Donor</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>


                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteDonorModal{{ $donor->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('all_donors.destroy', $donor->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Donor</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete
                                                <strong>{{ $donor->user->name ?? 'this donor' }}</strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-3">
                    {{ $donors->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
