<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <meta name="description" content="Discover considered clothing, shoes, jewelry, and eyewear at Atelier.">
    <title>Atelier — Style, considered</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="storefront" id="top">
    <div class="announcement">A little more style, every day <span>·</span> New season, now in</div>
    @include('shop.partials.site-header')

    <main>
        @if (session('status'))
            <p class="store-status" role="status">{{ session('status') }}</p>
        @endif
        <section class="store-hero">
            <div class="store-hero-copy">
                <p class="store-eyebrow">THE NEW SEASON — 01 / 04</p>
                <h1>Find your<br>kind of <em>beautiful.</em></h1>
                <p>Thoughtful pieces for getting dressed and feeling like yourself. Explore clothing, shoes, jewelry, and the finishing touches.</p>
                <a class="dark-button" href="#collections">Explore the collection <span>→</span></a>
                <div class="hero-footnote"><span class="tiny-star">✳</span> Good style is personal. Start anywhere.</div>
            </div>
            <div class="store-hero-gallery" aria-label="New season fashion gallery">
                <div class="store-slides" aria-live="polite">
                    <figure class="store-slide is-active" aria-hidden="false"><img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=1400&q=85" alt="Woman wearing a contemporary tailored outfit" fetchpriority="high"></figure>
                    <figure class="store-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=1400&q=85" alt="Elegant women's shoes" loading="lazy"></figure>
                    <figure class="store-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1617038220319-276d3cfab638?auto=format&fit=crop&w=1400&q=85" alt="Gold jewelry details" loading="lazy"></figure>
                    <figure class="store-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=1400&q=85" alt="Sunglasses for a sunny day" loading="lazy"></figure>
                </div>
                <div class="gallery-counter"><span data-gallery-index>01</span> / 04</div>
                <button class="gallery-arrow gallery-prev" type="button" aria-label="Previous image" data-gallery-prev>←</button>
                <button class="gallery-arrow gallery-next" type="button" aria-label="Next image" data-gallery-next>→</button>
                <p class="gallery-label" data-gallery-label>01 &nbsp; THE EVERYDAY EDIT</p>
                <div class="gallery-progress"><span data-gallery-progress style="width: 25%"></span></div>
            </div>
        </section>

        <section class="collection-section" id="collections">
            <div class="section-heading"><div><p class="store-eyebrow">A GOOD PLACE TO START</p><h2>Made for your kind of day.</h2></div><p>Little details. Great feeling.</p></div>
            <div class="category-grid">
                <a class="category-card" href="#clothing" id="clothing"><img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=80" alt="Women browsing a clothing collection" loading="lazy"><span>01 / CLOTHING <b>↗</b></span></a>
                <a class="category-card" href="#shoes" id="shoes"><img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=900&q=80" alt="A pair of women's heels" loading="lazy"><span>02 / SHOES <b>↗</b></span></a>
                <a class="category-card" href="#jewelry" id="jewelry"><img src="https://images.unsplash.com/photo-1617038220319-276d3cfab638?auto=format&fit=crop&w=900&q=80" alt="Gold jewelry pieces" loading="lazy"><span>03 / JEWELRY <b>↗</b></span></a>
                <a class="category-card" href="#eyewear" id="eyewear"><img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=900&q=80" alt="Sunglasses" loading="lazy"><span>04 / EYEWEAR <b>↗</b></span></a>
            </div>
        </section>

        <section class="join-banner"><div><p class="store-eyebrow">A LITTLE NOTE FROM US</p><h2>Your next favourite thing<br>might be just around the corner.</h2></div><a class="light-button" href="{{ route('register') }}">Join Atelier <span>→</span></a></section>
    </main>
    @include('shop.partials.site-footer')

    <script>
        (() => {
            const slides = [...document.querySelectorAll('.store-slide')];
            const indexLabel = document.querySelector('[data-gallery-index]');
            const caption = document.querySelector('[data-gallery-label]');
            const progress = document.querySelector('[data-gallery-progress]');
            const captions = ['THE EVERYDAY EDIT', 'A STEP AHEAD', 'THE FINISHING TOUCH', 'SEE IT YOUR WAY'];
            let index = 0;
            let timer;
            const show = (next) => {
                index = (next + slides.length) % slides.length;
                slides.forEach((slide, i) => {
                    slide.classList.toggle('is-active', i === index);
                    slide.setAttribute('aria-hidden', i === index ? 'false' : 'true');
                });
                indexLabel.textContent = String(index + 1).padStart(2, '0');
                caption.textContent = `${String(index + 1).padStart(2, '0')}   ${captions[index]}`;
                progress.style.width = `${((index + 1) / slides.length) * 100}%`;
            };
            const reset = () => {
                clearInterval(timer);
                if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(index + 1), 4000);
            };
            document.querySelector('[data-gallery-prev]').addEventListener('click', () => { show(index - 1); reset(); });
            document.querySelector('[data-gallery-next]').addEventListener('click', () => { show(index + 1); reset(); });
            reset();
        })();
    </script>
</body>
</html>
