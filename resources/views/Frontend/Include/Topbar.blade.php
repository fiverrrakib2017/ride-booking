<div class="topbar py-2">
            <div class="section-px d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <span><i class="fa-solid fa-phone-volume me-1"></i>  {{ $website_info->phone_number ?? '+88 01XXX XXXXX' }}</span>
                <span class="d-none d-md-inline">|</span>
                <a href="mailto:info@yourwebsite.com"><i class="fa-regular fa-envelope me-1"></i>  {{ $website_info->email ?? 'info@yourwebsite.com' }}</a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="#" class="text-decoration-none"><i class="fa-brands fa-facebook-f me-1"></i>Facebook</a>
                <a href="#" class="text-decoration-none"><i class="fa-brands fa-youtube me-1"></i>YouTube</a>
                <a class="btn btn-sm btn-primary ms-1" href="{{ route('admin.login') }}"><i class="fa-solid fa-right-to-bracket me-1"></i>Login</a>
            </div>
            </div>
        </div>
