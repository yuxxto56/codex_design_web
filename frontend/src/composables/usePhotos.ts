import { computed, ref } from 'vue'
import { api } from '../services/api'
import { getVisitorId } from '../services/visitor'
import type { Category, Photo } from '../types'

export function usePhotos() {
  const categories = ref<Category[]>([])
  const photos = ref<Photo[]>([])
  const activeCategory = ref<number | undefined>()
  const keyword = ref('')
  const page = ref(1)
  const pageSize = 9
  const total = ref(0)
  const loading = ref(false)
  const error = ref('')
  const visitorId = getVisitorId()

  const hasMore = computed(() => photos.value.length < total.value)

  async function loadCategories() {
    categories.value = await api.getCategories()
  }

  async function loadPhotos(reset = true) {
    loading.value = true
    error.value = ''
    if (reset) {
      page.value = 1
      photos.value = []
    }
    try {
      const result = await api.getPhotos({
        category_id: activeCategory.value,
        keyword: keyword.value,
        page: page.value,
        page_size: pageSize,
        visitor_id: visitorId
      })
      photos.value = reset ? result.list : [...photos.value, ...result.list]
      total.value = result.total
    } catch (err) {
      error.value = err instanceof Error ? err.message : '作品加载失败'
    } finally {
      loading.value = false
    }
  }

  async function loadMore() {
    if (!hasMore.value || loading.value) {
      return
    }
    page.value += 1
    await loadPhotos(false)
  }

  async function toggleLike(photo: Photo) {
    const result = await api.likePhoto(photo.id, visitorId)
    photo.is_liked = result.active
    photo.like_count = result.count
  }

  async function toggleFavorite(photo: Photo) {
    const result = await api.favoritePhoto(photo.id, visitorId)
    photo.is_favorited = result.active
    photo.favorite_count = result.count
  }

  return {
    categories,
    photos,
    activeCategory,
    keyword,
    page,
    pageSize,
    total,
    loading,
    error,
    hasMore,
    loadCategories,
    loadPhotos,
    loadMore,
    toggleLike,
    toggleFavorite
  }
}
