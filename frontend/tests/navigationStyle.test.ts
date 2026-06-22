import { describe, expect, it } from 'vitest';
// @ts-ignore - the project does not ship Node types; this test only reads a CSS fixture.
import { readFileSync } from 'node:fs';
// @ts-ignore - the project does not ship Node types; this test only resolves a CSS fixture path.
import { resolve } from 'node:path';

declare const process: { cwd(): string };

const css = readFileSync(resolve(process.cwd(), 'src/styles/main.css'), 'utf-8');

function block(selector: string) {
  const match = css.match(new RegExp(`${selector.replace('.', '\\.')}\\s*\\{([\\s\\S]*?)\\}`));
  return match?.[1] ?? '';
}

describe('navigation visual contract', () => {
  it('keeps the header flush to the top as a flat glass bar', () => {
    const header = block('.site-header');

    expect(header).toContain('top: 0');
    expect(header).toContain('width: 100%');
    expect(header).toContain('margin: 0');
    expect(header).toContain('border-radius: 0');
    expect(header).toContain('backdrop-filter');
  });

  it('does not render the nav shell as a capsule surface', () => {
    const nav = block('.nav-shell');

    expect(nav).toContain('background: transparent');
    expect(nav).toContain('box-shadow: none');
    expect(nav).toContain('border-radius: 0');
  });

  it('uses a refined framed logo mark instead of a small dot', () => {
    const app = readFileSync(resolve(process.cwd(), 'src/App.vue'), 'utf-8');
    const brand = block('.brand');
    const logo = block('.brand-logo');

    expect(app).toContain('class="brand-logo"');
    expect(app).toContain('src="/logo-liubai.png"');
    expect(brand).toContain('min-width: 46px');
    expect(logo).toContain('width: 40px');
    expect(logo).toContain('height: 40px');
  });
});
