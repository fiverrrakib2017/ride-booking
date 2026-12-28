 <section id="hero" class="bg-light">
     <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" aria-label="Homepage Hero">
         <div class="carousel-indicators">
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true"
                 aria-label="Slide 1"></button>
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
         </div>
         <div class="carousel-inner">
             @php
                 $slider = App\Models\Slider::limit(5)->get();
             @endphp
             @foreach ($slider as $key => $item)
                 <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                     <img src="{{ asset('Backend/uploads/photos/' . $item->image) }}"
                         class="d-block w-100" alt="Campus" style="max-height: 560px; object-fit: cover;">
                     <div class="carousel-caption d-none d-md-block hero-caption">
                         {{-- <span class="badge badge-soft mb-2">নতুন</span> --}}
                         <h1 class="display-5 fw-bold">সবাইকে স্বাগতম!</h1>
                         <p class="lead">আমাদের প্রতিষ্ঠানের সর্বশেষ খবর, কার্যক্রম ও সেবা জানতে সাথে থাকুন।</p>
                         <a href="#notice" class="btn btn-cta btn-primary"><i class="fa-regular fa-bell me-1"></i>
                             সর্বশেষ নোটিশ</a>
                     </div>
                 </div>
             @endforeach

         </div>
         <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
             <span class="visually-hidden">Previous</span>
         </button>
         <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
             <span class="carousel-control-next-icon" aria-hidden="true"></span>
             <span class="visually-hidden">Next</span>
         </button>
     </div>
 </section>


