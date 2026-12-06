import { useCallback, useEffect, useRef, useState } from 'react';
import api from '../lib/api';

/** Charge une ressource API et expose un rechargement manuel. */
export function useApi(url, params = null, dependances = []) {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [revision, setRevision] = useState(0);
  const cle = JSON.stringify(params);
  const urlRef = useRef(url);
  urlRef.current = url;

  const reload = useCallback(() => setRevision((n) => n + 1), []);

  useEffect(() => {
    let actif = true;
    if (!url) { setLoading(false); return; }
    setLoading(true);
    setError(null);
    api.get(urlRef.current, { params: params ?? undefined })
      .then((response) => { if (actif) setData(response.data.data); })
      .catch((e) => { if (actif) setError(e.messageApi || 'Erreur de chargement.'); })
      .finally(() => { if (actif) setLoading(false); });
    return () => { actif = false; };
    // La clé JSON des paramètres permet de détecter les changements de filtres.
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [url, cle, revision, ...dependances]);

  return { data, loading, error, reload, setData };
}

/** Version collection : normalise les réponses paginées et plates. */
export function useCollection(url, params = null, dependances = []) {
  const resultat = useApi(url, params, dependances);
  const brut = resultat.data;
  const items = Array.isArray(brut) ? brut : (brut?.data ?? []);
  const meta = Array.isArray(brut) ? null : (brut?.current_page ? brut : null);
  return { ...resultat, items, meta };
}

/** Liste de référence simple (filières, semestres…) pour les formulaires. */
export function useOptions(url) {
  const { items } = useCollection(url);
  return items;
}

export function useDebounced(value, delay = 300) {
  const [debounced, setDebounced] = useState(value);
  useEffect(() => {
    const timer = window.setTimeout(() => setDebounced(value), delay);
    return () => window.clearTimeout(timer);
  }, [value, delay]);
  return debounced;
}
