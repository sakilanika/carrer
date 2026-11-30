<script setup>
import SiteHeader from './components/SiteHeader.vue';
import HeroSection from './components/HeroSection.vue';
import ProjectShowcase from './components/ProjectShowcase.vue';
import ServicesSection from './components/ServicesSection.vue';
import ProjectsSection from './components/ProjectsSection.vue';
import AboutSection from './components/AboutSection.vue';
import EducationSection from './components/EducationSection.vue';
import TestimonialsSection from './components/TestimonialsSection.vue';
import ContactSection from './components/ContactSection.vue';
import SiteFooter from './components/SiteFooter.vue';
</script>

<template>
    <div class="site-shell">
        <SiteHeader />

        <main>
            <HeroSection />
            <ProjectShowcase />
            <ServicesSection />
            <ProjectsSection />
            <AboutSection />
            <EducationSection />
            <TestimonialsSection />
            <ContactSection />
        </main>

        <SiteFooter />
    </div>
</template>
