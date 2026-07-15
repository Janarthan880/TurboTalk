<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration devenue redondante : une migration plus ancienne
 * (Version20251005020205, datée d'octobre 2025) ajoute déjà le champ pseudo
 * correctement, avec vérification d'existence. On garde ce fichier vide
 * plutôt que de le supprimer, pour ne pas casser l'historique déjà appliqué
 * sur les bases existantes.
 */
final class Version20260713134437 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Devenue redondante avec Version20251005020205, voir commentaire de la classe.';
    }

    public function up(Schema $schema): void
    {
        // Volontairement vide, voir commentaire de la classe.
    }

    public function down(Schema $schema): void
    {
        // Volontairement vide, voir commentaire de la classe.
    }
}