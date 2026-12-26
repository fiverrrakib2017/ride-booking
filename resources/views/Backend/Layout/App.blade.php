@php

    $prefix = Request::route()->getPrefix();
    $route = Route::current()->getname();
    $currentRoute = Route::currentRouteName();
    $branch_user_id = Auth::guard('admin')->user()->pop_id ?? null;
@endphp




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600&display=swap" rel="stylesheet">

    <title> @yield('title')</title>

    @include('Backend.Include.Style')
    <style>
        .menu-open {
            display: block;
        }

        .sidebar,
        .navbar,
        .content-wrapper {
            font-family: 'Hind Siliguri', sans-serif !important;
        }

        .layout-navbar-fixed .wrapper .sidebar-dark-primary .brand-link:not([class*=navbar]) {
            background-color: #fff !important;
        }



        /*----------------Loader--------------*/
        #loaderOverlay {
            display: flex;
            /* Initially visible */
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        #loaderBox {
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.15);
            display: flex;
            gap: 12px;
            align-items: center;
        }
    </style>
    @php
        // $disable_customer_info_style = request()->routeIs([
        //     'admin.customer.index',
        //     'admin.onu.index'
        // ]);
    @endphp
    <style>
        .info-container {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #333;
        }
        .info-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .view-profile-btn, .copy-btn {
            opacity: 0;
            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        .info-row:hover .view-profile-btn,
        .info-row:hover .copy-btn {
            opacity: 1;
        }



        .copy-btn {
            color: #888;
        }
        .copy-btn:hover {
            color: #333;
        }



        /* pulsing green dot style */
        .online-pulse-dot {
            height: 10px;
            width: 10px;
            background-color: #2ea44f;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
            position: relative;
            box-shadow: 0 0 0 0 rgba(46, 164, 79, 0.7);
            animation: pulse-green 1.5s infinite;
        }

        @keyframes pulse-green {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(46, 164, 79, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 8px rgba(46, 164, 79, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(46, 164, 79, 0);
            }
        }

        /* offline dot style */
        .offline-static-dot {
            height: 10px;
            width: 10px;
            background-color: #cb2431;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }

        .conn-type-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            border-radius: 4px;
            letter-spacing: 0.2px;
            user-select: none;
            vertical-align: middle;
        }

        .conn-type-r {
            color: #0f766e;
            background-color: #ccfbf1;
            border: 1px solid #99f6e4;
        }

        .conn-type-l {
            color: #1d4ed8;
            background-color: #dbeafe;
            border: 1px solid #bfdbfe;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        @include('Backend.Include.Navbar')
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        @include('Backend.Include.Sidebar')

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">

                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                     <a href="{{ route('admin.dashboard') }}">/ Dashboard / </a>
                                     <a href="javascript:void(0);" onclick="window.location.reload();" style="cursor: pointer;">
                                        @yield('header_title')
                                    </a>
                                </li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->
            @php
                $disable_loader = request()->routeIs([
                    'admin.dashboard',
                    'admin.customer.index'
                ]);
            @endphp
            <!-- Loader Overlay -->
            @if(!$disable_loader)
                <div id="loaderOverlay">
                    <div id="loaderBox">
                        <img src="{{ asset('Backend/images/loading.gif') }}" class="img-fluid" alt="Loading...">
                    </div>
                </div>
            @endif

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <!-- @include('Backend.Include.Footer') -->

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    @include('Backend.Include.Script')
    <script type="text/javascript">
        function showLoader() {
            $('#loaderOverlay').fadeIn(150);
        }

        function hideLoader() {
            $('#loaderOverlay').fadeOut(150);
        }

        $(window).on('load', function() {
            hideLoader();
        });

        const clickSound = new Audio("{{ asset('Backend/audio/click_sound.mp3') }}");

        clickSound.volume = 0.9;

        $(document).on('click', 'button, a, .nav-link, .dropdown-item, .btn, input[type="submit"]', function() {
            clickSound.currentTime = 0;
            clickSound.play().catch(function(error) {
                console.log("Audio play error or interaction required:", error);
            });
        });




        /*--------------Customer Table Column Function-----------*/
        function render_customer_column(customer, fallbackStatus = 'unknown', fallbackLastSeen = null) {
            if (!customer) {
                return `
                    <div style="display: flex; align-items: center; gap: 8px; color: gray; font-style: italic; padding: 5px;">
                        <i class="fa fa-question-circle" style="font-size: 16px;"></i>
                        <span>Not Found</span>
                    </div>
                `;
            }

            var customer_view_url = "{{ route('admin.customer.view', ':id') }}";
            var customer_viewUrl = customer_view_url.replace(':id', customer.id);

            var status = customer.status || fallbackStatus;
            var icon = '';
            var last_seen = '';

            if (status === 'online') {
                icon = '<span class="online-pulse-dot" title="Online"></span>';
            } else if (status === 'offline') {
                icon = '<span class="offline-static-dot" title="Offline"></span>';
                var lastSeenData = customer.last_seen || fallbackLastSeen;
                if (lastSeenData) {
                    last_seen = `<small style="color:gray; margin-left:2px;">(${__time_ago(lastSeenData)})</small>`;
                }
            } else if (status === 'active') {
                icon = '<i class="fas fa-unlock" style="font-size:15px;color:green;margin-right:8px;" title="Active"></i>';
            } else if (status === 'expired') {
                icon = '<i class="fas fa-clock" style="font-size:15px;color:orange;margin-right:8px;" title="Expired"></i>';
            } else if (status === 'blocked') {
                icon = '<i class="fas fa-ban" style="font-size:15px;color:darkred;margin-right:8px;" title="Blocked"></i>';
            } else if (status === 'disabled') {
                icon = '<i class="fas fa-user-slash" style="font-size:15px;color:gray;margin-right:8px;" title="Disabled"></i>';
            } else if (status === 'discontinue') {
                icon = '<i class="fas fa-times-circle" style="font-size:15px;color:#ff6600;margin-right:8px;" title="Discontinue"></i>';
            } else {
                icon = '<i class="fa fa-question-circle" style="font-size:18px;color:gray;margin-right:8px;" title="Unknown"></i>';
            }

            // Connection Type Badge (R = RADIUS, L = Local / MikroTik API)
            var connType = (customer.connection_type || '').toString().trim().toLowerCase();
            var typeBadge = '';

            if (connType === 'radius') {
                typeBadge = `<span class="conn-type-badge conn-type-r" title="RADIUS User">R</span>`;
            } else if (connType) {
                typeBadge = `<span class="conn-type-badge conn-type-l" title="MikroTik API / Local User">L</span>`;
            }

            var safeUsername = String(customer.username || '').replace(/'/g, "\\'");
            var safePassword = String(customer.password || '').replace(/'/g, "\\'");
            var safePhone    = String(customer.phone || '').replace(/'/g, "\\'");

            return `
                <div class="info-container">
                    ${icon}

                    <span style="display:flex;flex-direction:column;line-height:1.4;">

                        <span class="info-row" style="display:inline-flex;align-items:center;gap:6px;">
                            <a href="${customer_viewUrl}" style="font-size:16px;font-weight:bold;color:#333;text-decoration:none;">
                                ${customer.username || customer.name || '---'}
                            </a>
                            ${typeBadge}
                            <i class="fas fa-copy copy-btn" title="Copy Username" onclick="navigator.clipboard.writeText('${safeUsername}')"></i>
                        </span>

                        ${customer.password ? `
                        <small class="info-row" style="color:#f39c12;">
                            <i class="fas fa-key"></i>
                            <span id="pass-${customer.id}">${customer.password}</span>
                            <i class="fas fa-copy copy-btn" title="Copy Password" onclick="navigator.clipboard.writeText('${safePassword}')"></i>
                        </small>
                        ` : ''}

                        ${customer.phone ? `
                        <small class="info-row" style="color:#28a745;">
                            <i class="fas fa-phone"></i>
                            <span id="phone-${customer.id}">${customer.phone}</span>
                            <i class="fas fa-copy copy-btn" title="Copy Phone" onclick="navigator.clipboard.writeText('${safePhone}')"></i>
                        </small>
                        ` : ''}

                        ${customer.nid ? `
                        <small class="info-row" style="color:#28a745;">
                            <i class="fas fa-id-card me-1"></i>
                            <span>${customer.nid}</span>
                        </small>
                        ` : ''}

                        ${last_seen}

                    </span>
                </div>
            `;
        }
        /*----------Render Customer Expire date Column---------*/
        function render_customer_date_column(row) {
            if (!row || !row.expire_date) return '';

            let createdDate = new Date(row.created_at);
            let expireDate = new Date(row.expire_date);

            let create_formatted = createdDate.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });

            let expire_formatted = expireDate.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });

            let today = new Date();
            today.setHours(0, 0, 0, 0);
            expireDate.setHours(0, 0, 0, 0);

            let diffTime = expireDate.getTime() - today.getTime();
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            let expireBadge = '';
            let remainingText = '';
            const inactive_status = ['expired', 'discontinue', 'disabled', 'block'];

            if (inactive_status.includes(row.status) || diffDays < 0) {
                expireBadge = 'bg-danger';
                remainingText = diffDays < 0
                    ? `Expired ${get_time_diff_text(expireDate, today)} Ago`
                    : 'Expired';
            } else if (diffDays === 0) {
                expireBadge = 'bg-warning text-dark';
                remainingText = 'Expires Today';
            } else {
                expireBadge = 'bg-success';
                remainingText = `${get_time_diff_text(today, expireDate)} Remaining`;
            }

            return `
                <div>
                    <div class="mb-1">
                        <i class="fas fa-calendar-plus text-primary me-1"></i>
                        <strong>Created:</strong> ${create_formatted}
                    </div>

                    <div class="mb-1">
                        <i class="fas fa-calendar-times text-danger me-1"></i>
                        <strong>Expire:</strong> ${expire_formatted}
                    </div>

                    <span class="badge ${expireBadge}">
                        ${remainingText}
                    </span>
                </div>
            `;
        }
        function __time_ago(datetime) {
            const now = new Date();
            const then = new Date(datetime);
            const diff = Math.floor((now - then) / 1000);

            if (diff < 60) {
                return `${diff} sec${diff !== 1 ? 's' : ''} ago`;
            }

            const minutes = Math.floor(diff / 60);
            if (minutes < 60) {
                return `${minutes} min${minutes !== 1 ? 's' : ''} ago`;
            }

            const hours = Math.floor(diff / 3600);
            if (hours < 24) {
                return `${hours} hour${hours !== 1 ? 's' : ''} ago`;
            }

            const days = Math.floor(diff / 86400);
            if (days < 7) {
                return `${days} day${days !== 1 ? 's' : ''} ago`;
            }

            return then.toLocaleString();
        }
        function get_time_diff_text(start, end) {
            let years = end.getFullYear() - start.getFullYear();
            let months = end.getMonth() - start.getMonth();
            let days = end.getDate() - start.getDate();

            if (days < 0) {
                months--;
                let prevMonth = new Date(end.getFullYear(), end.getMonth(), 0);
                days += prevMonth.getDate();
            }

            if (months < 0) {
                years--;
                months += 12;
            }

            let parts = [];
            if (years > 0) parts.push(`${years} Year${years > 1 ? 's' : ''}`);
            if (months > 0) parts.push(`${months} Month${months > 1 ? 's' : ''}`);
            if (days > 0) parts.push(`${days} Day${days > 1 ? 's' : ''}`);

            return parts.length > 0 ? parts.join(', ') : '';
        }
        /*--------Custom Ajax Helper------------*/
        // function handle_custom_ajax_action(options) {
        //     if (confirm(options.confirmMessage)) {
        //         let button = $(options.button);
        //         let originalHtml = button.html();
        //         let row = button.closest("tr");

        //         button.html('<i class="fas fa-spinner fa-spin"></i> ' + options.loadingText)
        //             .prop("disabled", true);

        //         $.ajax({
        //             url: options.url.replace(':id', options.id || ''),
        //             type: options.method || "GET",
        //             data: options.data || {},
        //             success: function(response) {
        //                 if (response.success) {
        //                     if (options.reload) {
        //                         toastr.success(response.message || options.successMessage);
        //                         setTimeout(() => {
        //                             location.reload();
        //                         }, 1000);
        //                     } else if (options.removeRow) {
        //                         row.fadeOut(300, () => {
        //                             row.remove();
        //                             toastr.success(options.successMessage);
        //                         });
        //                     } else {
        //                         toastr.success(response.message || options.successMessage);
        //                     }
        //                 } else {
        //                     toastr.error(response.message || 'Operation failed.');
        //                 }
        //             },
        //             error: function() {
        //                 toastr.error("Something went wrong!");
        //             },
        //             complete: function() {
        //                 button.html(options.buttonText || originalHtml).prop("disabled", false);
        //             }
        //         });
        //     }
        // }
        /*--------Custom Ajax Helper------------*/
        function handle_custom_ajax_action(options) {
            if (options.skipConfirm || confirm(options.confirmMessage)) {
                let button = $(options.button);
                let originalHtml = button.html();
                let row = button.closest("tr");

                button.html('<i class="fas fa-spinner fa-spin"></i> ' + options.loadingText)
                    .prop("disabled", true);

                $.ajax({
                    url: options.url.replace(':id', options.id || ''),
                    type: options.method || "GET",
                    data: options.data || {},
                    success: function(response) {
                        if (response.success) {
                            if (options.reload) {
                                toastr.success(response.message || options.successMessage);
                                setTimeout(() => {
                                    location.reload();
                                }, 1000);
                            } else if (options.removeRow) {
                                row.fadeOut(300, () => {
                                    row.remove();
                                    toastr.success(response.message || options.successMessage);
                                });
                            } else {
                                toastr.success(response.message || options.successMessage);
                            }
                        } else {
                            toastr.error(response.message || 'Operation failed.');
                        }
                    },
                    error: function() {
                        toastr.error("Something went wrong!");
                    },
                    complete: function() {
                        if (!options.removeRow || !row.is(':hidden')) {
                            button.html(options.buttonText || originalHtml).prop("disabled", false);
                        }
                    }
                });
            }
        }
        function load_dropdown(url, target_url) {
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $(target_url).empty().append('<option value="">---Select---</option>');
                    $.each(data.data, function(key, value) {
                        $(target_url).append('<option value="' + value.id + '">' + value
                            .name +
                            '</option>');
                    });
                }
            });
        }
    </script>
</body>

</html>
