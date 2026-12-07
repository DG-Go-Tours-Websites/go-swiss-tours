{{-- Cream band under the hero: four promise columns with line icons (as on goswisstours.com). Hidden on phones. --}}
@php $icons = ['diamond', 'shield', 'user', 'headset']; @endphp
@if(! empty($s['items']))
<section class="bg-[#f7f2eb] max-md:hidden" aria-label="Why travelers book with us">
    <div class="container-x grid grid-cols-2 gap-6 py-7 lg:grid-cols-4">
        @foreach($s['items'] as $i => [$t, $sub])
            <div class="flex items-center gap-4">
                <x-icon :name="$icons[$i % 4]" class="size-10 shrink-0 text-brand-navy" style="stroke-width:1.2"/>
                <div><h2 @class(['font-[family-name:var(--font-ui)] font-medium leading-[1.2] tracking-[.06em]', 'text-[1.25rem]' => filled($sub), 'text-[0.9375rem]' => blank($sub)])>{{ $t }}</h2><p class="mt-1 font-[family-name:var(--font-nav)] text-[0.875rem] leading-[1.6] tracking-[.02em] text-ink-soft">{{ $sub }}</p></div>
            </div>
        @endforeach
    </div>
</section>
@endif
