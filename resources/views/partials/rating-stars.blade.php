@php
    $rating = (float) ($rating ?? 0);
    $full = (int) floor($rating);
    $half = ($rating - $full) >= 0.5 ? 1 : 0;
    $empty = max(0, 5 - $full - $half);
@endphp
<span class="rating-stars" aria-label="Rating {{ number_format($rating, 1) }} dari 5">
    @for($i = 0; $i < $full; $i++)<i class="bi bi-star-fill"></i>@endfor
    @if($half)<i class="bi bi-star-half"></i>@endif
    @for($i = 0; $i < $empty; $i++)<i class="bi bi-star"></i>@endfor
</span>
