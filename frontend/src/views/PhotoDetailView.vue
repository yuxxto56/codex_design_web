<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '../services/api'
import { getVisitorId } from '../services/visitor'
import type { Photo } from '../types'

const props = defineProps<{ id: string }>()
const photo = ref<Photo | null>(null)
const error = ref('')
const visitorId = getVisitorId()

function formatShotDate(value?: number) {
  if (!value) return '\u672a\u8bb0\u5f55'
  return new Intl.DateTimeFormat('zh-CN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit'
  }).format(new Date(value * 1000))
}

async function loadPhoto() {
  try {
    photo.value = await api.getPhoto(props.id, visitorId)
  } catch (err) {
    error.value = err instanceof Error ? err.message : '\u4f5c\u54c1\u4e0d\u5b58\u5728'
  }
}

async function toggleLike() {
  if (!photo.value) return
  const result = await api.likePhoto(photo.value.id, visitorId)
  photo.value.is_liked = result.active
  photo.value.like_count = result.count
}

async function toggleFavorite() {
  if (!photo.value) return
  const result = await api.favoritePhoto(photo.value.id, visitorId)
  photo.value.is_favorited = result.active
  photo.value.favorite_count = result.count
}

onMounted(loadPhoto)
</script>

<template>
  <p v-if="error" class="state-text">{{ error }}</p>
  <section v-else-if="photo" class="detail-layout">
    <img :src="photo.image_url" :alt="photo.title" class="detail-image" />
    <aside class="detail-panel">
      <p>{{ photo.category_name }}</p>
      <h1>{{ photo.title }}</h1>
      <p class="detail-description">{{ photo.description }}</p>
      <dl>
        <div><dt>&#x5730;&#x70b9;</dt><dd>{{ photo.location || '\u672a\u8bb0\u5f55' }}</dd></div>
        <div><dt>&#x65e5;&#x671f;</dt><dd>{{ formatShotDate(photo.shot_at) }}</dd></div>
        <div><dt>&#x5668;&#x6750;</dt><dd>{{ photo.camera || '\u672a\u8bb0\u5f55' }}</dd></div>
      </dl>
      <div class="detail-actions">
        <button :class="{ active: photo.is_liked }" @click="toggleLike">&#x8d5e; {{ photo.like_count }}</button>
        <button :class="{ active: photo.is_favorited }" @click="toggleFavorite">&#x6536;&#x85cf; {{ photo.favorite_count }}</button>
      </div>
    </aside>
  </section>
  <p v-else class="state-text">&#x6b63;&#x5728;&#x52a0;&#x8f7d;&#x4f5c;&#x54c1;...</p>
</template>