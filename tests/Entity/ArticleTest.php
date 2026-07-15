<?php

namespace App\Tests\Entity;

use App\Entity\Article;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\File;

class ArticleTest extends TestCase
{
    public function testSettingAnImageFileUpdatesTheUpdatedAtTimestamp(): void
    {
        $article = new Article();
        $this->assertNull($article->getUpdatedAt());

        // On ne peut pas facilement créer un vrai fichier uploadé dans un test
        // unitaire, donc on utilise un fichier réel du disque comme stand-in :
        // seul le fait qu'il soit "non null" compte pour ce test.
        $file = new File(__FILE__);
        $article->setImageFile($file);

        // Vich a besoin que ce champ change pour détecter l'upload (voir le
        // commentaire dans Article::setImageFile) : on vérifie que c'est le cas.
        $this->assertNotNull($article->getUpdatedAt());
        $this->assertSame($file, $article->getImageFile());
    }

    public function testRemovingTheImageFileDoesNotForceANewTimestamp(): void
    {
        $article = new Article();
        $article->setImageFile(null);

        $this->assertNull($article->getUpdatedAt());
    }

    public function testTitleAndContentGettersMatchWhatWasSet(): void
    {
        $article = new Article();
        $article->setTitle('Ma Twingo de 1998');
        $article->setContent('Toujours au top après tout ce temps.');

        $this->assertSame('Ma Twingo de 1998', $article->getTitle());
        $this->assertSame('Toujours au top après tout ce temps.', $article->getContent());
    }
}
