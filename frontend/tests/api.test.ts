import { describe, expect, it, vi } from 'vitest'
import { ApiClient } from '../src/services/api'

describe('ApiClient', () => {
  it('keeps the native fetch receiver when using the default fetcher', async () => {
    const fetcher = vi.fn(function (this: unknown) {
      if (this !== globalThis) {
        throw new TypeError('Illegal invocation')
      }

      return Promise.resolve({
        ok: true,
        json: async () => ({ code: 0, message: 'ok', data: [] })
      } as Response)
    })
    vi.stubGlobal('fetch', fetcher)
    const client = new ApiClient('/api')

    await expect(client.getCategories()).resolves.toEqual([])
  })

  it('sends the visitor id when liking a photo', async () => {
    const fetcher = vi.fn().mockResolvedValue({
      ok: true,
      json: async () => ({ code: 0, message: 'ok', data: { active: true, count: 4 } })
    })
    const client = new ApiClient('https://api.example.test/api', fetcher)

    await client.likePhoto(7, 'visitor-1')

    expect(fetcher).toHaveBeenCalledWith('https://api.example.test/api/photo/like', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ photo_id: 7, visitor_id: 'visitor-1' })
    })
  })

  it('loads photo detail with query params', async () => {
    const fetcher = vi.fn().mockResolvedValue({
      ok: true,
      json: async () => ({ code: 0, message: 'ok', data: { id: 7 } })
    })
    const client = new ApiClient('https://api.example.test/api', fetcher)

    await client.getPhoto(7, 'visitor-1')

    expect(fetcher).toHaveBeenCalledWith('https://api.example.test/api/photo?id=7&visitor_id=visitor-1', undefined)
  })

  it('loads the photo list with pagination query params', async () => {
    const fetcher = vi.fn().mockResolvedValue({
      ok: true,
      json: async () => ({ code: 0, message: 'ok', data: { list: [], total: 16, page: 2, page_size: 9 } })
    })
    const client = new ApiClient('https://api.example.test/api', fetcher)

    await client.getPhotos({ category_id: 3, keyword: '山', page: 2, page_size: 9, visitor_id: 'visitor-1' })

    expect(fetcher).toHaveBeenCalledWith(
      'https://api.example.test/api/photos?category_id=3&keyword=%E5%B1%B1&page=2&page_size=9&visitor_id=visitor-1',
      undefined
    )
  })

  it('loads the news list with pagination query params', async () => {
    const fetcher = vi.fn().mockResolvedValue({
      ok: true,
      json: async () => ({ code: 0, message: 'ok', data: { list: [], total: 12, page: 2, page_size: 9 } })
    })
    const client = new ApiClient('https://api.example.test/api', fetcher)

    await client.getNewsList({ keyword: '展览', page: 2, page_size: 9 })

    expect(fetcher).toHaveBeenCalledWith(
      'https://api.example.test/api/news?keyword=%E5%B1%95%E8%A7%88&page=2&page_size=9',
      undefined
    )
  })

  it('loads news detail with query params', async () => {
    const fetcher = vi.fn().mockResolvedValue({
      ok: true,
      json: async () => ({ code: 0, message: 'ok', data: { id: 3 } })
    })
    const client = new ApiClient('https://api.example.test/api', fetcher)

    await client.getNewsDetail(3)

    expect(fetcher).toHaveBeenCalledWith('https://api.example.test/api/news/detail?id=3', undefined)
  })

  it('throws the API message when the server returns an error code', async () => {
    const fetcher = vi.fn().mockResolvedValue({
      ok: true,
      json: async () => ({ code: 400, message: '联系方式不能为空', data: [] })
    })
    const client = new ApiClient('/api', fetcher)

    await expect(client.createInquiry({ name: '林', contact: '', message: '合作拍摄' }))
      .rejects.toThrow('联系方式不能为空')
  })
})
