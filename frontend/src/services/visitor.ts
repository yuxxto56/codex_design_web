const VISITOR_KEY = 'photo_visitor_id'

export interface VisitorStorage {
  getItem(key: string): string | null
  setItem(key: string, value: string): void
}

export function getVisitorId(storage: VisitorStorage = window.localStorage): string {
  const existing = storage.getItem(VISITOR_KEY)
  if (existing) {
    return existing
  }

  const id = `visitor-${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 10)}`
  storage.setItem(VISITOR_KEY, id)
  return id
}
