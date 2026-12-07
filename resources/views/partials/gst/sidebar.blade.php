{{-- Right-hand column of goswisstours.com inner pages: "More reasons to choose us" box, take-the-quiz and
     speak-to-a-past-customer prompts. Text copied from the source (2026-11-30); the claims are listed in CONTENT_TO_CONFIRM.md. --}}
<aside class="space-y-10" aria-label="Why book with us">
    @yield('sidebar_top')
    @include('partials.gst.reasons')
    <div>
        <h2 class="text-[0.95rem] font-extrabold uppercase leading-snug text-ink">Which way of touring Switzerland best suits your personality</h2>
        <p class="mt-3 text-[0.95rem] text-ink-soft">Take our quiz and find out which suits you best!</p>
        <a href="#quote" class="btn btn-gold mt-5">Start quiz</a>
    </div>
    <div>
        <h2 class="text-[0.95rem] font-extrabold uppercase leading-snug text-ink">Speak to our customer directly</h2>
        <p class="mt-3 text-[0.95rem] text-ink-soft">If you’re interested and want to find out more about our vacations, speak to one of our previous customers who have experienced one first-hand.</p>
        <p class="mt-4 text-[0.95rem] text-ink-soft">Just click the button below and request our customer list and we will send you a contact list of past customers who have volunteered to help answer any question you might have.</p>
        <button type="button" class="btn btn-gold mt-5"
                data-title="Talk to a past customer" data-prefill="Please send me your list of past customers I can speak to."
                @click="$store.modal.show({form:'package_question', ...$el.dataset})">Talk to us now</button>
    </div>
</aside>
