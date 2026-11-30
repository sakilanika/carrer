<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { ChevronLeft, ChevronRight, Quote, Star } from '@lucide/vue';
import { testimonials } from '../data/site';
import { icon } from '../icons';
import SectionHeading from './SectionHeading.vue';

const items = testimonials.items;
const active = ref(0);
const progress = ref(0);
const isHovering = ref(false);
const isVisible = ref(false);
const current = computed(() => items[active.value]);

const initials = (name) =>
    name
        .split(' ')
        .map((w) => w[0])
        .join('')
        .slice(0, 2);

const go = (i) => {
    active.value = (i + items.length) % items.length;
    progress.value = 0;
};

/* Autoplay */
let raf;
let last;
const loop = (now) => {
    if (last !== undefined && !isHovering.value && isVisible.value) {
        progress.value += (now - last) / testimonials.autoplay;
        if (progress.value >= 1) go(active.value + 1);
    }
    last = now;
    raf = requestAnimationFrame(loop);
};

const sectionRef = ref(null);
let io;

onMounted(() => {
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) raf = requestAnimationFrame(loop);
    io = new IntersectionObserver(([e]) => (isVisible.value = e.isIntersecting));
    io.observe(sectionRef.value);
});

onBeforeUnmount(() => {
    cancelAnimationFrame(raf);
    io?.disconnect();
});
</script>

<template>
    <section id="testimonials" ref="sectionRef" class="testimonials">
        <SectionHeading
            :kicker="testimonials.kicker"
            :icon="testimonials.icon"
            :title="testimonials.title"
            :description="testimonials.description"
            align="center"
        />

        <div class="grid" @mouseenter="isHovering = true" @mouseleave="isHovering = false">
            <!-- Featured quote -->
            <div v-reveal class="feature" :style="{ '--c': current.color }">
                <Quote class="big-quote" :size="160" aria-hidden="true" />
                <span class="feature-glow" aria-hidden="true"></span>

                <div class="stars" :aria-label="`${current.rating} out of 5 stars`">
                    <Star v-for="n in 5" :key="n" :size="18" :fill="n <= current.rating ? 'currentColor' : 'none'" />
                </div>

                <Transition name="quote" mode="out-in">
                    <blockquote :key="active">
                        <p>“{{ current.quote }}”</p>
                        <footer>
                            <span class="avatar" :style="{ '--c': current.color }">
                                <img v-if="current.avatar" :src="current.avatar" :alt="current.name" />
                                <template v-else>{{ initials(current.name) }}</template>
                            </span>
                            <span class="who">
                                <strong>{{ current.name }}</strong>
                                <small>{{ current.role }} · {{ current.project }}</small>
                            </span>
                        </footer>
                    </blockquote>
                </Transition>

                <div class="nav">
                    <span class="count">
                        <strong>{{ String(active + 1).padStart(2, '0') }}</strong> / {{ String(items.length).padStart(2, '0') }}
                    </span>
                    <span class="nav-bar"><i :style="{ transform: `scaleX(${progress})` }"></i></span>
                    <button type="button" aria-label="Previous review" @click="go(active - 1)"><ChevronLeft :size="19" /></button>
                    <button type="button" class="next" aria-label="Next review" @click="go(active + 1)"><ChevronRight :size="19" /></button>
                </div>
            </div>

            <!-- Side column -->
            <div class="side">
                <div v-reveal="100" class="rating">
                    <div class="rating-top">
                        <strong>{{ testimonials.rating.score }}</strong>
                        <div>
                            <div class="stars gold">
                                <Star v-for="n in 5" :key="n" :size="16" fill="currentColor" />
                            </div>
                            <span>{{ testimonials.rating.label }}</span>
                        </div>
                    </div>
                    <div class="faces">
                        <span
                            v-for="(item, i) in items"
                            :key="item.name"
                            class="face"
                            :style="{ '--c': item.color, '--i': i }"
                        >{{ initials(item.name) }}</span>
                        <small>{{ testimonials.rating.note }}</small>
                    </div>
                </div>

                <div class="people" role="tablist" aria-label="Choose review">
                    <button
                        v-for="(item, i) in items"
                        :key="item.name"
                        v-reveal="160 + i * 70"
                        type="button"
                        role="tab"
                        class="person"
                        :class="{ active: i === active }"
                        :aria-selected="i === active"
                        :style="{ '--c': item.color }"
                        @click="go(i)"
                    >
                        <span class="avatar small">
                            <img v-if="item.avatar" :src="item.avatar" :alt="item.name" />
                            <template v-else>{{ initials(item.name) }}</template>
                        </span>
                        <span class="who">
                            <strong>{{ item.name }}</strong>
                            <small>{{ item.role }}</small>
                        </span>
                        <span class="tag">{{ item.project }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Trust row -->
        <div class="trust">
            <article v-for="(item, i) in testimonials.trust" :key="item.title" v-reveal="i * 90" class="trust-card">
                <span class="trust-icon"><component :is="icon(item.icon)" :size="22" /></span>
                <div>
                    <h3>{{ item.title }}</h3>
                    <p>{{ item.text }}</p>
                </div>
            </article>
        </div>
    </section>
</template>

<style scoped>
.testimonials {
    position: relative;
    width: min(1160px, calc(100% - 40px));
    margin: 0 auto;
    padding: 60px 0 80px;
}

.grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
    gap: 16px;
}

/* ---------- Featured ---------- */
.feature {
    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 420px;
    padding: 40px;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 30px;
    background: var(--surface-solid);
    box-shadow: 0 40px 80px -40px rgba(9, 20, 16, 0.3);
}

.big-quote {
    position: absolute;
    top: -14px;
    right: 20px;
    color: var(--c);
    opacity: 0.08;
    transform: rotate(8deg);
    transition: color 0.6s;
}

.feature-glow {
    position: absolute;
    bottom: -40%;
    left: -20%;
    width: 70%;
    height: 80%;
    border-radius: 50%;
    background: radial-gradient(closest-side, color-mix(in srgb, var(--c) 18%, transparent), transparent);
    transition: background 0.6s;
    pointer-events: none;
}

.stars {
    position: relative;
    display: flex;
    gap: 3px;
    color: #f5b301;
}

blockquote {
    position: relative;
    margin: 22px 0 0;
}

blockquote p {
    margin: 0;
    font-family: var(--font-display);
    font-size: clamp(1.2rem, 2.1vw, 1.6rem);
    font-weight: 600;
    line-height: 1.5;
    letter-spacing: -0.01em;
}

blockquote footer {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 28px;
}

.avatar {
    display: grid;
    flex: 0 0 auto;
    width: 54px;
    height: 54px;
    place-items: center;
    overflow: hidden;
    border-radius: 17px;
    background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 50%, #000));
    color: #fff;
    font-family: var(--font-display);
    font-weight: 800;
    box-shadow: 0 10px 22px -10px var(--c);
}

.avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar.small {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    font-size: 0.85rem;
}

.who strong,
.who small {
    display: block;
}

.who strong {
    font-size: 1rem;
}

.who small {
    margin-top: 2px;
    color: var(--muted);
    font-size: 0.82rem;
    font-weight: 600;
}

.nav {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: auto;
    padding-top: 30px;
}

.count {
    color: var(--muted);
    font-size: 0.85rem;
    font-weight: 600;
}

.count strong {
    color: var(--text);
    font-family: var(--font-display);
    font-size: 1.1rem;
}

.nav-bar {
    flex: 1;
    height: 3px;
    margin: 0 8px;
    overflow: hidden;
    border-radius: 3px;
    background: var(--line);
}

.nav-bar i {
    display: block;
    height: 100%;
    background: var(--c);
    transform-origin: left;
}

.nav button {
    display: grid;
    width: 44px;
    height: 44px;
    place-items: center;
    border: 1px solid var(--line-strong);
    border-radius: 14px;
    background: var(--surface-solid);
    color: var(--text);
    cursor: pointer;
    transition:
        transform 0.3s var(--ease-spring),
        border-color 0.25s,
        color 0.25s;
}

.nav button:hover {
    border-color: var(--accent-line);
    color: var(--accent);
    transform: translateY(-2px);
}

.nav button.next {
    border-color: transparent;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    color: #fff;
}

.quote-enter-active,
.quote-leave-active {
    transition:
        opacity 0.35s,
        transform 0.45s var(--ease-out),
        filter 0.35s;
}

.quote-enter-from {
    opacity: 0;
    transform: translateY(16px);
    filter: blur(4px);
}

.quote-leave-to {
    opacity: 0;
    transform: translateY(-16px);
    filter: blur(4px);
}

/* ---------- Side ---------- */
.side {
    display: grid;
    align-content: start;
    gap: 16px;
}

.rating {
    padding: 26px;
    border-radius: 26px;
    background:
        radial-gradient(80% 80% at 100% 0%, rgba(23, 168, 110, 0.35), transparent 60%),
        linear-gradient(160deg, #0d2a20, #071510);
    color: #edf8f3;
}

.rating-top {
    display: flex;
    align-items: center;
    gap: 16px;
}

.rating-top > strong {
    font-family: var(--font-display);
    font-size: 3.4rem;
    font-weight: 800;
    line-height: 1;
    background: linear-gradient(120deg, #fff, #6ee1ad);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.rating-top span {
    display: block;
    margin-top: 6px;
    color: #a7b8b1;
    font-size: 0.85rem;
    font-weight: 600;
}

.gold {
    color: #f5b301;
}

.faces {
    display: flex;
    align-items: center;
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid rgba(237, 248, 243, 0.1);
}

.face {
    display: grid;
    width: 36px;
    height: 36px;
    margin-left: -8px;
    place-items: center;
    border: 2px solid #0b1f18;
    border-radius: 50%;
    background: var(--c);
    color: #fff;
    font-size: 0.72rem;
    font-weight: 800;
}

.face:first-child {
    margin-left: 0;
}

.faces small {
    margin-left: 12px;
    color: #a7b8b1;
    font-size: 0.8rem;
    font-weight: 600;
}

.people {
    display: grid;
    gap: 10px;
}

.person {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px 12px 12px;
    border: 1px solid var(--line);
    border-radius: 20px;
    background: var(--glass);
    color: var(--text);
    font: inherit;
    text-align: left;
    cursor: pointer;
    transition:
        border-color 0.3s,
        background 0.3s,
        transform 0.35s var(--ease-spring);
}

.person:hover {
    transform: translateX(4px);
}

.person.active {
    border-color: color-mix(in srgb, var(--c) 45%, transparent);
    background: color-mix(in srgb, var(--c) 8%, var(--surface-solid));
}

.person::before {
    position: absolute;
    top: 22%;
    bottom: 22%;
    left: -1px;
    width: 3px;
    border-radius: 3px;
    background: var(--c);
    content: '';
    opacity: 0;
    transition: opacity 0.3s;
}

.person.active::before {
    opacity: 1;
}

.tag {
    margin-left: auto;
    padding: 4px 10px;
    border-radius: 999px;
    background: color-mix(in srgb, var(--c) 14%, transparent);
    color: var(--c);
    font-size: 0.72rem;
    font-weight: 700;
    white-space: nowrap;
}

/* ---------- Trust ---------- */
.trust {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-top: 16px;
}

.trust-card {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 22px;
    border: 1px solid var(--line);
    border-radius: 22px;
    background: var(--glass);
    backdrop-filter: blur(10px);
    transition:
        transform 0.35s var(--ease-spring),
        border-color 0.3s;
}

.trust-card:hover {
    border-color: var(--accent-line);
    transform: translateY(-4px);
}

.trust-icon {
    display: grid;
    flex: 0 0 auto;
    width: 46px;
    height: 46px;
    place-items: center;
    border-radius: 14px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
    box-shadow: 0 10px 22px -10px var(--accent-glow);
}

.trust-card h3 {
    font-family: var(--font-display);
    font-size: 1.05rem;
    font-weight: 750;
}

.trust-card p {
    margin: 6px 0 0;
    color: var(--muted);
    font-size: 0.88rem;
    line-height: 1.6;
}

/* ---------- Responsive ---------- */
@media (max-width: 980px) {
    .grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .trust {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 640px) {
    .testimonials {
        width: calc(100% - 32px);
        padding: 50px 0 60px;
    }

    .feature {
        min-height: 0;
        padding: 24px;
    }

    .big-quote {
        width: 110px;
        height: 110px;
    }

    .tag {
        display: none;
    }
}
</style>
