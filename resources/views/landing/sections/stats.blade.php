{{-- Navy band under the hero: four rating/feature columns with icons in circles, then three pill counters. Hidden on phones. --}}
@php $icons = ['star', 'car', 'document', 'pin']; @endphp
<section class="bg-[#0b1f3a] text-white max-md:hidden" aria-label="Why travelers book with us">
    <div class="container-x py-12 lg:py-14">
        @if(! empty($s['items']))
            <div class="grid grid-cols-2 divide-white/15 lg:grid-cols-4 lg:divide-x">
                @foreach($s['items'] as $i => [$t, $sub])
                    <div class="px-4 py-5 text-center">
                        <span class="mx-auto grid size-14 place-items-center rounded-full border {{ $i % 2 ? 'border-brand-red text-brand-red' : 'border-brand-blue text-[#5fb3e8]' }}"><x-icon :name="$icons[$i % 4]" class="size-5"/></span>
                        <h2 class="mt-5 font-serif text-xl sm:text-2xl">{{ $t }}</h2>
                        <p class="mt-1 text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-white/60">{{ $sub }}</p>
                    </div>
                @endforeach
            </div>
        @endif
        @if(! empty($s['pills']))
            <ul class="mt-8 flex flex-wrap justify-center gap-3">
                @foreach($s['pills'] as $i => $pill)
                    <li class="inline-flex min-w-[14rem] items-center justify-center gap-2 rounded-full bg-white/10 px-5 py-2 text-[0.72rem] font-semibold uppercase tracking-wide">
                        <x-icon :name="['pin', 'car', 'user'][$i % 3]" class="size-3.5"/>{{ $pill }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
