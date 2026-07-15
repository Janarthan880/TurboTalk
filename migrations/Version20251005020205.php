<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251005020205 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout du champ pseudo aux utilisateurs';
    }

    public function up(Schema $schema): void
    {
        // Vérifier si la colonne existe déjà
        $columnExists = $this->connection->fetchOne(
            "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
             WHERE TABLE_SCHEMA = DATABASE() 
             AND TABLE_NAME = 'user' 
             AND COLUMN_NAME = 'pseudo'"
        );
        
        if (!$columnExists) {
            $this->addSql('ALTER TABLE user ADD pseudo VARCHAR(50) DEFAULT NULL');
            $this->addSql('UPDATE user SET pseudo = CONCAT("user_", id) WHERE pseudo IS NULL');
            $this->addSql('ALTER TABLE user MODIFY pseudo VARCHAR(50) NOT NULL');
            
            // Créer l'index unique
            $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D64986CC499D ON user (pseudo)');
        }
    }

    public function down(Schema $schema): void
    {
        // Vérifier si l'index existe avant de le supprimer
        $indexExists = $this->connection->fetchOne(
            "SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
             WHERE TABLE_SCHEMA = DATABASE() 
             AND TABLE_NAME = 'user' 
             AND INDEX_NAME = 'UNIQ_8D93D64986CC499D'"
        );
        
        if ($indexExists) {
            $this->addSql('DROP INDEX UNIQ_8D93D64986CC499D ON user');
        }
        
        $columnExists = $this->connection->fetchOne(
            "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
             WHERE TABLE_SCHEMA = DATABASE() 
             AND TABLE_NAME = 'user' 
             AND COLUMN_NAME = 'pseudo'"
        );
        
        if ($columnExists) {
            $this->addSql('ALTER TABLE user DROP COLUMN pseudo');
        }
    }
}
