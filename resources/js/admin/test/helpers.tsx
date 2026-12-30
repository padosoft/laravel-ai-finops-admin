import type { ReactElement } from 'react';
import { render } from '@testing-library/react';
import { MemoryRouter } from 'react-router-dom';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { vi } from 'vitest';
import { ToastProvider } from '../components/Toast';

/** Render a component with the app's providers (fresh QueryClient, router, toasts). */
export function renderWithProviders(ui: ReactElement, { route = '/' }: { route?: string } = {}) {
  const queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  return render(
    <QueryClientProvider client={queryClient}>
      <ToastProvider>
        <MemoryRouter initialEntries={[route]}>{ui}</MemoryRouter>
      </ToastProvider>
    </QueryClientProvider>,
  );
}

type MockRoute = unknown | { __status: number; body: unknown };

function isMockEnvelope(value: unknown): value is { __status: number; body: unknown } {
  return typeof value === 'object' && value !== null && '__status' in value && 'body' in value;
}

/**
 * Stub global.fetch with a map of `path → json`. Matches the first key contained
 * in the request URL (longest key first, so specific routes win). Returns the spy.
 * A route may be `{ __status, body }` when the core answers with a non-200 (e.g. 202).
 */
export function mockApi(routes: Record<string, MockRoute>) {
  const keys = Object.keys(routes).sort((a, b) => b.length - a.length);
  const spy = vi.fn(async (input: RequestInfo | URL, _init?: RequestInit) => {
    const url = typeof input === 'string' ? input : input.toString();
    const match = keys.find((path) => url.includes(path));
    const route = match ? routes[match] : null;
    const status = match ? (isMockEnvelope(route) ? route.__status : 200) : 404;
    const body = match ? (isMockEnvelope(route) ? route.body : route) : null;
    return new Response(JSON.stringify(body), {
      status,
      headers: { 'Content-Type': 'application/json' },
    });
  });
  vi.stubGlobal('fetch', spy);
  return spy;
}
