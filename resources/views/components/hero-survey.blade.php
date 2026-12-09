{{-- Hero survey, as on goswisstours.com (`.main-quiz`, measured 2026-12-08): white card with 10px #183448 rules top and bottom, 20px / 40px
     padding, the question in Inter 20px medium #333, then 138x122 tiles (1px rgba(0,0,0,.2) border, red on hover, 10px / 5px / 20px padding,
     50px icon 8px above a 16px system-font label) centred in a 600px row with 5px gaps, 22px under the question. The icons are our thin line SVGs in navy #222b52
     (image icons when the option icon is a path). $quiz picks the survey set (Admin > Hero quiz: 'main', or 'rail' on the Rail Tours page).
     Same Alpine logic (heroQuiz) and the same <x-enquiry-form> as <x-hero-quiz>, so every answer still posts to POST /enquiry. --}}
@props(['large' => false, 'quiz' => 'main', 'pkgMobile' => false])
@php $steps = \App\Models\QuizStep::forQuiz($quiz); $first = $steps[0] ?? null; $ssrLive = $first && $first['type'] === 'tiles'; @endphp
<section id="quote" aria-labelledby="quiz-title" class="scroll-mt-28 border-y-[10px] border-[#183448] bg-white text-[#333]"
         x-data="heroQuiz(@js($steps))" x-ref="card">
    <h2 id="quiz-title" class="sr-only">Find your Switzerland vacation: quick survey</h2>
    <div class="px-4 py-5 min-[380px]:px-10 [&_.tile_svg]:!size-[50px]">
        <noscript>
            <p class="text-center text-sm font-bold">Tell us about your trip and we will send a quote.</p>
            <div class="mt-3"><x-enquiry-form form-id="hero-plain" form-name="hero_quiz" :extras="true" :in-noscript="true"/></div>
        </noscript>

        {{-- First question rendered on the server (fast first paint). With tiles it stays on screen as the real, clickable first question (the tiles call
         pick()) and Alpine's version only appears after the first answer: nothing is swapped at load, so the question text painted by the server stays
         the page's LCP element instead of a late repaint when JS starts. Other first-question types fall back to the old swap. --}}
        @if($first)
            <div x-show="{{ $ssrLive ? '!touched' : '!ready' }}" x-ref="ssr" @unless($ssrLive) inert aria-hidden="true" @endunless>
                <p class="text-center font-[family-name:var(--font-nav)] text-[1.25rem] font-medium leading-[1.5]{{ $pkgMobile ? ' max-sm:mr-auto max-sm:max-w-[240px] max-sm:text-left max-sm:leading-[27px]' : '' }}">{{ $first['question'] }}</p>
                @if($first['type'] === 'tiles')
                    <div class="tiles mx-auto mt-[17px] flex max-w-[600px] flex-wrap justify-center gap-x-2.5 gap-y-[5px] sm:mt-[22px] sm:gap-[5px]">
                        @foreach($first['options'] as $o)
                            <{{ $ssrLive ? 'button' : 'span' }} @if($ssrLive) type="button" data-key="{{ $first['key'] }}" data-label="{{ $o['label'] }}" @click="pick($el.dataset.label)" :class="answers[$el.dataset.key] === $el.dataset.label && '!border-brand-red'" @endif class="tile {{ $ssrLive ? 'cursor-pointer transition-colors hover:border-brand-red' : '' }} flex w-[126px] min-h-[130px] flex-col items-center justify-center gap-2 border bg-white px-[5px] pb-5 pt-2.5 text-center [font-family:-apple-system,BlinkMacSystemFont,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif] text-[1rem] leading-none text-[#333] sm:min-h-[122px] sm:w-[138px] border-black/20">
                                @if($o['img'])<img src="{{ $o['img'] }}" alt="" width="50" height="50" class="size-[50px] object-contain">@elseif($o['svg'])<span class="text-brand-navy">{!! $o['svg'] !!}</span>@else<span class="text-3xl">{{ $o['icon'] }}</span>@endif
                                {{ $o['label'] }}
                            </{{ $ssrLive ? 'button' : 'span' }}>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <div x-cloak @if($ssrLive) x-show="touched" @endif :style="!touched && holdH ? 'min-height:' + holdH + 'px' : ''">
            <template x-if="!onForm && step">
                <fieldset :class="touched && 'animate-fade-up'" :key="i">
                    <legend class="w-full text-center font-[family-name:var(--font-nav)] text-[1.25rem] font-medium leading-[1.5]{{ $pkgMobile ? ' max-sm:mr-auto max-sm:max-w-[240px] max-sm:text-left max-sm:leading-[27px]' : '' }}" x-text="step.question"></legend>
                    <p class="mt-0.5 text-center text-[0.65rem] font-bold uppercase tracking-[0.16em] text-ink-soft" x-show="i > 0" x-text="'Question ' + (i + 1) + ' of ' + total"></p>
                    <div x-show="step.type === 'tiles'" class="tiles mx-auto mt-[17px] flex max-w-[600px] flex-wrap justify-center gap-x-2.5 gap-y-[5px] sm:mt-[22px] sm:gap-[5px]">
                        <template x-for="(o, idx) in step.options" :key="o.label">
                            <button type="button" @click="pick(o.label)" :data-autofocus="idx === 0 ? '' : null"
                                    class="tile flex w-[126px] min-h-[130px] flex-col items-center justify-center gap-2 border bg-white px-[5px] pb-5 pt-2.5 text-center [font-family:-apple-system,BlinkMacSystemFont,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif] text-[1rem] leading-none text-[#333] sm:min-h-[122px] sm:w-[138px] cursor-pointer transition-colors hover:border-brand-red"
                                    :class="answers[step.key] === o.label ? 'border-brand-red' : 'border-black/20'" :aria-pressed="answers[step.key] === o.label">
                                <img x-show="o.img" :src="o.img" alt="" width="50" height="50" class="size-[50px] object-contain">
                                <span x-show="!o.img && o.svg" class="text-brand-navy" x-html="o.svg" aria-hidden="true"></span>
                                <span x-show="!o.img && !o.svg" class="text-3xl" x-text="o.icon" aria-hidden="true"></span>
                                <span x-text="o.label"></span>
                            </button>
                        </template>
                    </div>
                    <div x-show="step.type === 'dropdown'" class="mx-auto mt-2.5 max-w-[600px]">
                        <label class="sr-only" :for="'q-' + step.key" x-text="step.question"></label>
                        <select :id="'q-' + step.key" class="field-input" x-model="answers[step.key]" @change="$nextTick(() => next())" data-autofocus>
                            <option value="">Select...</option>
                            <template x-for="o in step.options" :key="o.label"><option :value="o.label" x-text="o.label"></option></template>
                        </select>
                        <button type="button" x-show="answers[step.key]" class="btn btn-primary mt-3 w-full" @click="next()">Next</button>
                    </div>
                    <p class="mt-3 text-center"><button type="button" x-show="i > 0" @click="back()" class="text-sm font-bold text-brand-blue underline underline-offset-2">&larr; Back</button></p>
                </fieldset>
            </template>
            <template x-if="onForm">
                <div :class="touched && 'animate-fade-up'" class="mx-auto max-w-lg">
                    <p class="text-center text-lg font-bold">Where should we send your exclusive package deals?</p>
                    <div class="mt-3"><x-enquiry-form form-id="hero-quiz" form-name="hero_quiz" :quiz="true" :eager="true" submit-label="Send My Free Quote"/></div>
                    <p class="mt-2 text-center"><button type="button" @click="back()" class="text-sm font-bold text-brand-blue underline underline-offset-2">&larr; Back</button></p>
                </div>
            </template>
        </div>
    </div>
</section>
