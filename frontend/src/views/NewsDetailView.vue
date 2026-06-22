<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '../services/api'
import type { NewsItem } from '../types'

const props = defineProps<{ id: string }>()
const news = ref<NewsItem | null>(null)
const error = ref('')

function formatDate(value?: number) {
  if (!value) return '未发布'
  return new Intl.DateTimeFormat('zh-CN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit'
  }).format(new Date(value * 1000))
}

async function loadNewsDetail() {
  try {
    news.value = await api.getNewsDetail(props.id)
  } catch (err) {
    error.value = err instanceof Error ? err.message : '资讯不存在'
  }
}

onMounted(loadNewsDetail)
</script>

<template>
  <p v-if="error" class="state-text">{{ error }}</p>
  <article v-else-if="news" class="news-detail">
    <img :src="news.cover_url" :alt="news.title" />
    <div class="news-detail-copy">
      <p>{{ news.source || '留白影像' }} · {{ formatDate(news.published_at) }}</p>
      <h1>{{ news.title }}</h1>
      <strong>{{ news.summary }}</strong>
      <div class="news-content">
        <p v-for="paragraph in news.content.split('\n').filter(Boolean)" :key="paragraph">
          {{ paragraph }}
        </p>
      </div>
    </div>
  </article>
  <p v-else class="state-text">正在加载资讯...</p>
</template>
