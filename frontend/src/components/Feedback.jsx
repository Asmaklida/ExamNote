import { AlertTriangle, Inbox, Loader2, RefreshCw } from 'lucide-react';

export function LoadingSpinner({ label = 'Chargement…', className = '' }) {
  return (
    <div className={`flex items-center justify-center gap-2 py-10 text-sm text-slate-500 ${className}`} role="status">
      <Loader2 className="h-5 w-5 animate-spin text-indigo-600" />
      {label}
    </div>
  );
}

export function SkeletonLoader({ rows = 5 }) {
  return (
    <div className="space-y-3" aria-hidden="true">
      {Array.from({ length: rows }).map((_, i) => (
        <div key={i} className="h-12 animate-pulse rounded-lg bg-slate-100" style={{ animationDelay: `${i * 60}ms` }} />
      ))}
    </div>
  );
}

export function EmptyState({ title = 'Aucune donnée', description, action }) {
  return (
    <div className="flex flex-col items-center justify-center px-6 py-14 text-center">
      <div className="mb-3 rounded-full bg-slate-100 p-3"><Inbox className="h-6 w-6 text-slate-400" /></div>
      <p className="font-medium text-slate-700">{title}</p>
      {description && <p className="mt-1 max-w-md text-sm text-slate-500">{description}</p>}
      {action && <div className="mt-4">{action}</div>}
    </div>
  );
}

export function ErrorState({ message = 'Impossible de charger les données.', onRetry }) {
  return (
    <div className="flex flex-col items-center justify-center px-6 py-14 text-center">
      <div className="mb-3 rounded-full bg-red-50 p-3"><AlertTriangle className="h-6 w-6 text-red-500" /></div>
      <p className="font-medium text-slate-700">{message}</p>
      {onRetry && (
        <button type="button" onClick={onRetry} className="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
          <RefreshCw className="h-4 w-4" /> Réessayer
        </button>
      )}
    </div>
  );
}
