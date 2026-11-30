<script setup>
import { ref } from 'vue';
import { ImagePlus, LoaderCircle, Trash2, UploadCloud } from '@lucide/vue';
import { api } from '../api';
import { toast } from '../toast';

const model = defineModel({ type: String, default: '' });

const uploading = ref(false);
const dragging = ref(false);
const fileInput = ref(null);

// Shrink big images in the browser (max 1920px wide, WebP/JPEG) so uploads stay
// small and fit serverless request limits. GIFs are uploaded untouched.
const MAX_BYTES = 4 * 1024 * 1024;
const MAX_WIDTH = 1920;
const MAX_AREA = 16_000_000; // Safari canvas limit

const compress = async (file) => {
    if (file.type === 'image/gif' || (file.size < 1.5 * 1024 * 1024 && file.type !== 'image/png')) return file;

    const bitmap = await createImageBitmap(file);
    let scale = Math.min(1, MAX_WIDTH / bitmap.width);
    scale = Math.min(scale, Math.sqrt(MAX_AREA / (bitmap.width * bitmap.height)));
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(bitmap.width * scale);
    canvas.height = Math.round(bitmap.height * scale);
    canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
    bitmap.close?.();

    const encode = (type, quality) => new Promise((resolve) => canvas.toBlob(resolve, type, quality));
    let blob = await encode('image/webp', 0.86);
    if (!blob || blob.type !== 'image/webp') blob = await encode('image/jpeg', 0.86);
    if (blob && blob.size > MAX_BYTES) blob = await encode(blob.type, 0.7);
    if (!blob || blob.size >= file.size) return file;

    const ext = blob.type === 'image/webp' ? 'webp' : 'jpg';
    return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.' + ext, { type: blob.type });
};

const upload = async (picked) => {
    if (!picked) return;
    if (!picked.type.startsWith('image/')) return toast('Please choose an image file.', 'error');

    uploading.value = true;
    try {
        const file = await compress(picked).catch(() => picked);
        if (file.size > MAX_BYTES) {
            toast('Image is still larger than 4 MB after compression. Please use a smaller image.', 'error', 6000);
            return;
        }
        const { url } = await api.upload(file);
        model.value = url;
        toast(file !== picked ? `Image optimised (${(picked.size / 1048576).toFixed(1)} → ${(file.size / 1048576).toFixed(1)} MB) and uploaded` : 'Image uploaded');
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
                <small>JPG, PNG, WEBP or GIF · large images are optimised automatically</small>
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
