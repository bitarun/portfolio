{{-- بخش «من و هوش مصنوعی»: استایل و اسکریپتش همین‌جاست و به npm run build نیاز ندارد --}}
<style>
    .aix { padding: 6rem 1.5rem; }
    .aix-eyebrow { display: flex; align-items: center; gap: .625rem; color: #2ee6b8; font-size: .875rem; margin-bottom: 1rem; }
    .aix-eyebrow::before { content: ''; width: 1.5rem; height: 1px; background: #2ee6b8; }
    .aix-title { font-size: 1.875rem; font-weight: 800; line-height: 1.45; max-width: 40rem; margin: 0 0 2rem; }

    .aix-stage { position: relative; height: 440px; overflow: hidden; border: 1px solid #333747; border-radius: 1.5rem;
        background: radial-gradient(60% 70% at 50% 100%, rgba(46,230,184,.13), transparent 70%), #191c23; }
    .aix-floor { position: absolute; left: 0; right: 0; bottom: 28px; border-top: 2px dashed #333747; }

    .aix-card { --c: #2ee6b8; position: absolute; left: 0; bottom: 205px; width: min(420px, calc(100% - 32px));
        box-sizing: border-box; min-height: 180px; padding: 1.25rem 1.5rem; text-align: center; background: #20232c;
        border: 2px solid var(--c); border-radius: 1.25rem; box-shadow: 0 18px 45px -18px var(--c); will-change: transform; }
    .aix-icon { display: block; font-size: 2rem; line-height: 1.3; }
    .aix-card h3 { color: var(--c); font-size: 1.2rem; font-weight: 800; margin: .35rem 0; }
    .aix-card p { color: #d1d5db; font-size: .95rem; line-height: 1.8; margin: 0; }

    .aix-hero { position: absolute; left: 0; bottom: 22px; width: 130px; height: 190px; }
    .aix-hero svg { width: 100%; height: 100%; overflow: visible; }

    .aix-controls { display: flex; justify-content: center; align-items: center; gap: .6rem; margin-top: 1rem; }
    .aix-controls button { cursor: pointer; border: 0; padding: 0; height: 10px; width: 10px; border-radius: 99px; background: #333747; transition: width .3s, background .3s; }
    .aix-controls button.on { width: 30px; background: #2ee6b8; }
    .aix-controls .aix-pause { width: 34px; height: 34px; margin-inline-start: .75rem; background: #20232c; border: 1px solid #333747; color: #9ca3af; font-size: .75rem; }

    .aix-tools { display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; max-width: 44rem; margin: 1.75rem auto 0; }
    .aix-tools-label { flex-basis: 100%; text-align: center; color: #9ca3af; font-size: .9rem; }
    .aix-tool { --c: #2ee6b8; display: flex; justify-content: center; align-items: center; gap: .5rem; height: 4rem; padding: 0 .75rem;
        box-sizing: border-box; width: calc(50% - .375rem);
        overflow: hidden; background: #fff; color: #111; border: 2px solid var(--c); border-radius: 1rem; box-shadow: 0 12px 28px -14px var(--c);
        user-select: none; -webkit-tap-highlight-color: transparent;
        transition: translate .25s ease, scale .15s ease, box-shadow .25s ease; animation: aix-float 3.6s ease-in-out infinite; }
    .aix-tool:nth-of-type(3) { animation-delay: .3s; }
    .aix-tool:nth-of-type(4) { animation-delay: .6s; }
    .aix-tool img { max-width: 100%; height: 1.6rem; object-fit: contain; }
    .aix-tool img.aix-logo-gemini { height: 3.2rem; }  /* فایلش حاشیه‌ی خالی زیادی دارد */
    .aix-tool:active { scale: .94; }
    @media (hover: hover) { .aix-tool:hover { translate: 0 -4px; box-shadow: 0 16px 32px -10px var(--c); } }
    @keyframes aix-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    @media (prefers-reduced-motion: reduce) { .aix-tool { animation: none; } }
    @media (min-width: 640px) { .aix-tool { width: 12.5rem; } }

    /* بدون جاوااسکریپت یا با «کاهش حرکت»: کادرها ثابت و کنار هم */
    .aix-list { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); }
    .aix-list .aix-card { position: static; width: auto; }
    .aix.is-animated .aix-list { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .aix:not(.is-animated) .aix-play { display: none; }

    @media (min-width: 768px) { .aix { padding: 6rem 4rem; } .aix-title { font-size: 2.25rem; } }
</style>

<section id="ai" class="aix">
    <div class="aix-eyebrow">{{ __('home.ai_eyebrow') }}</div>
    <h2 class="aix-title">{{ __('home.ai_title') }}</h2>

    <div class="aix-list">
        @foreach(__('home.ai_cards') as $card)
            <div class="aix-card" style="--c: {{ ['#2ee6b8', '#ff6a4d', '#ffd166', '#a78bfa'][$loop->index % 4] }}">
                <span class="aix-icon" aria-hidden="true">{{ $card['icon'] }}</span>
                <h3>{{ $card['title'] }}</h3>
                <p>{{ $card['text'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="aix-play">
        <div class="aix-stage" dir="ltr" aria-hidden="true">
            <div class="aix-floor"></div>
            <div class="aix-card aix-live" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}"></div>

            <div class="aix-hero">
                <svg viewBox="0 0 130 190">
                    <ellipse cx="65" cy="184" rx="38" ry="5" fill="#000" opacity=".3"/>
                    {{-- موهای پشت --}}
                    <path d="M31 62 Q28 20 65 20 Q102 20 99 62 L104 122 Q88 132 80 116 L50 116 Q42 132 26 122 Z" fill="#2b1d1a"/>
                    <g class="aix-leg-l"><rect x="49" y="134" width="13" height="42" rx="6" fill="#3b4252"/><ellipse cx="58" cy="178" rx="12" ry="7" fill="#f0eee8"/></g>
                    <g class="aix-leg-r"><rect x="68" y="134" width="13" height="42" rx="6" fill="#3b4252"/><ellipse cx="77" cy="178" rx="12" ry="7" fill="#f0eee8"/></g>
                    <path d="M45 98 Q65 88 85 98 L89 142 Q65 150 41 142 Z" fill="#2ee6b8"/>
                    <text x="65" y="128" text-anchor="middle" font-size="15" font-weight="700" fill="#0f3d31" font-family="monospace">&lt;/&gt;</text>
                    <circle cx="65" cy="62" r="29" fill="#f6c7a8"/>
                    <path d="M36 62 Q34 30 65 30 Q96 30 94 62 Q80 56 72 43 Q58 60 36 62 Z" fill="#2b1d1a"/>
                    <path d="M39 42 Q65 24 91 42" stroke="#ff6a4d" stroke-width="6" fill="none" stroke-linecap="round"/>
                    <ellipse class="aix-eye" cx="55" cy="66" rx="3.6" ry="3.6" fill="#2b1d1a"/>
                    <ellipse class="aix-eye" cx="76" cy="66" rx="3.6" ry="3.6" fill="#2b1d1a"/>
                    <circle cx="48" cy="75" r="4.5" fill="#ff8f7a" opacity=".55"/><circle cx="83" cy="75" r="4.5" fill="#ff8f7a" opacity=".55"/>
                    <path d="M58 76 Q65 84 72 76" stroke="#7a2e24" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                    <g class="aix-down" style="display:none" stroke="#22b893" stroke-width="12" fill="none" stroke-linecap="round">
                        <path d="M49 103 Q30 114 30 136"/><path d="M81 103 Q100 114 100 136"/>
                        <circle cx="30" cy="139" r="8" fill="#f6c7a8" stroke="none"/><circle cx="100" cy="139" r="8" fill="#f6c7a8" stroke="none"/>
                    </g>
                    {{-- دست‌ها: رو به بالا، کادر را نگه می‌دارند --}}
                    <g class="aix-arm-l"><path d="M49 103 Q14 92 22 16" stroke="#22b893" stroke-width="12" fill="none" stroke-linecap="round"/><circle cx="22" cy="12" r="8" fill="#f6c7a8"/></g>
                    <g class="aix-arm-r"><path d="M81 103 Q116 92 108 16" stroke="#22b893" stroke-width="12" fill="none" stroke-linecap="round"/><circle cx="108" cy="12" r="8" fill="#f6c7a8"/></g>
                </svg>
            </div>
        </div>

        <div class="aix-controls" dir="ltr">
            @foreach(__('home.ai_cards') as $card)
                <button type="button" class="aix-dot" aria-label="{{ $card['title'] }}"></button>
            @endforeach
            <button type="button" class="aix-pause" aria-label="{{ __('home.ai_pause') }}">❚❚</button>
        </div>
    </div>

    {{-- لوگوها از public/images/logos خوانده می‌شوند --}}
    <div class="aix-tools" dir="ltr">
        <span class="aix-tools-label" dir="auto">{{ __('home.ai_tools_label') }}</span>

        <span class="aix-tool" style="--c: #d97757">
            <img src="{{ asset('images/logos/claude.webp') }}" alt="Claude">
        </span>
        <span class="aix-tool" style="--c: #a78bfa">
            <img src="{{ asset('images/logos/copilot.webp') }}" alt="Copilot">
        </span>
        <span class="aix-tool" style="--c: #4c8dff">
            <img class="aix-logo-gemini" src="{{ asset('images/logos/gemini.webp') }}" alt="Gemini">
        </span>
    </div>
</section>

<script>
(function () {
    var root = document.getElementById('ai');
    if (!root || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var find = function (s) { return root.querySelector(s); };
    var stage = find('.aix-stage'), card = find('.aix-live'), hero = find('.aix-hero');
    var armL = find('.aix-arm-l'), armR = find('.aix-arm-r'), legL = find('.aix-leg-l'), legR = find('.aix-leg-r');
    var down = find('.aix-down');
    var eyes = root.querySelectorAll('.aix-eye');
    var source = root.querySelectorAll('.aix-list .aix-card');
    var dots = root.querySelectorAll('.aix-dot'), pause = find('.aix-pause');
    var side = document.documentElement.dir === 'rtl' ? -1 : 1;   // از کدام طرف وارد شود

    var IN = 1400, HOLD = 4200, TOSS = 650, OUT = 800;
    var index = 0, time = 0, last = null, paused = false, visible = false;

    root.classList.add('is-animated');

    function show(i) {
        index = i;
        card.innerHTML = source[i].innerHTML;
        card.style.setProperty('--c', source[i].style.getPropertyValue('--c'));
        dots.forEach(function (d, n) { d.classList.toggle('on', n === i); });
    }

    var ease = function (p) { return 1 - Math.pow(1 - p, 3); };
    var turn = function (el, deg, x, y) { el.setAttribute('transform', 'rotate(' + deg + ' ' + x + ' ' + y + ')'); };

    function draw() {
        var W = stage.clientWidth, C = card.offsetWidth;
        var mid = W / 2, away = W / 2 + C / 2 + 40;
        var x = mid, cardX = mid, cardY = 0, rot = 0, step = 0, arms = 0, bob = 0, empty = false;

        if (time < IN) {                       // کادر را می‌آورد
            var p = time / IN;
            x = cardX = mid - side * away * (1 - ease(p));
            step = Math.sin(time / 75) * 24 * (1 - p * p);
            bob = -Math.abs(Math.sin(time / 75)) * 6 * (1 - p);
            rot = -side * 5 * (1 - p);
        } else if (time < IN + HOLD) {         // نشانش می‌دهد
            bob = Math.sin((time - IN) / 320) * 3;
        } else if (time < IN + HOLD + TOSS) {  // پرتش می‌کند
            var t = (time - IN - HOLD) / TOSS;
            var wind = Math.min(t / .25, 1), fly = Math.max((t - .25) / .75, 0);
            cardX = mid - side * 26 * wind * (1 - fly) + side * away * 1.3 * fly;
            cardY = -150 * Math.sin(fly * 2.2) * fly;
            rot = -side * 8 * wind * (1 - fly) + side * 55 * fly;
            arms = side * (-14 * wind * (1 - fly) + 45 * Math.sin(fly * Math.PI));
        } else {                               // می‌رود سراغ بعدی
            var q = (time - IN - HOLD - TOSS) / OUT;
            x = mid - side * away * q * q;
            cardX = mid + side * away * 2;
            step = Math.sin(time / 65) * 28;
            bob = -Math.abs(Math.sin(time / 65)) * 6;
            empty = true;
        }

        hero.style.transform = 'translate(' + (x - 65) + 'px,' + bob + 'px)';
        card.style.transform = 'translate(' + (cardX - C / 2) + 'px,' + (cardY + bob) + 'px) rotate(' + rot + 'deg)';
        var shut = performance.now() % 3400 > 3260;   // پلک زدن
        eyes.forEach(function (eye) { eye.setAttribute('ry', shut ? .6 : 3.6); });
        turn(legL, step, 55, 138);
        turn(legR, -step, 75, 138);
        turn(armL, arms, 49, 103);
        turn(armR, arms, 81, 103);
        down.style.display = empty ? '' : 'none';
        armL.style.display = armR.style.display = empty ? 'none' : '';
    }

    function frame(now) {
        if (!visible) { last = null; return; }
        var dt = last === null ? 0 : Math.min(now - last, 50);
        last = now;
        // در حالت توقف، کار تا رسیدن کادر ادامه دارد و بعد می‌ایستد
        if (!paused || time < IN) time += dt;
        if (time >= IN + HOLD + TOSS + OUT) { time = 0; show((index + 1) % source.length); }
        draw();
        requestAnimationFrame(frame);
    }

    function setPaused(v) { paused = v; pause.textContent = v ? '▶' : '❚❚'; }

    pause.addEventListener('click', function () {
        if (paused) time = Math.max(time, IN + HOLD);
        setPaused(!paused);
    });
    stage.addEventListener('click', function () { time = IN + HOLD; setPaused(false); });  // کلیک = بعدی
    dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); time = 0; draw(); }); });

    show(0);
    draw();
    new IntersectionObserver(function (entries) {
        var was = visible;
        visible = entries[0].isIntersecting;
        if (visible && !was) requestAnimationFrame(frame);
    }, { threshold: .25 }).observe(stage);
})();
</script>
