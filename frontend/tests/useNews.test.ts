import { beforeEach, describe, expect, it, vi } from 'vitest'
import { useNews } from '../src/composables/useNews'
import type { NewsItem, PagedResult } from '../src/types'

const mocks = vi.hoisted(() => ({
  getNewsList: vi.fn()
}))

vi.mock('../src/services/api', () => ({
  api: {
    getNewsList: mocks.getNewsList
  }
}))

function news(id: number): NewsItem {
  return {
    id,
    title: `资讯 ${id}`,
    summary: '',
    content: '',
    cover_url: `/news-${id}.jpg`,
    source: '留白影像',
    published_at: 0,
    sort: 100,
    status: 1,
    created_at: 0,
    updated_at: 0
  }
}

function page(list: NewsItem[], total: number, currentPage: number): PagedResult<NewsItem> {
  return {
    list,
    total,
    page: currentPage,
    page_size: 9
  }
}

describe('useNews', () => {
  beforeEach(() => {
    mocks.getNewsList.mockReset()
  })

  it('appends the next page when loading more news', async () => {
    mocks.getNewsList
      .mockResolvedValueOnce(page([news(1), news(2)], 4, 1))
      .mockResolvedValueOnce(page([news(3), news(4)], 4, 2))

    const store = useNews()
    await store.loadNews()
    await store.loadMore()

    expect(store.news.value.map((item) => item.id)).toEqual([1, 2, 3, 4])
    expect(store.total.value).toBe(4)
    expect(mocks.getNewsList).toHaveBeenLastCalledWith(expect.objectContaining({ page: 2, page_size: 9 }))
  })

  it('does not request another page when all news is loaded', async () => {
    mocks.getNewsList.mockResolvedValueOnce(page([news(1), news(2)], 2, 1))

    const store = useNews()
    await store.loadNews()
    await store.loadMore()

    expect(mocks.getNewsList).toHaveBeenCalledTimes(1)
    expect(store.hasMore.value).toBe(false)
  })

  it('resets to the first page when searching', async () => {
    mocks.getNewsList
      .mockResolvedValueOnce(page([news(1), news(2)], 4, 1))
      .mockResolvedValueOnce(page([news(3), news(4)], 4, 2))
      .mockResolvedValueOnce(page([news(5)], 1, 1))

    const store = useNews()
    await store.loadNews()
    await store.loadMore()

    store.keyword.value = '展览'
    await store.loadNews()

    expect(store.news.value.map((item) => item.id)).toEqual([5])
    expect(mocks.getNewsList).toHaveBeenLastCalledWith(expect.objectContaining({ keyword: '展览', page: 1 }))
  })
})
