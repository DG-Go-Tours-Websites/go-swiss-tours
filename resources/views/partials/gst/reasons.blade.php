{{-- "More reasons to choose us" box (blue, rounded), as on goswisstours.com. --}}
<div class="rounded-[2rem] bg-brand-blue px-7 py-7 text-white shadow-[0_12px_30px_-12px_rgb(61 113 150/0.6)]">
    <h2 class="text-xl font-extrabold uppercase leading-tight">More reasons to choose us</h2>
    <ul class="mt-4 space-y-1.5 text-[0.9rem]">
        @foreach(['No Hidden Surcharges', '7 Days Support', 'Financial Protection', 'Dedicated Travel Butler', 'Price Guarantee', 'Over 12 Years Experience'] as $r)
            <li class="flex items-center gap-3"><x-icon name="arrow-right" class="size-3.5 shrink-0"/>{{ $r }}</li>
        @endforeach
    </ul>
</div>
