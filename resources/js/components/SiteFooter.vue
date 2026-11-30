<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { ArrowUp, ArrowUpRight, Heart, Mail } from '@lucide/vue';
import { brand, contact, footer, socials } from '../data/site';
import { icon } from '../icons';

const year = new Date().getFullYear();

/* Floating back-to-top with scroll progress ring */
const showTop = ref(false);
const progress = ref(0);
const RING = 2 * Math.PI * 22;

const onScroll = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    showTop.value = window.scrollY > 600;
    progress.value = max > 0 ? window.scrollY / max : 0;
};

const toTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});

onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <footer class="footer">
        <div class="inner">
            <!-- CTA band -->
            <div v-reveal class="cta">
                <span class="rings" aria-hidden="true"><i></i><i></i><i></i></span>
                <div class="cta-copy">
                    <span class="cta-kicker">{{ footer.ctaKicker }}</span>
                    <h2>{{ footer.ctaTitle }}</h2>
                </div>
                <a class="cta-btn" :href="footer.ctaButton.href">
                    {{ footer.ctaButton.label }}
                    <span><ArrowUpRight :size="20" stroke-width="2.4" /></span>
                </a>
            </div>

            <!-- Columns -->
            <div class="cols">
                <div class="brand-col">
                    <a href="#home" class="logo">
                        <span class="logo-mark">{{ brand.initials }}</span>
                        <span>
                            <strong>{{ brand.name }}</strong>
                            <small>{{ brand.role }}</small>
                        </span>
                    </a>
                    <p>{{ footer.about }}</p>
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

                <nav v-for="col in footer.columns" :key="col.title" class="link-col" :aria-label="col.title">
                    <h3>{{ col.title }}</h3>
                    <a v-for="link in col.links" :key="link.label" :href="link.href">
                        <span>{{ link.label }}</span>
                        <ArrowUpRight :size="14" />
                    </a>
                </nav>

                <div class="link-col touch">
                    <h3>Get in touch</h3>
                    <a class="mail" :href="`mailto:${brand.email}`">
                        <Mail :size="17" />
                        {{ brand.email }}
                    </a>
                    <div class="avail">
                        <i aria-hidden="true"></i>
                        {{ contact.availability.text }}
                    </div>
                    <small>{{ contact.availability.note }}</small>
                </div>
            </div>

            <!-- Watermark -->
            <div class="watermark" aria-hidden="true">{{ brand.name }}</div>

            <!-- Bottom bar -->
            <div class="bottom">
                <span>© {{ year }} {{ footer.copyright }}</span>
                <span class="made">
                    <Heart :size="14" fill="currentColor" />
                    {{ footer.madeWith }}
                </span>
                <button type="button" class="top-link" @click="toTop">
                    Back to top
                    <ArrowUp :size="15" />
                </button>
            </div>
        </div>

        <!-- Floating back-to-top -->
        <Transition name="pop">
            <button v-if="showTop" type="button" class="fab" aria-label="Back to top" @click="toTop">
                <svg class="fab-svg" viewBox="0 0 50 50" aria-hidden="true">
                    <circle class="fab-track" cx="25" cy="25" r="22" />
                    <circle
                        class="fab-ring"
                        cx="25"
                        cy="25"
                        r="22"
                        :stroke-dasharray="RING"
                        :stroke-dashoffset="RING * (1 - progress)"
                    />
                </svg>
                <ArrowUp :size="18" />
            </button>
        </Transition>
    </footer>
</template>

<style scoped>
.footer {
    position: relative;
    margin-top: 20px;
    padding: 0 20px;
    overflow: hidden;
    border-top: 1px solid var(--line);
    background:
        radial-gradient(60% 50% at 50% 0%, var(--accent-soft), transparent 70%),
        var(--surface-solid);
}

.inner {
    width: min(1160px, 100%);
    margin: 0 auto;
    padding-top: 70px;
}

/* ---------- CTA ---------- */
.cta {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    padding: 48px;
    overflow: hidden;
    border-radius: 32px;
    background: linear-gradient(120deg, var(--accent-strong) 0%, var(--accent) 45%, var(--accent-2) 100%);
    color: #fff;
    box-shadow: 0 40px 80px -40px var(--accent-glow);
    isolation: isolate;
}

.rings {
    position: absolute;
    z-index: -1;
    top: 50%;
    right: 8%;
}

.rings i {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 160px;
    height: 160px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    animation: ripple 4.5s linear infinite;
}

.rings i:nth-child(2) {
    animation-delay: -1.5s;
}

.rings i:nth-child(3) {
    animation-delay: -3s;
}

.cta-kicker {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.18);
    font-size: 0.8rem;
    font-weight: 700;
}

.cta h2 {
    max-width: 18ch;
    margin: 14px 0 0;
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 3.8vw, 3rem);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -0.03em;
    text-wrap: balance;
}

.cta-btn {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    gap: 14px;
    padding: 8px 8px 8px 24px;
    border-radius: 18px;
    background: #fff;
    color: #071510;
    font-weight: 750;
    box-shadow: 0 20px 40px -20px rgba(0, 0, 0, 0.4);
    transition: transform 0.35s var(--ease-spring);
}

.cta-btn span {
    display: grid;
    width: 46px;
    height: 46px;
    place-items: center;
    border-radius: 13px;
    background: #071510;
    color: #fff;
    transition: transform 0.45s var(--ease-spring);
}

.cta-btn:hover {
    transform: translateY(-3px);
}

.cta-btn:hover span {
    transform: rotate(45deg);
}

/* ---------- Columns ---------- */
.cols {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1.2fr 1.3fr;
    gap: 40px;
    margin-top: 64px;
}

.logo {
    display: inline-flex;
    align-items: center;
    gap: 12px;
}

.logo-mark {
    display: grid;
    width: 46px;
    height: 46px;
    place-items: center;
    border-radius: 14px;
    background: linear-gradient(145deg, var(--accent-strong), var(--accent));
    color: #fff;
    font-family: var(--font-display);
    font-weight: 800;
    box-shadow: 0 10px 22px -10px var(--accent-glow);
}

.logo strong,
.logo small {
    display: block;
}

.logo strong {
    font-family: var(--font-display);
    font-size: 1.05rem;
}

.logo small {
    color: var(--muted);
    font-size: 0.78rem;
    font-weight: 600;
}

.brand-col p {
    max-width: 34ch;
    margin: 16px 0 0;
    color: var(--muted);
    line-height: 1.7;
}

.socials {
    display: flex;
    gap: 8px;
    margin-top: 20px;
}

.socials a {
    display: grid;
    width: 40px;
    height: 40px;
    place-items: center;
    border: 1px solid var(--line-strong);
    border-radius: 12px;
    color: var(--muted);
    transition:
        background 0.25s,
        color 0.25s,
        border-color 0.25s,
        transform 0.35s var(--ease-spring);
}

.socials a:hover {
    border-color: transparent;
    background: var(--accent);
    color: #fff;
    transform: translateY(-3px);
}

.link-col {
    display: grid;
    align-content: start;
    gap: 12px;
}

.link-col h3 {
    margin-bottom: 4px;
    font-family: var(--font-display);
    font-size: 0.95rem;
    font-weight: 750;
}

.link-col a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    color: var(--muted);
    font-size: 0.92rem;
    font-weight: 550;
    transition: color 0.25s;
}

.link-col a svg {
    opacity: 0;
    transform: translate(-4px, 4px);
    transition:
        opacity 0.25s,
        transform 0.3s var(--ease-out);
}

.link-col a:hover {
    color: var(--accent-text);
}

.link-col a:hover svg {
    opacity: 1;
    transform: none;
}

.link-col a.mail {
    gap: 8px;
    color: var(--text);
    font-weight: 700;
}

.link-col a.mail svg {
    opacity: 1;
    transform: none;
    color: var(--accent);
}

.avail {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    width: fit-content;
    padding: 7px 12px;
    border-radius: 999px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-size: 0.8rem;
    font-weight: 700;
}

.avail i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    animation: blink 1.6s ease-in-out infinite;
}

.touch small {
    color: var(--muted);
    font-size: 0.8rem;
}

/* ---------- Watermark ---------- */
.watermark {
    margin-top: 50px;
    overflow: hidden;
    background: linear-gradient(180deg, var(--accent-line), transparent 85%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    font-family: var(--font-display);
    font-size: clamp(3rem, 12.5vw, 10.5rem);
    font-weight: 800;
    line-height: 0.9;
    letter-spacing: -0.05em;
    text-align: center;
    white-space: nowrap;
    user-select: none;
}

/* ---------- Bottom ---------- */
.bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 0 28px;
    border-top: 1px solid var(--line);
    color: var(--muted);
    font-size: 0.85rem;
    font-weight: 550;
}

.made {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.made svg {
    color: #ef4444;
    animation: beat 1.4s ease-in-out infinite;
}

.top-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0;
    border: 0;
    background: none;
    color: var(--text);
    font: inherit;
    font-weight: 700;
    cursor: pointer;
}

.top-link svg {
    transition: transform 0.35s var(--ease-spring);
}

.top-link:hover svg {
    transform: translateY(-3px);
}

/* ---------- Floating button ---------- */
.fab {
    position: fixed;
    z-index: 40;
    right: 22px;
    bottom: 22px;
    display: grid;
    width: 54px;
    height: 54px;
    place-items: center;
    border: 0;
    border-radius: 50%;
    background: var(--glass-strong);
    color: var(--accent);
    cursor: pointer;
    box-shadow: 0 14px 30px -12px rgba(9, 20, 16, 0.4);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    transition: transform 0.35s var(--ease-spring);
}

.fab:hover {
    transform: translateY(-4px);
}

.fab-svg {
    position: absolute;
    inset: 0;
    transform: rotate(-90deg);
}

.fab circle {
    fill: none;
    stroke-width: 3;
}

.fab-track {
    stroke: var(--line);
}

.fab-ring {
    stroke: var(--accent);
    stroke-linecap: round;
    transition: stroke-dashoffset 0.15s linear;
}

.pop-enter-active,
.pop-leave-active {
    transition:
        opacity 0.3s,
        transform 0.4s var(--ease-spring);
}

.pop-enter-from,
.pop-leave-to {
    opacity: 0;
    transform: scale(0.5) translateY(20px);
}

/* ---------- Keyframes ---------- */
@keyframes ripple {
    from {
        opacity: 1;
        transform: translate(-50%, -50%) scale(0.4);
    }
    to {
        opacity: 0;
        transform: translate(-50%, -50%) scale(3);
    }
}

@keyframes blink {
    50% {
        opacity: 0.35;
    }
}

@keyframes beat {
    0%,
    100% {
        transform: scale(1);
    }
    15% {
        transform: scale(1.25);
    }
    30% {
        transform: scale(1);
    }
    45% {
        transform: scale(1.15);
    }
}

/* ---------- Responsive ---------- */
@media (max-width: 980px) {
    .cta {
        flex-direction: column;
        align-items: flex-start;
        padding: 36px;
    }

    .cols {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .footer {
        padding: 0 16px;
    }

    .inner {
        padding-top: 50px;
    }

    .cta {
        padding: 28px 22px;
        border-radius: 26px;
    }

    .cta-btn {
        width: 100%;
        justify-content: space-between;
    }

    .cols {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 32px 20px;
    }

    .brand-col,
    .touch {
        grid-column: 1 / -1;
    }

    .bottom {
        flex-direction: column;
        text-align: center;
    }

    .fab {
        right: 16px;
        bottom: 16px;
        width: 48px;
        height: 48px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .rings i,
    .avail i,
    .made svg {
        animation: none;
    }
}
</style>
