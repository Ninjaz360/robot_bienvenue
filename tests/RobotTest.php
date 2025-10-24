<?php
// Utilisation de l'espace de noms défini dans composer.json
namespace Tests; 

use PHPUnit\Framework\TestCase;

// La classe RobotTest n'a pas besoin d'être renommée, mais l'ajout du namespace est crucial
class RobotTest extends TestCase 
{
    public function testMessageIsGenerated()
    {
        // Simule l'exécution de index.php pour capturer la sortie
        ob_start();
        // Assurez-vous que le chemin vers index.php est correct
        include __DIR__ . '/../index.php'; 
        $output = ob_get_clean();

        // Vérifie que le message de bienvenue est présent
        $this->assertStringContainsString("Le robot de bienvenue vous salue", $output);
        // Vérifie que l'heure est affichée (format H:i:s)
        $this->assertMatchesRegularExpression("/\d{2}:\d{2}:\d{2}/", $output);
    }
}