{{-- Phones: the tabs are an accordion (as on the source). Each panel gets its own bar; the open one is red with an arrow. --}}
<button type="button" class="relative -mx-[5px] block min-h-[54px] w-[calc(100%+10px)] px-6 font-[family-name:var(--font-nav)] text-[0.9375rem] font-normal uppercase text-white transition-colors sm:text-[1rem] lg:hidden"
        @click="tab = tab === '{{ $key }}' ? null : '{{ $key }}'" aria-controls="panel-{{ $key }}" :aria-expanded="tab === '{{ $key }}'"
        :class="tab === '{{ $key }}' ? 'bg-brand-red after:absolute after:left-1/2 after:top-full after:-translate-x-1/2 after:border-x-[16px] after:border-t-[16px] after:border-x-transparent after:border-t-brand-red' : 'mb-[25px] bg-brand-navy'">{{ $label }}</button>
