import { renderHook, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import api from '../lib/api';
import { useCollection } from '../hooks/useApi';

vi.mock('../lib/api', () => ({ default: { get: vi.fn() } }));

describe('useCollection', () => {
  it('normalise une réponse paginée', async () => {
    api.get.mockResolvedValue({
      data: {
        data: {
          data: [{ id: 1, libelle: 'Informatique' }],
          current_page: 1,
          last_page: 3,
          per_page: 15,
          total: 42,
        },
      },
    });

    const { result } = renderHook(() => useCollection('/filieres', { page: 1 }));

    await waitFor(() => expect(result.current.loading).toBe(false));
    expect(api.get).toHaveBeenCalledWith('/filieres', { params: { page: 1 } });
    expect(result.current.items).toHaveLength(1);
    expect(result.current.meta.total).toBe(42);
  });

  it('accepte une réponse sous forme de tableau simple', async () => {
    api.get.mockResolvedValue({ data: { data: [{ id: 7 }, { id: 8 }] } });

    const { result } = renderHook(() => useCollection('/mes-modules'));

    await waitFor(() => expect(result.current.loading).toBe(false));
    expect(result.current.items).toHaveLength(2);
    expect(result.current.meta).toBeNull();
  });

  it('expose le message d’erreur de l’API', async () => {
    api.get.mockRejectedValue({ messageApi: 'Accès refusé.' });

    const { result } = renderHook(() => useCollection('/utilisateurs'));

    await waitFor(() => expect(result.current.loading).toBe(false));
    expect(result.current.error).toBe('Accès refusé.');
    expect(result.current.items).toEqual([]);
  });
});
