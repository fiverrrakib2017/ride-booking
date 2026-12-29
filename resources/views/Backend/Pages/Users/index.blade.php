@extends('Backend.Layout.App')
@section('title', 'Users & Drivers | Admin Panel')

@section('style')
<style>
    .user-summary-card {
        border: 1.5px dotted #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }

    .user-card-shell {
        border: 1.5px dotted #cbd5e1;
        border-top: 3px solid #0f766e;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .user-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px dotted #cbd5e1;
        padding: 16px 20px;
    }

    .user-title-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .user-table thead th {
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

    .user-table tbody td {
        vertical-align: middle !important;
        padding: 12px 14px;
        font-size: 0.86rem;
        border-top: 1px dashed #e2e8f0;
    }

    .role-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        text-transform: uppercase;
    }

    .role-driver          { background: #cffafe; color: #155e75; }
    .role-rider_passenger { background: #dcfce7; color: #166534; }
    .role-admin           { background: #e0e7ff; color: #3730a3; }

    .modal-content {
        border: 1.5px dotted #cbd5e1;
        border-radius: 12px;
    }
</style>
@endsection

@section('content')
<!-- Quick Role Counts -->
<div class="row mb-3">
    <div class="col-lg-3 col-6 mb-2">
        <div class="card user-summary-card p-3">
            <small class="text-muted font-weight-bold text-uppercase">Total Accounts</small>
            <h4 class="mb-0 font-weight-bold text-dark mt-1" id="count-total">0</h4>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-2">
        <div class="card user-summary-card p-3">
            <small class="text-muted font-weight-bold text-uppercase">Drivers (Riders)</small>
            <h4 class="mb-0 font-weight-bold text-info mt-1" id="count-drivers">0</h4>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-2">
        <div class="card user-summary-card p-3">
            <small class="text-muted font-weight-bold text-uppercase">Passengers</small>
            <h4 class="mb-0 font-weight-bold text-success mt-1" id="count-passengers">0</h4>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-2">
        <div class="card user-summary-card p-3">
            <small class="text-muted font-weight-bold text-uppercase">Admins</small>
            <h4 class="mb-0 font-weight-bold text-primary mt-1" id="count-admins">0</h4>
        </div>
    </div>
</div>

<div class="card user-card-shell">
    <div class="user-header d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center mb-2 mb-md-0" style="gap: 10px;">
            <span class="user-title-icon">
                <i class="fas fa-users"></i>
            </span>
            <div>
                <h5 class="mb-0 font-weight-bold text-dark">Users & Drivers</h5>
                <small class="text-muted">Manage drivers, passengers, roles, and account status</small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <input type="text" id="userSearch" class="form-control form-control-sm" style="width: 190px; border-radius: 8px;" placeholder="Name, phone, email...">
            <select id="userRoleFilter" class="form-control form-control-sm" style="width: 145px; border-radius: 8px;">
                <option value="">All Roles</option>
                <option value="driver">Driver</option>
                <option value="rider_passenger">Passenger</option>
                <option value="admin">Admin</option>
            </select>
            <select id="userStatusFilter" class="form-control form-control-sm" style="width: 135px; border-radius: 8px;">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="blocked">Blocked</option>
            </select>
            <button type="button" id="btnRefreshUsers" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
            <button type="button" id="btnOpenAddUser" class="btn btn-sm btn-success" style="border-radius: 8px;">
                <i class="fas fa-user-plus mr-1"></i> Add User
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover user-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Full Name</th>
                        <th>Phone & Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th style="width: 90px;">Action</th>
                    </tr>
                </thead>
                <tbody id="usersTbody">
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Loading users...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add / Edit User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="userForm" class="modal-content">
            @csrf
            <input type="hidden" id="userId" name="id">

            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold" id="userModalTitle">Add User</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>

            <div class="modal-body">
                <div id="userFormAlert" class="alert d-none"></div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Full Name</label>
                        <input type="text" name="full_name" id="userFullName" class="form-control" placeholder="e.g. Rakib Mahmud" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Phone</label>
                        <input type="text" name="phone" id="userPhone" class="form-control" placeholder="017XXXXXXXX" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Email (Optional)</label>
                        <input type="email" name="email" id="userEmail" class="form-control" placeholder="name@example.com">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Password <small class="text-muted" id="passwordHint">(required)</small></label>
                        <input type="password" name="password" id="userPassword" class="form-control" placeholder="Minimum 6 characters">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Role</label>
                        <select name="role" id="userRole" class="form-control" required>
                            <option value="driver">Driver</option>
                            <option value="rider_passenger">Passenger</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Status</label>
                        <select name="status" id="userStatus" class="form-control" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="blocked">Blocked</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" id="btnSaveUser" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Save User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
$(function () {
    const listUrl = "{{ route('admin.users.data') }}";
    const storeUrl = "{{ route('admin.users.store') }}";
    const updateUrlTpl = "{{ route('admin.users.update', ['user' => '__ID__']) }}";
    const statusUrlTpl = "{{ route('admin.users.status', ['user' => '__ID__']) }}";
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";

    let usersCache = [];

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': csrfToken }
    });

    function esc(v) {
        return $('<div>').text(v ?? '').html();
    }

    function loadUsers() {
        const $icon = $('#btnRefreshUsers i').addClass('fa-spin');

        $.ajax({
            url: listUrl,
            type: 'GET',
            dataType: 'json',
            data: {
                search: $('#userSearch').val(),
                role: $('#userRoleFilter').val(),
                status: $('#userStatusFilter').val()
            },
            success: function (res) {
                const c = res.counts || {};
                $('#count-total').text(c.total ?? 0);
                $('#count-drivers').text(c.drivers ?? 0);
                $('#count-passengers').text(c.passengers ?? 0);
                $('#count-admins').text(c.admins ?? 0);

                usersCache = res.users || [];
                if (!usersCache.length) {
                    $('#usersTbody').html('<tr><td colspan="7" class="text-center py-5 text-muted">No users found.</td></tr>');
                    return;
                }

                const statuses = ['active', 'inactive', 'blocked'];
                let rows = '';

                usersCache.forEach(function (u, idx) {
                    const statusOpts = statuses.map(function (st) {
                        const sel = u.status === st ? 'selected' : '';
                        return `<option value="${st}" ${sel}>${st}</option>`;
                    }).join('');

                    const roleLabel = u.role === 'rider_passenger' ? 'Passenger' : u.role;

                    rows += `
                        <tr data-id="${u.id}">
                            <td>${idx + 1}</td>
                            <td class="font-weight-bold text-dark">${esc(u.full_name)}</td>
                            <td>
                                <div>${esc(u.phone)}</div>
                                <small class="text-muted">${esc(u.email || '-')}</small>
                            </td>
                            <td><span class="role-badge role-${esc(u.role)}">${esc(roleLabel)}</span></td>
                            <td>
                                <select class="form-control form-control-sm user-status-select" style="width: 115px;">
                                    ${statusOpts}
                                </select>
                            </td>
                            <td><small class="text-muted">${esc(u.created_at || '-')}</small></td>
                            <td>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-edit-user" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });

                $('#usersTbody').html(rows);
            },
            error: function () {
                $('#usersTbody').html('<tr><td colspan="7" class="text-center py-5 text-danger">Failed to load users.</td></tr>');
            },
            complete: function () {
                $icon.removeClass('fa-spin');
            }
        });
    }

    $('#btnOpenAddUser').on('click', function () {
        $('#userForm')[0].reset();
        $('#userId').val('');
        $('#userRole').val('driver');
        $('#userStatus').val('active');
        $('#userPassword').prop('required', true);
        $('#passwordHint').text('(required)');
        $('#userFormAlert').addClass('d-none').text('');
        $('#userModalTitle').text('Add User / Driver');
        $('#userModal').modal('show');
    });

    $(document).on('click', '.btn-edit-user', function () {
        const id = Number($(this).closest('tr').data('id'));
        const u = usersCache.find(item => Number(item.id) === id);
        if (!u) return;

        $('#userId').val(u.id);
        $('#userFullName').val(u.full_name);
        $('#userPhone').val(u.phone);
        $('#userEmail').val(u.email || '');
        $('#userPassword').val('').prop('required', false);
        $('#passwordHint').text('(leave blank to keep current)');
        $('#userRole').val(u.role);
        $('#userStatus').val(u.status);
        $('#userFormAlert').addClass('d-none').text('');
        $('#userModalTitle').text('Edit User / Driver');
        $('#userModal').modal('show');
    });

    $('#userForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#userId').val();
        const url = id ? updateUrlTpl.replace('__ID__', id) : storeUrl;
        const $btn = $('#btnSaveUser').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                $('#userModal').modal('hide');
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Saved.');
                loadUsers();
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Validation or server error.';
                $('#userFormAlert').removeClass('d-none alert-success').addClass('alert-danger').text(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('change', '.user-status-select', function () {
        const id = $(this).closest('tr').data('id');
        const status = $(this).val();
        const $select = $(this).prop('disabled', true);

        $.ajax({
            url: statusUrlTpl.replace('__ID__', id),
            type: 'POST',
            data: { _token: csrfToken, status: status },
            dataType: 'json',
            success: function (res) {
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Status updated.');
                loadUsers();
            },
            error: function () {
                if (typeof toastr !== 'undefined') toastr.error('Failed to update status.');
                loadUsers();
            },
            complete: function () {
                $select.prop('disabled', false);
            }
        });
    });

    $('#btnRefreshUsers, #userRoleFilter, #userStatusFilter').on('change click', loadUsers);
    $('#userSearch').on('keyup', function () {
        clearTimeout(window._userSearchTimer);
        window._userSearchTimer = setTimeout(loadUsers, 300);
    });

    loadUsers();
});
</script>
@endsection
