{{-- Overnights / Package Includes box, as on goswisstours.com: navy rules above and below with a dot on the navy timeline,
     optional group headings ("Chauffeur-Driven:"), ticked Inter 20px light lines, optional note.
     Vars: $groups ([['heading' => '', 'items' => [...]]]), $note, $tick (svg). --}}
<div class="relative mt-8 border-y border-brand-navy py-8 pl-12 pr-2.5 before:absolute before:-bottom-8 before:-top-8 before:left-[18px] before:w-[3px] before:bg-[#183448] sm:pl-[60px] sm:before:left-[26px] lg:mt-[50px]">
    <span class="absolute -top-[9px] left-[11px] size-[17px] rounded-full bg-[#183448] sm:left-[19px]" aria-hidden="true"></span>
    <span class="absolute -bottom-[9px] left-[11px] size-[17px] rounded-full bg-[#183448] sm:left-[19px]" aria-hidden="true"></span>
    <div class="space-y-[45px]">
        @foreach($groups as $g)
            <div>
                @if(! empty($g['heading']))<p class="mb-5 font-[family-name:var(--font-nav)] text-[1.125rem] leading-[1.3] text-[#1c2532] sm:text-[1.25rem]">{{ rtrim($g['heading'], ':') }}:</p>@endif
                <ul class="space-y-[5px]">
                    @foreach($g['items'] ?? [] as $item)
                        <li class="flex gap-2.5 font-[family-name:var(--font-nav)] text-[1.0625rem] font-light leading-[1.5] text-[#1c2532] sm:text-[1.25rem]">{!! $tick !!}<span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        @if($note)<p class="font-[family-name:var(--font-nav)] text-[1.0625rem] font-light leading-[1.5] text-[#1c2532] sm:text-[1.25rem]">{{ $note }}</p>@endif
    </div>
</div>
