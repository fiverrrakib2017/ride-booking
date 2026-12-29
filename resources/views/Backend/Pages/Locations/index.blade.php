@extends('Backend.Layout.App')
@section('title', 'Locations & Zones | Admin Panel')

@section('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    .loc-card-shell {
        border: 1.5px dotted #cbd5e1;
        border-top: 3px solid #0f766e;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .loc-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px dotted #cbd5e1;
        padding: 16px 20px;
    }

    .loc-title-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .loc-table thead th {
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

    .loc-table tbody td {
        vertical-align: middle !important;
        padding: 12px 14px;
        font-size: 0.86rem;
        border-top: 1px dashed #e2e8f0;
    }

    .coord-pill {
        font-family: monospace;
        font-size: 0.78rem;
        background: #f8fafc;
        color: #0f172a;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }

    #locationPickerMap {
        height: 250px;
        width: 100%;
        border-radius: 10px;
        border: 1.5px dotted #cbd5e1;
    }

    .modal-content {
        border: 1.5px dotted #cbd5e1;
        border-radius: 12px;
    }
</style>
@endsection

@section('content')
<div class="card loc-card-shell">
    <div class="loc-header d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center mb-2 mb-md-0" style="gap: 10px;">
            <span class="loc-title-icon">
                <i class="fas fa-map-marker-alt"></i>
            </span>
            <div>
                <h5 class="mb-0 font-weight-bold text-dark">Locations & Zones</h5>
                <small class="text-muted">Manage preset pickup/dropoff points, zones, and GPS coordinates</small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <input type="text" id="locationSearch" class="form-control form-control-sm" style="width: 195px; border-radius: 8px;" placeholder="Search label or zone...">
            <select id="areaFilter" class="form-control form-control-sm" style="width: 150px; border-radius: 8px;">
                <option value="">All Zones</option>
            </select>
            <button type="button" id="btnRefreshLocations" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
            <button type="button" id="btnOpenAddLocation" class="btn btn-sm btn-success" style="border-radius: 8px;">
                <i class="fas fa-plus mr-1"></i> Add Location
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover loc-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Location Label</th>
                        <th>Zone / Area</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th style="width: 135px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="locationsTbody">
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Loading locations...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add / Edit Location Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="locationForm" class="modal-content">
            @csrf
            <input type="hidden" id="locationId" name="id">

            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold" id="locationModalTitle">Add Location / Zone</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>

            <div class="modal-body">
                <div id="locationFormAlert" class="alert d-none"></div>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="font-weight-bold">Location Label</label>
                        <input type="text" name="label_bn" id="locationLabel" class="form-control" placeholder="e.g. Gulshan 2 Circle" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="font-weight-bold">Zone / Area</label>
                        <input type="text" name="area_name" id="locationArea" class="form-control" placeholder="e.g. Dhaka North">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Latitude</label>
                        <input type="number" step="0.000001" min="-90" max="90" name="lat" id="locationLat" class="form-control" value="23.794900" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Longitude</label>
                        <input type="number" step="0.000001" min="-180" max="180" name="lng" id="locationLng" class="form-control" value="90.414300" required>
                    </div>

                    <div class="col-12">
                        <label class="font-weight-bold mb-1">Pick on Map (click or drag pin)</label>
                        <div id="locationPickerMap"></div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" id="btnSaveLocation" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Save Location
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script type="text/javascript">
$(function () {
    const listUrl = "{{ route('admin.locations.data') }}";
    const storeUrl = "{{ route('admin.locations.store') }}";
    const updateUrlTpl = "{{ route('admin.locations.update', ['location' => '__ID__']) }}";
    const deleteUrlTpl = "{{ route('admin.locations.destroy', ['location' => '__ID__']) }}";
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";

    let locationsCache = [];
    let pickerMap = null;
    let pickerMarker = null;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': csrfToken }
    });

    function esc(v) {
        return $('<div>').text(v ?? '').html();
    }

    function initPickerMap(lat, lng) {
        const safeLat = Number(lat) || 23.7949;
        const safeLng = Number(lng) || 90.4143;

        if (!pickerMap) {
            pickerMap = L.map('locationPickerMap').setView([safeLat, safeLng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(pickerMap);

            pickerMarker = L.marker([safeLat, safeLng], { draggable: true }).addTo(pickerMap);

            pickerMap.on('click', function (e) {
                const cLat = e.latlng.lat.toFixed(6);
                const cLng = e.latlng.lng.toFixed(6);
                $('#locationLat').val(cLat);
                $('#locationLng').val(cLng);
                pickerMarker.setLatLng([cLat, cLng]);
            });

            pickerMarker.on('dragend', function () {
                const pos = pickerMarker.getLatLng();
                const cLat = pos.lat.toFixed(6);
                const cLng = pos.lng.toFixed(6);
                $('#locationLat').val(cLat);
                $('#locationLng').val(cLng);
            });
        } else {
            pickerMap.setView([safeLat, safeLng], 14);
            pickerMarker.setLatLng([safeLat, safeLng]);
        }

        setTimeout(function () {
            pickerMap.invalidateSize();
        }, 200);
    }

    function loadLocations() {
        const $icon = $('#btnRefreshLocations i').addClass('fa-spin');
        const currentArea = $('#areaFilter').val();

        $.ajax({
            url: listUrl,
            type: 'GET',
            dataType: 'json',
            data: {
                search: $('#locationSearch').val(),
                area: currentArea
            },
            success: function (res) {
                locationsCache = res.locations || [];
                const areas = res.areas || [];

                let areaOpts = '<option value="">All Zones</option>';
                areas.forEach(function (a) {
                    const sel = a === currentArea ? 'selected' : '';
                    areaOpts += `<option value="${esc(a)}" ${sel}>${esc(a)}</option>`;
                });
                $('#areaFilter').html(areaOpts);

                if (!locationsCache.length) {
                    $('#locationsTbody').html('<tr><td colspan="6" class="text-center py-5 text-muted">No locations found.</td></tr>');
                    return;
                }

                let rows = '';
                locationsCache.forEach(function (loc, idx) {
                    rows += `
                        <tr data-id="${loc.id}">
                            <td>${idx + 1}</td>
                            <td class="font-weight-bold text-dark">${esc(loc.label_bn)}</td>
                            <td>${loc.area_name ? `<span class="badge badge-light border">${esc(loc.area_name)}</span>` : '<span class="text-muted">-</span>'}</td>
                            <td><span class="coord-pill">${esc(loc.lat)}</span></td>
                            <td><span class="coord-pill">${esc(loc.lng)}</span></td>
                            <td>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-edit-location" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-xs btn-outline-danger btn-delete-location" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });

                $('#locationsTbody').html(rows);
            },
            error: function () {
                $('#locationsTbody').html('<tr><td colspan="6" class="text-center py-5 text-danger">Failed to load locations.</td></tr>');
            },
            complete: function () {
                $icon.removeClass('fa-spin');
            }
        });
    }

    $('#btnOpenAddLocation').on('click', function () {
        $('#locationForm')[0].reset();
        $('#locationId').val('');
        $('#locationLat').val('23.794900');
        $('#locationLng').val('90.414300');
        $('#locationFormAlert').addClass('d-none').text('');
        $('#locationModalTitle').text('Add Location / Zone');
        $('#locationModal').modal('show');
        initPickerMap(23.7949, 90.4143);
    });

    $(document).on('click', '.btn-edit-location', function () {
        const id = Number($(this).closest('tr').data('id'));
        const loc = locationsCache.find(item => Number(item.id) === id);
        if (!loc) return;

        $('#locationId').val(loc.id);
        $('#locationLabel').val(loc.label_bn);
        $('#locationArea').val(loc.area_name || '');
        $('#locationLat').val(loc.lat);
        $('#locationLng').val(loc.lng);
        $('#locationFormAlert').addClass('d-none').text('');
        $('#locationModalTitle').text('Edit Location / Zone');
        $('#locationModal').modal('show');
        initPickerMap(loc.lat, loc.lng);
    });

    $('#locationLat, #locationLng').on('change', function () {
        if (pickerMap && pickerMarker) {
            const lat = Number($('#locationLat').val());
            const lng = Number($('#locationLng').val());
            if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                pickerMarker.setLatLng([lat, lng]);
                pickerMap.setView([lat, lng], 14);
            }
        }
    });

    $('#locationForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#locationId').val();
        const url = id ? updateUrlTpl.replace('__ID__', id) : storeUrl;
        const $btn = $('#btnSaveLocation').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                $('#locationModal').modal('hide');
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Saved.');
                loadLocations();
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Validation or server error.';
                $('#locationFormAlert').removeClass('d-none alert-success').addClass('alert-danger').text(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.btn-delete-location', function () {
        if (!confirm('Delete this location?')) return;
        const id = $(this).closest('tr').data('id');
        const $btn = $(this).prop('disabled', true);

        $.ajax({
            url: deleteUrlTpl.replace('__ID__', id),
            type: 'DELETE',
            data: { _token: csrfToken },
            dataType: 'json',
            success: function (res) {
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Deleted.');
                loadLocations();
            },
            error: function () {
                if (typeof toastr !== 'undefined') toastr.error('Failed to delete location.');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $('#btnRefreshLocations, #areaFilter').on('change click', loadLocations);
    $('#locationSearch').on('keyup', function () {
        clearTimeout(window._locSearchTimer);
        window._locSearchTimer = setTimeout(loadLocations, 300);
    });

    loadLocations();
});
</script>
@endsection
