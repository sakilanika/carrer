<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { ArrowDown, ArrowUpRight, CircleCheckBig, Eye, Rocket, Sparkles, Star } from '@lucide/vue';
import { hero, socials } from '../data/site';
import { icon } from '../icons';

/* ---------- Typewriter rotating words ---------- */
const typed = ref('');
let wordIndex = 0;
let typeTimer;

const typeLoop = (deleting = false) => {
    const word = hero.rotatingWords[wordIndex];
    typed.value = deleting ? word.slice(0, typed.value.length - 1) : word.slice(0, typed.value.length + 1);

    let delay = deleting ? 45 : 85;
    if (!deleting && typed.value === word) {
        delay = 1800;
        deleting = true;
    } else if (deleting && typed.value === '') {
        deleting = false;
        wordIndex = (wordIndex + 1) % hero.rotatingWords.length;
        delay = 300;
    }
    typeTimer = setTimeout(() => typeLoop(deleting), delay);
};

/* ---------- Count-up stats ---------- */
const counts = ref(hero.stats.map(() => 0));
const statsRef = ref(null);
let statsObserver;

const runCounters = () => {
    const start = performance.now();
    const duration = 1600;
    const tick = (now) => {
        const p = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - p, 4);
        counts.value = hero.stats.map((s) => Math.round(s.value * eased));
        if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
};

/* ---------- Pointer parallax on the visual ---------- */
const visualRef = ref(null);
const tilt = ref({ x: 0, y: 0 });

const onPointerMove = (e) => {
    if (!visualRef.value || e.pointerType === 'touch') return;
    const rect = visualRef.value.getBoundingClientRect();
    tilt.value = {
        x: ((e.clientX - rect.left) / rect.width - 0.5) * 2,
        y: ((e.clientY - rect.top) / rect.height - 0.5) * 2,
    };
};

const resetTilt = () => {
    tilt.value = { x: 0, y: 0 };
};

const reducedMotion = typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

onMounted(() => {
    if (reducedMotion) {
        typed.value = hero.rotatingWords[0];
        counts.value = hero.stats.map((s) => s.value);
    } else {
        typeLoop();
        statsObserver = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                runCounters();
                statsObserver.disconnect();
            }
        });
        if (statsRef.value) statsObserver.observe(statsRef.value);
    }
});

onBeforeUnmount(() => {
    clearTimeout(typeTimer);
    statsObserver?.disconnect();
});
</script>

<template>
    <section id="home" class="hero">
        <!-- Background layers -->
        <div class="bg" aria-hidden="true">
            <span class="blob blob-1"></span>
            <span class="blob blob-2"></span>
            <span class="blob blob-3"></span>
            <span class="grid"></span>
            <span class="noise"></span>
        </div>

        <div class="inner">
            <!-- Copy -->
            <div class="copy">
                <span class="badge enter" style="--d: 0ms">
                    <span class="badge-dot"><i></i></span>
                    {{ hero.badge }}
                    <Sparkles :size="14" />
                </span>

                <h1 class="title enter" style="--d: 90ms">
                    {{ hero.titleStart }}
                    <span class="highlight">{{ hero.titleHighlight }}</span>
                    {{ hero.titleEnd }}
                </h1>

                <p class="rotator enter" style="--d: 180ms">
                    <span class="rotator-label">{{ hero.rotatingPrefix }}</span>
                    <span class="rotator-word">{{ typed }}<i class="caret" aria-hidden="true"></i></span>
                </p>

                <p class="desc enter" style="--d: 260ms">{{ hero.description }}</p>

                <div class="ctas enter" style="--d: 340ms">
                    <a class="btn-primary" :href="hero.primaryCta.href">
                        <Rocket :size="18" />
                        {{ hero.primaryCta.label }}
                        <span class="btn-arrow"><ArrowUpRight :size="17" stroke-width="2.4" /></span>
                    </a>
                    <a class="btn-ghost" :href="hero.secondaryCta.href">
                        <span class="play"><Eye :size="17" /></span>
                        {{ hero.secondaryCta.label }}
                    </a>
                </div>

                <div ref="statsRef" class="stats enter" style="--d: 420ms">
                    <div v-for="(stat, i) in hero.stats" :key="stat.label" class="stat">
                        <strong>{{ counts[i] }}<em>{{ stat.suffix }}</em></strong>
                        <span>{{ stat.label }}</span>
                    </div>
                    <div class="stat rating">
                        <div class="stars">
                            <Star v-for="n in 5" :key="n" :size="14" fill="currentColor" />
                        </div>
                        <strong>{{ hero.rating.score }}</strong>
                        <span>{{ hero.rating.text }}</span>
                    </div>
                </div>
            </div>

            <!-- Visual -->
            <div
                ref="visualRef"
                class="visual enter"
                style="--d: 200ms"
                :style="{ '--tx': tilt.x, '--ty': tilt.y }"
                @pointermove="onPointerMove"
                @pointerleave="resetTilt"
            >
                <div class="orbit" aria-hidden="true">
                    <span
                        v-for="(name, i) in hero.orbitIcons"
                        :key="name"
                        class="orbit-item"
                        :style="{ '--a': `${(360 / hero.orbitIcons.length) * i}deg` }"
                    >
                        <span class="orbit-icon"><component :is="icon(name)" :size="18" /></span>
                    </span>
                </div>

                <div class="photo-wrap">
                    <span class="photo-ring" aria-hidden="true"></span>
                    <div class="photo">
                        <img :src="hero.photo" alt="Kamrul Hasan" fetchpriority="high" />
                        <span class="photo-shade" aria-hidden="true"></span>
                    </div>
                </div>

                <div class="float card-status">
                    <span class="status-icon"><CircleCheckBig :size="18" /></span>
                    <div>
                        <strong>{{ hero.floatingCards.status.title }}</strong>
                        <small>{{ hero.floatingCards.status.text }}</small>
                    </div>
                </div>

                <div class="float card-projects">
                    <strong>{{ hero.floatingCards.projects.value }}</strong>
                    <small>{{ hero.floatingCards.projects.text }}</small>
                    <div class="bars" aria-hidden="true">
                        <i v-for="n in 6" :key="n" :style="{ '--h': `${30 + ((n * 37) % 70)}%`, '--n': n }"></i>
                    </div>
                </div>

                <div class="float card-code" aria-hidden="true">
                    <div class="code-dots"><i></i><i></i><i></i></div>
                    <code>
                        <span class="t-tag">&lt;Developer</span><br />
                        &nbsp;&nbsp;<span class="t-attr">stack</span>=<span class="t-str">"Laravel + Vue"</span><br />
                        &nbsp;&nbsp;<span class="t-attr">status</span>=<span class="t-str">"ready"</span><br />
                        <span class="t-tag">/&gt;</span>
                    </code>
                </div>

                <div class="socials">
                    <a
                        v-for="social in socials"
                        :key="social.label"
                        :href="social.href"
                        :aria-label="social.label"
                        target="_blank"
                        rel="noopener"
                    >
                        <component :is="icon(social.icon)" :size="17" />
                    </a>
                </div>
            </div>
        </div>

        <!-- Tech marquee -->
        <div class="marquee" aria-label="Tech stack">
            <div class="marquee-track">
                <template v-for="loop in 2" :key="loop">
                    <span v-for="tech in hero.techStack" :key="`${loop}-${tech}`" :aria-hidden="loop === 2">
                        <Sparkles :size="14" />
                        {{ tech }}
                    </span>
                </template>
            </div>
        </div>

        <a href="#showcase" class="scroll-cue" aria-label="Scroll to projects">
            <span class="mouse"><i></i></span>
            <ArrowDown :size="14" />
        </a>
    </section>
</template>

<style scoped>
.hero {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-height: 100svh;
    padding: 140px 20px 40px;
    isolation: isolate;
}

/* ---------- Background ---------- */
.bg {
    position: absolute;
    z-index: -1;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
    mask-image: linear-gradient(to bottom, #000 70%, transparent);
    -webkit-mask-image: linear-gradient(to bottom, #000 70%, transparent);
}

.blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.55;
    animation: drift 18s ease-in-out infinite alternate;
}

.blob-1 {
    top: -10%;
    left: -8%;
    width: 520px;
    height: 520px;
    background: var(--accent);
    opacity: 0.28;
}

.blob-2 {
    top: 20%;
    right: -10%;
    width: 460px;
    height: 460px;
    background: var(--accent-3);
    opacity: 0.22;
    animation-duration: 22s;
    animation-delay: -6s;
}

.blob-3 {
    bottom: -20%;
    left: 35%;
    width: 420px;
    height: 420px;
    background: var(--accent-2);
    opacity: 0.18;
    animation-duration: 26s;
    animation-delay: -12s;
}

.grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(var(--grid-line) 1px, transparent 1px),
        linear-gradient(90deg, var(--grid-line) 1px, transparent 1px);
    background-size: 56px 56px;
    mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, #000 30%, transparent 75%);
    -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, #000 30%, transparent 75%);
}

.noise {
    position: absolute;
    inset: 0;
    opacity: 0.035;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

/* ---------- Layout ---------- */
.inner {
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
    align-items: center;
    gap: clamp(32px, 5vw, 72px);
    width: min(1160px, 100%);
    margin: 0 auto;
}

.enter {
    animation: enter 0.9s var(--ease-out) both;
    animation-delay: var(--d);
}

/* ---------- Copy ---------- */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 7px 14px 7px 8px;
    border: 1px solid var(--accent-line);
    border-radius: 999px;
    background: var(--glass);
    color: var(--accent-text);
    font-size: 0.82rem;
    font-weight: 700;
    backdrop-filter: blur(10px);
}

.badge-dot {
    position: relative;
    display: grid;
    width: 22px;
    height: 22px;
    place-items: center;
    border-radius: 50%;
    background: var(--accent-soft);
}

.badge-dot i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--accent);
    animation: ping 2s infinite;
}

.title {
    max-width: 17ch;
    margin: 22px 0 0;
    font-family: var(--font-display);
    font-size: clamp(2.3rem, 4.7vw, 3.9rem);
    font-weight: 800;
    line-height: 1.04;
    letter-spacing: -0.035em;
}

.highlight {
    background: linear-gradient(100deg, var(--accent) 0%, var(--accent-2) 45%, var(--accent-3) 100%);
    background-size: 200% auto;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    -webkit-box-decoration-break: clone;
    box-decoration-break: clone;
    animation: gradient-pan 6s linear infinite alternate;
}

.rotator {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin: 22px 0 0;
    font-size: clamp(1rem, 1.6vw, 1.15rem);
    font-weight: 600;
}

.rotator-label {
    color: var(--muted);
}

.rotator-word {
    display: inline-flex;
    align-items: center;
    min-height: 36px;
    padding: 4px 12px;
    border-radius: 10px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-family: var(--font-display);
    font-weight: 700;
}

.caret {
    width: 2px;
    height: 1.1em;
    margin-left: 3px;
    background: currentColor;
    animation: blink 1s steps(1) infinite;
}

.desc {
    max-width: 560px;
    margin: 20px 0 0;
    color: var(--muted);
    font-size: clamp(1rem, 1.5vw, 1.1rem);
    line-height: 1.75;
}

.ctas {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 32px;
}

.btn-primary,
.btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-height: 56px;
    border-radius: 16px;
    font-weight: 700;
    transition:
        transform 0.35s var(--ease-spring),
        box-shadow 0.35s,
        border-color 0.3s,
        background 0.3s;
}

.btn-primary {
    position: relative;
    padding: 0 8px 0 20px;
    overflow: hidden;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    color: #fff;
    box-shadow:
        0 14px 34px -12px var(--accent-glow),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
}

.btn-primary::after {
    position: absolute;
    inset: 0;
    background: radial-gradient(120px circle at var(--mx, 50%) 50%, rgba(255, 255, 255, 0.28), transparent 60%);
    opacity: 0;
    content: '';
    transition: opacity 0.3s;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 22px 44px -14px var(--accent-glow);
}

.btn-primary:hover::after {
    opacity: 1;
}

.btn-arrow {
    display: grid;
    width: 40px;
    height: 40px;
    place-items: center;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.18);
    transition: transform 0.4s var(--ease-spring);
}

.btn-primary:hover .btn-arrow {
    transform: rotate(45deg);
}

.btn-ghost {
    padding: 0 20px 0 8px;
    border: 1px solid var(--line-strong);
    background: var(--glass);
    backdrop-filter: blur(10px);
}

.btn-ghost:hover {
    border-color: var(--accent-line);
    transform: translateY(-3px);
}

.play {
    display: grid;
    width: 40px;
    height: 40px;
    place-items: center;
    border-radius: 12px;
    background: var(--accent-soft);
    color: var(--accent);
}

.stats {
    display: inline-grid;
    grid-auto-columns: auto;
    grid-auto-flow: column;
    margin-top: 40px;
    border: 1px solid var(--line);
    border-radius: 20px;
    background: var(--glass);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.stat {
    position: relative;
    display: grid;
    align-content: center;
    padding: 16px 20px;
}

.stat + .stat::before {
    position: absolute;
    top: 22%;
    bottom: 22%;
    left: 0;
    width: 1px;
    background: var(--line-strong);
    content: '';
}

.stat strong {
    font-family: var(--font-display);
    font-size: 1.55rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.02em;
}

.stat strong em {
    color: var(--accent);
    font-style: normal;
}

.stat span {
    margin-top: 6px;
    color: var(--muted);
    font-size: 0.76rem;
    font-weight: 600;
    white-space: nowrap;
}

.rating {
    grid-template-columns: auto auto;
    column-gap: 8px;
    align-items: end;
}

.rating .stars {
    display: flex;
    grid-column: 1 / -1;
    gap: 1px;
    margin-bottom: 7px;
    color: #f5b301;
}

.rating strong {
    font-size: 1.2rem;
}

.rating span {
    margin: 0;
}

/* ---------- Visual ---------- */
.visual {
    --tx: 0;
    --ty: 0;
    position: relative;
    display: grid;
    width: min(460px, 100%);
    aspect-ratio: 1;
    margin-left: auto;
    place-items: center;
}

.photo-wrap {
    position: relative;
    width: 66%;
    aspect-ratio: 4 / 5;
    transform: perspective(900px) rotateY(calc(var(--tx) * 6deg)) rotateX(calc(var(--ty) * -6deg));
    transition: transform 0.4s var(--ease-out);
}

.photo-ring {
    position: absolute;
    inset: -6px;
    overflow: hidden;
    border-radius: 34px;
}

.photo-ring::before {
    position: absolute;
    inset: -50%;
    background: conic-gradient(from 0deg, var(--accent), transparent 30%, var(--accent-3) 50%, transparent 75%, var(--accent));
    content: '';
    animation: rotate 7s linear infinite;
}

.photo {
    position: relative;
    height: 100%;
    overflow: hidden;
    border-radius: 30px;
    background: var(--surface-solid);
    box-shadow: 0 40px 80px -30px rgba(9, 20, 16, 0.5);
}

.photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1.04) translate(calc(var(--tx) * -6px), calc(var(--ty) * -6px));
    transition: transform 0.5s var(--ease-out);
}

.photo-shade {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 55%, rgba(4, 20, 14, 0.45));
}

/* Orbit */
.orbit {
    position: absolute;
    inset: 0;
    border: 1px dashed var(--line-strong);
    border-radius: 50%;
    animation: rotate 40s linear infinite;
}

.orbit-item {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: rotate(var(--a)) translateX(calc(min(460px, 100vw - 40px) / 2)) rotate(calc(var(--a) * -1));
}

.orbit-icon {
    display: grid;
    width: 42px;
    height: 42px;
    margin: -21px 0 0 -21px;
    place-items: center;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--surface-solid);
    color: var(--accent);
    box-shadow: 0 10px 24px -10px rgba(9, 20, 16, 0.3);
    animation: rotate 40s linear infinite reverse;
}

/* Floating cards */
.float {
    position: absolute;
    border: 1px solid var(--line);
    border-radius: 18px;
    background: var(--glass-strong);
    box-shadow: 0 24px 50px -20px rgba(9, 20, 16, 0.35);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    animation: float 6s ease-in-out infinite;
}

.card-status {
    top: 12%;
    left: -4%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px 10px 10px;
    translate: calc(var(--tx) * 10px) calc(var(--ty) * 10px);
}

.status-icon {
    display: grid;
    width: 36px;
    height: 36px;
    place-items: center;
    border-radius: 12px;
    background: var(--accent);
    color: #fff;
}

.card-status strong,
.card-projects strong {
    display: block;
    font-size: 0.9rem;
    font-weight: 750;
}

.card-status small,
.card-projects small {
    color: var(--muted);
    font-size: 0.74rem;
    font-weight: 600;
}

.card-projects {
    right: -2%;
    bottom: 14%;
    width: 150px;
    padding: 14px;
    animation-delay: -2s;
    translate: calc(var(--tx) * -14px) calc(var(--ty) * -14px);
}

.card-projects strong {
    font-family: var(--font-display);
    font-size: 1.6rem;
    line-height: 1;
}

.bars {
    display: flex;
    align-items: flex-end;
    gap: 5px;
    height: 34px;
    margin-top: 10px;
}

.bars i {
    flex: 1;
    height: var(--h);
    border-radius: 4px;
    background: linear-gradient(180deg, var(--accent), var(--accent-2));
    transform-origin: bottom;
    animation: grow 1s var(--ease-out) both;
    animation-delay: calc(0.8s + var(--n) * 90ms);
}

.card-code {
    bottom: 3%;
    left: 0;
    padding: 12px 14px;
    background: rgba(9, 20, 16, 0.88);
    color: #d8efe5;
    font-size: 0.72rem;
    line-height: 1.6;
    animation-delay: -4s;
    translate: calc(var(--tx) * 8px) calc(var(--ty) * -8px);
}

.code-dots {
    display: flex;
    gap: 5px;
    margin-bottom: 8px;
}

.code-dots i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ff5f57;
}

.code-dots i:nth-child(2) {
    background: #febc2e;
}

.code-dots i:nth-child(3) {
    background: #28c840;
}

.card-code code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
}

.t-tag {
    color: #6ee7b7;
}

.t-attr {
    color: #93c5fd;
}

.t-str {
    color: #fcd34d;
}

.socials {
    position: absolute;
    top: 50%;
    right: -26px;
    display: grid;
    gap: 8px;
    padding: 8px;
    border: 1px solid var(--line);
    border-radius: 18px;
    background: var(--glass-strong);
    backdrop-filter: blur(16px);
    transform: translateY(-50%);
}

.socials a {
    display: grid;
    width: 38px;
    height: 38px;
    place-items: center;
    border-radius: 12px;
    color: var(--muted);
    transition:
        background 0.25s,
        color 0.25s,
        transform 0.3s var(--ease-spring);
}

.socials a:hover {
    background: var(--accent);
    color: #fff;
    transform: scale(1.1);
}

/* ---------- Marquee ---------- */
.marquee {
    width: min(1160px, 100%);
    margin: 64px auto 0;
    overflow: hidden;
    mask-image: linear-gradient(90deg, transparent, #000 12%, #000 88%, transparent);
    -webkit-mask-image: linear-gradient(90deg, transparent, #000 12%, #000 88%, transparent);
}

.marquee-track {
    display: flex;
    gap: 12px;
    width: max-content;
    animation: marquee 32s linear infinite;
}

.marquee:hover .marquee-track {
    animation-play-state: paused;
}

.marquee-track span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border: 1px solid var(--line);
    border-radius: 999px;
    background: var(--glass);
    color: var(--muted);
    font-size: 0.88rem;
    font-weight: 650;
    white-space: nowrap;
}

.marquee-track span svg {
    color: var(--accent);
}

/* ---------- Scroll cue ---------- */
.scroll-cue {
    display: grid;
    gap: 4px;
    justify-items: center;
    width: fit-content;
    margin: 28px auto 0;
    color: var(--muted);
}

.mouse {
    display: flex;
    justify-content: center;
    width: 22px;
    height: 34px;
    padding-top: 6px;
    border: 2px solid currentColor;
    border-radius: 12px;
}

.mouse i {
    width: 3px;
    height: 7px;
    border-radius: 2px;
    background: var(--accent);
    animation: wheel 1.6s ease-in-out infinite;
}

.scroll-cue > svg {
    animation: bob 1.6s ease-in-out infinite;
}

/* ---------- Keyframes ---------- */
@keyframes enter {
    from {
        opacity: 0;
        transform: translateY(26px);
        filter: blur(6px);
    }
}

@keyframes drift {
    0% {
        transform: translate(0, 0) scale(1);
    }
    50% {
        transform: translate(60px, 40px) scale(1.12);
    }
    100% {
        transform: translate(-40px, 70px) scale(0.95);
    }
}

@keyframes rotate {
    to {
        transform: rotate(360deg);
    }
}

@keyframes ping {
    0% {
        box-shadow: 0 0 0 0 var(--accent-glow);
    }
    80%,
    100% {
        box-shadow: 0 0 0 9px transparent;
    }
}

@keyframes gradient-pan {
    to {
        background-position: 100% center;
    }
}

@keyframes blink {
    50% {
        opacity: 0;
    }
}

@keyframes float {
    50% {
        transform: translateY(-12px);
    }
}

@keyframes grow {
    from {
        transform: scaleY(0);
    }
}

@keyframes marquee {
    to {
        transform: translateX(calc(-50% - 6px));
    }
}

@keyframes wheel {
    0% {
        opacity: 1;
        transform: translateY(0);
    }
    100% {
        opacity: 0;
        transform: translateY(10px);
    }
}

@keyframes bob {
    50% {
        transform: translateY(4px);
    }
}

/* ---------- Responsive ---------- */
@media (max-width: 1240px) {
    .socials {
        right: -6px;
    }
}

@media (max-width: 1180px) and (min-width: 981px) {
    .stat {
        padding: 14px 14px;
    }

    .rating span {
        display: none;
    }
}

@media (max-width: 980px) {
    .hero {
        padding-top: 120px;
    }

    .inner {
        grid-template-columns: minmax(0, 1fr);
        gap: 56px;
    }

    .copy {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .title,
    .desc {
        margin-right: auto;
        margin-left: auto;
    }

    .rotator,
    .ctas,
    .stats {
        justify-content: center;
    }

    .visual {
        margin: 0 auto;
    }
}

@media (max-width: 560px) {
    .hero {
        padding: 110px 16px 32px;
    }

    .visual {
        width: min(340px, 100%);
    }

    .orbit-item {
        transform: rotate(var(--a)) translateX(calc(min(340px, 100vw - 32px) / 2)) rotate(calc(var(--a) * -1));
    }

    .orbit-icon {
        width: 34px;
        height: 34px;
        margin: -17px 0 0 -17px;
        border-radius: 11px;
    }

    .card-code {
        display: none;
    }

    .socials {
        top: auto;
        right: 50%;
        bottom: -34px;
        display: flex;
        transform: translateX(50%);
    }

    .ctas,
    .ctas a {
        width: 100%;
        justify-content: center;
    }

    .stats {
        display: grid;
        grid-auto-flow: row;
        grid-template-columns: 1fr 1fr;
        width: 100%;
    }

    .stat {
        justify-items: center;
        padding: 14px 10px;
    }

    .stat:nth-child(3)::before {
        display: none;
    }

    .stat:nth-child(n + 3) {
        border-top: 1px solid var(--line);
    }

    .rating {
        justify-content: center;
    }

    .marquee {
        margin-top: 70px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .hero *,
    .hero *::before,
    .hero *::after {
        animation: none !important;
    }
}
</style>
