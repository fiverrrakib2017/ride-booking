@php
    $speech = App\Models\Speech::first();
@endphp

@if($speech)
    @php
        $filePath = asset('Backend/uploads/photos/' . $speech->image);
    @endphp

    <section id="principal" class="py-5 bg-light">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5 order-lg-2 text-center">
                    <img
                        src="{{ $filePath }}"
                        alt="Principal"
                        class="img-fluid rounded-4 shadow"
                        loading="lazy"
                        style="width: 100%; max-width: 420px; height: 380px; object-fit: cover; border-radius: 12px;"
                    >
                </div>

                <div class="col-lg-7 order-lg-1">
                    <h2 class="section-title mb-3">{{ $speech->title }}</h2>

                    <p class="text-secondary mb-3">
                        {{ \Illuminate\Support\Str::limit($speech->description, 10000000) }}
                    </p>

                    <p class="mb-0 fw-semibold">
                        <span class="text-secondary">প্রধান শিক্ষক</span>
                    </p>


                </div>
            </div>
        </div>
    </section>
@endif
