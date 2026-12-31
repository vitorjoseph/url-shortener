import { cleanup, fireEvent, render, screen } from '@testing-library/react';
import { afterEach, expect, test, vi } from 'vitest';
import { App } from './App';

afterEach(() => {
  cleanup();
  vi.unstubAllGlobals();
});

function shorten(response: Response) {
  vi.stubGlobal('fetch', vi.fn().mockResolvedValue(response));
  render(<App />);

  fireEvent.change(screen.getByLabelText('Long link'), { target: { value: 'https://example.com' } });
  fireEvent.click(screen.getByRole('button', { name: 'Shorten' }));
}

test('shows the short link', async () => {
  shorten(Response.json({ short_code: 'ftRqZol' }, { status: 201 }));

  const link = await screen.findByRole('link', { name: /ftRqZol$/ });

  expect(link.getAttribute('href')).toBe(`${window.location.origin}/ftRqZol`);
});

test('explains why the link was refused', async () => {
  shorten(Response.json({}, { status: 429 }));

  const alert = await screen.findByRole('alert');

  expect(alert.textContent).toContain('Too many links');
});
