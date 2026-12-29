@extends('Backend.Layout.App')
@section('title', 'Vehicles & Fare Rates | Admin Panel')

@section('style')
<style>
    .vehicle-card-shell {
        border: 1.5px dotted #cbd5e1;
        border-top: 3px solid #0f766e;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .vehicle-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px dotted #cbd5e1;
        padding: 16px 20px;
    }

    .vehicle-title-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .vehicle-table thead th {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        background: #f1f5f9;
        border-top: 0;
        padding: 12px 14px;
        white-space: nowrap;
    }

    .vehicle-table tbody td {
        vertical-align: middle !important;
        padding: 12px 14px;
        font-size: 0.86rem;
        border-top: 1px dashed #e2e8f0;
    }

    .code-pill {
        font-family: monospace;
        font-size: 0.78rem;
        font-weight: 700;
        background: #f1f5f9;
        color: #0f172a;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }

    .fare-highlight {
        font-weight: 700;
        color: #0f766e;
    }

    .modal-content {
        border: 1.5px dotted #cbd5e1;
        border-radius: 12px;
    }
</style>
@endsection

@section('content')
<div class="card vehicle-card-shell">
    <div class="vehicle-header d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center mb-2 mb-md-0" style="gap: 10px;">
            <span class="vehicle-title-icon">
                <i class="fas fa-car-side"></i>
            </span>
            <div>
                <h5 class="mb-0 font-weight-bold text-dark">Vehicles & Fare Rates</h5>
                <small class="text-muted">Manage vehicle categories, base fares, per-km/min rates, and ETA</small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <input type="text" id="vehicleSearch" class="form-control form-control-sm" style="width: 190px; border-radius: 8px;" placeholder="Search code or name...">
            <select id="vehicleStatusFilter" class="form-control form-control-sm" style="width: 135px; border-radius: 8px;">
                <option value="">All Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
            <button type="button" id="btnRefreshVehicles" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
            <button type="button" id="btnOpenAddVehicle" class="btn btn-sm btn-success" style="border-radius: 8px;">
                <i class="fas fa-plus mr-1"></i> Add Vehicle
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover vehicle-table mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Base Fare</th>
                        <th>Per KM</th>
                        <th>Per Min</th>
                        <th>Min Fare</th>
                        <th>ETA / Seats</th>
                        <th>Status</th>
                        <th style="width: 145px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="vehiclesTbody">
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">Loading vehicles...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add / Edit Vehicle Modal -->
<div class="modal fade" id="vehicleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="vehicleForm" class="modal-content">
            @csrf
            <input type="hidden" id="vehicleId" name="id">

            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold" id="vehicleModalTitle">Add Vehicle Type</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>

            <div class="modal-body">
                <div id="vehicleFormAlert" class="alert d-none"></div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Code</label>
                        <input type="text" name="code" id="vehicleCode" class="form-control" placeholder="bike, car_ac, cng" required>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="font-weight-bold">Display Name</label>
                        <input type="text" name="name_bn" id="vehicleNameBn" class="form-control" placeholder="Bike / Car AC / CNG" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Base Fare (BDT)</label>
                        <input type="number" step="0.01" min="0" name="base_fare" id="vehicleBaseFare" class="form-control" value="30.00" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Per KM Rate</label>
                        <input type="number" step="0.01" min="0" name="per_km_rate" id="vehiclePerKm" class="form-control" value="12.00" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Per Min Rate</label>
                        <input type="number" step="0.01" min="0" name="per_min_rate" id="vehiclePerMin" class="form-control" value="1.50" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Min Fare (BDT)</label>
                        <input type="number" step="0.01" min="0" name="min_fare" id="vehicleMinFare" class="form-control" value="50.00" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">ETA (min)</label>
                        <input type="number" min="1" max="120" name="eta_min" id="vehicleEta" class="form-control" value="5" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Seats</label>
                        <input type="number" min="1" max="20" name="seats" id="vehicleSeats" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <div class="custom-control custom-switch mb-2">
                            <input type="checkbox" class="custom-control-input" id="vehicleIsActive" name="is_active" value="1" checked>
                            <label class="custom-control-label font-weight-bold" for="vehicleIsActive">Active</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" id="btnSaveVehicle" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Save Rate
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
$(function () {
    const listUrl = "{{ route('admin.vehicles.data') }}";
    const storeUrl = "{{ route('admin.vehicles.store') }}";
    const updateUrlTpl = "{{ route('admin.vehicles.update', ['vehicleType' => '__ID__']) }}";
    const toggleUrlTpl = "{{ route('admin.vehicles.toggle', ['vehicleType' => '__ID__']) }}";
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";

    let vehiclesCache = [];

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': csrfToken }
    });

    function esc(v) {
        return $('<div>').text(v ?? '').html();
    }

    function loadVehicles() {
        const $icon = $('#btnRefreshVehicles i').addClass('fa-spin');

        $.ajax({
            url: listUrl,
            type: 'GET',
            dataType: 'json',
            data: {
                search: $('#vehicleSearch').val(),
                status: $('#vehicleStatusFilter').val()
            },
            success: function (res) {
                vehiclesCache = res.vehicles || [];
                if (!vehiclesCache.length) {
                    $('#vehiclesTbody').html('<tr><td colspan="9" class="text-center py-5 text-muted">No vehicle types found.</td></tr>');
                    return;
                }

                let rows = '';
                vehiclesCache.forEach(function (v) {
                    const statusBadge = v.is_active === 1
                        ? '<span class="badge badge-success">Active</span>'
                        : '<span class="badge badge-secondary">Inactive</span>';

                    rows += `
                        <tr data-id="${v.id}">
                            <td><span class="code-pill">${esc(v.code)}</span></td>
                            <td class="font-weight-bold text-dark">${esc(v.name_bn)}</td>
                            <td>৳ ${esc(v.base_fare)}</td>
                            <td>৳ ${esc(v.per_km_rate)}</td>
                            <td>৳ ${esc(v.per_min_rate)}</td>
                            <td class="fare-highlight">৳ ${esc(v.min_fare)}</td>
                            <td>${esc(v.eta_min)} min • ${esc(v.seats)} seats</td>
                            <td>${statusBadge}</td>
                            <td>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-edit-vehicle" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-xs btn-outline-warning btn-toggle-vehicle" title="Toggle Status">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });

                $('#vehiclesTbody').html(rows);
            },
            error: function () {
                $('#vehiclesTbody').html('<tr><td colspan="9" class="text-center py-5 text-danger">Failed to load vehicle types.</td></tr>');
            },
            complete: function () {
                $icon.removeClass('fa-spin');
            }
        });
    }

    $('#btnOpenAddVehicle').on('click', function () {
        $('#vehicleForm')[0].reset();
        $('#vehicleId').val('');
        $('#vehicleIsActive').prop('checked', true);
        $('#vehicleFormAlert').addClass('d-none').text('');
        $('#vehicleModalTitle').text('Add Vehicle Type');
        $('#vehicleModal').modal('show');
    });

    $(document).on('click', '.btn-edit-vehicle', function () {
        const id = Number($(this).closest('tr').data('id'));
        const v = vehiclesCache.find(item => Number(item.id) === id);
        if (!v) return;

        $('#vehicleId').val(v.id);
        $('#vehicleCode').val(v.code);
        $('#vehicleNameBn').val(v.name_bn);
        $('#vehicleBaseFare').val(v.base_fare);
        $('#vehiclePerKm').val(v.per_km_rate);
        $('#vehiclePerMin').val(v.per_min_rate);
        $('#vehicleMinFare').val(v.min_fare);
        $('#vehicleEta').val(v.eta_min);
        $('#vehicleSeats').val(v.seats);
        $('#vehicleIsActive').prop('checked', Number(v.is_active) === 1);
        $('#vehicleFormAlert').addClass('d-none').text('');
        $('#vehicleModalTitle').text('Edit Vehicle & Fare Rate');
        $('#vehicleModal').modal('show');
    });

    $('#vehicleForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#vehicleId').val();
        const url = id ? updateUrlTpl.replace('__ID__', id) : storeUrl;
        const $btn = $('#btnSaveVehicle').prop('disabled', true);

        const payload = {
            _token: csrfToken,
            code: $('#vehicleCode').val(),
            name_bn: $('#vehicleNameBn').val(),
            base_fare: $('#vehicleBaseFare').val(),
            per_km_rate: $('#vehiclePerKm').val(),
            per_min_rate: $('#vehiclePerMin').val(),
            min_fare: $('#vehicleMinFare').val(),
            eta_min: $('#vehicleEta').val(),
            seats: $('#vehicleSeats').val(),
            is_active: $('#vehicleIsActive').is(':checked') ? 1 : 0
        };

        $.ajax({
            url: url,
            type: 'POST',
            data: payload,
            dataType: 'json',
            success: function (res) {
                $('#vehicleModal').modal('hide');
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Saved.');
                loadVehicles();
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Validation or server error.';
                $('#vehicleFormAlert').removeClass('d-none alert-success').addClass('alert-danger').text(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.btn-toggle-vehicle', function () {
        const id = $(this).closest('tr').data('id');
        const $btn = $(this).prop('disabled', true);

        $.ajax({
            url: toggleUrlTpl.replace('__ID__', id),
            type: 'POST',
            data: { _token: csrfToken },
            dataType: 'json',
            success: function (res) {
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Status updated.');
                loadVehicles();
            },
            error: function () {
                if (typeof toastr !== 'undefined') toastr.error('Failed to toggle status.');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $('#btnRefreshVehicles, #vehicleStatusFilter').on('change click', loadVehicles);
    $('#vehicleSearch').on('keyup', function () {
        clearTimeout(window._vehicleSearchTimer);
        window._vehicleSearchTimer = setTimeout(loadVehicles, 300);
    });

    loadVehicles();
});
</script>
@endsection
