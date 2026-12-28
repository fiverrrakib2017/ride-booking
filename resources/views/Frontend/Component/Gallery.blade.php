@php
    $gallery = App\Models\Gallery::limit(4)->get();
@endphp
<section id="gallery" class="py-5">
    <div class="container">
        <div class="row mb-4 text-center">
            <h2 class="section-title">গ্যালারি</h2>
            <p class="section-sub">ক্যাম্পাসের কিছু মুহূর্ত</p>
        </div>
        <div class="row g-3">
            @foreach ($gallery as $item)
                @php
                    $filePath = $item->image
                        ? asset('Backend/uploads/photos/' . $item->image)
                        : 'https://media.istockphoto.com/id/1341046662/vector/picture-profile-icon-human-or-people-sign-and-symbol-for-template-design.jpg?s=612x612&w=0&k=20&c=A7z3OK0fElK3tFntKObma-3a7PyO8_2xxW0jtmjzT78=';
                @endphp
                <div class="col-6 col-md-4">
                    <a href="{{ $filePath }}" data-lightbox="campus" data-title="ক্যাম্পাস">
                        <img class="gimg" src="{{ $filePath }}" alt="Gallery" loading="lazy">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
