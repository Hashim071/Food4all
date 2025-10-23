@extends('layouts.landingpage_layout')

@section('content')
    @if (session('campaign_full'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                alert("❌ Sorry, donations for this campaign are closed. The target amount has already been completed.");
            });
        </script>
    @endif

    @if ($campaign && $campaign->isCompleted())
        <div class="alert alert-success mt-3">
            🎉 This campaign has already reached its goal. Thank you for your support!
        </div>
    @endif


    <!--== Start Donation Form Area ==-->
    <section class="donation-area donation-default-area">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Side Content -->
                <div class="col-md-6 col-lg-6 col-xl-7">
                    <div class="content" data-aos="fade-right" data-aos-duration="1000">
                        <div class="subtitle-content">
                            <img src="{{ asset('assets/img/icons/1.png') }}" alt="Food4All" />
                            <h6>Donate & Support.</h6>
                        </div>
                        <div class="tittle-wrp">
                            <h2>Donate for <span>{{ $campaign->title }}</span> and help fight hunger.</h2>
                        </div>

                        <!-- Donation Form -->
                        <form id="donationForm" action="{{ route('donations.store') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">

                            <div class="row">
                                <!-- Donor Type -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Donor Type</label>
                                    <select name="type" class="form-control" required>
                                        <option value="">-- Select Donor Type --</option>
                                        <option value="restaurant">Restaurant</option>
                                        <option value="hotel">Hotel</option>
                                        <option value="individual">Individual</option>
                                    </select>
                                </div>


                                <!-- Donor Info -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="donor_name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="donor_email" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="donor_phone" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="donor_address" class="form-control" required>
                                </div>

                                <!-- Donation Type -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Donation Type</label>
                                    <select id="donation_type" name="donation_type" class="form-control" required>
                                        <option value="">-- Select Donation Type --</option>
                                        <option value="food">Food</option>
                                        <option value="money">Money</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Food Donation Section -->
                            <div id="foodSection" style="display:none;">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Food Category</label>
                                    <input type="text" class="form-control"
                                        value="{{ $campaign->category->name ?? 'N/A' }}" readonly>
                                    <input type="hidden" name="food_category" value="{{ $campaign->category_id }}">
                                </div>


                                <div class="col-12 mb-3">
                                    <label class="form-label">Food Details</label>
                                    <textarea name="food_details" class="form-control" placeholder="E.g., 50 packed meals"></textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expiry Time</label>
                                    <input type="datetime-local" name="expiry_time" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pickup Option</label>
                                    <select name="pickup_option" class="form-control">
                                        <option value="pickup">Pickup Required</option>
                                        <option value="dropoff">Donor Will Drop</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Money Donation Section -->
                            <div id="moneySection" style="display:none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control"
                                        value="{{ $campaign->amount }}" placeholder="Enter amount" required>
                                    <small class="text-muted">
                                        Suggested amount for this campaign: Rs. {{ number_format($campaign->amount, 2) }}
                                    </small>
                                </div>

                                <!-- Payment Method -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Method</label>
                                    <select id="payment_method" name="payment_method" class="form-control">
                                        <option value="">-- Select Payment Method --</option>
                                        <option value="cash">Cash</option>
                                        <option value="bank">Bank Transfer</option>
                                        <option value="easypaisa">Easypaisa</option>
                                        <option value="jazzcash">JazzCash</option>
                                    </select>
                                </div>

                                <!-- Bank Transfer Section -->
                                <div id="bankDetails" class="mt-3" style="display:none;">
                                    <h6>Bank Transfer Details</h6>
                                    <p><strong>Bank:</strong> HBL</p>
                                    <p><strong>Account Title:</strong> Food4All Foundation</p>
                                    <p><strong>IBAN:</strong> PK00HBL0000000000000</p>

                                    <div class="mb-3">
                                        <label class="form-label">Reference Number</label>
                                        <input type="text" name="bank_reference" class="form-control"
                                            placeholder="Enter Transaction Reference">
                                    </div>
                                </div>
                            </div>

                            <div class="btn-wrp mt-3">
                                <button type="submit" class="btn-theme btn-gradient btn-slide btn-style">
                                    Confirm Donation
                                    <img class="icon icon-img" src="{{ asset('assets/img/icons/arrow-line-right2.png') }}"
                                        alt="Icon" />
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Side Image -->
                <div class="col-md-5 offset-md-1 col-lg-5 offset-lg-1 col-xl-5 offset-xl-0">
                    <div class="layer-style">
                        <div class="thumb scene">
                            <span class="scene-layer" data-depth="0.20">
                                <img src="{{ $campaign->image ? asset($campaign->image) : asset('assets/images/default.jpg') }}"
                                    alt="{{ $campaign->title }}"
                                    style="border-radius:12px; object-fit:cover; width:100%; height:350px;">

                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let donationType = document.getElementById('donation_type');
            let foodSection = document.getElementById('foodSection');
            let moneySection = document.getElementById('moneySection');
            let paymentSelect = document.getElementById('payment_method');
            let bankDetails = document.getElementById('bankDetails');

            // Toggle Food / Money Section
            donationType.addEventListener('change', function() {
                if (this.value === 'food') {
                    foodSection.style.display = 'block';
                    moneySection.style.display = 'none';
                } else if (this.value === 'money') {
                    foodSection.style.display = 'none';
                    moneySection.style.display = 'block';
                } else {
                    foodSection.style.display = 'none';
                    moneySection.style.display = 'none';
                }
            });

            // Toggle Bank Details
            if (paymentSelect) {
                paymentSelect.addEventListener('change', function() {
                    if (this.value === 'bank') {
                        bankDetails.style.display = 'block';
                    } else {
                        bankDetails.style.display = 'none';
                    }
                });
            }
        });
    </script>

    <!--== Start Brand Logo Area ==-->
    <section class="brand-logo-area brand-logo-default-area">
    </section>
    <!--== End Brand Logo Area ==-->

    @if (session('donation_success'))
        @php $donation = session('donation_success'); @endphp

        <!-- Success Modal -->
        <div class="modal fade show" id="donationModal" tabindex="-1" style="display:block;" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content p-4">
                    <div class="modal-header">
                        <h5 class="modal-title">🎉 Donation Receipt</h5>
                        <button type="button" class="btn-close"
                            onclick="document.getElementById('donationModal').style.display='none'"></button>
                    </div>
                    <div class="modal-body" id="printArea">
                        <h5 class="mb-3">🧑 Donor Information</h5>
                        <p><strong>Donor Name:</strong> {{ $donation->user->name ?? 'N/A' }}</p>
                        <p><strong>Email:</strong> {{ $donation->user->email ?? 'N/A' }}</p>
                        <p><strong>Phone:</strong> {{ $donation->user->contact ?? 'N/A' }}</p>
                        <p><strong>Address:</strong> {{ $donation->user->address ?? 'N/A' }}</p>

                        <hr>

                        <h5 class="mb-3">📌 Donation Details</h5>
                        <p><strong>Campaign:</strong> {{ $donation->campaign->title ?? 'N/A' }}</p>
                        <p><strong>Donation Type:</strong> {{ ucfirst($donation->donation_type) }}</p>

                        @if ($donation->donation_type == 'food')
                            <p><strong>Food Details:</strong> {{ $donation->food_details ?? 'N/A' }}</p>
                            <p><strong>Expiry Time:</strong> {{ $donation->expiry_time?->format('d M, Y h:i A') ?? 'N/A' }}
                            </p>
                            <p><strong>Pickup Option:</strong> {{ ucfirst($donation->pickup_option ?? 'N/A') }}</p>
                            <p><strong>Payment Method:</strong> {{ ucfirst($donation->payment_method ?? 'N/A') }}</p>
                        @else
                            <p><strong>Amount:</strong> Rs. {{ number_format($donation->amount, 2) }}</p>
                        @endif

                        <hr>

                        <h5 class="mb-3">📅 Status</h5>
                        <p><strong>Status:</strong>
                            <span class="badge {{ $donation->status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                {{ ucfirst($donation->status) }}
                            </span>
                        </p>
                        <p><strong>Date:</strong> {{ $donation->created_at->format('d M, Y h:i A') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" onclick="printReceipt()">🖨 Print</button>
                        <button class="btn btn-secondary"
                            onclick="document.getElementById('donationModal').style.display='none'">Close</button>
                    </div>
                </div>
            </div>
        </div>


        <script>
            function printReceipt() {
                let printContents = document.getElementById("printArea").innerHTML;
                let originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload(); // reload to restore modal
            }
        </script>
    @endif
@endsection
