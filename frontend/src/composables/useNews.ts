import { computed, ref } from 'vue'
import { api } from '../services/api'
import type { NewsItem } from '../types'

export function useNews() {
  const news = ref<NewsItem[]>([])
  const keyword = ref('')
  const page = ref(1)
  const pageSize = 9
  const total = ref(0)
  const loading = ref(false)
  const error = ref('')

  const hasMore = computed(() => news.value.length < total.value)

  async function loadNews(reset = true) {
    loading.value = true
    error.value = ''
    if (reset) {
      page.value = 1
      news.value = []
    }

    try {
      const result = await api.getNewsList({
        keyword: keyword.value,
        page: page.value,
        page_size: pageSize
      })
      news.value = reset ? result.list : [...news.value, ...result.list]
      total.value = result.total
    } catch (err) {
      error.value = err instanceof Error ? err.message : '资讯加载失败'
    } finally {
      loading.value = false
    }
  }

  async function loadMore() {
    if (!hasMore.value || loading.value) {
      return
    }
    page.value += 1
    await loadNews(false)
  }

  return {
    news,
    keyword,
    page,
    pageSize,
    total,
    loading,
    error,
    hasMore,
    loadNews,
    loadMore
  }
}
