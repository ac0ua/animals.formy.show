import { useEffect, useState } from 'react';
import { Award, GitBranch, HeartPulse, PawPrint, RefreshCw, Calendar, ExternalLink } from 'lucide-react';
import { fetchHealth, fetchLinkedShows } from './api/formyShowApi';
import { formyShowWebUrl, managerAppUrl, judgeAppUrl } from './utils/router';

const MODULES = [
  {
    icon: PawPrint,
    title: 'Animal & Herd Registry',
    desc: 'Track tattoos, ear tags, leg bands, breed/variety, registration IDs, and photos.',
  },
  {
    icon: GitBranch,
    title: 'Pedigrees & Lineage',
    desc: 'Build multi-generation sire/dam pedigrees, breeding pairs, and litter/kindling records.',
  },
  {
    icon: HeartPulse,
    title: 'Health & Weight Logs',
    desc: 'Record weights, vaccinations, treatments, and conditioning milestones.',
  },
  {
    icon: Award,
    title: 'Show Entries & Legs',
    desc: 'Link animals directly to shows registered on formy.show and archive placements & legs.',
  },
];

export default function App() {
  const [health, setHealth] = useState(null);
  const [shows, setShows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  async function loadStatus() {
    setLoading(true);
    setError('');
    try {
      const [h, s] = await Promise.all([
        fetchHealth(),
        fetchLinkedShows({ limit: 6 }).catch(() => ({ shows: [] })),
      ]);
      setHealth(h);
      setShows(s.shows || []);
    } catch (err) {
      setError(err.message || 'Could not reach local PHP API.');
    } finally {
      setLoading(false);
    }
  }

  useEffect(() => {
    loadStatus();
  }, []);

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100">
      <header className="border-b border-slate-800 bg-slate-900/70 backdrop-blur">
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-4">
          <div className="flex items-center gap-3">
            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/15 text-amber-400">
              <PawPrint className="h-5 w-5" />
            </div>
            <div>
              <h1 className="text-lg font-semibold tracking-tight">animals.formy.show</h1>
              <p className="text-xs text-slate-400">Exhibitor Animal, Pedigree & Show-Entry Manager</p>
            </div>
          </div>
          <nav className="flex flex-wrap items-center gap-3 text-xs font-medium text-slate-300">
            <a href={formyShowWebUrl()} className="rounded-lg border border-slate-700 px-3 py-1.5 hover:border-amber-400 hover:text-amber-300">
              formy.show Hub
            </a>
            <a href={managerAppUrl()} className="rounded-lg border border-slate-700 px-3 py-1.5 hover:border-amber-400 hover:text-amber-300">
              Show Manager
            </a>
            <a href={judgeAppUrl()} className="rounded-lg border border-slate-700 px-3 py-1.5 hover:border-amber-400 hover:text-amber-300">
              Judge Directory
            </a>
          </nav>
        </div>
      </header>

      <main className="mx-auto max-w-6xl space-y-8 px-6 py-10">
        <section className="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
          <div className="flex flex-wrap items-center justify-between gap-4">
            <div>
              <span className="inline-flex items-center rounded-full bg-amber-500/10 px-3 py-1 text-xs font-medium text-amber-300">
                Connected to formy.show API
              </span>
              <h2 className="mt-3 text-2xl font-bold tracking-tight">Manage Your Show Animals in One Place</h2>
              <p className="mt-1 max-w-2xl text-sm text-slate-400">
                Built for exhibitors to manage animals, pedigrees, health logs, and show entries while pulling live show
                schedules and organizer accounts from <code className="text-amber-300">formy.show</code>.
              </p>
            </div>
            <button
              type="button"
              onClick={loadStatus}
              className="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-400"
            >
              <RefreshCw className={`h-4 w-4 ${loading ? 'animate-spin' : ''}`} />
              Refresh API Status
            </button>
          </div>

          <div className="mt-5 rounded-xl border border-slate-800 bg-slate-950/70 p-4 text-xs text-slate-300">
            {error ? (
              <p className="text-rose-400">{error}</p>
            ) : health ? (
              <div className="flex flex-wrap items-center gap-6">
                <span>
                  Upstream API: <strong className="text-slate-100">{health.formy_show_api_base}</strong>
                </span>
                <span>
                  Status:{' '}
                  <strong className={health.formy_show_connected ? 'text-emerald-400' : 'text-amber-300'}>
                    {health.formy_show_connected ? 'Connected' : 'Standby (start Apache/MySQL for live sync)'}
                  </strong>
                </span>
                {health.formy_show_connected && (
                  <span>
                    Active Shows on formy.show: <strong className="text-slate-100">{health.formy_show_stats?.total_shows ?? 0}</strong>
                  </span>
                )}
              </div>
            ) : (
              <p className="text-slate-400">Checking formy.show connection...</p>
            )}
          </div>
        </section>

        <section className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
          {MODULES.map((m) => {
            const Icon = m.icon;
            return (
              <div key={m.title} className="rounded-2xl border border-slate-800 bg-slate-900/50 p-5">
                <Icon className="h-6 w-6 text-amber-400" />
                <h3 className="mt-3 text-base font-semibold">{m.title}</h3>
                <p className="mt-1 text-sm text-slate-400">{m.desc}</p>
              </div>
            );
          })}
        </section>

        <section className="rounded-2xl border border-slate-800 bg-slate-900/50 p-6">
          <div className="flex items-center justify-between gap-4">
            <div className="flex items-center gap-2">
              <Calendar className="h-5 w-5 text-amber-400" />
              <h3 className="text-lg font-semibold">Live Shows from formy.show</h3>
            </div>
            <a
              href={formyShowWebUrl('#website')}
              className="inline-flex items-center gap-1 text-xs font-medium text-amber-400 hover:underline"
            >
              Browse full directory <ExternalLink className="h-3.5 w-3.5" />
            </a>
          </div>
          {shows.length === 0 ? (
            <p className="mt-4 text-sm text-slate-400">
              No live shows loaded yet. Ensure Apache &amp; MySQL are running with the <code className="text-slate-200">formy_show</code> database.
            </p>
          ) : (
            <div className="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
              {shows.map((s) => (
                <div key={s.id} className="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                  <div className="text-sm font-semibold text-slate-100">{s.show_name}</div>
                  <div className="mt-1 text-xs text-slate-400">
                    {[s.city, s.state].filter(Boolean).join(', ')} {s.date_display_text ? `• ${s.date_display_text}` : ''}
                  </div>
                </div>
              ))}
            </div>
          )}
        </section>
      </main>
    </div>
  );
}
