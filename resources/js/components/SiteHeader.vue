<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { ArrowUpRight, Menu, Moon, Sun, X } from '@lucide/vue';
import { brand, navItems } from '../data/site';
import { icon } from '../icons';
import { useTheme } from '../composables/useTheme';

const { isDark, toggle } = useTheme();

const isScrolled = ref(false);
const isMenuOpen = ref(false);
const progress = ref(0);
const activeTarget = ref(navItems[0].target);
const hoverTarget = ref(null);

const navRef = ref(null);
const linkRefs = ref({});
const indicator = ref({ left: 0, width: 0, visible: false });

const indicatorTarget = computed(() => hoverTarget.value ?? activeTarget.value);

const moveIndicator = () => {
    const el = linkRefs.value[indicatorTarget.value];
    if (!el) return;
    indicator.value = { left: el.offsetLeft, width: el.offsetWidth, visible: true };
};

watch(indicatorTarget, () => nextTick(moveIndicator));

// Active link = last section whose top has passed ~40% of the viewport.
const updateActive = () => {
    const line = window.innerHeight * 0.4;
    let current = navItems[0].target;
    for (const { target } of navItems) {
        const el = document.getElementById(target);
        if (el && el.getBoundingClientRect().top <= line) current = target;
    }
    activeTarget.value = current;
};

let ticking = false;
const onScroll = () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {
        ticking = false;
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        isScrolled.value = y > 24;
        progress.value = max > 0 ? Math.min(100, (y / max) * 100) : 0;
        updateActive();
    });
};

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', moveIndicator);
    nextTick(moveIndicator);
    document.fonts?.ready.then(moveIndicator);

    updateActive();
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('resize', moveIndicator);
});

watch(isMenuOpen, (open) => {
    document.body.style.overflow = open ? 'hidden' : '';
});

const closeMenu = () => {
    isMenuOpen.value = false;
};
</script>

<template>
    <div class="scroll-progress" :style="{ transform: `scaleX(${progress / 100})` }" aria-hidden="true"></div>

    <header class="header" :class="{ 'is-scrolled': isScrolled, 'is-open': isMenuOpen }">
        <nav class="bar" aria-label="Main navigation">
            <a href="#home" class="logo" @click="closeMenu">
                <span class="logo-mark">
                    <span class="logo-ring" aria-hidden="true"></span>
                    <span class="logo-text">{{ brand.initials }}</span>
                </span>
                <span class="logo-copy">
                    <strong>{{ brand.name }}</strong>
                    <small><i class="live-dot" aria-hidden="true"></i>{{ brand.role }}</small>
                </span>
            </a>

            <div ref="navRef" class="links" @mouseleave="hoverTarget = null">
                <span
                    class="indicator"
                    :class="{ visible: indicator.visible }"
                    :style="{ width: `${indicator.width}px`, transform: `translateX(${indicator.left}px)` }"
                    aria-hidden="true"
                ></span>
                <a
                    v-for="item in navItems"
                    :key="item.target"
                    :ref="(el) => (linkRefs[item.target] = el)"
                    :href="`#${item.target}`"
                    :class="{ active: activeTarget === item.target }"
                    :aria-current="activeTarget === item.target ? 'true' : undefined"
                    @mouseenter="hoverTarget = item.target"
                >
                    <component :is="icon(item.icon)" :size="15" stroke-width="2.2" />
                    {{ item.label }}
                </a>
            </div>

            <div class="actions">
                <button
                    class="theme-btn"
                    type="button"
                    :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                    @click="toggle"
                >
                    <Transition name="spin" mode="out-in">
                        <Sun v-if="isDark" key="sun" :size="18" stroke-width="2.2" />
                        <Moon v-else key="moon" :size="18" stroke-width="2.2" />
                    </Transition>
                </button>

                <a class="cta" :href="`mailto:${brand.email}`">
                    <span>Let's Talk</span>
                    <span class="cta-icon"><ArrowUpRight :size="16" stroke-width="2.4" /></span>
                </a>

                <button
                    class="burger"
                    type="button"
                    :aria-expanded="isMenuOpen"
                    :aria-label="isMenuOpen ? 'Close menu' : 'Open menu'"
                    @click="isMenuOpen = !isMenuOpen"
                >
                    <Transition name="spin" mode="out-in">
                        <X v-if="isMenuOpen" key="x" :size="21" />
                        <Menu v-else key="menu" :size="21" />
                    </Transition>
                </button>
            </div>
        </nav>

        <Transition name="drop">
            <div v-if="isMenuOpen" class="mobile-panel">
                <a
                    v-for="(item, index) in navItems"
                    :key="item.target"
                    :href="`#${item.target}`"
                    :class="{ active: activeTarget === item.target }"
                    :style="{ '--i': index }"
                    @click="closeMenu"
                >
                    <span class="m-icon"><component :is="icon(item.icon)" :size="18" /></span>
                    {{ item.label }}
                    <ArrowUpRight class="m-arrow" :size="16" />
                </a>
                <a class="cta cta-block" :href="`mailto:${brand.email}`" :style="{ '--i': navItems.length }" @click="closeMenu">
                    <span>Let's Talk</span>
                    <span class="cta-icon"><ArrowUpRight :size="16" stroke-width="2.4" /></span>
                </a>
            </div>
        </Transition>
    </header>
</template>

<style scoped>
.scroll-progress {
    position: fixed;
    z-index: 60;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    transform-origin: left;
    background: linear-gradient(90deg, var(--accent), var(--accent-2), var(--accent-3));
    box-shadow: 0 0 12px var(--accent-glow);
}

.header {
    position: fixed;
    z-index: 50;
    top: 0;
    left: 0;
    width: 100%;
    padding: 18px 16px 0;
    transition: padding 0.4s var(--ease-out);
}

.header.is-scrolled {
    padding-top: 10px;
}

.bar {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    width: min(1160px, 100%);
    min-height: 68px;
    margin: 0 auto;
    padding: 9px 10px 9px 12px;
    border: 1px solid var(--line);
    border-radius: 20px;
    background: var(--glass);
    box-shadow: 0 10px 40px -12px rgba(9, 20, 16, 0.18);
    backdrop-filter: blur(20px) saturate(160%);
    -webkit-backdrop-filter: blur(20px) saturate(160%);
    transition:
        min-height 0.4s var(--ease-out),
        box-shadow 0.4s var(--ease-out),
        border-color 0.4s;
}

.is-scrolled .bar {
    min-height: 60px;
    background: var(--glass-strong);
    border-color: var(--line-strong);
    box-shadow: 0 18px 50px -16px rgba(9, 20, 16, 0.32);
}

/* Logo */
.logo {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.logo-mark {
    position: relative;
    display: grid;
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    place-items: center;
    overflow: hidden;
    border-radius: 14px;
}

.logo-ring {
    position: absolute;
    inset: -40%;
    background: conic-gradient(from 0deg, var(--accent), var(--accent-3), var(--accent-2), var(--accent));
    animation: rotate 6s linear infinite;
}

.logo-text {
    position: relative;
    display: grid;
    width: calc(100% - 4px);
    height: calc(100% - 4px);
    place-items: center;
    border-radius: 12px;
    background: linear-gradient(145deg, var(--accent-strong), var(--accent));
    color: #fff;
    font-family: var(--font-display);
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: 0.02em;
}

.logo-copy strong,
.logo-copy small {
    display: block;
    white-space: nowrap;
}

.logo-copy strong {
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 700;
    line-height: 1.15;
}

.logo-copy small {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 3px;
    color: var(--muted);
    font-size: 0.74rem;
    font-weight: 500;
}

.live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--accent);
    animation: pulse 2s infinite;
}

/* Desktop links */
.links {
    position: relative;
    display: flex;
    align-items: center;
    gap: 2px;
    padding: 5px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--surface-2);
}

.indicator {
    position: absolute;
    top: 5px;
    bottom: 5px;
    left: 0;
    border-radius: 10px;
    background: var(--surface-solid);
    box-shadow:
        0 1px 2px rgba(9, 20, 16, 0.08),
        0 6px 18px -6px rgba(23, 168, 110, 0.4),
        inset 0 0 0 1px var(--accent-line);
    opacity: 0;
    transition:
        transform 0.45s var(--ease-spring),
        width 0.45s var(--ease-spring),
        opacity 0.3s;
}

.indicator.visible {
    opacity: 1;
}

.links a {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 38px;
    padding: 0 13px;
    border-radius: 10px;
    color: var(--muted);
    font-size: 0.87rem;
    font-weight: 600;
    transition: color 0.25s;
}

.links a svg {
    opacity: 0.7;
    transition:
        opacity 0.25s,
        transform 0.35s var(--ease-spring);
}

.links a:hover,
.links a.active {
    color: var(--text);
}

.links a.active svg,
.links a:hover svg {
    color: var(--accent);
    opacity: 1;
    transform: translateY(-1px) scale(1.08);
}

/* Actions */
.actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.theme-btn,
.burger {
    display: grid;
    width: 44px;
    height: 44px;
    place-items: center;
    border: 1px solid var(--line);
    border-radius: 13px;
    background: var(--surface-2);
    color: var(--text);
    cursor: pointer;
    transition:
        border-color 0.25s,
        color 0.25s,
        transform 0.25s var(--ease-spring);
}

.theme-btn:hover,
.burger:hover {
    border-color: var(--accent-line);
    color: var(--accent);
    transform: translateY(-2px);
}

.burger {
    display: none;
}

.cta {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-height: 44px;
    padding: 0 6px 0 18px;
    overflow: hidden;
    border-radius: 13px;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    color: #fff;
    font-size: 0.9rem;
    font-weight: 700;
    box-shadow: 0 10px 24px -10px var(--accent-glow);
    transition:
        transform 0.3s var(--ease-spring),
        box-shadow 0.3s;
}

.cta::before {
    position: absolute;
    inset: 0;
    background: linear-gradient(110deg, transparent 30%, rgba(255, 255, 255, 0.45) 50%, transparent 70%);
    transform: translateX(-120%);
    content: '';
    animation: shine 4s var(--ease-out) infinite;
}

.cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 32px -12px var(--accent-glow);
}

.cta-icon {
    display: grid;
    width: 32px;
    height: 32px;
    place-items: center;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.2);
    transition: transform 0.35s var(--ease-spring);
}

.cta:hover .cta-icon {
    transform: rotate(45deg);
}

/* Mobile panel */
.mobile-panel {
    display: grid;
    gap: 6px;
    width: min(1160px, 100%);
    max-height: calc(100svh - 110px);
    margin: 10px auto 0;
    padding: 12px;
    overflow-y: auto;
    border: 1px solid var(--line);
    border-radius: 20px;
    background: var(--glass-strong);
    box-shadow: 0 30px 60px -20px rgba(9, 20, 16, 0.35);
    backdrop-filter: blur(24px) saturate(160%);
    -webkit-backdrop-filter: blur(24px) saturate(160%);
}

.mobile-panel > a {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 54px;
    padding: 0 12px;
    border-radius: 14px;
    font-weight: 650;
    animation: item-in 0.45s var(--ease-out) both;
    animation-delay: calc(var(--i) * 45ms);
}

.mobile-panel > a:not(.cta):hover,
.mobile-panel > a.active {
    background: var(--accent-soft);
}

.m-icon {
    display: grid;
    width: 36px;
    height: 36px;
    place-items: center;
    border-radius: 11px;
    background: var(--surface-2);
    color: var(--accent);
}

.m-arrow {
    margin-left: auto;
    color: var(--muted);
}

.cta-block {
    justify-content: space-between;
    margin-top: 6px;
    min-height: 54px;
}

/* Transitions */
.spin-enter-active,
.spin-leave-active {
    transition:
        transform 0.3s var(--ease-out),
        opacity 0.3s;
}

.spin-enter-from {
    opacity: 0;
    transform: rotate(-90deg) scale(0.5);
}

.spin-leave-to {
    opacity: 0;
    transform: rotate(90deg) scale(0.5);
}

.drop-enter-active,
.drop-leave-active {
    transition:
        opacity 0.3s,
        transform 0.35s var(--ease-out);
}

.drop-enter-from,
.drop-leave-to {
    opacity: 0;
    transform: translateY(-12px) scale(0.98);
}

@keyframes rotate {
    to {
        transform: rotate(360deg);
    }
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 var(--accent-glow);
    }
    70% {
        box-shadow: 0 0 0 7px transparent;
    }
    100% {
        box-shadow: 0 0 0 0 transparent;
    }
}

@keyframes shine {
    0%,
    60% {
        transform: translateX(-120%);
    }
    100% {
        transform: translateX(120%);
    }
}

@keyframes item-in {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
}

@media (max-width: 1100px) {
    .links a {
        padding: 0 10px;
    }

    .links a svg {
        display: none;
    }
}

@media (max-width: 920px) {
    .links,
    .actions > .cta {
        display: none;
    }

    .burger {
        display: grid;
    }
}

@media (max-width: 420px) {
    .header {
        padding-right: 10px;
        padding-left: 10px;
    }

    .logo-copy small {
        display: none;
    }
}
</style>
