import { beforeEach, describe, expect, it, vi } from 'vitest';
import api, { downloadFile, getToken, setToken } from '../lib/api';

describe('client API', () => {
  beforeEach(() => {
    localStorage.clear();
  });

  it('enregistre, lit et supprime le token Sanctum', () => {
    expect(getToken()).toBeNull();
    setToken('jeton-de-test');
    expect(getToken()).toBe('jeton-de-test');
    setToken(null);
    expect(getToken()).toBeNull();
  });

  it('télécharge un fichier avec le bon nom', async () => {
    const get = vi.spyOn(api, 'get').mockResolvedValue({ data: new Blob(['contenu']) });
    // jsdom n'implémente pas ces API de navigateur : on les simule.
    const creer = vi.fn(() => 'blob:exemple');
    const revoquer = vi.fn();
    Object.defineProperty(window.URL, 'createObjectURL', { configurable: true, value: creer });
    Object.defineProperty(window.URL, 'revokeObjectURL', { configurable: true, value: revoquer });
    const clic = vi.spyOn(HTMLAnchorElement.prototype, 'click').mockImplementation(() => {});

    await downloadFile('/exports/releve/1?format=pdf', 'releve.pdf');

    expect(get).toHaveBeenCalledWith('/exports/releve/1?format=pdf', { responseType: 'blob' });
    expect(creer).toHaveBeenCalled();
    expect(clic).toHaveBeenCalled();
    expect(revoquer).toHaveBeenCalledWith('blob:exemple');

    get.mockRestore();
    clic.mockRestore();
  });
});
