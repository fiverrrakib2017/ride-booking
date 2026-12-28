@extends('Backend.Layout.App')
@section('title', 'Dashboard | Admin Panel')

@section('style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    .kpi-card {
        position: relative;
        background: #ffffff;
        border: 1.5px dotted #cbd5e1;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--kpi-accent, #0f766e);
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.09);
        border-color: var(--kpi-accent, #0f766e);
    }

    .kpi-primary { --kpi-accent: #2563eb; }
    .kpi-info    { --kpi-accent: #0891b2; }
    .kpi-success { --kpi-accent: #16a34a; }
    .kpi-danger  { --kpi-accent: #dc2626; }
    .kpi-indigo  { --kpi-accent: #4f46e5; }
    .kpi-teal    { --kpi-accent: #0f766e; }

    .kpi-label {
        font-size: 0.74rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        color: #64748b;
        margin-bottom: 2px;
    }

    .kpi-value {
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.2;
        color: #0f172a;
    }

    .kpi-sub {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 2px;
    }

    .kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .bg-soft-primary { background: rgba(37, 99, 235, 0.10); }
    .bg-soft-info    { background: rgba(8, 145, 178, 0.10); }
    .bg-soft-success { background: rgba(22, 163, 74, 0.10); }
    .bg-soft-danger  { background: rgba(220, 38, 38, 0.10); }
    .bg-soft-teal    { background: rgba(15, 118, 110, 0.12); }
    .text-teal       { color: #0f766e; }
</style>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-3">
        <div class="card kpi-card kpi-primary h-100">
            <div class="card-body d-flex justify-content-between align-items-center p-3">
                <div>
                    <div class="kpi-label">Total Rides</div>
                    <div class="kpi-value" id="stat-total-rides">0</div>
                    <div class="kpi-sub">All bookings</div>
                </div>
                <div class="kpi-icon bg-soft-primary text-primary">
                    <i class="fas fa-route"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-3">
        <div class="card kpi-card kpi-info h-100">
            <div class="card-body d-flex justify-content-between align-items-center p-3">
                <div>
                    <div class="kpi-label">Active Rides</div>
                    <div class="kpi-value text-info" id="stat-active-rides">0</div>
                    <div class="kpi-sub">Live on road</div>
                </div>
                <div class="kpi-icon bg-soft-info text-info">
                    <i class="fas fa-motorcycle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-3">
        <div class="card kpi-card kpi-success h-100">
            <div class="card-body d-flex justify-content-between align-items-center p-3">
                <div>
                    <div class="kpi-label">Completed</div>
                    <div class="kpi-value text-success" id="stat-completed-rides">0</div>
                    <div class="kpi-sub">Finished trips</div>
                </div>
                <div class="kpi-icon bg-soft-success text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-3">
        <div class="card kpi-card kpi-danger h-100">
            <div class="card-body d-flex justify-content-between align-items-center p-3">
                <div>
                    <div class="kpi-label">Cancelled</div>
                    <div class="kpi-value text-danger" id="stat-cancelled-rides">0</div>
                    <div class="kpi-sub">Dropped trips</div>
                </div>
                <div class="kpi-icon bg-soft-danger text-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-3">
        <div class="card kpi-card kpi-indigo h-100">
            <div class="card-body d-flex justify-content-between align-items-center p-3">
                <div>
                    <div class="kpi-label">Active Drivers</div>
                    <div class="kpi-value text-primary" id="stat-active-drivers">0</div>
                    <div class="kpi-sub">Available now</div>
                </div>
                <div class="kpi-icon bg-soft-primary text-primary">
                    <i class="fas fa-id-card"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-3">
        <div class="card kpi-card kpi-teal h-100">
            <div class="card-body d-flex justify-content-between align-items-center p-3">
                <div>
                    <div class="kpi-label">Revenue (BDT)</div>
                    <div class="kpi-value text-success" id="stat-revenue-bdt">0.00</div>
                    <div class="kpi-sub">Settled fare</div>
                </div>
                <div class="kpi-icon bg-soft-teal text-teal">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card dash-card">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold">Live Rides Monitor</h5>
        <div class="d-flex align-items-center" style="gap: 8px;">
            <select id="statusFilter" class="form-control form-control-sm" style="width: 155px;">
                <option value="">All Status</option>
                <option value="quoted">Quoted</option>
                <option value="searching">Searching</option>
                <option value="accepted">Accepted</option>
                <option value="ongoing">Ongoing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <button type="button" id="refreshBtn" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#createRideModal">
                <i class="fas fa-plus"></i> New Ride
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Code</th>
                        <th>Passenger</th>
                        <th>Driver</th>
                        <th>Vehicle</th>
                        <th>Pickup → Dropoff</th>
                        <th>Est. Fare</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th style="width: 160px;">Change Status</th>
                    </tr>
                </thead>
                <tbody id="ridesTbody">
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Ride Modal -->
<div class="modal fade" id="createRideModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="createRideForm" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Dispatch New Ride</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <div id="modalAlert" class="alert d-none"></div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Passenger</label>
                        <select name="passenger_id" class="form-control" required>
                            @foreach($passengers as $p)
                                <option value="{{ $p->id }}">{{ $p->full_name }} ({{ $p->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Driver (Optional)</label>
                        <select name="driver_id" class="form-control">
                            <option value="">Auto Search / Unassigned</option>
                            @foreach($drivers as $d)
                                <option value="{{ $d->id }}">{{ $d->full_name }} ({{ $d->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Vehicle Type</label>
                        <select name="vehicle_type_id" class="form-control" required>
                            @foreach($vehicleTypes as $v)
                                <option value="{{ $v->id }}">{{ $v->name_bn }} (Base ৳{{ $v->base_fare }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Pickup Location</label>
                        <select id="pickupPreset" class="form-control mb-2">
                            <option value="">-- Preset --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->label_bn }}" data-lat="{{ $loc->lat }}" data-lng="{{ $loc->lng }}">{{ $loc->label_bn }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="pickup_address" id="pickup_address" class="form-control" placeholder="Pickup Address" required>
                        <div class="row mt-2">
                            <div class="col-6"><input type="text" name="pickup_lat" id="pickup_lat" class="form-control form-control-sm" placeholder="Lat" required></div>
                            <div class="col-6"><input type="text" name="pickup_lng" id="pickup_lng" class="form-control form-control-sm" placeholder="Lng" required></div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Dropoff Location</label>
                        <select id="dropoffPreset" class="form-control mb-2">
                            <option value="">-- Preset --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->label_bn }}" data-lat="{{ $loc->lat }}" data-lng="{{ $loc->lng }}">{{ $loc->label_bn }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="dropoff_address" id="dropoff_address" class="form-control" placeholder="Dropoff Address" required>
                        <div class="row mt-2">
                            <div class="col-6"><input type="text" name="dropoff_lat" id="dropoff_lat" class="form-control form-control-sm" placeholder="Lat" required></div>
                            <div class="col-6"><input type="text" name="dropoff_lng" id="dropoff_lng" class="form-control form-control-sm" placeholder="Lng" required></div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Distance (km)</label>
                        <input type="number" step="0.1" min="0.1" name="distance_km" class="form-control" value="4.5" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Duration (min)</label>
                        <input type="number" min="1" name="duration_min" class="form-control" value="15" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="cash">Cash</option>
                            <option value="bkash">bKash</option>
                            <option value="nagad">Nagad</option>
                            <option value="piprapay">PipraPay</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Create Ride</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
$(function () {
    const dataUrl = "{{ route('admin.dashboard.get_all_data') }}";
    const statusUrlTpl = "{{ route('admin.rides.status', ['ride' => '__ID__']) }}";
    const storeUrl = "{{ route('admin.rides.store') }}";
    const csrfToken = "{{ csrf_token() }}";

    const badgeClassMap = {
        quoted: 'badge-secondary',
        searching: 'badge-warning',
        accepted: 'badge-info',
        ongoing: 'badge-primary',
        completed: 'badge-success',
        cancelled: 'badge-danger'
    };

    function esc(v) {
        return $('<div>').text(v ?? '').html();
    }

    function loadDashboard() {
        $('#refreshBtn i').addClass('fa-spin');
        $.ajax({
            url: dataUrl,
            type: 'GET',
            data: { status: $('#statusFilter').val() },
            dataType: 'json',
            success: function (res) {
                const s = res.stats || {};
                $('#stat-total-rides').text(s.total_rides ?? 0);
                $('#stat-active-rides').text(s.active_rides ?? 0);
                $('#stat-completed-rides').text(s.completed_rides ?? 0);
                $('#stat-cancelled-rides').text(s.cancelled_rides ?? 0);
                $('#stat-active-drivers').text(s.active_drivers ?? 0);
                $('#stat-revenue-bdt').text(s.revenue_bdt ?? '0.00');

                const rides = res.rides || [];
                if (!rides.length) {
                    $('#ridesTbody').html('<tr><td colspan="9" class="text-center py-4 text-muted">No rides found.</td></tr>');
                    return;
                }

                const statuses = ['quoted', 'searching', 'accepted', 'ongoing', 'completed', 'cancelled'];
                let html = '';
                rides.forEach(function (r) {
                    const options = statuses.map(function (st) {
                        const sel = r.status === st ? 'selected' : '';
                        return `<option value="${st}" ${sel}>${st}</option>`;
                    }).join('');

                    html += `
                        <tr>
                            <td><strong>${esc(r.ride_code)}</strong></td>
                            <td>${esc(r.passenger_name)}</td>
                            <td>${esc(r.driver_name)}</td>
                            <td>${esc(r.vehicle_name)}</td>
                            <td>${esc(r.pickup_address)} → ${esc(r.dropoff_address)}</td>
                            <td>৳${esc(r.estimated_fare)}</td>
                            <td><span class="badge badge-light border text-uppercase">${esc(r.payment_method)} / ${esc(r.payment_status)}</span></td>
                            <td><span class="badge ${badgeClassMap[r.status] || 'badge-secondary'}">${esc(r.status)}</span></td>
                            <td>
                                <select class="form-control form-control-sm ride-status-change" data-id="${r.id}">
                                    ${options}
                                </select>
                            </td>
                        </tr>
                    `;
                });
                $('#ridesTbody').html(html);
            },
            error: function () {
                $('#ridesTbody').html('<tr><td colspan="9" class="text-center py-4 text-danger">Failed to load rides.</td></tr>');
            },
            complete: function () {
                $('#refreshBtn i').removeClass('fa-spin');
            }
        });
    }

    $('#pickupPreset').on('change', function () {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            $('#pickup_address').val(opt.val());
            $('#pickup_lat').val(opt.data('lat'));
            $('#pickup_lng').val(opt.data('lng'));
        }
    });

    $('#dropoffPreset').on('change', function () {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            $('#dropoff_address').val(opt.val());
            $('#dropoff_lat').val(opt.data('lat'));
            $('#dropoff_lng').val(opt.data('lng'));
        }
    });

    $('#createRideForm').on('submit', function (e) {
        e.preventDefault();
        const alertBox = $('#modalAlert');
        $.ajax({
            url: storeUrl,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                alertBox.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                $('#createRideForm')[0].reset();
                loadDashboard();
                setTimeout(function () {
                    $('#createRideModal').modal('hide');
                    alertBox.addClass('d-none');
                }, 800);
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Failed to create ride.';
                alertBox.removeClass('d-none alert-success').addClass('alert-danger').text(msg);
            }
        });
    });

    $(document).on('change', '.ride-status-change', function () {
        const id = $(this).data('id');
        const status = $(this).val();
        $.ajax({
            url: statusUrlTpl.replace('__ID__', id),
            type: 'POST',
            data: { _token: csrfToken, status: status },
            dataType: 'json',
            success: function () {
                loadDashboard();
            },
            error: function () {
                alert('Status update failed.');
                loadDashboard();
            }
        });
    });

    $('#statusFilter, #refreshBtn').on('change click', loadDashboard);
    loadDashboard();
    setInterval(loadDashboard, 15000);
});
</script>
@endsection
