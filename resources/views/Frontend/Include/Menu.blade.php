<nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
        <img src="{{ asset('Backend/uploads/photos/' . ($website_info->logo ?? 'default-logo.jpg')) }}" alt="Logo" width="34" height="34" class="me-2">
        <span></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">হোম</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">আমাদের সম্পর্কে</a></li>
          <li class="nav-item"><a class="nav-link" href="#notice">নোটিশ</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('teacher.list') }}">শিক্ষকমণ্ডলী</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('student.list') }}">ছাত্র-ছাত্রী</a></li>
            <li class="nav-item"><a class="nav-link" href="#videos">ভিডিও</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('result.search') }}">রেজাল্ট</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('photo.gallery.all') }}">গ্যালারি</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('contract') }}">যোগাযোগ</a></li>
        </ul>
      </div>
    </div>
  </nav>
