<script setup lang="ts">
import { onMounted } from 'vue'
import { usePhotos } from '../composables/usePhotos'

const {
  categories,
  photos,
  activeCategory,
  keyword,
  total,
  loading,
  error,
  hasMore,
  loadCategories,
  loadPhotos,
  loadMore,
  toggleLike,
  toggleFavorite
} = usePhotos()

function chooseCategory(id?: number) {
  activeCategory.value = id
  loadPhotos()
}

onMounted(async () => {
  await loadCategories()
  await loadPhotos()
})
</script>

<template>
  <section class="page-hero compact">
    <p>Portfolio</p>
    <h1>作品</h1>
  </section>

  <section class="toolbar-band">
    <div class="category-row">
      <button :class="{ active: activeCategory === undefined }" @click="chooseCategory()">全部</button>
      <button
        v-for="category in categories"
        :key="category.id"
        :class="{ active: activeCategory === category.id }"
        @click="chooseCategory(category.id)"
      >
        {{ category.name }}
      </button>
    </div>
    <form class="search-box" @submit.prevent="loadPhotos()">
      <input v-model.trim="keyword" type="search" placeholder="搜索关键词、地点或器材" />
      <button type="submit">搜索</button>
    </form>
  </section>

  <p v-if="error" class="state-text">{{ error }}</p>
  <p v-else-if="loading && photos.length === 0" class="state-text">正在加载作品...</p>

  <section class="photo-grid" aria-live="polite">
    <article v-for="photo in photos" :key="photo.id" class="photo-card">
      <RouterLink :to="`/photos/${photo.id}`" class="photo-frame">
        <img :src="photo.image_url" :alt="photo.title" />
      </RouterLink>
      <div class="photo-meta">
        <div>
          <p>{{ photo.category_name }}</p>
          <h2>{{ photo.title }}</h2>
        </div>
        <div class="photo-actions">
          <button :class="{ active: photo.is_liked }" @click="toggleLike(photo)">赞 {{ photo.like_count }}</button>
          <button :class="{ active: photo.is_favorited }" @click="toggleFavorite(photo)">藏 {{ photo.favorite_count }}</button>
        </div>
      </div>
    </article>
  </section>

  <div class="load-more">
    <p v-if="total > 0" class="result-count">
      已显示 {{ photos.length }} / {{ total }} 件作品
    </p>
    <button v-if="hasMore" :disabled="loading" @click="loadMore">
      {{ loading ? '加载中' : '加载更多' }}
    </button>
    <p v-else-if="total > 0" class="all-loaded">已显示全部作品</p>
  </div>
</template>
