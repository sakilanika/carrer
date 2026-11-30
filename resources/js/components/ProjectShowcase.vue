<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import {
    ArrowUpRight,
    ChevronLeft,
    ChevronRight,
    Lock,
    MousePointer2,
    Pause,
    Play,
    RotateCw,
} from '@lucide/vue';
import { showcase } from '../data/site';
import SectionHeading from './SectionHeading.vue';

const projects = showcase.projects;
const total = projects.length;

const active = ref(0);
const progress = ref(0);
const isHovering = ref(false);
const isUserPaused = ref(false);
const isVisible = ref(false);
const direction = ref(1);

const current = computed(() => projects[active.value]);
const isPaused = computed(() => isHovering.value || isUserPaused.value || !isVisible.value);

const offsetOf = (index) => {
    const half = Math.floor(total / 2);
    return ((index - active.value + total + half) % total) - half;
};

const go = (index, dir) => {
    direction.value = dir ?? (index > active.value ? 1 : -1);
    active.value = (index + total) % total;
    progress.value = 0;
};
const next = () => go(active.value + 1, 1);
const prev = () => go(active.value - 1, -1);

const pad = (n) => String(n).padStart(2, '0');

/* ---------- Autoplay (rAF so it can pause mid-way) ---------- */
let raf;
let last;
const loop = (now) => {
    if (last !== undefined && !isPaused.value) {
        progress.value += (now - last) / showcase.autoplay;
        if (progress.value >= 1) next();
    }
    last = now;
    raf = requestAnimationFrame(loop);
};

/* ---------- Swipe ---------- */
let startX = null;
const onPointerDown = (e) => {
    startX = e.clientX;
};
const onPointerUp = (e) => {
    if (startX === null) return;
    const dx = e.clientX - startX;
    startX = null;
    if (Math.abs(dx) > 50) (dx < 0 ? next : prev)();
};

const onKey = (e) => {
    if (e.key === 'ArrowRight') next();
    if (e.key === 'ArrowLeft') prev();
};

const sectionRef = ref(null);
let visObserver;

onMounted(() => {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) isUserPaused.value = true;
    raf = requestAnimationFrame(loop);
    visObserver = new IntersectionObserver(([entry]) => {
        isVisible.value = entry.isIntersecting;
    });
    visObserver.observe(sectionRef.value);
});

onBeforeUnmount(() => {
    cancelAnimationFrame(raf);
    visObserver?.disconnect();
});
</script>

<template>
    <section id="showcase" ref="sectionRef" class="showcase">
        <div class="glow" aria-hidden="true"></div>

        <SectionHeading
            :kicker="showcase.kicker"
            icon="MonitorPlay"
            :title="showcase.title"
            :description="showcase.description"
        >
            <div class="controls">
                <span class="counter">
                    <strong>{{ pad(active + 1) }}</strong>
                    <span>/ {{ pad(total) }}</span>
                </span>
                <button type="button" class="ctrl" aria-label="Previous project" @click="prev">
                    <ChevronLeft :size="20" />
                </button>
                <button
                    type="button"
                    class="ctrl"
                    :aria-label="isUserPaused ? 'Play slideshow' : 'Pause slideshow'"
                    @click="isUserPaused = !isUserPaused"
                >
                    <Play v-if="isUserPaused" :size="17" />
                    <Pause v-else :size="17" />
                </button>
                <button type="button" class="ctrl ctrl-accent" aria-label="Next project" @click="next">
                    <ChevronRight :size="20" />
                </button>
            </div>
        </SectionHeading>

        <!-- Stage -->
        <div
            v-reveal="80"
            class="stage"
            tabindex="0"
            role="region"
            aria-roledescription="carousel"
            aria-label="Project front pages"
            @keydown="onKey"
            @pointerdown="onPointerDown"
            @pointerup="onPointerUp"
            @pointercancel="startX = null"
        >
            <article
                v-for="(project, index) in projects"
                :key="project.title"
                class="slide"
                :class="{ 'is-active': offsetOf(index) === 0 }"
                :style="{
                    '--o': offsetOf(index),
                    '--abs': Math.abs(offsetOf(index)),
                    '--c': project.color,
                }"
                :aria-hidden="offsetOf(index) !== 0"
                @click="offsetOf(index) !== 0 && go(index)"
                @mouseenter="offsetOf(index) === 0 && (isHovering = true)"
                @mouseleave="isHovering = false"
            >
                <div class="browser">
                    <div class="chrome">
                        <div class="dots"><i></i><i></i><i></i></div>
                        <div class="url">
                            <Lock :size="12" />
                            <span>{{ project.url }}</span>
                        </div>
                        <RotateCw class="reload" :size="14" />
                    </div>

                    <div class="screen">
                        <div class="page">
                            <img v-if="project.image" :src="project.image" :alt="`${project.title} front page`" loading="lazy" draggable="false" />

                            <!-- Themed mock front page (shown until a real screenshot is added) -->
                            <div v-else class="mock" aria-hidden="true">
                                <div class="m-nav">
                                    <span class="m-logo"><i></i>{{ project.title.split(' ')[0] }}</span>
                                    <span class="m-links"><i></i><i></i><i></i><i></i></span>
                                    <span class="m-btn"></span>
                                </div>
                                <div class="m-hero">
                                    <div class="m-copy">
                                        <span class="m-pill">{{ project.category }}</span>
                                        <span class="m-h"></span>
                                        <span class="m-h m-h-short"></span>
                                        <span class="m-p"></span>
                                        <span class="m-p m-p-short"></span>
                                        <span class="m-actions"><b></b><b></b></span>
                                    </div>
                                    <div class="m-art">
                                        <span class="m-card m-card-a"></span>
                                        <span class="m-card m-card-b"></span>
                                        <span class="m-circle"></span>
                                    </div>
                                </div>
                                <div class="m-logos"><i v-for="n in 5" :key="n"></i></div>
                                <div class="m-features">
                                    <div v-for="n in 3" :key="n" class="m-feature">
                                        <span class="m-icon"></span>
                                        <span class="m-p"></span>
                                        <span class="m-p m-p-short"></span>
                                    </div>
                                </div>
                                <div class="m-band">
                                    <span class="m-h m-h-short"></span>
                                    <span class="m-btn m-btn-light"></span>
                                </div>
                                <div class="m-footer"><i v-for="n in 4" :key="n"></i></div>
                            </div>
                        </div>

                        <span class="hover-hint">
                            <MousePointer2 :size="14" />
                            Hover to scroll page
                        </span>
                    </div>
                </div>
            </article>
        </div>

        <!-- Active project details -->
        <div class="details">
            <Transition :name="direction > 0 ? 'info-next' : 'info-prev'" mode="out-in">
                <div :key="active" class="info" :style="{ '--c': current.color }">
                    <div class="info-main">
                        <span class="info-cat"><i></i>{{ current.category }}</span>
                        <h3>{{ current.title }}</h3>
                        <p>{{ current.description }}</p>
                    </div>
                    <div class="info-side">
                        <div class="chips">
                            <span v-for="tech in current.stack" :key="tech">{{ tech }}</span>
                        </div>
                        <a class="visit" :href="current.link" target="_blank" rel="noopener">
                            Live preview
                            <ArrowUpRight :size="17" stroke-width="2.4" />
                        </a>
                    </div>
                </div>
            </Transition>
        </div>

        <!-- Thumbnails / progress -->
        <div class="thumbs" role="tablist" aria-label="Choose project">
            <button
                v-for="(project, index) in projects"
                :key="project.title"
                type="button"
                role="tab"
                class="thumb"
                :class="{ active: index === active }"
                :aria-selected="index === active"
                :style="{ '--c': project.color }"
                @click="go(index)"
            >
                <span class="thumb-no">{{ pad(index + 1) }}</span>
                <span class="thumb-text">
                    <strong>{{ project.title }}</strong>
                    <small>{{ project.category }}</small>
                </span>
                <span class="thumb-bar">
                    <i :style="{ transform: `scaleX(${index === active ? progress : index < active ? 1 : 0})` }"></i>
                </span>
            </button>
        </div>
    </section>
</template>

<style scoped>
.showcase {
    position: relative;
    width: min(1160px, calc(100% - 40px));
    margin: 0 auto;
    padding: 70px 0 100px;
}

.glow {
    position: absolute;
    z-index: -1;
    top: 30%;
    left: 50%;
    width: 70%;
    height: 50%;
    border-radius: 50%;
    background: radial-gradient(closest-side, var(--accent-glow), transparent);
    opacity: 0.35;
    filter: blur(40px);
    transform: translateX(-50%);
    pointer-events: none;
}

/* ---------- Heading controls ---------- */
.controls {
    display: flex;
    align-items: center;
    gap: 8px;
}

.counter {
    margin-right: 10px;
    font-family: var(--font-display);
    white-space: nowrap;
}

.counter strong {
    font-size: 1.8rem;
    font-weight: 800;
}

.counter span {
    color: var(--muted);
    font-weight: 600;
}

.ctrl {
    display: grid;
    width: 48px;
    height: 48px;
    place-items: center;
    border: 1px solid var(--line-strong);
    border-radius: 15px;
    background: var(--glass);
    color: var(--text);
    cursor: pointer;
    backdrop-filter: blur(10px);
    transition:
        transform 0.3s var(--ease-spring),
        border-color 0.25s,
        color 0.25s;
}

.ctrl:hover {
    border-color: var(--accent-line);
    color: var(--accent);
    transform: translateY(-2px);
}

.ctrl-accent {
    border-color: transparent;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    color: #fff;
    box-shadow: 0 12px 26px -12px var(--accent-glow);
}

.ctrl-accent:hover {
    color: #fff;
}

/* ---------- Stage (coverflow) ---------- */
.stage {
    position: relative;
    aspect-ratio: 16 / 8.2;
    outline: none;
    touch-action: pan-y;
    user-select: none;
    perspective: 1600px;
}

.stage:focus-visible .slide.is-active .browser {
    outline: 3px solid var(--accent);
    outline-offset: 4px;
}

.slide {
    position: absolute;
    top: 0;
    left: 50%;
    width: 72%;
    height: 100%;
    z-index: calc(10 - var(--abs));
    cursor: pointer;
    opacity: clamp(0, calc(1.3 - var(--abs) * 0.65), 1);
    filter: saturate(calc(1 - var(--abs) * 0.35)) brightness(calc(1 - var(--abs) * 0.06));
    transform: translateX(calc(-50% + var(--o) * 46%)) scale(calc(1 - var(--abs) * 0.16))
        rotateY(calc(var(--o) * -14deg));
    transition:
        transform 0.85s var(--ease-out),
        opacity 0.6s,
        filter 0.6s;
}

.slide.is-active {
    cursor: default;
}

.browser {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
    border: 1px solid var(--line-strong);
    border-radius: 18px;
    background: var(--surface-solid);
    box-shadow:
        0 50px 100px -40px rgba(9, 20, 16, 0.55),
        0 0 0 1px rgba(255, 255, 255, 0.04) inset;
}

.is-active .browser {
    box-shadow:
        0 60px 120px -40px color-mix(in srgb, var(--c) 55%, transparent),
        0 30px 60px -30px rgba(9, 20, 16, 0.5);
}

.chrome {
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    gap: 12px;
    height: 40px;
    padding: 0 14px;
    border-bottom: 1px solid var(--line);
    background: var(--surface-2);
}

.dots {
    display: flex;
    gap: 6px;
}

.dots i {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ff5f57;
}

.dots i:nth-child(2) {
    background: #febc2e;
}

.dots i:nth-child(3) {
    background: #28c840;
}

.url {
    display: flex;
    align-items: center;
    gap: 6px;
    flex: 0 1 320px;
    min-width: 0;
    height: 26px;
    margin: 0 auto;
    padding: 0 12px;
    border-radius: 8px;
    background: var(--surface-solid);
    color: var(--muted);
    font-size: 0.75rem;
    font-weight: 600;
}

.url svg {
    flex: 0 0 auto;
    color: var(--accent);
}

.url span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.reload {
    color: var(--muted);
}

.screen {
    position: relative;
    flex: 1;
    overflow: hidden;
}

/* Hover-to-scroll: top 0 -> 100% while translating -100% keeps the
   page's bottom edge aligned with the screen bottom at the end. */
.page {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    transition:
        top 5s cubic-bezier(0.45, 0, 0.25, 1),
        transform 5s cubic-bezier(0.45, 0, 0.25, 1);
}

.is-active .screen:hover .page {
    top: 100%;
    transform: translateY(-100%);
}

.page img {
    display: block;
    width: 100%;
    height: auto;
    pointer-events: none;
}

.hover-hint {
    position: absolute;
    right: 14px;
    bottom: 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    border-radius: 999px;
    background: rgba(9, 20, 16, 0.75);
    color: #fff;
    font-size: 0.72rem;
    font-weight: 650;
    opacity: 0;
    transform: translateY(8px);
    backdrop-filter: blur(8px);
    transition:
        opacity 0.4s,
        transform 0.4s var(--ease-out);
    pointer-events: none;
}

.is-active .hover-hint {
    opacity: 1;
    transform: none;
    transition-delay: 0.5s;
}

.is-active .screen:hover .hover-hint {
    opacity: 0;
    transition-delay: 0s;
}

/* ---------- Mock front page ---------- */
.mock {
    --soft: color-mix(in srgb, var(--c) 12%, var(--surface-solid));
    --line-c: color-mix(in srgb, var(--text) 12%, transparent);
    display: grid;
    gap: 26px;
    padding: 18px 26px 26px;
    background:
        radial-gradient(60% 40% at 85% 8%, color-mix(in srgb, var(--c) 22%, transparent), transparent),
        var(--surface-solid);
    color: var(--text);
}

.mock i,
.mock b,
.mock span {
    display: block;
}

.m-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.m-logo {
    display: flex !important;
    align-items: center;
    gap: 8px;
    font-family: var(--font-display);
    font-size: 0.85rem;
    font-weight: 800;
}

.m-logo i {
    width: 18px;
    height: 18px;
    border-radius: 6px;
    background: var(--c);
}

.m-links {
    display: flex !important;
    gap: 14px;
}

.m-links i {
    width: 38px;
    height: 6px;
    border-radius: 4px;
    background: var(--line-c);
}

.m-btn {
    width: 72px;
    height: 24px;
    border-radius: 8px;
    background: var(--c);
}

.m-btn-light {
    background: #fff;
}

.m-hero {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 24px;
    align-items: center;
    min-height: 210px;
}

.m-copy {
    display: grid;
    gap: 10px;
}

.m-pill {
    width: fit-content;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--soft);
    color: var(--c);
    font-size: 0.62rem;
    font-weight: 700;
}

.m-h {
    width: 92%;
    height: 18px;
    border-radius: 6px;
    background: var(--text);
    opacity: 0.85;
}

.m-h-short {
    width: 62%;
}

.m-copy .m-h-short {
    background: var(--c);
    opacity: 1;
}

.m-p {
    width: 88%;
    height: 7px;
    border-radius: 4px;
    background: var(--line-c);
}

.m-p-short {
    width: 64%;
}

.m-actions {
    display: flex !important;
    gap: 8px;
    margin-top: 6px;
}

.m-actions b {
    width: 86px;
    height: 28px;
    border-radius: 9px;
    background: var(--c);
}

.m-actions b + b {
    border: 1px solid var(--line-c);
    background: transparent;
}

.m-art {
    position: relative;
    height: 190px;
}

.m-card {
    position: absolute;
    border-radius: 14px;
    box-shadow: 0 20px 40px -20px rgba(9, 20, 16, 0.4);
}

.m-card-a {
    inset: 0 18% 18% 0;
    background: linear-gradient(140deg, var(--c), color-mix(in srgb, var(--c) 55%, #000));
}

.m-card-b {
    right: 0;
    bottom: 0;
    width: 52%;
    height: 48%;
    border: 1px solid var(--line-c);
    background: var(--surface-solid);
}

.m-circle {
    position: absolute;
    top: 14%;
    left: 12%;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.35);
}

.m-logos {
    display: flex !important;
    justify-content: space-between;
    padding: 14px 0;
    border-block: 1px solid var(--line-c);
}

.m-logos i {
    width: 15%;
    height: 10px;
    border-radius: 4px;
    background: var(--line-c);
}

.m-features {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}

.m-feature {
    display: grid;
    gap: 8px;
    padding: 16px;
    border: 1px solid var(--line-c);
    border-radius: 14px;
}

.m-icon {
    width: 30px;
    height: 30px;
    margin-bottom: 4px;
    border-radius: 9px;
    background: var(--soft);
    box-shadow: inset 0 0 0 8px var(--soft), inset 0 0 0 30px var(--c);
}

.m-band {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    padding: 28px;
    border-radius: 16px;
    background: linear-gradient(120deg, var(--c), color-mix(in srgb, var(--c) 60%, #000));
}

.m-band .m-h {
    width: 45%;
    background: #fff;
}

.m-footer {
    display: flex !important;
    gap: 18px;
    padding-top: 10px;
}

.m-footer i {
    width: 60px;
    height: 7px;
    border-radius: 4px;
    background: var(--line-c);
}

/* ---------- Details ---------- */
.details {
    width: 72%;
    margin: 30px auto 0;
}

.info {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    padding: 22px 24px;
    border: 1px solid var(--line);
    border-radius: 20px;
    background: var(--glass);
    backdrop-filter: blur(14px);
}

.info-cat {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--c);
    font-size: 0.78rem;
    font-weight: 750;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.info-cat i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--c);
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--c) 20%, transparent);
}

.info h3 {
    margin: 8px 0 0;
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.info p {
    max-width: 46ch;
    margin: 6px 0 0;
    color: var(--muted);
    line-height: 1.6;
}

.info-side {
    display: grid;
    flex: 0 0 auto;
    justify-items: end;
    gap: 14px;
}

.chips {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 6px;
}

.chips span {
    padding: 5px 11px;
    border: 1px solid var(--line);
    border-radius: 999px;
    background: var(--surface-2);
    font-size: 0.76rem;
    font-weight: 650;
}

.visit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 44px;
    padding: 0 18px;
    border-radius: 13px;
    background: var(--text);
    color: var(--bg);
    font-size: 0.88rem;
    font-weight: 700;
    transition:
        transform 0.3s var(--ease-spring),
        background 0.3s;
}

.visit:hover {
    background: var(--c);
    color: #fff;
    transform: translateY(-2px);
}

.visit svg {
    transition: transform 0.35s var(--ease-spring);
}

.visit:hover svg {
    transform: rotate(45deg);
}

.info-next-enter-active,
.info-next-leave-active,
.info-prev-enter-active,
.info-prev-leave-active {
    transition:
        opacity 0.3s,
        transform 0.35s var(--ease-out);
}

.info-next-enter-from,
.info-prev-leave-to {
    opacity: 0;
    transform: translateX(24px);
}

.info-next-leave-to,
.info-prev-enter-from {
    opacity: 0;
    transform: translateX(-24px);
}

/* ---------- Thumbnails ---------- */
.thumbs {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    margin-top: 26px;
}

.thumb {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 12px 16px;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 16px;
    background: var(--glass);
    color: var(--text);
    text-align: left;
    cursor: pointer;
    transition:
        border-color 0.3s,
        transform 0.3s var(--ease-spring),
        background 0.3s;
}

.thumb:hover {
    transform: translateY(-3px);
}

.thumb.active {
    border-color: color-mix(in srgb, var(--c) 45%, transparent);
    background: color-mix(in srgb, var(--c) 8%, var(--surface-solid));
}

.thumb-no {
    display: grid;
    flex: 0 0 auto;
    width: 34px;
    height: 34px;
    place-items: center;
    border-radius: 11px;
    background: var(--surface-2);
    color: var(--muted);
    font-family: var(--font-display);
    font-size: 0.8rem;
    font-weight: 800;
    transition:
        background 0.3s,
        color 0.3s;
}

.thumb.active .thumb-no {
    background: var(--c);
    color: #fff;
}

.thumb-text {
    min-width: 0;
}

.thumb-text strong,
.thumb-text small {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.thumb-text strong {
    font-size: 0.84rem;
    font-weight: 700;
}

.thumb-text small {
    margin-top: 2px;
    color: var(--muted);
    font-size: 0.72rem;
    font-weight: 600;
}

.thumb-bar {
    position: absolute;
    right: 12px;
    bottom: 7px;
    left: 12px;
    height: 3px;
    overflow: hidden;
    border-radius: 3px;
    background: var(--line);
}

.thumb-bar i {
    display: block;
    height: 100%;
    background: var(--c);
    transform-origin: left;
}

/* ---------- Responsive ---------- */
@media (max-width: 980px) {
    .stage {
        aspect-ratio: 16 / 10;
    }

    .slide {
        width: 82%;
        transform: translateX(calc(-50% + var(--o) * 40%)) scale(calc(1 - var(--abs) * 0.18))
            rotateY(calc(var(--o) * -10deg));
    }

    .details {
        width: 82%;
    }

    .thumbs {
        display: flex;
        overflow-x: auto;
        padding-bottom: 6px;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
    }

    .thumb {
        flex: 0 0 200px;
        scroll-snap-align: start;
    }
}

@media (max-width: 640px) {
    .showcase {
        width: calc(100% - 32px);
        padding: 50px 0 70px;
    }

    .controls {
        width: 100%;
    }

    .counter {
        margin-right: auto;
    }

    .stage {
        aspect-ratio: 4 / 4.2;
    }

    .slide {
        width: 92%;
        opacity: calc(1 - var(--abs));
        transform: translateX(calc(-50% + var(--o) * 104%)) scale(calc(1 - var(--abs) * 0.1));
    }

    .mock {
        gap: 18px;
        padding: 14px 16px 18px;
    }

    .m-links {
        display: none !important;
    }

    .m-hero {
        grid-template-columns: 1fr;
    }

    .m-art {
        height: 130px;
    }

    .m-features {
        grid-template-columns: 1fr;
    }

    .details {
        width: 100%;
    }

    .info {
        flex-direction: column;
        align-items: flex-start;
    }

    .info-side {
        justify-items: start;
    }

    .chips {
        justify-content: flex-start;
    }

    .hover-hint {
        display: none;
    }
}

/* Touch devices can't hover: gently auto-pan the active page instead. */
@media (hover: none) {
    .is-active .page {
        animation: auto-pan 9s 1s cubic-bezier(0.45, 0, 0.25, 1) infinite alternate;
    }
}

@keyframes auto-pan {
    0%,
    10% {
        top: 0;
        transform: translateY(0);
    }
    90%,
    100% {
        top: 100%;
        transform: translateY(-100%);
    }
}

@media (prefers-reduced-motion: reduce) {
    .slide,
    .page {
        transition: none;
        animation: none !important;
    }
}
</style>
