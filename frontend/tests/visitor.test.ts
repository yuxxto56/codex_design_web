import { describe, expect, it } from 'vitest'
import { getVisitorId } from '../src/services/visitor'

describe('getVisitorId', () => {
  it('reuses an existing visitor id from storage', () => {
    const storage = new Map<string, string>([['photo_visitor_id', 'visitor-existing']])

    const id = getVisitorId({
      getItem: (key) => storage.get(key) ?? null,
      setItem: (key, value) => storage.set(key, value)
    })

    expect(id).toBe('visitor-existing')
  })

  it('creates and stores a visitor id when none exists', () => {
    const storage = new Map<string, string>()

    const id = getVisitorId({
      getItem: (key) => storage.get(key) ?? null,
      setItem: (key, value) => storage.set(key, value)
    })

    expect(id).toMatch(/^visitor-/)
    expect(storage.get('photo_visitor_id')).toBe(id)
  })
})
