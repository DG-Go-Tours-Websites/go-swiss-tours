{{-- "Embark on Your Next Adventure" band, as on goswisstours.com (home and tour type pages): train photo (gst-embark) under a 41% navy layer, price-tag icon,
     title, four outlined counters (numbers count up, data-count-to) and a white Get Quote Now! button.
     $toursLabel: the second counter's label (the source's tour type pages say e.g. "Self Drive Tours"). --}}
@php $embark = \App\Models\Media::byStem('gst-embark'); $toursLabel = $toursLabel ?? 'Personalized Tours'; @endphp
<section class="relative isolate overflow-hidden bg-[#183448] px-4 pb-12 pt-[45px] text-center text-white md:pb-20 md:pt-16 lg:pb-[128px] lg:pt-[120px]" aria-labelledby="embark-title">
    @if($embark)<x-picture :path="$embark->path" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <span class="absolute inset-0 -z-10 bg-[#183448]/[.41]" aria-hidden="true"></span>
    <img src="{{ asset('images/site/embark-tag.png') }}" alt="" width="114" height="142" loading="lazy" class="mx-auto h-[90px] w-auto md:h-[100px] lg:h-[142px]">
    <h2 id="embark-title" class="mx-auto mt-6 max-w-[56rem] md:mt-10 text-[1.5625rem] font-semibold leading-[1.3] md:text-[1.75rem] tracking-[.1em] text-[#fdfaf5] [text-shadow:0_0_10px_rgb(0_0_0/.3)] lg:text-[2.8125rem]">Embark on Your Next Adventure <span class="md:block">Book Your Dream Tour Today!</span></h2>
    <dl class="mx-auto mt-[45px] grid max-w-[44rem] grid-cols-[143px_143px] justify-center gap-x-[37px] gap-y-[30px] md:mt-10 md:grid-cols-2 md:gap-5 lg:mt-[50px] lg:flex lg:max-w-none lg:justify-center">
        @foreach([[214, 'Swiss Locations'], [149, $toursLabel], [12, 'Personal Advisors'], [7, 'Days Support']] as [$n, $l])
            <div class="flex h-[118px] flex-col-reverse items-center justify-center gap-2 border-2 border-white px-1 md:h-auto md:justify-start md:gap-5 md:px-2 md:py-[30px] lg:h-[176px] lg:w-[174px]">
                <dt class="flex flex-col items-center font-[family-name:var(--font-ui)] text-[0.75rem] uppercase leading-[1.2] tracking-[.08em] md:text-[1rem] md:tracking-[.06em] lg:text-[1.125rem]">@php $w = explode(' ', $l); $last = array_pop($w); @endphp @if($w)<span class="whitespace-nowrap">{{ implode(' ', $w) }}</span>@endif<span class="whitespace-nowrap">{{ $last }}</span></dt>
                <dd class="font-[family-name:var(--font-ui)] text-[1.75rem] font-medium md:text-[3.0625rem] leading-none tracking-[1px]" data-count-to="{{ $n }}">{{ $n }}</dd>
            </div>
        @endforeach
    </dl>
    <button type="button" class="btn btn-white mt-[30px] min-h-[63px] min-w-[318px] !p-5 !text-[1.5rem] !tracking-normal max-[359px]:min-w-0 md:mt-8" @click="$store.modal.show()">Get Quote Now!</button>
</section>
