import { ArrowLeft, LockKeyhole, SearchX } from 'lucide-react';
import { Link } from 'react-router-dom';

function Cadre({ code, titre, description, icon: Icon, lien = '/', libelleLien = 'Retour à l’accueil' }) {
  return (
    <div className="flex min-h-[70vh] flex-col items-center justify-center text-center">
      <p className="text-7xl font-bold tracking-tight text-indigo-100">{code}</p>
      <div className="-mt-6 rounded-full border border-slate-200 bg-white p-4 shadow-card"><Icon className="h-8 w-8 text-indigo-600" /></div>
      <h1 className="mt-6 text-2xl font-semibold text-slate-900">{titre}</h1>
      <p className="mt-2 max-w-md text-sm text-slate-500">{description}</p>
      <Link to={lien} className="mt-6 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
        <ArrowLeft className="h-4 w-4" /> {libelleLien}
      </Link>
    </div>
  );
}

export const Forbidden = () => (
  <Cadre code="403" titre="Accès refusé" description="Votre rôle ne vous autorise pas à consulter cette page. Contactez l’administrateur si vous pensez qu’il s’agit d’une erreur."
    icon={LockKeyhole} libelleLien="Retour au tableau de bord" />
);

export const NotFound = () => (
  <Cadre code="404" titre="Page introuvable" description="La page demandée n’existe pas ou a été déplacée. Vérifiez l’adresse ou revenez au tableau de bord."
    icon={SearchX} libelleLien="Retour au tableau de bord" />
);
