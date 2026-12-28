 @php
                 $website_info = App\Models\Website_information::first();
             @endphp
<section id="contact" class="py-5 bg-light">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-6">
          <h2 class="section-title mb-3">যোগাযোগ</h2>
          <p class="text-secondary">নিম্নের ফর্ম পূরণ করে আপনার মতামত/জিজ্ঞাসা পাঠান।</p>
           @if(session('success'))
                        <div class="alert alert-success">
                            <strong>Success!</strong> {{ session('success') }}
                        </div>
                    @endif
          <form class="row g-3" method="post" action="{{ route('admin.settings.website.contract.store') }}">
            @csrf
            <div class="col-md-6">
              <label class="form-label">নাম</label>
                <input name="name" id="name" placeholder="আপনার নাম" class="form-control" type="text" value="{{ old('name') }}" required>
                @if ($errors->has('name'))
                    <span class="text-danger">{{ $errors->first('name') }}</span>
                @endif
            </div>
            <div class="col-md-6">
              <label class="form-label">মোবাইল</label>
              <input type="tel" class="form-control" placeholder="01XXXXXXXXX">
            </div>
            <div class="col-12">
              <label class="form-label">ইমেইল</label>
              <input name="email" id="email" placeholder="Enter E-mail" class="form-control" type="email" value="{{ old('email') }}" required>
                @if ($errors->has('email'))
                    <span class="text-danger">{{ $errors->first('email') }}</span>
                @endif
            </div>
            <div class="col-12">
              <label class="form-label">বার্তা</label>
              <textarea name="message" id="message" placeholder="আপনার বার্তা লিখুন..." rows="4" class="form-control" required>{{ old('message') }}</textarea>
                @if ($errors->has('message'))
                    <span class="text-danger">{{ $errors->first('message') }}</span>
                @endif
            </div>
            <div class="col-12 d-grid d-md-inline">
              <button type="submit" class="btn btn-primary btn-cta"><i class="fa-solid fa-paper-plane me-1"></i> পাঠিয়ে দিন</button>
            </div>
          </form>
        </div>
        <div class="col-lg-6">
          <div class="ratio ratio-16x9 rounded-4 shadow">
            <iframe title="Google Map" src="https://maps.google.com/maps?q=Dhaka%2C%20Bangladesh&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen loading="lazy"></iframe>
          </div>
          <div class="mt-3">
            <ul class="list-unstyled mb-0">
              <li class="mb-2"><i class="fa-solid fa-location-dot me-2 text-primary"></i> ঠিকানা:  {{ $website_info->address ?? 'Your Address' }}</li>
              <li class="mb-2"><i class="fa-solid fa-phone me-2 text-primary"></i> ফোন: {{ $website_info->phone_number ?? '+88 01XXX XXXXX' }}</li>
              <li><i class="fa-regular fa-envelope me-2 text-primary"></i> ইমেইল: {{
                                $website_info->email ?? 'info@yourwebsite.com' }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
