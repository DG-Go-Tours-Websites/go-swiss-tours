@props([
    'name', 'label', 'formId', 'type' => 'text', 'required' => false, 'options' => [], 'placeholder' => '',
    'autocomplete' => null, 'min' => null, 'hint' => null, 'rows' => 3, 'value' => null, 'bag' => null, 'xValue' => null, 'hideLabel' => false,
])
@php
    $id = "{$formId}-{$name}";
    $serverError = $bag?->first($name);
    $ph = $hideLabel ? $label.($required ? ' *' : '') : $placeholder;   // compact forms: label is screen-reader only, shown as placeholder
    $current = old('form_id') === $formId ? old($name, $value) : $value;
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label {{ $hideLabel ? 'sr-only' : '' }}">{{ $label }}@if($required) <span class="text-brand-red" aria-hidden="true">*</span><span class="sr-only">(required)</span>@endif</label>

    @if($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" class="field-input" placeholder="{{ $ph }}"
                  @required($required) maxlength="2000" aria-describedby="{{ $id }}-err"
                  :aria-invalid="errors.{{ $name }} ? 'true' : 'false'"
                  @if($xValue) x-model="{{ $xValue }}" @endif>{{ $current }}</textarea>
    @elseif($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" class="field-input" @required($required) aria-describedby="{{ $id }}-err"
                :aria-invalid="errors.{{ $name }} ? 'true' : 'false'">
            @if(!$required || $placeholder)<option value="">{{ $hideLabel ? $label : ($placeholder ?: 'Select...') }}</option>@endif
            @foreach($options as $val => $text)
                <option value="{{ is_int($val) ? $text : $val }}" @selected((string) $current === (string) (is_int($val) ? $text : $val))>{{ $text }}</option>
            @endforeach
        </select>
    @elseif($type === 'date')
        {{-- date: native input without JS / on touch screens; on desktop a button that opens a larger calendar (Alpine datePicker in app.js),
             teleported to <body> so a transformed ancestor (quiz step animation, modal) cannot misplace or clip it --}}
        <div class="relative" x-data="datePicker" @keydown.escape="open && close(true)">
            <input x-ref="native" id="{{ $id }}" type="{{ $hideLabel && ! $current ? 'text' : 'date' }}" name="{{ $name }}" value="{{ $current }}" class="field-input cursor-pointer"
                   placeholder="{{ $ph }}" @if($hideLabel) onfocus="this.type='date'" onblur="if(!this.value)this.type='text'" @endif @required($required) @if($min) min="{{ $min }}" @endif
                   maxlength="150" aria-describedby="{{ $id }}-err" :aria-invalid="errors.{{ $name }} ? 'true' : 'false'">
            <button x-ref="button" type="button" x-show="custom" x-cloak @click="toggle()" :aria-expanded="open ? 'true' : 'false'" aria-haspopup="dialog" aria-describedby="{{ $id }}-err"
                    class="field-input flex cursor-pointer items-center justify-between gap-3 text-left">
                <span x-text="label || @js($ph ?: 'Select a date')" :class="label ? '' : 'text-ink-soft'"></span>
                <svg class="size-5 shrink-0 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="16.5" rx="1.5"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/></svg>
            </button>
            <template x-teleport="body">
            <div x-ref="panel" x-show="open" x-cloak x-transition.opacity.duration.150ms :style="pos" role="dialog" aria-label="Choose your preferred travel date"
                 @click.outside="if (! $refs.button.contains($event.target)) close()"
                 class="fixed z-[1000] w-[22rem] max-w-[calc(100vw-1rem)] border border-black/10 bg-white p-4 text-brand-navy shadow-[0_12px_40px_rgb(0_0_0/.22)]">
                <div class="flex items-center justify-between">
                    <button type="button" @click="move(-1)" :disabled="! canPrev" class="grid size-10 place-items-center rounded-full hover:bg-brand-mist disabled:opacity-30" aria-label="Previous month">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <p class="font-display text-[1.25rem] font-bold tracking-[.04em]" x-text="title" aria-live="polite"></p>
                    <button type="button" @click="move(1)" class="grid size-10 place-items-center rounded-full hover:bg-brand-mist" aria-label="Next month">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
                </div>
                <div class="mt-3 grid grid-cols-7 text-center text-[0.8125rem] font-bold uppercase tracking-[.06em] text-ink-soft" aria-hidden="true">
                    <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                </div>
                <div class="mt-1 grid grid-cols-7 gap-1">
                    <template x-for="(day, n) in days" :key="view.getMonth() + '-' + n">
                        <div class="aspect-square">
                            <button type="button" x-show="day" @click="pick(day)" :disabled="day && day.off" data-day
                                    :data-today="day && day.today ? '' : null" :aria-pressed="day && day.iso === value ? 'true' : 'false'"
                                    :aria-label="day ? months[view.getMonth()] + ' ' + day.d + ', ' + view.getFullYear() : ''"
                                    class="size-full text-[1rem] transition-colors hover:bg-brand-mist disabled:cursor-not-allowed disabled:text-black/25 disabled:hover:bg-transparent"
                                    :class="day && day.iso === value ? '!bg-brand-red font-bold text-white' : (day && day.today ? 'font-bold ring-1 ring-inset ring-brand-navy' : '')"
                                    x-text="day ? day.d : ''"></button>
                        </div>
                    </template>
                </div>
                <div class="mt-3 flex justify-between border-t border-black/10 pt-3 text-[0.9375rem]">
                    <button type="button" class="font-bold text-brand-red underline-offset-2 hover:underline" @click="clear()">Clear</button>
                    <button type="button" class="font-bold text-brand-navy underline-offset-2 hover:underline" @click="close(true)">Close</button>
                </div>
            </div>
            </template>
        </div>
    @else
        <input id="{{ $id }}" type="{{ $hideLabel && $type === 'date' && ! $current ? 'text' : $type }}" name="{{ $name }}" value="{{ $current }}" class="field-input"
               placeholder="{{ $ph }}" @if($hideLabel && $type === 'date') onfocus="this.type='date'" onblur="if(!this.value)this.type='text'" @endif @required($required) @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif @if($min) min="{{ $min }}" @endif
               maxlength="150" aria-describedby="{{ $id }}-err" :aria-invalid="errors.{{ $name }} ? 'true' : 'false'">
    @endif

    @if($hint)<p class="text-xs text-ink-soft mt-1">{{ $hint }}</p>@endif
    <div id="{{ $id }}-err" aria-live="polite">
        @if($serverError)<p class="field-error">{{ $serverError }}</p>@endif
        <template x-if="errors.{{ $name }}"><p class="field-error" x-text="errors.{{ $name }}[0]"></p></template>
    </div>
</div>
