@extends('Backend.Layout.App')
@section('title', 'Dashboard | Admin Panel')

@section('style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    /* AdminLTE 3 Small Box & Info Box Polish */
    .small-box {
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        border: 1.5px dotted rgba(255, 255, 255, 0.45);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .small-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.14);
    }

    .small-box .inner h3 {
        font-size: 1.85rem;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .small-box .inner p {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0;
    }

    .small-box .icon > i {
        font-size: 56px;
        top: 14px;
        opacity: 0.28;
    }

    .small-box > .small-box-footer {
        background: rgba(15, 23, 42, 0.14);
        font-size: 0.8rem;
        font-weight: 600;
        padding: 6px 0;
    }

    .info-box {
        border-radius: 12px;
        min-height: 92px;
        background: #ffffff;
        border: 1.5px dotted #cbd5e1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .info-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.10);
        border-color: #0f766e;
    }

    .info-box .info-box-icon {
        width: 72px;
        border-radius: 10px 0 0 10px;
        font-size: 1.65rem;
    }

    .info-box .info-box-text {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .info-box .info-box-number {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0f172a;
    }

    .info-box .progress {
        height: 4px;
        border-radius: 999px;
        background: #e2e8f0;
        margin: 6px 0 4px;
    }

    .info-box .progress-description {
        font-size: 0.74rem;
        color: #64748b;
    }

    .bg-gradient-teal {
        background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%) !important;
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
<!-- Row 1: AdminLTE 3 Small Boxes (Primary Dispatch Metrics) -->
<div class="row mb-2">
    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="small-box bg-primary animate__animated animate__fadeInUp">
            <div class="inner">
                <h3 id="stat-total-rides">0</h3>
                <p>Total Rides</p>
            </div>
            <div class="icon">
                <i class="fas fa-route"></i>
            </div>
            <a href="#" class="small-box-footer">
                All bookings <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="small-box bg-info animate__animated animate__fadeInUp">
            <div class="inner">
                <h3 id="stat-active-rides">0</h3>
                <p>Active Rides</p>
            </div>
            <div class="icon">
                <i class="fas fa-motorcycle"></i>
            </div>
            <a href="#" class="small-box-footer">
                Live on road <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-12 col-12 mb-3">
        <div class="small-box bg-success animate__animated animate__fadeInUp">
            <div class="inner">
                <h3 id="stat-completed-rides">0</h3>
                <p>Completed Rides</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="#" class="small-box-footer">
                Finished trips <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Row 2: AdminLTE 3 Info Boxes with Progress Bars -->
<div class="row mb-3">
    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="info-box animate__animated animate__fadeIn">
            <span class="info-box-icon bg-danger elevation-1">
                <i class="fas fa-times-circle"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Cancelled Rides</span>
                <span class="info-box-number text-danger" id="stat-cancelled-rides">0</span>
                <div class="progress">
                    <div class="progress-bar bg-danger" id="progress-cancelled-rides" style="width: 25%"></div>
                </div>
                <span class="progress-description">Dropped / rejected trips</span>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="info-box animate__animated animate__fadeIn">
            <span class="info-box-icon bg-indigo elevation-1">
                <i class="fas fa-id-card"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Active Drivers</span>
                <span class="info-box-number text-primary" id="stat-active-drivers">0</span>
                <div class="progress">
                    <div class="progress-bar bg-indigo" id="progress-active-drivers" style="width: 65%"></div>
                </div>
                <span class="progress-description">Available riders in fleet</span>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-12 col-12 mb-3">
        <div class="info-box animate__animated animate__fadeIn">
            <span class="info-box-icon bg-gradient-teal elevation-1">
                <i class="fas fa-wallet"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Revenue (BDT)</span>
                <span class="info-box-number text-success">৳ <span id="stat-revenue-bdt">0.00</span></span>
                <div class="progress">
                    <div class="progress-bar bg-teal" id="progress-revenue" style="width: 80%"></div>
                </div>
                <span class="progress-description">Settled completed fares</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
$(function () {
    const dashboardDataUrl = "{{ route('admin.dashboard.get_all_data') }}";
    const statusUpdateUrlTpl = "{{ route('admin.rides.status', ['ride' => '__ID__']) }}";
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";

    let isLoading = false;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });

    function toNumber(val) {
        const cleaned = String(val ?? '0').replace(/,/g, '');
        const num = parseFloat(cleaned);
        return Number.isNaN(num) ? 0 : num;
    }

    function updateProgressBars(stats) {
        const total     = Math.max(toNumber(stats.total_rides), 1);
        const cancelled = toNumber(stats.cancelled_rides);
        const drivers   = toNumber(stats.active_drivers);
        const revenue   = toNumber(stats.revenue_bdt);

        const cancelPct  = Math.min(100, Math.round((cancelled / total) * 100));
        const driverPct  = Math.min(100, Math.max(8, drivers * 10));
        const revenuePct = revenue > 0 ? Math.min(100, Math.max(15, Math.round((revenue / 10000) * 100))) : 0;

        $('#progress-cancelled-rides').css('width', cancelPct + '%');
        $('#progress-active-drivers').css('width', driverPct + '%');
        $('#progress-revenue').css('width', revenuePct + '%');
    }

    function loadDashboardStats(options = {}) {
        if (isLoading) return;
        isLoading = true;

        const statusFilter = $('#statusFilter').val() || '';
        const $refreshBtn  = $('#refreshBtn');

        if (options.showSpin) {
            $refreshBtn.prop('disabled', true).find('i').addClass('fa-spin');
        }

        $.ajax({
            url: dashboardDataUrl,
            type: 'GET',
            data: { status: statusFilter },
            dataType: 'json',
            cache: false,
            success: function (res) {
                const s = res.stats || {};

                $('#stat-total-rides').text(s.total_rides ?? 0);
                $('#stat-active-rides').text(s.active_rides ?? 0);
                $('#stat-completed-rides').text(s.completed_rides ?? 0);
                $('#stat-cancelled-rides').text(s.cancelled_rides ?? 0);
                $('#stat-active-drivers').text(s.active_drivers ?? 0);
                $('#stat-revenue-bdt').text(s.revenue_bdt ?? '0.00');

                updateProgressBars(s);

                if (typeof window.renderRidesTable === 'function') {
                    window.renderRidesTable(res.rides || []);
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Dashboard stats load করা যায়নি।';
                if (typeof toastr !== 'undefined') {
                    toastr.error(msg);
                } else {
                    console.error(msg);
                }
            },
            complete: function () {
                isLoading = false;
                $refreshBtn.prop('disabled', false).find('i').removeClass('fa-spin');
            }
        });
    }

    window.updateRideStatusAjax = function (rideId, newStatus, note = '') {
        const url = statusUpdateUrlTpl.replace('__ID__', rideId);

        return $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: csrfToken,
                status: newStatus,
                note: note
            },
            dataType: 'json',
            success: function (res) {
                if (typeof toastr !== 'undefined') {
                    toastr.success(res.message || 'Ride status updated.');
                }
                loadDashboardStats({ showSpin: false });
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Status update ব্যর্থ হয়েছে।';
                if (typeof toastr !== 'undefined') {
                    toastr.error(msg);
                } else {
                    alert(msg);
                }
                loadDashboardStats({ showSpin: false });
            }
        });
    };

    $('#refreshBtn').on('click', function () {
        loadDashboardStats({ showSpin: true });
    });

    $('#statusFilter').on('change', function () {
        loadDashboardStats({ showSpin: true });
    });

    $(document).on('change', '.ride-status-change', function () {
        const rideId = $(this).data('id');
        const status = $(this).val();
        if (rideId && status) {
            window.updateRideStatusAjax(rideId, status, 'Updated from dashboard dropdown');
        }
    });

    // Initial load + 15s auto-refresh
    loadDashboardStats({ showSpin: false });
    setInterval(function () {
        loadDashboardStats({ showSpin: false });
    }, 15000);
});
</script>
@endsection
