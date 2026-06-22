<script setup lang="ts">
import { onMounted } from 'vue'
import { useNews } from '../composables/useNews'

const {
  news,
  keyword,
  total,
  loading,
  error,
  hasMore,
  loadNews,
  loadMore
} = useNews()

function formatDate(value: number) {
  if (!value) return '未发布'
  return new Intl.DateTimeFormat('zh-CN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit'
  }).format(new Date(value * 1000))
}

onMounted(() => loadNews())
</script>

<template>
  <section class="page-hero compact">
    <p>Journal</p>
    <h1>新闻资讯</h1>
  </section>

  <section class="toolbar-band news-toolbar">
    <p>记录拍摄计划、项目动态与影像观察。</p>
    <form class="search-box" @submit.prevent="loadNews()">
      <input v-model.trim="keyword" type="search" placeholder="搜索资讯标题、摘要或来源" />
      <button type="submit">搜索</button>
    </form>
  </section>

  <p v-if="error" class="state-text">{{ error }}</p>
  <p v-else-if="loading && news.length === 0" class="state-text">正在加载资讯...</p>

  <section class="news-grid" aria-live="polite">
    <RouterLink v-for="item in news" :key="item.id" :to="`/news/${item.id}`" class="news-card">
      <img :src="item.cover_url" :alt="item.title" />
      <div>
        <p>{{ item.source || '留白影像' }} · {{ formatDate(item.published_at) }}</p>
        <h2>{{ item.title }}</h2>
        <span>{{ item.summary }}</span>
      </div>
    </RouterLink>
  </section>

  <div class="load-more">
    <p v-if="total > 0" class="result-count">
      已显示 {{ news.length }} / {{ total }} 条资讯
    </p>
    <button v-if="hasMore" :disabled="loading" @click="loadMore">
      {{ loading ? '加载中' : '加载更多' }}
    </button>
    <p v-else-if="total > 0" class="all-loaded">已显示全部资讯</p>
  </div>
</template>
