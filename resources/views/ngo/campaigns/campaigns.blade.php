@extends('layouts.ngo_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('ngo.ngo_dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Campaigns</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addCampaignModal">
                    <i class="ph ph-megaphone"></i> Add New Campaign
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
                            <th class="text-gray-300">Image</th>
                            <th class="text-gray-300">Title</th>
                            <th class="text-gray-300">Meal</th>
                            <th class="text-gray-300">Date</th>
                            <th class="text-gray-300">Time Window</th>
                            <th class="text-gray-300">Category</th>
                            <th class="text-gray-300">Amount</th>
                            <th class="text-gray-300">Status</th>
                            <th class="text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($campaigns as $campaign)
                            @php
                                $mealClass = match ($campaign->meal_type) {
                                    'breakfast' => 'bg-warning text-dark',
                                    'lunch' => 'bg-success text-white',
                                    'dinner' => 'bg-primary text-white',
                                    default => 'bg-light text-dark',
                                };
                                $statusClass = match ($campaign->status) {
                                    'pending' => 'bg-secondary text-white',
                                    'completed' => 'bg-success text-white',
                                    'closed' => 'bg-dark text-white',
                                    default => 'bg-light text-dark',
                                };
                            @endphp
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $campaign->id }}</span></td>

                                <td>
                                    @if ($campaign->image)
                                        <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}"
                                            class="img-fluid rounded" style="width: 80px; height: auto;">
                                    @else
                                        <span class="text-gray-400">No Image</span>
                                    @endif
                                </td>

                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $campaign->title }}</span></td>
                                <td><span
                                        class="badge {{ $mealClass }} text-capitalize">{{ $campaign->meal_type }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ \Carbon\Carbon::parse($campaign->serve_date)->format('d M Y') }}</span>
                                </td>
                                <td>
                                    <span class="h6 mb-0 fw-medium text-gray-300">
                                        {{ \Carbon\Carbon::parse($campaign->start_time)->format('h:i A') }} -
                                        {{ \Carbon\Carbon::parse($campaign->end_time)->format('h:i A') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($campaign->category)
                                        <span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $campaign->category->name }}</span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td><span class="badge {{ $mealClass }} text-capitalize">{{ $campaign->amount }}</span>
                                </td>
                                <td><span class="badge {{ $statusClass }} text-capitalize">{{ $campaign->status }}</span>
                                </td>
                                <td class="d-flex gap-2">
                                    <!-- View Button -->
                                    <button type="button"
                                        class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewCampaignModal{{ $campaign->id }}">View</button>

                                    <!-- Edit Button -->
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCampaignModal{{ $campaign->id }}">Edit</button>

                                    <!-- Delete Button -->
                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteCampaignModal{{ $campaign->id }}">Delete</button>
                                </td>

                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editCampaignModal{{ $campaign->id }}" tabindex="-1"
                                aria-labelledby="editCampaignModalLabel{{ $campaign->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form id="editCampaignForm{{ $campaign->id }}" method="POST"
                                        action="{{ route('campaigns.update', $campaign->id) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Campaign</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" name="title" value="{{ $campaign->title }}"
                                                            class="form-control" required>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Meal Type</label>
                                                        <select name="meal_type" class="form-control" required>
                                                            <option value="breakfast" @selected($campaign->meal_type == 'breakfast')>Breakfast
                                                            </option>
                                                            <option value="lunch" @selected($campaign->meal_type == 'lunch')>Lunch
                                                            </option>
                                                            <option value="dinner" @selected($campaign->meal_type == 'dinner')>Dinner
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Serve Date</label>
                                                        <input type="date" name="serve_date"
                                                            value="{{ $campaign->serve_date->format('Y-m-d') }}"
                                                            class="form-control" required>
                                                    </div>

                                                    {{-- START TIME (12h + AM/PM) --}}
                                                    @php
                                                        $start = \Carbon\Carbon::parse($campaign->start_time);
                                                        $end = \Carbon\Carbon::parse($campaign->end_time);
                                                    @endphp

                                                    <div class="col-md-3 mb-2">
                                                        <label class="form-label">Start Time</label>
                                                        <div class="input-group">
                                                            <input type="text" name="start_time_12h" class="form-control"
                                                                value="{{ $start->format('h:i') }}" placeholder="hh:mm"
                                                                pattern="^(0?[1-9]|1[0-2]):[0-5][0-9]$" required>
                                                            <select name="start_meridiem" class="form-select" required>
                                                                <option value="AM" @selected($start->format('A') === 'AM')>AM
                                                                </option>
                                                                <option value="PM" @selected($start->format('A') === 'PM')>PM
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <small class="text-muted d-block mt-1 js-time-hint"> </small>
                                                        <!-- Hidden 24h field actually submitted -->
                                                        <input type="hidden" name="start_time"
                                                            value="{{ $start->format('H:i') }}">
                                                    </div>

                                                    {{-- END TIME (12h + AM/PM) --}}
                                                    <div class="col-md-3 mb-3">
                                                        <label class="form-label">End Time</label>
                                                        <div class="input-group">
                                                            <input type="text" name="end_time_12h"
                                                                class="form-control" value="{{ $end->format('h:i') }}"
                                                                placeholder="hh:mm"
                                                                pattern="^(0?[1-9]|1[0-2]):[0-5][0-9]$" required>
                                                            <select name="end_meridiem" class="form-select" required>
                                                                <option value="AM" @selected($end->format('A') === 'AM')>AM
                                                                </option>
                                                                <option value="PM" @selected($end->format('A') === 'PM')>PM
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <!-- Hidden 24h field actually submitted -->
                                                        <input type="hidden" name="end_time"
                                                            value="{{ $end->format('H:i') }}">
                                                    </div>

                                                    {{-- IMAGE UPLOAD --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Campaign Image</label>
                                                        <input type="file" name="image" class="form-control"
                                                            accept="image/*">
                                                        @if ($campaign->image)
                                                            <small class="text-muted d-block mt-2">Current Image:</small>
                                                            <img src="{{ asset('storage/' . $campaign->image) }}"
                                                                alt="{{ $campaign->title }}"
                                                                class="img-fluid mt-2 rounded"
                                                                style="max-height:150px;width:auto;">
                                                        @endif
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Status</label>
                                                        <select name="status" class="form-control" required>
                                                            <option value="pending" @selected($campaign->status == 'pending')>Pending
                                                            </option>
                                                            <option value="completed" @selected($campaign->status == 'completed')>
                                                                Completed</option>
                                                            <option value="closed" @selected($campaign->status == 'closed')>Closed
                                                            </option>
                                                        </select>
                                                    </div>

                                                    {{-- Optional Category --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Category (optional)</label>
                                                        <select name="category_id" class="form-control">
                                                            <option value="">— None —</option>
                                                            @foreach ($categories as $cat)
                                                                <option value="{{ $cat->id }}"
                                                                    @selected($campaign->category_id == $cat->id)>{{ $cat->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Description</label>
                                                        <textarea name="description" class="form-control" rows="3">{{ $campaign->description }}</textarea>
                                                    </div>
                                                </div>

                                                <div class="small text-muted">
                                                    Enter time as <strong>hh:mm</strong> and choose AM/PM (e.g., 02:30 PM).
                                                    Meal-wise ranges are enforced.
                                                </div>


                                                <!-- 🔽 ADD THIS BLOCK (e.g., below Status or Category) -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Amount</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">₨</span>
                                                        <input type="number" name="amount" class="form-control"
                                                            value="{{ old('amount', number_format((float) $campaign->amount, 2, '.', '')) }}"
                                                            step="0.01" min="0" required>
                                                    </div>
                                                    <small class="text-muted">Enter total amount (e.g., 5000.00)</small>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update Campaign</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- EDIT SCRIPT — 12h UI ↔ 24h + meal time ranges --}}
                            <script>
                                (function() {
                                    const form = document.getElementById('editCampaignForm{{ $campaign->id }}');
                                    if (!form) return;

                                    const RANGES = {
                                        breakfast: {
                                            min24: '06:00',
                                            max24: '09:00',
                                            label: 'Breakfast: 06:00–09:00 AM'
                                        },
                                        lunch: {
                                            min24: '12:00',
                                            max24: '15:00',
                                            label: 'Lunch: 12:00–03:00 PM'
                                        },
                                        dinner: {
                                            min24: '18:00',
                                            max24: '21:00',
                                            label: 'Dinner: 06:00–09:00 PM'
                                        },
                                    };

                                    const mealSel = form.querySelector('[name="meal_type"]');
                                    const st12 = form.querySelector('[name="start_time_12h"]');
                                    const stMer = form.querySelector('[name="start_meridiem"]');
                                    const et12 = form.querySelector('[name="end_time_12h"]');
                                    const etMer = form.querySelector('[name="end_meridiem"]');
                                    const st24Hidden = form.querySelector('[name="start_time"]');
                                    const et24Hidden = form.querySelector('[name="end_time"]');
                                    const hintEl = form.querySelector('.js-time-hint');

                                    function to24h(time12, mer) {
                                        const parts = (time12 || '').trim().split(':');
                                        if (parts.length !== 2) return '';
                                        let h = parseInt(parts[0], 10);
                                        const m = parseInt(parts[1], 10);
                                        if (isNaN(h) || isNaN(m)) return '';
                                        if (mer === 'AM') {
                                            if (h === 12) h = 0;
                                        } else {
                                            if (h !== 12) h += 12;
                                        }
                                        return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
                                    }

                                    function to12h(hhmm) {
                                        if (!/^\d{2}:\d{2}$/.test(hhmm)) return {
                                            t: '',
                                            mer: 'AM'
                                        };
                                        let [h, m] = hhmm.split(':').map(n => parseInt(n, 10));
                                        const mer = h >= 12 ? 'PM' : 'AM';
                                        h = h % 12;
                                        if (h === 0) h = 12;
                                        return {
                                            t: String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0'),
                                            mer
                                        };
                                    }

                                    function setCustomMsg(input, msg) {
                                        input.setCustomValidity(msg || '');
                                        input.reportValidity();
                                    }

                                    function applyHint() {
                                        const cfg = RANGES[mealSel.value];
                                        if (hintEl) hintEl.textContent = cfg ? cfg.label : '';
                                    }

                                    function applyDefaultsForMeal() {
                                        const cfg = RANGES[mealSel.value];
                                        if (!cfg) return;
                                        const s = to12h(cfg.min24);
                                        const e = to12h(cfg.max24);
                                        st12.value = s.t;
                                        stMer.value = s.mer;
                                        et12.value = e.t;
                                        etMer.value = e.mer;
                                        setCustomMsg(st12, '');
                                        setCustomMsg(et12, '');
                                    }

                                    function withinRange(hhmm, min24, max24) {
                                        return hhmm && hhmm >= min24 && hhmm <= max24;
                                    }

                                    // On submit: convert + validate range
                                    form.addEventListener('submit', function(e) {
                                        const cfg = RANGES[mealSel.value];
                                        if (cfg) {
                                            const s24 = to24h(st12.value, stMer.value);
                                            const e24 = to24h(et12.value, etMer.value);

                                            // range check
                                            let ok = true;
                                            if (!withinRange(s24, cfg.min24, cfg.max24)) {
                                                ok = false;
                                                setCustomMsg(st12,
                                                    `For ${mealSel.value}, time must be between ${cfg.min24} and ${cfg.max24}.`);
                                            } else {
                                                setCustomMsg(st12, '');
                                            }

                                            if (!withinRange(e24, cfg.min24, cfg.max24)) {
                                                ok = false;
                                                setCustomMsg(et12,
                                                    `For ${mealSel.value}, time must be between ${cfg.min24} and ${cfg.max24}.`);
                                            } else {
                                                setCustomMsg(et12, '');
                                            }

                                            if (!ok) {
                                                e.preventDefault();
                                                return;
                                            }

                                            // set hidden 24h fields that backend expects
                                            st24Hidden.value = s24;
                                            et24Hidden.value = e24;
                                        } else {
                                            // Still set hidden if no cfg (fallback)
                                            st24Hidden.value = to24h(st12.value, stMer.value);
                                            et24Hidden.value = to24h(et12.value, etMer.value);
                                        }
                                    });

                                    // Live remove validity when typing/changing meridiem
                                    [st12, stMer, et12, etMer].forEach(el => el.addEventListener('input', () => {
                                        setCustomMsg(st12, '');
                                        setCustomMsg(et12, '');
                                    }));

                                    // When meal changes: set defaults to its window
                                    mealSel.addEventListener('change', () => {
                                        applyDefaultsForMeal();
                                        applyHint();
                                    });

                                    // On first open: just show hint; don't override existing values
                                    applyHint();
                                })
                                ();
                            </script>



                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteCampaignModal{{ $campaign->id }}" tabindex="-1"
                                aria-labelledby="deleteCampaignModalLabel{{ $campaign->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('campaigns.destroy', $campaign->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Campaign</h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete "<strong>{{ $campaign->title }}</strong>"?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Delete Campaign</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>


                            {{-- PRINT CAMPAIGN SCRIPT --}}
                            <script>
                                function printCampaign{{ $campaign->id }}() {
                                    // Sirf modal-body content lo
                                    var content = document.querySelector('#viewCampaignModal{{ $campaign->id }} .modal-body').innerHTML;

                                    // Naya window open karo
                                    var printWindow = window.open('', '', 'height=600,width=800');
                                    printWindow.document.write('<html><head><title>Campaign Details</title>');
                                    printWindow.document.write('<link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">');
                                    printWindow.document.write('</head><body>');
                                    printWindow.document.write('<h4 class="mb-3">Campaign Details</h4>');
                                    printWindow.document.write(content);
                                    printWindow.document.write('</body></html>');
                                    printWindow.document.close();
                                    printWindow.print();
                                }
                            </script>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-3">
                    {{ $campaigns->links() }}
                </div>
            </div>
        </div>

        {{-- Render all View modals OUTSIDE the table --}}
        @foreach ($campaigns as $c)
            <div class="modal fade" id="viewCampaignModal{{ $c->id }}" tabindex="-1" aria-hidden="true"
                aria-labelledby="viewCampaignModalLabel{{ $c->id }}">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">📄 Campaign Receipt</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <h6 class="text-center mb-3">Food4All — Campaign Details</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th>ID</th>
                                        <td>{{ $c->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Title</th>
                                        <td>{{ $c->title }}</td>
                                    </tr>
                                    <tr>
                                        <th>Meal Type</th>
                                        <td class="text-capitalize">{{ $c->meal_type }}</td>
                                    </tr>
                                    <tr>
                                        <th>Serve Date</th>
                                        <td>{{ $c->serve_date->format('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Time Window</th>
                                        <td>{{ \Carbon\Carbon::parse($c->start_time)->format('h:i A') }} –
                                            {{ \Carbon\Carbon::parse($c->end_time)->format('h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <td>{{ $c->category->name ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Amount</th>
                                        <td>₨ {{ number_format((float) $c->amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td class="text-capitalize">{{ $c->status }}</td>
                                    </tr>
                                    <tr>
                                        <th>Description</th>
                                        <td>{{ $c->description ?? '—' }}</td>
                                    </tr>
                                    @if ($c->image)
                                        <tr>
                                            <th>Image</th>
                                            <td><img src="{{ asset('storage/' . $c->image) }}" alt="{{ $c->title }}"
                                                    style="max-width:200px;height:auto;" class="rounded"></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <p class="text-center small text-muted">Thank you for supporting zero-waste & community
                                welfare.</p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary"
                                onclick="printCampaign({{ $c->id }})">Print</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach


        <script>
            function printCampaign(id) {
                const content = document.querySelector('#viewCampaignModal' + id + ' .modal-body').innerHTML;
                const w = window.open('', '', 'height=800,width=700');
                w.document.write('<html><head><title>Campaign Receipt</title>');
                w.document.write('<link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">');
                w.document.write('</head><body>' + content + '</body></html>');
                w.document.close();
                w.print();
            }
        </script>


        <!-- Add Campaign Modal -->
        <div class="modal fade" id="addCampaignModal" tabindex="-1" aria-labelledby="addCampaignModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form method="POST" action="{{ route('campaigns.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add New Campaign</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control"
                                        placeholder="Campaign title" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meal Type</label>
                                    <select name="meal_type" id="meal_type" class="form-control" required>
                                        <option value="">Select</option>
                                        <option value="breakfast">Breakfast</option>
                                        <option value="lunch">Lunch</option>
                                        <option value="dinner">Dinner</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Serve Date</label>
                                    <input type="date" name="serve_date" class="form-control" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" name="start_time" id="start_time" class="form-control"
                                        required>
                                    <small id="time_hint" class="text-muted d-block mt-1"></small>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label">End Time</label>
                                    <input type="time" name="end_time" id="end_time" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="pending">Pending</option>
                                        <option value="completed">Completed</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </div>

                                {{-- Optional Category --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category (optional)</label>
                                    <select name="category_id" class="form-control">
                                        <option value="">— None —</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Amount -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₨</span>
                                        <input type="number" name="amount" class="form-control"
                                            placeholder="Enter amount" step="0.01" min="0" required>
                                    </div>
                                    <small class="text-muted">Enter total campaign amount (e.g., 5000.00)</small>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Details (optional)"></textarea>
                                </div>

                                {{-- Image Upload --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Campaign Image</label>
                                    <input type="file" name="image" class="form-control" accept="image/*" required>
                                </div>
                            </div>

                            <div class="small text-muted">
                                Note: Times must be in 24-hour format (HH:mm) and end time should be after start time.
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Campaign</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Meal → Time range script --}}
        <script>
            (function() {
                const RANGES = {
                    breakfast: {
                        start: '06:00',
                        end: '09:00',
                        label: 'Breakfast: 06:00–09:00'
                    },
                    lunch: {
                        start: '12:00',
                        end: '15:00',
                        label: 'Lunch: 12:00–15:00'
                    },
                    dinner: {
                        start: '18:00',
                        end: '21:00',
                        label: 'Dinner: 18:00–21:00'
                    },
                };

                const modal = document.getElementById('addCampaignModal');
                if (!modal) return;

                modal.addEventListener('shown.bs.modal', () => {
                    const meal = modal.querySelector('#meal_type');
                    const startI = modal.querySelector('#start_time');
                    const endI = modal.querySelector('#end_time');
                    const hint = modal.querySelector('#time_hint');

                    function setValidityFor(inp) {
                        const ok = (!inp.value || ((!inp.min || inp.value >= inp.min) && (!inp.max || inp.value <=
                            inp.max)));
                        inp.setCustomValidity(ok ? '' : `Time must be between ${inp.min} and ${inp.max}`);
                    }

                    function applyRange(key, setDefaults = true) {
                        const cfg = RANGES[key];
                        if (!cfg) {
                            startI.min = startI.max = endI.min = endI.max = '';
                            if (hint) hint.textContent = '';
                            return;
                        }
                        startI.min = cfg.start;
                        startI.max = cfg.end;
                        endI.min = cfg.start;
                        endI.max = cfg.end;

                        if (setDefaults) {
                            startI.value = cfg.start;
                            endI.value = cfg.end;
                        }
                        if (hint) hint.textContent = cfg.label;

                        setValidityFor(startI);
                        setValidityFor(endI);
                    }

                    // validate on user input too
                    [startI, endI].forEach(inp => inp.addEventListener('input', () => setValidityFor(inp)));

                    meal.addEventListener('change', () => applyRange(meal.value));
                    // apply if pre-selected, else clear
                    meal.value ? applyRange(meal.value) : applyRange(null, false);
                });
            })();
        </script>



    </div>
@endsection
