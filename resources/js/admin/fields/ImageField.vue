<script setup>
import { ref } from 'vue';
import { ImagePlus, LoaderCircle, Trash2, UploadCloud } from '@lucide/vue';
import { api } from '../api';
import { toast } from '../toast';

const model = defineModel({ type: String, default: '' });

const uploading = ref(false);
const dragging = ref(false);
const fileInput = ref(null);

const upload = async (file) => {
    if (!file) return;
    if (!file.type.startsWith('image/')) return toast('Please choose an image file.', 'error');
    if (file.size > 10 * 1024 * 1024) return toast('Image must be smaller than 10 MB.', 'error');

    uploading.value = true;
    try {
        const { url } = await api.upload(file);
        model.value = url;
        toast('Image uploaded');
    } catch (e) {
        toast(e.errors?.file?.[0] ?? e.message, 'error');
    } finally {
        uploading.value = false;
        if (fileInput.value) fileInput.value.value = '';
    }
};

const onDrop = (e) => {
    dragging.value = false;
    upload(e.dataTransfer.files[0]);
};
</script>

<template>
    <div class="image-field">
        <div
            class="drop"
            :class="{ dragging, has: model }"
            @dragover.prevent="dragging = true"
            @dragleave.prevent="dragging = false"
            @drop.prevent="onDrop"
            @click="fileInput?.click()"
        >
            <img v-if="model" :src="model" alt="" />
            <div v-else class="placeholder">
                <UploadCloud :size="26" />
                <strong>Drop an image or click to upload</strong>
                <small>JPG, PNG, WEBP or GIF · up to 10 MB</small>
            </div>

            <div v-if="uploading" class="overlay"><LoaderCircle class="spin" :size="26" /> Uploading…</div>
            <div v-else-if="model" class="overlay hover"><ImagePlus :size="22" /> Replace image</div>
        </div>

        <div class="row">
            <input v-model="model" class="input" type="text" placeholder="…or paste an image URL" />
            <button v-if="model" type="button" class="btn btn-icon btn-danger" title="Remove image" @click="model = ''">
                <Trash2 :size="16" />
            </button>
        </div>

        <input ref="fileInput" type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden @change="upload($event.target.files[0])" />
    </div>
</template>

<style scoped>
.image-field {
    display: grid;
    gap: 8px;
}

.drop {
    position: relative;
    display: grid;
    height: 170px;
    place-items: center;
    overflow: hidden;
    border: 1.5px dashed var(--line-strong);
    border-radius: 16px;
    background:
        repeating-conic-gradient(var(--surface-2) 0 25%, transparent 0 50%) 0 0 / 18px 18px,
        var(--surface-solid);
    cursor: pointer;
    transition:
        border-color 0.2s,
        background-color 0.2s;
}

.drop:hover,
.drop.dragging {
    border-color: var(--accent);
}

.drop.dragging {
    background-color: var(--accent-soft);
}

.drop img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.placeholder {
    display: grid;
    justify-items: center;
    gap: 4px;
    color: var(--muted);
    text-align: center;
}

.placeholder svg {
    margin-bottom: 4px;
    color: var(--accent);
}

.placeholder strong {
    color: var(--text);
    font-size: 0.88rem;
}

.placeholder small {
    font-size: 0.76rem;
}

.overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: rgba(7, 21, 16, 0.65);
    color: #fff;
    font-weight: 700;
    backdrop-filter: blur(3px);
}

.overlay.hover {
    opacity: 0;
    transition: opacity 0.2s;
}

.drop:hover .overlay.hover {
    opacity: 1;
}

.row {
    display: flex;
    gap: 8px;
}
</style>
