{{-- "Contact Us Today" block that ends most goswisstours.com inner pages (Switzerland text from the About page). $contactBg: optional background class (default white; /testimonials uses #f3faff). --}}
<section class="{{ $contactBg ?? 'bg-white' }} py-16" aria-labelledby="contact-today">
    <div class="container-x max-w-5xl">
        <h2 id="contact-today" class="text-center text-3xl font-extrabold"><span class="text-brand-blue">Contact Us</span> Today</h2>
        <div class="mt-6 space-y-5 text-[0.98rem] leading-relaxed text-ink max-md:text-center">
            <p>Are you ready to treat yourself to the vacation you truly deserve? Contact us at Go Swiss Tours! We’re here to answer any questions or queries you may have.</p>
            <p>We’ll help you build your dream Swiss vacation from scratch. You’ll be assigned a travel guide with extensive knowledge of our Switzerland trips, who will assist you from start to finish, ensuring a seamless and enjoyable experience.</p>
            <p><a href="{{ route('contact') }}" class="font-bold text-brand-blue underline underline-offset-2">Click here</a> to contact us, ask a question, or schedule a phone call to discuss our Switzerland package deals. We’ll provide all the information you need about our trip packages, helping you plan and decide. We can’t wait to hear from you!</p>
        </div>
        <p class="mt-8 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Free Quote</button></p>
    </div>
</section>
