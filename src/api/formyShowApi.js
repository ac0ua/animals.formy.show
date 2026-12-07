import { apiUrl, formyShowApiUrl } from '../utils/router';

async function getJson(url, fallbackMessage, { credentials = 'same-origin', signal } = {}) {
  const res = await fetch(url, { method: 'GET', credentials, signal });
  const data = await res.json().catch(() => ({}));
  if (!res.ok || !data.success) {
    throw new Error(data.message || fallbackMessage || `Request failed (${res.status})`);
  }
  return data;
}

async function postJson(url, payload, fallbackMessage, { credentials = 'same-origin' } = {}) {
  const res = await fetch(url, {
    method: 'POST',
    credentials,
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload ?? {}),
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok || !data.success) {
    throw new Error(data.message || fallbackMessage || `Request failed (${res.status})`);
  }
  return data;
}

// Local animals.formy.show PHP endpoints (server-side proxy to formy.show)
export async function fetchHealth({ signal } = {}) {
  return getJson(apiUrl('health.php'), 'Could not load animals.formy.show health status.', { signal });
}

export async function fetchLinkedShows({ q = '', state = '', species = '', limit = 8 } = {}, { signal } = {}) {
  const sp = new URLSearchParams();
  if (q) sp.set('q', q.trim());
  if (state) sp.set('state', state.trim().toUpperCase());
  if (species) sp.set('species', species.trim());
  if (limit) sp.set('limit', String(limit));
  const qs = sp.toString();
  return getJson(apiUrl(`shows_proxy.php${qs ? `?${qs}` : ''}`), 'Could not load shows from formy.show.', { signal });
}

// Direct formy.show browser API helpers
export async function fetchShows(filters = {}, { signal } = {}) {
  const sp = new URLSearchParams();
  Object.entries(filters).forEach(([k, v]) => {
    if (v !== undefined && v !== null && String(v).trim() !== '') {
      sp.set(k, String(v).trim());
    }
  });
  const qs = sp.toString();
  return getJson(formyShowApiUrl(`shows.php${qs ? `?${qs}` : ''}`), 'Could not load shows.', {
    credentials: 'include',
    signal,
  });
}

export async function fetchShowDetail(slugOrId, { signal } = {}) {
  const raw = String(slugOrId || '').trim();
  const qs = /^\d+$/.test(raw) ? `id=${encodeURIComponent(raw)}` : `slug=${encodeURIComponent(raw)}`;
  return getJson(formyShowApiUrl(`shows.php?${qs}`), 'Show not found.', { credentials: 'include', signal });
}

export async function fetchTours(filters = {}, { signal } = {}) {
  const sp = new URLSearchParams();
  Object.entries(filters).forEach(([k, v]) => {
    if (v !== undefined && v !== null && String(v).trim() !== '') {
      sp.set(k, String(v).trim());
    }
  });
  const qs = sp.toString();
  return getJson(formyShowApiUrl(`tours.php${qs ? `?${qs}` : ''}`), 'Could not load tours.', {
    credentials: 'include',
    signal,
  });
}

export async function fetchCurrentAccount({ includeTours = false, signal } = {}) {
  const sp = new URLSearchParams({ action: 'me' });
  if (includeTours) sp.set('include_tours', '1');
  const res = await fetch(formyShowApiUrl(`auth.php?${sp.toString()}`), {
    method: 'GET',
    credentials: 'include',
    signal,
  });
  const json = await res.json().catch(() => ({}));
  if (!res.ok || !json.success) {
    return { account: null, tours: [] };
  }
  return json.data || { account: null, tours: [] };
}

export async function loginFormyAccount({ email, password }) {
  return postJson(
    formyShowApiUrl('auth.php'),
    { action: 'login', email, password },
    'Invalid email or password.',
    { credentials: 'include' }
  );
}

export async function registerFormyAccount({ name, email, password, phone = '' }) {
  return postJson(
    formyShowApiUrl('auth.php'),
    { action: 'register', name, email, password, phone },
    'Could not create account.',
    { credentials: 'include' }
  );
}

export async function logoutFormyAccount() {
  return postJson(formyShowApiUrl('auth.php'), { action: 'logout' }, 'Could not sign out.', {
    credentials: 'include',
  });
}
