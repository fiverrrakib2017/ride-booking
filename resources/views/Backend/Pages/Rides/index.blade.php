@extends('Backend.Layout.App')
@section('title', 'Ride Management | Admin Panel')

@section('style')
<style>
    .ride-control-card {
        border: 1.5px dotted #cbd5e1;
        border-top: 3px solid #0f766e;
        border-radius: 12px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
        background: #ffffff;
        overflow: hidden;
    }

    .ride-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px dotted #cbd5e1;
        padding: 16px 20px;
    }

    .ride-title-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .filter-bar .form-control {
        height: 34px;
        font-size: 0.84rem;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
    }

    .filter-bar .form-control:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 0.15rem rgba(15, 118, 110, 0.15);
    }

    .ride-table thead th {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        background: #f1f5f9;
        border-top: 0;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 14px;
        white-space: nowrap;
    }

    .ride-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .ride-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .ride-table tbody td {
        vertical-align: middle !important;
        padding: 14px;
        font-size: 0.86rem;
        border-top: 1px dashed #e2e8f0;
    }

    .ride-code {
        font-weight: 700;
        color: #0f172a;
        display: block;
        font-size: 0.9rem;
    }

    .ride-time {
        font-size: 0.75rem;
        color: #64748b;
    }

    .route-line {
        font-size: 0.83rem;
        line-height: 1.5;
        color: #1e293b;
    }

    .route-meta {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 3px;
    }

    .fare-amount {
        font-weight: 700;
        color: #0f766e;
        font-size: 0.96rem;
    }

    .payment-pill {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 2px 7px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        margin-top: 3px;
    }

    .assign-group {
        display: flex;
        align-items: stretch;
        min-width: 225px;
    }

    .assign-group .form-control {
        border-radius: 8px 0 0 8px;
        height: 36px;
        font-size: 0.82rem;
        border-color: #cbd5e1;
    }

    .assign-group .btn {
        border-radius: 0 8px 8px 0;
        white-space: nowrap;
        font-weight: 600;
        padding: 0 12px;
    }

    .control-stack {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 140px;
    }

    .control-stack .form-control {
        height: 32px;
        font-size: 0.8rem;
        border-radius: 7px;
        border-color: #cbd5e1;
    }

    .status-badge {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 2px 8px;
        border-radius: 999px;
        margin-bottom: 6px;
    }

    .badge-quoted     { background: #e2e8f0; color: #334155; }
    .badge-searching  { background: #fef3c7; color: #92400e; }
    .badge-accepted   { background: #cffafe; color: #155e75; }
    .badge-ongoing    { background: #dbeafe; color: #1e40af; }
    .badge-completed  { background: #dcfce7; color: #166534; }
    .badge-cancelled  { background: #fee2e2; color: #991b1b; }

    .btn-save-control {
        border-radius: 8px;
        font-weight: 600;
        padding: 7px 14px;
        white-space: nowrap;
    }
</style>
@endsection

@section('content')
<div class="card ride-control-card">
    <div class="ride-header d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center mb-2 mb-md-0" style="gap: 10px;">
            <span class="ride-title-icon">
                <i class="fas fa-sliders-h"></i>
            </span>
            <div>
                <h5 class="mb-0 font-weight-bold text-dark">All Rides Control</h5>
                <small class="text-muted">Dispatch assignments, trip status, and payment settlement</small>
            </div>
        </div>

        <div class="filter-bar d-flex flex-wrap align-items-center" style="gap: 8px;">
            <input type="text" id="rideSearch" class="form-control" style="width: 210px;" placeholder="Search code or area...">
            <select id="filterStatus" class="form-control" style="width: 145px;">
                <option value="">All Status</option>
                <option value="quoted">Quoted</option>
                <option value="searching">Searching</option>
                <option value="accepted">Accepted</option>
                <option value="ongoing">Ongoing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <select id="filterPayment" class="form-control" style="width: 140px;">
                <option value="">All Payments</option>
                <option value="unpaid">Unpaid</option>
                <option value="paid">Paid</option>
                <option value="refunded">Refunded</option>
            </select>
            <button type="button" id="btnRefreshRides" class="btn btn-sm btn-outline-secondary" style="height: 34px; border-radius: 8px;">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table ride-table mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Route & Distance</th>
                        <th>Vehicle & Fare</th>
                        <th>Driver Assign</th>
                        <th>Status & Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="ridesControlBody">
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Loading rides...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
$(function () {
    const listUrl = "{{ route('admin.rides.data') }}";
    const assignTpl = "{{ route('admin.rides.assign_driver', ['ride' => '__ID__']) }}";
    const controlTpl = "{{ route('admin.rides.update_control', ['ride' => '__ID__']) }}";
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";

    const drivers = @json($drivers);

    function esc(v) {
        return $('<div>').text(v ?? '').html();
    }

    function buildDriverOptions(selectedId) {
        let html = '<option value="">-- Select Driver --</option>';
        drivers.forEach(function (d) {
            const sel = String(d.id) === String(selectedId ?? '') ? 'selected' : '';
            html += `<option value="${d.id}" ${sel}>${esc(d.full_name)}</option>`;
        });
        return html;
    }

    function buildSelectOptions(items, current) {
        return items.map(function (item) {
            const sel = item === current ? 'selected' : '';
            return `<option value="${item}" ${sel}>${item}</option>`;
        }).join('');
    }

    function loadRides() {
        const $icon = $('#btnRefreshRides i').addClass('fa-spin');

        $.ajax({
            url: listUrl,
            type: 'GET',
            dataType: 'json',
            data: {
                search: $('#rideSearch').val(),
                status: $('#filterStatus').val(),
                payment_status: $('#filterPayment').val()
            },
            success: function (res) {
                const rides = res.rides || [];
                if (!rides.length) {
                    $('#ridesControlBody').html('<tr><td colspan="6" class="text-center py-5 text-muted">No rides found.</td></tr>');
                    return;
                }

                const statuses = ['quoted', 'searching', 'accepted', 'ongoing', 'completed', 'cancelled'];
                const payments = ['unpaid', 'paid', 'refunded'];

                let rows = '';
                rides.forEach(function (r) {
                    const pickupCoords = (r.pickup_lat && r.pickup_lng) ? ` (${esc(r.pickup_lat)}, ${esc(r.pickup_lng)})` : '';
                    const dropCoords = (r.dropoff_lat && r.dropoff_lng) ? ` (${esc(r.dropoff_lat)}, ${esc(r.dropoff_lng)})` : '';
                    const badgeClass = `badge-${r.status || 'quoted'}`;

                    rows += `
                        <tr data-ride-id="${r.id}">
                            <td>
                                <span class="ride-code">${esc(r.ride_code)}</span>
                                <span class="ride-time">${esc(r.created_at)}</span>
                            </td>
                            <td class="route-line">
                                <div><i class="fas fa-dot-circle text-success mr-1"></i> Pickup: ${esc(r.pickup_address)}${pickupCoords}</div>
                                <div><i class="fas fa-map-marker-alt text-danger mr-1"></i> Dropoff: ${esc(r.dropoff_address)}${dropCoords}</div>
                                <div class="route-meta">${esc(r.distance_km)} km • ${esc(r.duration_min)} min</div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">${esc(r.vehicle_name)}</div>
                                <div class="fare-amount">৳ ${esc(r.fare)}</div>
                                <span class="payment-pill">${esc(r.payment_method)}</span>
                            </td>
                            <td>
                                <div class="assign-group">
                                    <select class="form-control driver-select">
                                        ${buildDriverOptions(r.driver_id)}
                                    </select>
                                    <button type="button" class="btn btn-info btn-assign-driver">Assign</button>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge ${badgeClass}">${esc(r.status)}</span>
                                <div class="control-stack">
                                    <select class="form-control status-select">
                                        ${buildSelectOptions(statuses, r.status)}
                                    </select>
                                    <select class="form-control payment-select">
                                        ${buildSelectOptions(payments, r.payment_status)}
                                    </select>
                                </div>
                            </td>
                            <td>
                                <button type="button" class="btn btn-success btn-sm btn-save-control">
                                    <i class="fas fa-check mr-1"></i> Save
                                </button>
                            </td>
                        </tr>
                    `;
                });

                $('#ridesControlBody').html(rows);
            },
            error: function () {
                $('#ridesControlBody').html('<tr><td colspan="6" class="text-center py-5 text-danger">Failed to load rides list.</td></tr>');
            },
            complete: function () {
                $icon.removeClass('fa-spin');
            }
        });
    }

    $(document).on('click', '.btn-assign-driver', function () {
        const $tr = $(this).closest('tr');
        const id = $tr.data('ride-id');
        const driverId = $tr.find('.driver-select').val();
        const $btn = $(this).prop('disabled', true);

        $.ajax({
            url: assignTpl.replace('__ID__', id),
            type: 'POST',
            data: { _token: csrfToken, driver_id: driverId },
            dataType: 'json',
            success: function (res) {
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Driver assigned.');
                loadRides();
            },
            error: function () {
                if (typeof toastr !== 'undefined') toastr.error('Failed to assign driver.');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.btn-save-control', function () {
        const $tr = $(this).closest('tr');
        const id = $tr.data('ride-id');
        const status = $tr.find('.status-select').val();
        const paymentStatus = $tr.find('.payment-select').val();
        const $btn = $(this).prop('disabled', true);

        $.ajax({
            url: controlTpl.replace('__ID__', id),
            type: 'POST',
            data: {
                _token: csrfToken,
                status: status,
                payment_status: paymentStatus
            },
            dataType: 'json',
            success: function (res) {
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Ride updated.');
                loadRides();
            },
            error: function () {
                if (typeof toastr !== 'undefined') toastr.error('Failed to save ride changes.');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $('#btnRefreshRides, #filterStatus, #filterPayment').on('change click', loadRides);
    $('#rideSearch').on('keyup', function () {
        clearTimeout(window._rideSearchTimer);
        window._rideSearchTimer = setTimeout(loadRides, 300);
    });

    loadRides();
});
</script>
@endsection
