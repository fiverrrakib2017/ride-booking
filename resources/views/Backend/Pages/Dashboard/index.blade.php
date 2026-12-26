@extends('Backend.Layout.App')
@section('title', 'Dashboard | Admin Panel')
@section('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        .marquee-container {
            background: linear-gradient(90deg, #163b62, #015a29);
            color: #ffffff;
            font-size: 18px;
            font-weight: 600;
            padding: 15px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .marquee-container p {
            margin: 0;
            padding-left: 20px;
            white-space: nowrap;
        }

        .marquee-container p span {
            padding-right: 30px;
        }

        .marquee-container p i {
            margin-right: 10px;
        }

        /* Smooth animation */
        .marquee-container marquee {
            font-size: 18px;
            color: #ffffff;
        }

        /*Drop Down BUtton css*/
        .custom-dropdown-menu {
            min-width: 220px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            border: none;
        }

        .custom-dropdown-menu .dropdown-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            font-weight: 500;
            transition: background 0.1s ease-in-out;
            border-bottom: 3px dotted rgb(195 195 195);
        }

        .custom-dropdown-menu .dropdown-item i {
            margin-right: 10px;
            font-size: 16px;

        }

        .custom-dropdown-menu .dropdown-item:hover {
            background: #d1d2d3;
            color: rgb(0, 0, 0);
        }

        /* Add some padding and margin to the overall container */

    /* Category title styling */
    .category-title {
        font-size: 16px;
        width: 300px;
        color: #333;
        border-bottom: 3px dotted #adadad; /* Blue color for the border */
        padding-bottom: 12px; /* Add a little more space for the border */
        margin-bottom: 25px; /* Increase margin to separate it from the cards */
        text-transform: uppercase;
        letter-spacing: 1px; /* Add letter spacing to make the text look more professional */
        font-family: 'Arial', sans-serif; /* Optional: Make the font look more modern */
    }


    .customer-financial-summary .info-box{
        border: 1px dotted #c8c1c1;
        transition: transform .15s ease, box-shadow .15s ease;
        overflow: hidden;
    }
    .customer-financial-summary .info-box:hover{
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1.25rem rgba(0,0,0,.10);
    }
    .customer-financial-summary .info-box .info-box-text{
        letter-spacing: .04em;
        text-transform: uppercase;
        font-weight: 600;
        font-size: .75rem;
        opacity: .85;
    }
    .customer-financial-summary .info-box .info-box-number{
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: .01em;
    }
    .customer-financial-summary .info-box .info-box-number{
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .customer-financial-summary .info-box-icon{
        width: 62px;
        min-width: 62px;
        border-radius: 0;
    }
    .customer-financial-summary .info-box-icon i{
        font-size: 1.35rem;
    }


    </style>
@endsection
@section('content')
    <div class="row mb-3">
        <!-- Marquee above the buttons -->
        <div class="col-md-12">
            <div class="marquee-container">
                <marquee behavior="scroll" direction="left" scrollamount="8">
                    <span><i class="fas fa-broadcast-tower"></i> স্বাগতম, Admin Panel এ! <i class="fas fa-cogs"></i> আপনার ISP
                        বিলিং সিস্টেম পরিচালনা করুন, সহায়তা দরকার হলে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন | নতুন ফিচার
                        আসছে!</span>
                </marquee>
            </div>
        </div>
        <!-- Buttons -->
        <div class="col-md-12 d-flex flex-wrap gap-2">

            @can('dashboard.quick-actions.add-customer')
                <button class="btn btn-success m-1" data-toggle="modal" data-target="#addCustomerModal" type="button"><i
                    class="fas fa-user-plus"></i> Add Customer</button>
            @endcan
            @can('dashboard.quick-actions.add-ticket')
                <button type="button" data-toggle="modal" data-target="#ticketModal" class="btn btn-info m-1">
                    <i class="fas fa-ticket-alt"></i> Add Ticket</button>
            @endcan

            @can('dashboard.quick-actions.send-message')
            <button type="button" data-toggle="modal" data-target="#addSendMessageModal"
                class="btn btn-primary text-white m-1"><i class="fas fa-envelope"></i>&nbsp; Send Message</button>
            @endcan
            @can('dashboard.quick-actions.reports')
            <button class="btn btn-dark m-1 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false"><i class="fas fa-chart-line"></i> Reports</button>

            <div class="dropdown-menu custom-dropdown-menu">
                <a class="dropdown-item" href="{{ route('admin.customer.payment.history') }}">
                    <i class="fas fa-file-invoice-dollar text-success"></i> Payment History
                </a>
                <a class="dropdown-item" href="{{ route('admin.customer.customer_credit_recharge_list') }}">
                    <i class="fas fa-users text-primary"></i> Credit Recharge Report
                </a>
                <a class="dropdown-item" href="{{ route('admin.customer.log.index') }}">
                    <i class="fas fa-file-alt text-danger"></i> Customer Logs Report
                </a>
            </div>
            @endcan

            @can('dashboard.quick-actions.pending-customer')
                @include('Backend.Component.Customer.Pending')
            @endcan
            <button type="button" class="btn btn-primary m-1" name="customer-check-status">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            @can('customers.request_list')
                <a href="{{route('admin.customer.request.index')}}" class="btn btn-danger m-1">
                    <i class="fas fa-user-clock"></i>
                    <span>Customer Request</span>
                </a>
            @endcan

            @php
                $branch_user_id = Auth::guard('admin')->user()->pop_id ?? null;
            @endphp

            @if (!empty($branch_user_id))
                <div class="d-flex flex-wrap align-items-center gap-2">

                    @can('dashboard.quick-actions.view-sms-balance')
                        @include('Backend.Component.Common.available_sms')
                    @endcan

                    @can('dashboard.quick-actions.view-branch-balance')
                        <!-- Remaining Branch Account Balance -->
                        <div class="d-flex align-items-center bg-light p-2 rounded m-1">
                            <div class="">
                                <!-- Icon -->
                                <i class="fas fa-money-bill-wave text-info me-2 fs-5"></i>
                                <span class="text-success ">Branch Balance:</span>
                                <span class="text-success">৳</span>
                                <strong class="text-success " id="pop_branch_balance">
                                     @php

                                        $current_balance = \App\Helpers\check_pop_balance($branch_user_id);

                                    @endphp

                                    {{ number_format($current_balance ?? 0, 2) }}
                                </strong>
                            </div>
                        </div>


                    @endcan
                </div>
            @else
                @can('dashboard.quick-actions.view-sms-balance')
                    <!-- Available SMS -->
                    @include('Backend.Component.Common.available_sms')
                @endcan
            @endif
        </div>
    </div>
      @include('Backend.Component.Common.dashboard_customer_status_card')


    @can('dashboard.cards.financial-summary')
    <div class="row">
        <div class="container-fluid">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-success font-weight-bold">Financial Summary</h4>
                <div class="btn-group btn-group-sm" id="summaryFilter">
                    <button class="btn btn-outline-secondary" data-type="daily">Daily</button>
                    <button class="btn btn-outline-secondary" data-type="weekly">Weekly</button>
                    <button class="btn btn-success active" data-type="monthly">Monthly</button>
                </div>
            </div>

            <div class="row customer-financial-summary">

                <!----------Installation Fees ------->
                @can('dashboard.cards.financial.installation-fees')
                <div class="col-md-4">
                    @include('Backend.Component.Customer.financial_card', [
                        'key' => 'install',
                        'title' => 'INSTALLATION FEES',
                        'amount' => $connection_charge ?? 0,
                        'change' => '+5%',
                        'color' => 'info',
                        'icon' => 'fas fa-tools'
                    ])
                </div>
                @endcan

                <!----------Credit Recharge ------->
                @can('dashboard.cards.financial.credit-recharge')
                <div class="col-md-4">
                    @include('Backend.Component.Customer.financial_card', [
                        'key' => 'credit',
                        'title' => 'CREDIT RECHARGE',
                        'amount' => '00',
                        'change' => '-6%',
                        'color' => 'purple',
                        'icon' => 'fas fa-bolt'
                    ])
                </div>
                @endcan

                <!----------Collections ------->
                @can('dashboard.cards.financial.collections')
                <div class="col-md-4">
                    @include('Backend.Component.Customer.financial_card', [
                        'key' => 'collection',
                        'title' => 'COLLECTIONS',
                        'amount' => $totalPaid,
                        'change' => '+8%',
                        'color' => 'success',
                        'icon' => 'fas fa-money-bill-wave'
                    ])
                </div>
                @endcan


                <!----------Monthly Bills ------->
                @can('dashboard.cards.financial.monthly-bills')
                    <div class="col-md-4 col-sm-6 mb-3">
                        <a href="#" style="text-decoration:none;">
                            <div class="info-box shadow-sm mb-0">
                                <span class="info-box-icon bg-success elevation-1">
                                    <i class="fas fa-money-bill-alt"></i>
                                </span>

                                <div class="info-box-content">
                                    <span class="info-box-text text-muted">Monthly Bills</span>
                                    <span class="info-box-number counter-value">{{ $monthly_bills ?? 0 }}</span>

                                    <div class="progress d-none d-sm-flex">
                                        <div class="progress-bar bg-success" style="width:100%"></div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

                <!----------Unpaid Bill ------->
                @can('dashboard.cards.financial.unpaid-bills')
                    <div class="col-md-4 col-sm-6 mb-3">
                        <a href="{{route('admin.customer.bill.generate')}}" style="text-decoration:none;">
                            <div class="info-box shadow-sm mb-0">
                                <span class="info-box-icon bg-warning elevation-1">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </span>

                                <div class="info-box-content">
                                    <span class="info-box-text text-muted">Unpaid Bill</span>
                                    <span class="info-box-number counter-value">{{ $unpaid_bill ?? 0 }}</span>

                                    <div class="progress d-none d-sm-flex">
                                        <div class="progress-bar bg-warning" style="width:100%"></div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan


                <!----------Overdue Bill ------->
                @can('dashboard.cards.financial.overdue-bills')
                    <div class="col-md-4 col-sm-6 mb-3">
                        <a href="{{route('admin.customer.bill.generate',['over_due' =>true])}}" style="text-decoration:none;">
                            <div class="info-box shadow-sm mb-0">
                                <span class="info-box-icon bg-danger elevation-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                </span>

                                <div class="info-box-content">
                                    <span class="info-box-text text-muted">OverDue Bill</span>
                                    <span class="info-box-number counter-value">{{ $over_due_bill ?? 0 }}</span>

                                    <div class="progress d-none d-sm-flex">
                                        <div class="progress-bar bg-danger" style="width:100%"></div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

            </div>
        </div>
    </div>
    @endcan

    @php
        $_supports_and_tickets = [
            'Support and Tickets' => [
                [
                    'id' => 10,
                    'title' => 'Total Tickets',
                    'permission' => 'dashboard.cards.support.total-tickets',
                    'value' => $tickets,
                    'bg' => 'indigo',
                    'icon' => 'fas fa-solid fa-ticket-alt',
                    'url' => route('admin.tickets.index'),
                ],
                [
                    'id' => 11,
                    'title' => 'Pending Tickets',
                    'permission' => 'dashboard.cards.support.pending-tickets',
                    'value' => $ticket_pending,
                    'bg' => 'danger',
                    'icon' => 'fas fa-solid fa-exclamation-triangle',
                    'url' => route('admin.tickets.index',['status' => 'pending']),
                ],
                [
                    'id' => 12,
                    'title' => 'Completed Tickets',
                    'permission' => 'dashboard.cards.support.completed-tickets',
                    'value' => $ticket_completed,
                    'bg' => 'success',
                    'icon' => 'fas fa-solid fa-check-circle',
                    'url' => route('admin.tickets.index',['status' => 'completed']),
                ],
            ],
        ];
    @endphp

    @can('dashboard.cards.support-tickets')
        <div class="row" id="dashboardCards">

            @foreach ($_supports_and_tickets as $category => $cards)

                <div class="col-12">
                    <h3 class="text-left category-title">{{ $category }}</h3>

                    <div class="row">
                        @foreach ($cards as $card)

                            @can($card['permission'])
                                @include('Backend.Component.Common.dashboard-card',['card'=>$card])
                            @endcan

                        @endforeach
                    </div>
                </div>

            @endforeach

        </div>
    @endcan


    @php
        $_site_domain= request()->getHost();
        $_server_ip = request()->server('SERVER_ADDR');
    @endphp
    @if ($branch_user_id == null && $_site_domain == 'isperp.xyz' &&
        ($_server_ip == '103.174.50.112' || $_server_ip == '103.174.51.119'))
        @include('Backend.Component.Common.Server_info')
    @endif

    @if ($branch_user_id == null  && $_server_ip == '103.174.51.119')
        @include('Backend.Component.Common.Server_info')
    @endif

    <!-------Bill Collection Info ---------->
    @can('dashboard.widgets.bill-collection-chart')
        <div class="row mt-4">
            @include('Backend.Component.Chart.Bill_collection_chart')
        </div>
    @endcan
    <!------- Target Bill Collection  ---------->
     <div class="row mt-4">
        @include('Backend.Component.Chart.Target_bill_collection')
    </div>

    <div class="row mt-4">
        <!----- Monthly Customer Summary ------>
        @can('dashboard.widgets.monthly-customer-summary')
            <div class="col-md-6">
                @include('Backend.Component.Customer.monthly_customer_summary')
            </div>
        @endcan
        <!----- Customer Bill Generate by Month ------>
        @can('dashboard.widgets.customer-bill-generate-by-month')
         @include('Backend.Component.Customer.bill_generate_by_month')
        @endcan
    </div>
    {{-- <div class="row mt-4">
        @include('Backend.Component.Chart.Customer_yearly_static')
        @include('Backend.Component.Chart.Online_offline_chart')
    </div>
    <div class="row mt-4">
        @include('Backend.Component.Chart.Daily_usages_chart')
    </div> --}}


    <div class="row mt-4">
        <!----- Ticket Chart------>
        @can('dashboard.widgets.ticket-yearly-chart')
            {{-- @include('Backend.Component.Chart.Ticket.Yearly_chart') --}}
        @endcan
        <!----- Cusomer Payment Chart------>
        @can('dashboard.widgets.customer-payment-chart')
            {{-- @include('Backend.Component.Chart.Customer_payment_chart') --}}
        @endcan
    </div>
    <!----- Google Map  Start ------>
    @can('dashboard.widgets.google-map')
        {{-- @include('Backend.Component.Customer.Google_map') --}}
    @endcan

    <!----- Google Map  End ------>


    @include('Backend.Modal.Customer.customer_modal')
    @include('Backend.Modal.Tickets.ticket_modal')
    @include('Backend.Modal.Sms.send_modal')
    @include('Backend.Modal.Sms.topup_modal')
@endsection

@section('script')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>

    <script type="text/javascript">
        $("#branch_recharge_datatable").DataTable();

        /*Customer Recharge Details*/
        var total_recharged = <?php echo json_encode($total_recharged); ?>;
        var totalPaid = <?php echo json_encode($totalPaid); ?>;
        var totalDue = <?php echo json_encode($totalDue); ?>;
        var duePaid = <?php echo json_encode($duePaid); ?>;

        /************************** Card Move Another Place Start*****************************************/
        function saveOrder() {
            let order = [];
            $(".card-item").each(function() {
                let cardData = {
                    id: $(this).data("id"),
                    value: $(this).find(".counter-value").text(),
                    title: $(this).find("p").text(),
                    bg: $(this).find(".small-box").attr('class').split(' ')[1],
                };
                order.push(cardData);
            });
            localStorage.setItem("dashboardOrder", JSON.stringify(order));
        }

        function loadOrder() {
            let savedOrder = localStorage.getItem("dashboardOrder");
            if (savedOrder) {
                let order = JSON.parse(savedOrder);
                let container = $("#dashboardCards");
                let elements = {};

                $(".card-item").each(function() {
                    let id = $(this).data("id");
                    elements[id] = $(this);
                });

                container.empty();

                order.forEach(cardData => {
                    if (elements[cardData.id]) {
                        let card = elements[cardData.id];
                        card.find(".counter-value").text(cardData.value);
                        card.find("p").text(cardData.title);
                        card.find(".small-box").removeClass().addClass("small-box bg-" + cardData.bg);
                        container.append(card);
                        delete elements[cardData.id];
                    }
                });

                Object.values(elements).forEach(el => container.append(el));
            }
        }

        // $(function() {
        //     $("#dashboardCards").sortable({
        //         items: '.card-item',
        //         update: function(event, ui) {
        //             saveOrder();
        //         },
        //         cursor: 'move',
        //         opacity: 0.8,
        //         revert: 100,
        //     });
        //     loadOrder();
        // });

        function resetOrder() {
            localStorage.removeItem("dashboardOrder");
            location.reload();
        }

        $(document).on("click", "#resetOrderBtn", function() {
            let btn = $(this);
            let originalHtml = btn.html();
            btn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop("disabled", true);
            resetOrder();
        });
        /*----------- Card Move Another Place ---------*/
        $(document).on('click', 'button[name="customer-check-status"]', function() {
            let button   = $(this);

            button.prop('disabled', true);

            $('button[name="customer-check-status"] i')
                .removeClass()
                .addClass('fas fa-spinner fa-spin');

            $.ajax({
                url: "{{ route('admin.customer.status.refresh') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                },
                success: function (res) {
                    toastr.success(res.message);
                    location.reload();
                },
                error: function () {
                    toastr.error('Something went wrong!');
                },
                complete: function () {
                    button.prop('disabled', false);
                    button.find('i').removeClass('fa-spin');
                }
            });
        });

        // $(document).on('click', 'button[name="customer-check-status"]', function () {
        //     _refresh_customer_status(false);
        // });

        // setInterval(function () {
        //     if (!document.hidden) {
        //         _refresh_customer_status(true);
        //     }
        // }, 60000);

        // function _refresh_customer_status(isAuto = false) {
        //     let button = $('button[name="customer-check-status"]');
        //     let icon   = button.find('i');

        //     button.prop('disabled', true);
        //     icon.removeClass().addClass('fas fa-spinner fa-spin');

        //     $.ajax({
        //         url: "{{ route('admin.customer.status.refresh') }}",
        //         type: "POST",
        //         data: {
        //             _token: "{{ csrf_token() }}",
        //         },
        //         success: function (res) {
        //             toastr.success(res.message);
        //             location.reload();
        //         },
        //         error: function () {
        //             if (!isAuto) {
        //                 toastr.error('Something went wrong!');
        //             }
        //         },
        //         complete: function () {
        //             button.prop('disabled', false);
        //             icon.removeClass().addClass('fas fa-sync-alt');
        //         }
        //     });
        // }

    </script>
@endsection
