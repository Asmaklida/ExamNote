import { useState } from 'react';
import {
  ArrowRight, BookOpen, ClipboardCheck, Eye, EyeOff,
  GraduationCap, LockKeyhole, ShieldCheck, User,
} from 'lucide-react';
import { useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useToast } from '../context/ToastContext';

/**
 * Les quatre rôles de la barre de sélection.
 * L'identifiant prérempli reste l'e-mail du compte de démonstration : l'API
 * existante (`POST /api/login`) attend en effet `email` et `password`.
 */
const ROLES = [
  {
    cle: 'admin',
    titre: 'Admin',
    icone: ShieldCheck,
    identifiant: 'Admin Username',
    placeholder: 'Enter admin username',
    email: 'admin@example.com',
  },
  {
    cle: 'enseignant',
    titre: 'Enseignant',
    icone: BookOpen,
    identifiant: 'Enseignant Username',
    placeholder: 'Enter teacher username',
    email: 'enseignant@example.com',
  },
  {
    cle: 'jury',
    titre: 'Jury',
    icone: ClipboardCheck,
    identifiant: 'Jury Username',
    placeholder: 'Enter jury username',
    email: 'jury@example.com',
  },
  {
    cle: 'etudiant',
    titre: 'Étudiant',
    icone: User,
    identifiant: 'Student ID',
    placeholder: 'Enter student ID',
    email: 'etudiant@example.com',
  },
];

export default function Login() {
  const { login } = useAuth();
  const toast = useToast();
  const navigate = useNavigate();
  const location = useLocation();
  // Le premier rôle est actif : le formulaire est immédiatement utilisable.
  const [roleActif, setRoleActif] = useState(ROLES[0].cle);
  const [identifiant, setIdentifiant] = useState(ROLES[0].email);
  const [password, setPassword] = useState('Demo@1234');
  const [visible, setVisible] = useState(false);
  const [erreurs, setErreurs] = useState({});
  const [envoi, setEnvoi] = useState(false);

  const roleChoisi = ROLES.find((role) => role.cle === roleActif) ?? ROLES[0];

  /** Change de rôle : active l'onglet et préremplit l'identifiant de démonstration. */
  const choisirRole = (role) => {
    setRoleActif(role.cle);
    setIdentifiant(role.email);
    setErreurs({});
  };

  const soumettre = async (event) => {
    event.preventDefault();
    setErreurs({});
    setEnvoi(true);
    try {
      // Le rôle sélectionné est transmis au mécanisme d'authentification existant.
      const resultat = await login(identifiant.trim(), password, roleActif);
      toast.success(`Bienvenue ${resultat.user.prenom} !`);
      navigate(location.state?.from || resultat.redirect, { replace: true });
    } catch (error) {
      setErreurs(error.errorsApi || { email: error.messageApi });
      toast.error(error.messageApi || 'Connexion impossible.');
    } finally {
      setEnvoi(false);
    }
  };

  return (
    <div className="grid min-h-screen bg-white lg:grid-cols-2">
      {/* Partie gauche : fond bleu clair, icône et grand titre. */}
      <div className="relative hidden flex-col justify-center overflow-hidden bg-gradient-to-br from-[#E8EEFF] via-[#EEF3FF] to-[#DCE7FF] px-14 py-16 lg:flex">
        <div className="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/60 blur-3xl" />
        <div className="pointer-events-none absolute -bottom-28 -left-24 h-96 w-96 rounded-full bg-[#2563EB]/10 blur-3xl" />

        <div className="relative max-w-lg">
          <div className="mb-10 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2563EB] text-white shadow-lg shadow-blue-500/20">
            <GraduationCap className="h-8 w-8" strokeWidth={1.8} />
          </div>
          <h1 className="text-4xl font-bold leading-[1.15] tracking-tight text-slate-900 xl:text-5xl">
            Exam &amp; Grade Management
          </h1>
          <p className="mt-6 text-base leading-relaxed text-slate-600">
            A modern and intelligent examination and grade management system designed to simplify academic administration, manage examinations, evaluate student performance, and provide secure access for administrators, teachers, jury members, and students.
          </p>
        </div>
      </div>

      {/* Partie droite : titre, barre de rôles et formulaire. */}
      <div className="flex items-center justify-center bg-white px-5 py-10 sm:px-10">
        <div className="w-full max-w-md">
          {/* En-tête compact sur mobile (la grande illustration reste sur desktop). */}
          <div className="mb-8 flex items-center gap-2.5 lg:hidden">
            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2563EB] text-white"><GraduationCap className="h-5 w-5" /></div>
            <span className="text-lg font-bold text-slate-900">Exam &amp; Grade Management</span>
          </div>

          <h2 className="text-3xl font-bold tracking-tight text-slate-900">Welcome Back</h2>
          <p className="mt-2 text-sm text-slate-500">Securely sign in to your dashboard.</p>

          {/* Barre horizontale des quatre rôles. */}
          <div className="mt-8 grid grid-cols-4 gap-2" role="group" aria-label="Select your role">
            {ROLES.map((role) => {
              const Icone = role.icone;
              const actif = role.cle === roleActif;
              return (
                <button
                  key={role.cle}
                  type="button"
                  aria-pressed={actif}
                  onClick={() => choisirRole(role)}
                  className={`flex min-w-0 flex-col items-center gap-1.5 rounded-xl px-1.5 py-3 text-xs font-medium transition ${
                    actif
                      ? 'bg-[#2563EB] text-white shadow-sm shadow-blue-500/25'
                      : 'bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-700'
                  }`}
                >
                  <Icone className="h-4 w-4 shrink-0" strokeWidth={2} />
                  <span className="truncate">{role.titre}</span>
                </button>
              );
            })}
          </div>

          <form onSubmit={soumettre} className="mt-7 space-y-5" noValidate>
            <div>
              <label htmlFor="identifiant" className="mb-1.5 block text-sm font-medium text-slate-700">
                {roleChoisi.identifiant}
              </label>
              <div className="relative">
                <User className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input
                  id="identifiant" type="text" autoComplete="username" required
                  value={identifiant} onChange={(e) => setIdentifiant(e.target.value)}
                  placeholder={roleChoisi.placeholder}
                  className={`w-full rounded-xl border bg-white py-3 pl-11 pr-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-2 ${
                    erreurs.email ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-slate-200 shadow-sm focus:border-[#2563EB] focus:ring-blue-100'
                  }`}
                />
              </div>
              {erreurs.email && <p className="mt-1 text-xs text-red-600">{erreurs.email}</p>}
            </div>

            <div>
              <label htmlFor="password" className="mb-1.5 block text-sm font-medium text-slate-700">Mot de passe</label>
              <div className="relative">
                <LockKeyhole className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input
                  id="password" type={visible ? 'text' : 'password'} autoComplete="current-password" required
                  value={password} onChange={(e) => setPassword(e.target.value)}
                  placeholder="••••••••••••"
                  className={`w-full rounded-xl border bg-white py-3 pl-11 pr-11 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-2 ${
                    erreurs.password ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-slate-200 shadow-sm focus:border-[#2563EB] focus:ring-blue-100'
                  }`}
                />
                <button
                  type="button" onClick={() => setVisible(!visible)}
                  aria-label={visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'}
                  className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-600"
                >
                  {visible ? <EyeOff className="h-4 w-4" /> : <Eye className="h-4 w-4" />}
                </button>
              </div>
              {erreurs.password && <p className="mt-1 text-xs text-red-600">{erreurs.password}</p>}
            </div>

            <button
              type="submit" disabled={envoi}
              className="flex w-full items-center justify-center gap-2 rounded-xl bg-[#2563EB] px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-500/20 transition hover:bg-[#1D4ED8] disabled:opacity-60"
            >
              {envoi ? 'Signing in…' : 'Sign In'} <ArrowRight className="h-4 w-4" />
            </button>
          </form>

          <div className="mt-5 flex items-center justify-between text-xs">
            <button
              type="button"
              onClick={() => toast.info('Contactez l’administrateur pour réinitialiser votre mot de passe.')}
              className="font-medium text-[#2563EB] hover:text-[#1D4ED8] hover:underline"
            >
              Forgot Password?
            </button>
            <button
              type="button"
              onClick={() => toast.info('Les comptes sont créés par l’administrateur : aucune inscription publique.')}
              className="text-slate-400 hover:text-slate-600 hover:underline"
            >
              Create account
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
