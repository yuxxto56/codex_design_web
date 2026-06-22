import type { Category, InquiryPayload, InteractionResult, NewsItem, PagedResult, Photo } from '../types'

interface ApiEnvelope<T> {
  code: number
  message: string
  data: T
}

type Fetcher = typeof fetch

export class ApiClient {
  private readonly baseUrl: string
  private readonly fetcher: Fetcher

  constructor(
    baseUrl = import.meta.env.VITE_API_BASE_URL || '/api',
    fetcher?: Fetcher
  ) {
    this.baseUrl = baseUrl
    this.fetcher = fetcher ?? ((input, init) => globalThis.fetch(input, init))
  }

  async getCategories(): Promise<Category[]> {
    return this.request<Category[]>('/categories')
  }

  async getPhotos(params: { category_id?: number; keyword?: string; page?: number; page_size?: number; visitor_id?: string }) {
    const query = this.buildQuery(params)
    return this.request<PagedResult<Photo>>(`/photos?${query.toString()}`)
  }

  async getPhoto(id: number | string, visitorId?: string): Promise<Photo> {
    const query = new URLSearchParams()
    query.set('id', String(id))
    if (visitorId) {
      query.set('visitor_id', visitorId)
    }
    return this.request<Photo>(`/photo?${query.toString()}`)
  }

  async getNewsList(params: { keyword?: string; page?: number; page_size?: number }) {
    const query = this.buildQuery(params)
    return this.request<PagedResult<NewsItem>>(`/news?${query.toString()}`)
  }

  async getNewsDetail(id: number | string): Promise<NewsItem> {
    const query = new URLSearchParams()
    query.set('id', String(id))
    return this.request<NewsItem>(`/news/detail?${query.toString()}`)
  }

  async likePhoto(id: number, visitorId: string): Promise<InteractionResult> {
    return this.interact(id, 'like', visitorId)
  }

  async favoritePhoto(id: number, visitorId: string): Promise<InteractionResult> {
    return this.interact(id, 'favorite', visitorId)
  }

  async createInquiry(payload: InquiryPayload): Promise<{ id: number }> {
    return this.request<{ id: number }>('/inquiries', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
  }

  private buildQuery(params: Record<string, unknown>): URLSearchParams {
    const query = new URLSearchParams()
    Object.entries(params).forEach(([key, value]) => {
      if (value !== undefined && value !== null && value !== '') {
        query.set(key, String(value))
      }
    })
    return query
  }

  private async interact(id: number, type: 'like' | 'favorite', visitorId: string): Promise<InteractionResult> {
    return this.request<InteractionResult>(`/photo/${type}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ photo_id: id, visitor_id: visitorId })
    })
  }

  private async request<T>(path: string, init?: RequestInit): Promise<T> {
    const response = await this.fetcher(`${this.baseUrl}${path}`, init)
    if (!response.ok) {
      throw new Error(`请求失败：${response.status}`)
    }
    const envelope = (await response.json()) as ApiEnvelope<T>
    if (envelope.code !== 0) {
      throw new Error(envelope.message || '请求失败')
    }
    return envelope.data
  }
}

export const api = new ApiClient()
