function getAppBasePath() {
  if (typeof window === 'undefined') {
    return '/';
  }
  const pathname = window.location.pathname || '/';
  if (pathname.toLowerCase().startsWith('/animals.formy.show')) {
    return '/animals.formy.show/';
  }
  return '/';
}

export function appPath(rel = '') {
  const base = getAppBasePath();
  const cleanRel = String(rel || '').replace(/^\.?\//, '');
  if (!cleanRel) return base;
  return `${base}${cleanRel}`;
}

export function apiUrl(endpoint) {
  const clean = String(endpoint || '').replace(/^\.?\//, '').replace(/^api\//, '');
  return appPath(`api/${clean}`);
}

function isLocalhost() {
  if (typeof window === 'undefined') return false;
  const host = (window.location.hostname || '').toLowerCase();
  return host === 'localhost' || host === '127.0.0.1';
}

export function formyShowWebUrl(rel = '') {
  const clean = String(rel || '').replace(/^\/+/, '');
  if (isLocalhost()) {
    return `${window.location.origin}/formy.show/${clean}`;
  }
  return `https://formy.show/${clean}`;
}

export function formyShowApiUrl(endpoint = '') {
  const clean = String(endpoint || '').replace(/^\.?\//, '').replace(/^api\//, '');
  return formyShowWebUrl(`api/${clean}`);
}

export function managerAppUrl(rel = '') {
  const clean = String(rel || '').replace(/^\/+/, '');
  if (isLocalhost()) {
    return `${window.location.origin}/manager.formy.show/${clean}`;
  }
  return `https://manager.formy.show/${clean}`;
}

export function judgeAppUrl(rel = '') {
  const clean = String(rel || '').replace(/^\/+/, '');
  if (isLocalhost()) {
    return `${window.location.origin}/judge.react/${clean}`;
  }
  return `https://judge.formy.show/${clean}`;
}
