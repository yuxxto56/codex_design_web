import { beforeEach, describe, expect, it, vi } from 'vitest'
import { usePhotos } from '../src/composables/usePhotos'
import type { PagedResult, Photo } from '../src/types'

const mocks = vi.hoisted(() => ({
  getPhotos: vi.fn(),
  getCategories: vi.fn(),
  likePhoto: vi.fn(),
  favoritePhoto: vi.fn()
}))

vi.mock('../src/services/visitor', () => ({
  getVisitorId: () => 'visitor-test'
}))

vi.mock('../src/services/api', () => ({
  api: {
    getCategories: mocks.getCategories,
    getPhotos: mocks.getPhotos,
    likePhoto: mocks.likePhoto,
    favoritePhoto: mocks.favoritePhoto
  }
}))

function photo(id: number): Photo {
  return {
    id,
    category_id: 1,
    category_name: '城市',
    title: `作品 ${id}`,
    description: '',
    image_url: `/photo-${id}.jpg`,
    location: '',
    shot_at: 0,
    camera: '',
    keywords: '',
    like_count: 0,
    favorite_count: 0
  }
}

function page(list: Photo[], total: number, currentPage: number): PagedResult<Photo> {
  return {
    list,
    total,
    page: currentPage,
    page_size: 9
  }
}

describe('usePhotos', () => {
  beforeEach(() => {
    mocks.getCategories.mockReset()
    mocks.getCategories.mockResolvedValue([])
    mocks.getPhotos.mockReset()
  })

  it('appends the next page when loading more photos', async () => {
    mocks.getPhotos
      .mockResolvedValueOnce(page([photo(1), photo(2)], 4, 1))
      .mockResolvedValueOnce(page([photo(3), photo(4)], 4, 2))

    const store = usePhotos()
    await store.loadPhotos()
    await store.loadMore()

    expect(store.photos.value.map((item) => item.id)).toEqual([1, 2, 3, 4])
    expect(store.total.value).toBe(4)
    expect(mocks.getPhotos).toHaveBeenLastCalledWith(expect.objectContaining({ page: 2, page_size: 9 }))
  })

  it('does not request another page when all photos are loaded', async () => {
    mocks.getPhotos.mockResolvedValueOnce(page([photo(1), photo(2)], 2, 1))

    const store = usePhotos()
    await store.loadPhotos()
    await store.loadMore()

    expect(mocks.getPhotos).toHaveBeenCalledTimes(1)
    expect(store.hasMore.value).toBe(false)
  })

  it('resets to the first page when filters change', async () => {
    mocks.getPhotos
      .mockResolvedValueOnce(page([photo(1), photo(2)], 4, 1))
      .mockResolvedValueOnce(page([photo(3), photo(4)], 4, 2))
      .mockResolvedValueOnce(page([photo(5)], 1, 1))

    const store = usePhotos()
    await store.loadPhotos()
    await store.loadMore()

    store.keyword.value = '空间'
    await store.loadPhotos()

    expect(store.photos.value.map((item) => item.id)).toEqual([5])
    expect(mocks.getPhotos).toHaveBeenLastCalledWith(expect.objectContaining({ keyword: '空间', page: 1 }))
  })
})
