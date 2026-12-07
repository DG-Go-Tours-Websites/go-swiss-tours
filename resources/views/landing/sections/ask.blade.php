{{-- "A single conversation" / "Let's plan" band: opens the question form. --}}
<section class="saltire bg-[#c7ddec] py-16 text-center lg:py-20" aria-labelledby="ak-{{ $n }}">
    <div class="container-x max-w-3xl">
        @include('partials.gst.heading', ['id' => "ak-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        <button type="button" class="btn-pill mt-8" data-title="Ask us a question" data-prefill="Question about a Switzerland tour: " @click="$store.modal.show({form:'package_question', ...$el.dataset})">{{ $s['button'] ?? 'Ask a question' }} <x-icon name="arrow-right" class="size-4"/></button>
    </div>
</section>
