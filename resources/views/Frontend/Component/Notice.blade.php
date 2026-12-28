<section id="notice" class="py-3 bg-light">
    <div class="container">
        <div class="ticker-wrap px-3">
            <div class="d-flex align-items-center gap-3 py-2">
                <span class="badge text-bg-danger px-3 py-2">নোটিশ</span>

                <div class="ticker flex-grow-1 overflow-hidden">
                    <ul class="d-flex gap-4 mb-0 ticker-items">
                        @php
                            $impnotices = App\Models\Notice::limit(10)
                                ->get();
                        @endphp

                        @forelse ($impnotices as $item)
                            @php
                                $filePath = asset('Backend/uploads/photos/' . $item->image);
                                $extension = strtolower(pathinfo($item->image, PATHINFO_EXTENSION));
                            @endphp
                            <li class="list-unstyled">
                                @if (in_array($extension, ['pdf']))
                                    <a href="{{ $filePath }}" target="_blank" class="text-decoration-none text-dark fw-semibold">
                                        <i class="fa-solid fa-file-pdf text-danger"></i> {{ $item->title }}
                                    </a>
                                @elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                                    <img src="{{ $filePath }}" alt="Notice Image" class="img-fluid d-inline-block rounded"
                                         style="max-width: 80px; max-height: 70px; margin-right: 8px;">
                                    <a href="{{ $filePath }}" target="_blank" class="text-decoration-none text-dark fw-semibold">
                                        {{ $item->title }}
                                    </a>
                                @else
                                    <a href="{{ $filePath }}" target="_blank" class="text-decoration-none text-dark fw-semibold">
                                        {{ $item->title }}
                                    </a>
                                @endif
                            </li>
                        @empty
                            <li class="list-unstyled text-muted">কোনো নোটিশ পাওয়া যায়নি</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
