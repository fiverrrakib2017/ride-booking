@php
    $teachers = App\Models\Teacher::limit(4)->get();
@endphp

<section id="teachers" class="py-5 bg-white">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold mb-2">শিক্ষকমণ্ডলী</h2>
            <p class="section-sub text-muted">নিবেদিতপ্রাণ ও অভিজ্ঞ শিক্ষকদের একটি দুর্দান্ত দল</p>
            <div class="mx-auto" style="width: 80px; height: 4px; background: #0d6efd; border-radius: 10px;"></div>
        </div>

        <!-- Teachers Grid -->
        <div class="row g-4">
            @foreach ($teachers as $item)
                @php
                    $filePath = $item->photo
                        ? asset('uploads/photos/' . $item->photo)
                        : 'https://media.istockphoto.com/id/1341046662/vector/picture-profile-icon-human-or-people-sign-and-symbol-for-template-design.jpg?s=612x612&w=0&k=20&c=A7z3OK0fElK3tFntKObma-3a7PyO8_2xxW0jtmjzT78=';
                @endphp

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card teacher-card h-100 text-center border-0 shadow-sm"
                         style="transition: transform 0.3s ease, box-shadow 0.3s ease; border-radius: 1rem;">
                        <img src="{{ $filePath }}"
                             alt="Teacher"
                             loading="lazy"
                             class="rounded-top"
                             style="width: 100%; height: 280px; object-fit: cover; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">

                        <div class="card-body">
                            <h5 class="card-title mb-1 fw-semibold">{{ $item->name ?? 'N/A' }}</h5>
                            <small class="text-secondary d-block mb-3">{{ $item->designation ?? 'পদবি নেই' }}</small>
                            <a href="teacher_profile.php?id={{ $item->id }}"
                               class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                প্রোফাইল দেখুন
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Optional CSS for hover effect -->
<style>
    .teacher-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 30px rgba(13, 110, 253, 0.15) !important;
    }
</style>
