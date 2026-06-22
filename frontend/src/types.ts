export interface Category {
  id: number
  name: string
  sort: number
  is_enabled: boolean
}

export interface Photo {
  id: number
  category_id: number
  category_name?: string
  title: string
  description: string
  image_url: string
  location: string
  shot_at: number
  camera: string
  keywords: string
  like_count: number
  favorite_count: number
  is_liked?: boolean
  is_favorited?: boolean
}

export interface PagedResult<T> {
  list: T[]
  total: number
  page: number
  page_size: number
}

export interface NewsItem {
  id: number
  title: string
  summary: string
  content: string
  cover_url: string
  source: string
  published_at: number
  sort: number
  status: number
  created_at?: number
  updated_at?: number
}

export interface InquiryPayload {
  name: string
  contact: string
  message: string
}

export interface InteractionResult {
  active: boolean
  count: number
}
