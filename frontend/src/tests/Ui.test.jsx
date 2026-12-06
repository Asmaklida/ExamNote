import { render, screen } from '@testing-library/react';
import { describe, expect, it } from 'vitest';
import { StatCard, StatusBadge } from '../components/Ui';

describe('composants d’interface', () => {
  it('affiche un badge avec le libellé français', () => {
    render(<StatusBadge value="rattrapage" />);
    expect(screen.getByText('Rattrapage')).toBeInTheDocument();
  });

  it('permet de remplacer le libellé du badge', () => {
    render(<StatusBadge value="valide">Note validée</StatusBadge>);
    expect(screen.getByText('Note validée')).toBeInTheDocument();
  });

  it('affiche une carte statistique avec son intitulé', () => {
    render(<StatCard label="Étudiants" value={40} hint="Inscrits en 2026" />);
    expect(screen.getByText('Étudiants')).toBeInTheDocument();
    expect(screen.getByText('40')).toBeInTheDocument();
    expect(screen.getByText('Inscrits en 2026')).toBeInTheDocument();
  });
});
