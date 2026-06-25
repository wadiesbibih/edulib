<?php
/**
 * Generate the PFE report for EduLib in Word (.docx) format.
 * Follows the norms specified in the Normes document.
 */

require_once __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Language;

// ─── Helper functions ───────────────────────────────────────────────────────

function addTitle1($section, $text, $phpWord) {
    $section->addTextBreak(1);
    $style = 'Title1Style';
    $phpWord->addTitleStyle(1, [
        'name' => 'Times New Roman',
        'size' => 18,
        'bold' => true,
        'color' => '000000',
    ], [
        'spaceBefore' => 240,
        'spaceAfter' => 120,
        'indentation' => ['firstLine' => 0],
        'alignment' => Jc::LEFT,
        'lineHeight' => 1.5,
    ]);
    $section->addTitle($text, 1);
    $section->addTextBreak(0.5);
}

function addTitle2($section, $text, $phpWord) {
    $phpWord->addTitleStyle(2, [
        'name' => 'Times New Roman',
        'size' => 16,
        'bold' => true,
        'color' => '000000',
    ], [
        'spaceBefore' => 240,
        'spaceAfter' => 120,
        'indentation' => ['firstLine' => 0],
        'alignment' => Jc::LEFT,
        'lineHeight' => 1.5,
    ]);
    $section->addTitle($text, 2);
}

function addTitle3($section, $text, $phpWord) {
    $phpWord->addTitleStyle(3, [
        'name' => 'Times New Roman',
        'size' => 14,
        'bold' => true,
        'color' => '000000',
    ], [
        'spaceBefore' => 200,
        'spaceAfter' => 100,
        'indentation' => ['firstLine' => 0],
        'alignment' => Jc::LEFT,
        'lineHeight' => 1.5,
    ]);
    $section->addTitle($text, 3);
}

function addTitle4($section, $text, $phpWord) {
    $phpWord->addTitleStyle(4, [
        'name' => 'Times New Roman',
        'size' => 12,
        'bold' => true,
        'color' => '000000',
    ], [
        'spaceBefore' => 160,
        'spaceAfter' => 80,
        'indentation' => ['firstLine' => 0],
        'alignment' => Jc::LEFT,
        'lineHeight' => 1.5,
    ]);
    $section->addTitle($text, 4);
}

function addTitle5($section, $text, $phpWord) {
    $phpWord->addTitleStyle(5, [
        'name' => 'Times New Roman',
        'size' => 12,
        'italic' => true,
        'bold' => false,
        'color' => '000000',
    ], [
        'spaceBefore' => 120,
        'spaceAfter' => 60,
        'indentation' => ['firstLine' => 0],
        'alignment' => Jc::LEFT,
        'lineHeight' => 1.5,
    ]);
    $section->addTitle($text, 5);
}

function addBodyText($section, $text, $indent = true) {
    $section->addText(
        $text,
        ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
        [
            'alignment' => Jc::BOTH,
            'lineHeight' => 1.5,
            'spaceAfter' => 120,
            'spaceBefore' => 0,
            'indentation' => $indent ? ['firstLine' => Converter::cmToTwip(1)] : ['firstLine' => 0],
        ]
    );
}

function addCenteredText($section, $text, $size = 12, $bold = false, $italic = false) {
    $section->addText(
        $text,
        ['name' => 'Times New Roman', 'size' => $size, 'bold' => $bold, 'italic' => $italic, 'color' => '000000'],
        [
            'alignment' => Jc::CENTER,
            'lineHeight' => 1.5,
            'spaceAfter' => 60,
        ]
    );
}

function addBulletText($section, $text) {
    $section->addListItem(
        $text,
        0,
        ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
        [
            'alignment' => Jc::BOTH,
            'lineHeight' => 1.5,
            'spaceAfter' => 60,
            'indentation' => ['firstLine' => 0],
        ]
    );
}

function addLegend($section, $text) {
    $section->addText(
        $text,
        ['name' => 'Times New Roman', 'size' => 10, 'italic' => true, 'color' => '000000'],
        [
            'alignment' => Jc::CENTER,
            'lineHeight' => 1.0,
            'spaceAfter' => 120,
            'spaceBefore' => 0,
        ]
    );
}

// ─── Initialize PhpWord ─────────────────────────────────────────────────────

$phpWord = new PhpWord();
$phpWord->getSettings()->setThemeFontLang(new Language(Language::FR_FR));

// Default font
$phpWord->setDefaultFontName('Times New Roman');
$phpWord->setDefaultFontSize(12);

// ─── Cover Page Section ────────────────────────────────────────────────────

$coverSection = $phpWord->addSection([
    'marginTop'    => Converter::cmToTwip(2.5),
    'marginBottom' => Converter::cmToTwip(2.5),
    'marginLeft'   => Converter::cmToTwip(2.5),
    'marginRight'  => Converter::cmToTwip(2.5),
    'pageNumberingStart' => 0,
]);

// No page number on cover
$coverSection->getStyle()->setPageNumberingStart(0);

$coverSection->addTextBreak(4);
addCenteredText($coverSection, 'République Algérienne Démocratique et Populaire', 14, true);
addCenteredText($coverSection, 'Ministère de l\'Enseignement Supérieur et de la Recherche Scientifique', 12, false);
addCenteredText($coverSection, 'Université X - Faculté des Sciences', 12, false);
$coverSection->addTextBreak(2);

$coverSection->addText(
    'Mémoire de Fin d\'Études',
    ['name' => 'Times New Roman', 'size' => 20, 'bold' => true, 'color' => '000000'],
    ['alignment' => Jc::CENTER, 'lineHeight' => 1.5, 'spaceAfter' => 60]
);
$coverSection->addText(
    'En vue de l\'obtention du diplôme de Master en',
    ['name' => 'Times New Roman', 'size' => 14, 'italic' => true, 'color' => '000000'],
    ['alignment' => Jc::CENTER, 'lineHeight' => 1.5]
);
addCenteredText($coverSection, 'Informatique', 14, true);
addCenteredText($coverSection, 'Option : Génie Logiciel', 13, true);

$coverSection->addTextBreak(2);
$coverSection->addText(
    'Thème',
    ['name' => 'Times New Roman', 'size' => 14, 'bold' => true, 'color' => '000000'],
    ['alignment' => Jc::CENTER, 'lineHeight' => 1.5]
);
$coverSection->addTextBreak(1);
$coverSection->addText(
    'Conception et développement d\'une plateforme mobile de',
    ['name' => 'Times New Roman', 'size' => 18, 'bold' => true, 'color' => '000033'],
    ['alignment' => Jc::CENTER, 'lineHeight' => 1.5, 'spaceAfter' => 0]
);
$coverSection->addText(
    'bibliothèque pédagogique numérique : « EduLib »',
    ['name' => 'Times New Roman', 'size' => 18, 'bold' => true, 'color' => '000033'],
    ['alignment' => Jc::CENTER, 'lineHeight' => 1.5, 'spaceAfter' => 200]
);

$coverSection->addTextBreak(2);

// Table for student info
$table = $coverSection->addTable([
    'alignment' => Jc::CENTER,
    'borderSize' => 0,
    'cellMargin' => 80,
]);
$table->addRow();
$table->addCell(6000)->addText(
    'Présenté par :',
    ['name' => 'Times New Roman', 'size' => 12, 'bold' => true, 'color' => '000000'],
    ['alignment' => Jc::LEFT, 'lineHeight' => 1.5]
);

$table->addRow();
$table->addCell(6000)->addText(
    '•  M. [Nom Prénom]',
    ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
    ['alignment' => Jc::LEFT, 'lineHeight' => 1.5]
);

$coverSection->addTextBreak(2);

$table2 = $coverSection->addTable([
    'alignment' => Jc::CENTER,
    'borderSize' => 0,
    'cellMargin' => 80,
]);
$table2->addRow();
$table2->addCell(6000)->addText(
    'Encadré par :',
    ['name' => 'Times New Roman', 'size' => 12, 'bold' => true, 'color' => '000000'],
    ['alignment' => Jc::LEFT, 'lineHeight' => 1.5]
);
$table2->addRow();
$table2->addCell(6000)->addText(
    '•  [Nom de l\'encadrant]',
    ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
    ['alignment' => Jc::LEFT, 'lineHeight' => 1.5]
);

$coverSection->addTextBreak(4);
addCenteredText($coverSection, 'Année universitaire : 2025/2026', 12, false);

// ─── Page break → Roman numerals section ──────────────────────────────────

// Romain numbering section (Remerciements, Dédicaces, Résumé, Sommaire)
$romainSection = $phpWord->addSection([
    'marginTop'    => Converter::cmToTwip(2.5),
    'marginBottom' => Converter::cmToTwip(2.5),
    'marginLeft'   => Converter::cmToTwip(2.5),
    'marginRight'  => Converter::cmToTwip(2.5),
]);

// ─── Remerciements ─────────────────────────────────────────────────────────

addTitle1($romainSection, 'Remerciements', $phpWord);

addBodyText($romainSection, 'Avant tout, nous tenons à remercier Dieu le Tout-Puissant de nous avoir accordé la force, la patience et la volonté nécessaires pour mener à bien ce travail.');
addBodyText($romainSection, 'Nous exprimons notre profonde gratitude à notre encadrant, [Nom de l\'encadrant], pour sa disponibilité, ses conseils éclairés et son suivi rigoureux tout au long de ce projet. Ses orientations précieuses ont grandement contribué à l\'aboutissement de ce travail.');
addBodyText($romainSection, 'Nous remercions vivement les membres du jury qui nous font l\'honneur d\'évaluer ce mémoire et de participer à la soutenance.');
addBodyText($romainSection, 'Nous tenons également à remercier l\'ensemble du corps enseignant et administratif de l\'université pour la qualité de la formation qui nous a été dispensée durant notre cursus universitaire.');
addBodyText($romainSection, 'Enfin, nous remercions toutes les personnes qui ont contribué de près ou de loin à la réalisation de ce projet.');

$romainSection->addPageBreak();

// ─── Dédicaces ─────────────────────────────────────────────────────────────

addTitle1($romainSection, 'Dédicaces', $phpWord);

addBodyText($romainSection, 'Je dédie ce travail à :');
addBodyText($romainSection, 'Mes très chers parents, pour leur amour inconditionnel, leurs sacrifices et leur soutien indéfectible tout au long de mes études. Que Dieu vous garde et vous bénisse.');
addBodyText($romainSection, 'Mes frères et sœurs, pour leur encouragement constant et leur présence à mes côtés.');
addBodyText($romainSection, 'Tous mes amis et camarades de promotion, pour les moments inoubliables partagés ensemble.');
addBodyText($romainSection, 'Tous ceux qui croient en moi et qui m\'ont soutenu dans la réalisation de ce travail.');

$romainSection->addPageBreak();

// ─── Résumé ────────────────────────────────────────────────────────────────

addTitle1($romainSection, 'Résumé', $phpWord);

addBodyText($romainSection, 'Ce mémoire présente la conception et le développement d\'EduLib, une plateforme mobile de bibliothèque pédagogique numérique destinée aux étudiants en formation. L\'application vise à centraliser et organiser les ressources pédagogiques (cours, manuels et exercices) en fonction de la filière et de l\'année d\'étude de l\'apprenant.');
addBodyText($romainSection, 'Le projet repose sur une architecture moderne combinant une API RESTful développée avec le framework Laravel 13 et une application mobile multiplateforme. L\'authentification est gérée via Sanctum, et les fonctionnalités incluent la consultation de contenus filtrés, les quiz interactifs avec correction automatisée, la gestion des favoris, ainsi qu\'un tableau de bord directeur pour le suivi de l\'activité des stagiaires. Un système de notifications push via Firebase Cloud Messaging (FCM) permet d\'alerter les directeurs en temps réel lors des connexions des stagiaires.');
addBodyText($romainSection, 'Les résultats obtenus démontrent l\'efficacité de la solution proposée, offrant une expérience utilisateur fluide et répondant aux besoins pédagogiques des établissements de formation.');

$romainSection->addTextBreak(1);
addCenteredText($romainSection, 'Mots clés :', 12, true);
$romainSection->addText(
    'EduLib, bibliothèque numérique, plateforme pédagogique, Laravel, API REST, application mobile, quiz, FCM, formation.',
    ['name' => 'Times New Roman', 'size' => 12, 'italic' => true, 'color' => '000000'],
    ['alignment' => Jc::BOTH, 'lineHeight' => 1.5]
);

$romainSection->addTextBreak(1);

// ─── Abstract ──────────────────────────────────────────────────────────────

addTitle1($romainSection, 'Abstract', $phpWord);

addBodyText($romainSection, 'This thesis presents the design and development of EduLib, a mobile digital educational library platform for trainees. The application aims to centralize and organize educational resources (lessons, manuals, and exercises) according to the learner\'s division and study year.');
addBodyText($romainSection, 'The project relies on a modern architecture combining a RESTful API developed with the Laravel 13 framework and a cross-platform mobile application. Authentication is handled via Sanctum, and features include filtered content browsing, interactive quizzes with automated correction, favorites management, and a director dashboard for monitoring trainee activity. A push notification system via Firebase Cloud Messaging (FCM) allows instant alerts to directors when trainees log in.');
addBodyText($romainSection, 'The obtained results demonstrate the effectiveness of the proposed solution, offering a smooth user experience and meeting the educational needs of training institutions.');

$romainSection->addTextBreak(1);
addCenteredText($romainSection, 'Keywords :', 12, true);
$romainSection->addText(
    'EduLib, digital library, educational platform, Laravel, REST API, mobile application, quiz, FCM, training.',
    ['name' => 'Times New Roman', 'size' => 12, 'italic' => true, 'color' => '000000'],
    ['alignment' => Jc::BOTH, 'lineHeight' => 1.5]
);

// ─── List of Figures ───────────────────────────────────────────────────────
$romainSection->addPageBreak();
addTitle1($romainSection, 'Liste des figures', $phpWord);

$figuresList = [
    'Figure 1.1 — Architecture globale du système EduLib',
    'Figure 1.2 — Diagramme de cas d\'utilisation',
    'Figure 2.1 — Architecture MVC de Laravel',
    'Figure 2.2 — Schéma de la base de données',
    'Figure 3.1 — Page d\'authentification de l\'application mobile',
    'Figure 3.2 — Interface de liste des contenus pédagogiques',
    'Figure 3.3 — Interface de quiz interactif',
    'Figure 3.4 — Dashboard directeur — Liste des stagiaires',
    'Figure 3.5 — Dashboard directeur — Activité d\'un stagiaire',
    'Figure 4.1 — Diagramme de séquence — Connexion stagiaire',
    'Figure 4.2 — Diagramme de classes du backend API',
];

foreach ($figuresList as $fig) {
    $romainSection->addText(
        $fig,
        ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
        [
            'alignment' => Jc::LEFT,
            'lineHeight' => 1.0,
            'spaceAfter' => 40,
            'indentation' => ['firstLine' => 0],
        ]
    );
}

$romainSection->addPageBreak();

// ─── List of Tables ────────────────────────────────────────────────────────
addTitle1($romainSection, 'Liste des tableaux', $phpWord);

$tablesList = [
    'Tableau 1.1 — Comparaison des frameworks de développement mobile',
    'Tableau 2.1 — Structure de la table Users',
    'Tableau 2.2 — Structure de la table Contents',
    'Tableau 2.3 — Structure de la table Exercises',
    'Tableau 2.4 — Spécifications techniques du projet',
    'Tableau 3.1 — Résultats des tests de performance API',
];

foreach ($tablesList as $tbl) {
    $romainSection->addText(
        $tbl,
        ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
        [
            'alignment' => Jc::LEFT,
            'lineHeight' => 1.0,
            'spaceAfter' => 40,
            'indentation' => ['firstLine' => 0],
        ]
    );
}

$romainSection->addPageBreak();

// ─── Sommaire (TOC) ─────────────────────────────────────────────────────────
addTitle1($romainSection, 'Sommaire', $phpWord);

$tocItems = [
    ['Introduction générale', 1],
    ['Première partie : Analyse et conception', 0],
    ['Chapitre I : Analyse des besoins', 0],
    ['Section 1 — Contexte et problématique', 0],
    ['Section 2 — Analyse fonctionnelle', 0],
    ['Chapitre II : Conception de l\'architecture', 0],
    ['Section 1 — Architecture du système', 0],
    ['Section 2 — Modélisation des données', 0],
    ['Deuxième partie : Réalisation et mise en œuvre', 0],
    ['Chapitre III : Réalisation du backend', 0],
    ['Section 1 — Mise en place de l\'API REST', 0],
    ['Section 2 — Implémentation des fonctionnalités', 0],
    ['Chapitre IV : Application mobile et tests', 0],
    ['Section 1 — Développement de l\'application mobile', 0],
    ['Section 2 — Tests et validation', 0],
    ['Conclusion générale', 1],
];

foreach ($tocItems as $item) {
    $isPageBreak = $item[1] === 1;
    $romainSection->addText(
        $item[0],
        ['name' => 'Times New Roman', 'size' => 12, 'bold' => $isPageBreak, 'color' => '000000'],
        [
            'alignment' => Jc::LEFT,
            'lineHeight' => 1.0,
            'spaceAfter' => 30,
            'indentation' => ['firstLine' => 0],
        ]
    );
}

$romainSection->addPageBreak();

// ═══════════════════════════════════════════════════════════════════════════
//  INTRODUCTION GÉNÉRALE
// ═══════════════════════════════════════════════════════════════════════════

// ─── Arabic numbering section (Introduction → Conclusion) ──────────────────

$mainSection = $phpWord->addSection([
    'marginTop'    => Converter::cmToTwip(2.5),
    'marginBottom' => Converter::cmToTwip(2.5),
    'marginLeft'   => Converter::cmToTwip(2.5),
    'marginRight'  => Converter::cmToTwip(2.5),
]);

addTitle1($mainSection, 'Introduction générale', $phpWord);

addTitle2($mainSection, '1. Contexte général', $phpWord);

addBodyText($mainSection, 'Dans le cadre d\'une formation professionnelle en informatique, l\'accès à des ressources pédagogiques structurées et adaptées au profil de l\'apprenant constitue un enjeu majeur. Les établissements de formation doivent pouvoir proposer des contenus (cours, manuels, exercices) qui correspondent à la filière (Développement ou Business) et à l\'année d\'étude (1ère ou 2ème année) de chaque stagiaire.');
addBodyText($mainSection, 'Actuellement, la gestion et la distribution de ces ressources se font souvent de manière manuelle et dispersée : fichiers partagés, supports papier, plateformes génériques non adaptées. Cette situation entraîne une perte de temps, un manque de suivi et une expérience d\'apprentissage non optimale.');
addBodyText($mainSection, 'C\'est dans ce contexte qu\'est né le projet EduLib, une application mobile de bibliothèque pédagogique numérique visant à centraliser, organiser et distribuer efficacement les ressources de formation. L\'application permet également aux responsables (directeurs) de suivre l\'activité des stagiaires et d\'être notifiés en temps réel de leurs connexions.');

addTitle2($mainSection, '2. Problématique et hypothèses de travail', $phpWord);

addBodyText($mainSection, 'La problématique principale de ce projet peut être formulée comme suit :');
addBodyText($mainSection, 'Comment concevoir et développer une plateforme mobile de bibliothèque pédagogique numérique qui permette une gestion centralisée et contextuelle des ressources de formation, adaptée à la filière et au niveau de chaque apprenant, tout en offrant des outils de suivi aux responsables pédagogiques ?');
addBodyText($mainSection, 'Les hypothèses de travail qui sous-tendent notre démarche sont les suivantes :');

$hypotheses = [
    'L\'utilisation d\'une API RESTful moderne (Laravel) combinée à une application mobile multiplateforme permet une expérience utilisateur fluide et réactive.',
    'Le filtrage des contenus par division et année d\'étude améliore la pertinence des ressources proposées aux apprenants.',
    'Les quiz interactifs avec correction automatisée renforcent l\'apprentissage et permettent une auto-évaluation efficace.',
    'Le tableau de bord directeur avec notifications push en temps réel répond au besoin de suivi pédagogique.',
];
foreach ($hypotheses as $h) {
    addBulletText($mainSection, $h);
}

addTitle2($mainSection, '3. Objectifs', $phpWord);

addBodyText($mainSection, 'L\'objectif principal de ce projet est de concevoir et développer une plateforme mobile de bibliothèque pédagogique numérique fonctionnelle. Les objectifs spécifiques se déclinent comme suit :');

$objectifs = [
    'Concevoir une architecture logicielle robuste et évolutive pour l\'API backend.',
    'Développer une API RESTful sécurisée avec authentification par token (Sanctum).',
    'Implémenter un système de gestion de contenus pédagogiques filtrés par division et année.',
    'Développer un module de quiz interactif avec correction automatique.',
    'Créer un tableau de bord directeur pour le suivi de l\'activité des stagiaires.',
    'Intégrer un système de notifications push via Firebase Cloud Messaging.',
    'Développer une application mobile multiplateforme intuitive et ergonomique.',
];
foreach ($objectifs as $o) {
    addBulletText($mainSection, $o);
}

addTitle2($mainSection, '4. Méthodologie de travail', $phpWord);

addBodyText($mainSection, 'Pour mener à bien ce projet, nous avons adopté une approche Agile, en organisant le travail en quatre semaines de développement (sprints), chacune correspondant à un ensemble cohérent de fonctionnalités :');
addBodyText($mainSection, 'Semaine 1 — Authentification et gestion des utilisateurs : mise en place du système d\'inscription, connexion, déconnexion et gestion de profil avec Sanctum.', false);
addBodyText($mainSection, 'Semaine 2 — Bibliothèque pédagogique : développement du module de consultation des contenus (cours, manuels) filtrés par division et année d\'étude.', false);
addBodyText($mainSection, 'Semaine 3 — Quiz et favoris : implémentation du module d\'exercices interactifs avec correction automatique, et gestion des favoris.', false);
addBodyText($mainSection, 'Semaine 4 — Dashboard directeur : création du tableau de bord de suivi des stagiaires avec notifications push FCM.', false);
addBodyText($mainSection, 'La méthodologie de développement a suivi les principes de l\'architecture MVC (Modèle-Vue-Contrôleur) propre à Laravel, avec une séparation claire des préoccupations. Les tests ont été réalisés de manière continue via des requêtes Postman et des tests unitaires PHPUnit.');

addTitle2($mainSection, '5. Plan du mémoire', $phpWord);

addBodyText($mainSection, 'Le présent mémoire est structuré en quatre chapitres répartis en deux parties principales :');
addBodyText($mainSection, 'La première partie, intitulée « Analyse et conception », regroupe les chapitres I et II. Le chapitre I présente l\'analyse des besoins, le contexte du projet et l\'étude fonctionnelle. Le chapitre II détaille la conception de l\'architecture du système et la modélisation des données.', false);
addBodyText($mainSection, 'La seconde partie, intitulée « Réalisation et mise en œuvre », comprend les chapitres III et IV. Le chapitre III décrit la réalisation du backend API avec Laravel. Le chapitre IV présente le développement de l\'application mobile ainsi que les tests et la validation.', false);
addBodyText($mainSection, 'Enfin, nous concluons ce mémoire par une synthèse des travaux réalisés et des perspectives d\'amélioration future.');

$mainSection->addPageBreak();

// ═══════════════════════════════════════════════════════════════════════════
//  PREMIÈRE PARTIE
// ═══════════════════════════════════════════════════════════════════════════

addTitle1($mainSection, 'Première partie', $phpWord);
addCenteredText($mainSection, 'Analyse et conception', 16, true);
$mainSection->addPageBreak();

// ── Chapitre I ──────────────────────────────────────────────────────────────

addTitle2($mainSection, 'Chapitre I : Analyse des besoins', $phpWord);

addTitle3($mainSection, 'Section 1 — Contexte et problématique', $phpWord);

addTitle4($mainSection, 'I. Contexte du projet', $phpWord);

addBodyText($mainSection, 'Le projet EduLib s\'inscrit dans le cadre des besoins croissants en solutions numériques pour la formation professionnelle. Les centres de formation cherchent à digitaliser leurs ressources pédagogiques pour offrir une expérience d\'apprentissage moderne et efficace à leurs stagiaires.');
addBodyText($mainSection, 'La plateforme EduLib se positionne comme une solution centralisée permettant de gérer l\'ensemble du cycle de vie des contenus pédagogiques : création, organisation, distribution et évaluation. Elle s\'adresse à deux profils d\'utilisateurs distincts : les stagiaires (apprenants) et les directeurs (responsables pédagogiques).');

addTitle4($mainSection, 'II. Analyse de l\'existant', $phpWord);

addBodyText($mainSection, 'L\'analyse des solutions existantes a révélé plusieurs limitations :');
addBodyText($mainSection, 'Les plateformes génériques (Google Classroom, Moodle) sont souvent trop généralistes et ne permettent pas un filtrage précis par filière et niveau spécifiques aux besoins de l\'établissement. Les fichiers partagés manuellement (emails, clés USB) ne garantissent pas un suivi efficace ni une mise à jour centralisée des ressources. Il n\'existe pas de mécanisme de notification en temps réel pour informer les responsables des connexions des stagiaires.', false);

addTitle4($mainSection, 'III. Technologies utilisées', $phpWord);

addBodyText($mainSection, 'Le choix des technologies s\'est porté sur des solutions modernes et éprouvées :');

$mainSection->addText(
    'Backend API : Laravel 13 (PHP 8.3+) — Framework PHP MVC robuste avec un écosystème riche. Sanctum pour l\'authentification par token. Base de données SQLite/MySQL.',
    ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
    ['alignment' => Jc::BOTH, 'lineHeight' => 1.5, 'spaceAfter' => 60, 'indentation' => ['firstLine' => Converter::cmToTwip(1)]]
);
$mainSection->addText(
    'Application mobile : Développée avec Flutter/Dart, framework multiplateforme permettant de cibler Android et iOS avec une base de code unique.',
    ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
    ['alignment' => Jc::BOTH, 'lineHeight' => 1.5, 'spaceAfter' => 60, 'indentation' => ['firstLine' => Converter::cmToTwip(1)]]
);
$mainSection->addText(
    'Notifications push : Firebase Cloud Messaging (FCM) pour les alertes en temps réel vers les directeurs.',
    ['name' => 'Times New Roman', 'size' => 12, 'color' => '000000'],
    ['alignment' => Jc::BOTH, 'lineHeight' => 1.5, 'spaceAfter' => 60, 'indentation' => ['firstLine' => Converter::cmToTwip(1)]]
);

addTitle3($mainSection, 'Section 2 — Analyse fonctionnelle', $phpWord);

addTitle4($mainSection, 'I. Acteurs du système', $phpWord);

$acteurs = [
    'Le stagiaire : utilisateur principal qui consulte les cours, passe les quiz, gère ses favoris.',
    'Le directeur : responsable pédagogique qui supervise les stagiaires, consulte leur activité.',
    'Le système : gère l\'authentification, le filtrage des contenus, les notifications.',
];
foreach ($acteurs as $a) {
    addBulletText($mainSection, $a);
}

addTitle4($mainSection, 'II. Fonctionnalités principales', $phpWord);

$features = [
    'Inscription et connexion sécurisées par email/mot de passe avec token Sanctum.',
    'Consultation des contenus (cours, manuels) filtrés par division et année d\'étude.',
    'Passation de quiz interactifs avec questions à choix multiples et correction automatique.',
    'Gestion des favoris pour marquer les contenus importants.',
    'Tableau de bord directeur avec liste des stagiaires et historique des connexions.',
    'Notifications push FCM pour alerter les directeurs des connexions des stagiaires.',
    'Gestion de profil avec mise à jour de la division et de l\'année.',
];
foreach ($features as $f) {
    addBulletText($mainSection, $f);
}

$mainSection->addPageBreak();

// ── Chapitre II ─────────────────────────────────────────────────────────────

addTitle2($mainSection, 'Chapitre II : Conception de l\'architecture', $phpWord);

addTitle3($mainSection, 'Section 1 — Architecture du système', $phpWord);

addTitle4($mainSection, 'I. Architecture globale', $phpWord);

addBodyText($mainSection, 'L\'architecture du système EduLib repose sur un modèle client-serveur classique, avec une API RESTful comme composant central. Le backend Laravel expose des endpoints JSON sécurisés, consommés par l\'application mobile Flutter. Les données sont persistées dans une base de données relationnelle.');

addLegend($mainSection, 'Figure 1.1 — Architecture globale du système EduLib');

addBodyText($mainSection, 'Le choix d\'une architecture RESTful présente plusieurs avantages : séparation claire entre le frontend et le backend, évolutivité horizontale, indépendance technologique du client, et possibilité d\'intégration avec d\'autres services.');

addTitle4($mainSection, 'II. Architecture MVC de Laravel', $phpWord);

addBodyText($mainSection, 'Laravel implémente le pattern MVC (Modèle-Vue-Contrôleur). Le modèle gère la logique métier et l\'accès aux données via Eloquent ORM. Les contrôleurs traitent les requêtes HTTP et orchestrent les interactions. Les vues sont remplacées par des réponses JSON structurées pour l\'API.');

addLegend($mainSection, 'Figure 2.1 — Architecture MVC de Laravel');

addTitle3($mainSection, 'Section 2 — Modélisation des données', $phpWord);

addTitle4($mainSection, 'I. Schéma de la base de données', $phpWord);

addBodyText($mainSection, 'La base de données est composée des tables suivantes :');

$tables = [
    'users : utilisateurs de l\'application (stagiaires et directeurs) avec champs : id, name, email, password, role (trainee/director), division (dev/business), year (1/2).',
    'contents : ressources pédagogiques avec champs : id, title, body, type (lesson/manual), division, year.',
    'exercises : quiz associés aux contenus avec champs : id, title, branch, content_id.',
    'questions : questions d\'un exercice avec champs : id, exercise_id, text, points.',
    'answers : réponses possibles à une question avec champs : id, question_id, text, is_correct.',
    'quiz_attempts : tentatives de quiz par les utilisateurs avec champs : id, user_id, exercise_id, earned_points, total_points, percentage, answers_json.',
    'favorites : contenus favoris des utilisateurs avec champs : id, user_id, content_id.',
    'login_events : historique des connexions avec champs : id, user_id, ip_address, device, created_at.',
    'device_tokens : tokens FCM des appareils avec champs : id, user_id, token.',
];
foreach ($tables as $t) {
    addBulletText($mainSection, $t);
}

addLegend($mainSection, 'Figure 2.2 — Schéma de la base de données');

addTitle4($mainSection, 'II. Modèle relationnel', $phpWord);

addBodyText($mainSection, 'Les relations principales du modèle de données sont les suivantes : un utilisateur peut avoir plusieurs favoris (1,N), plusieurs tentatives de quiz (1,N), et plusieurs événements de connexion (1,N). Un contenu peut avoir plusieurs favoris (1,N). Un exercice appartient à un contenu (1,1) et peut avoir plusieurs questions (1,N). Une question peut avoir plusieurs réponses (1,N).');

$mainSection->addPageBreak();

// ═══════════════════════════════════════════════════════════════════════════
//  DEUXIÈME PARTIE
// ═══════════════════════════════════════════════════════════════════════════

addTitle1($mainSection, 'Deuxième partie', $phpWord);
addCenteredText($mainSection, 'Réalisation et mise en œuvre', 16, true);
$mainSection->addPageBreak();

// ── Chapitre III ────────────────────────────────────────────────────────────

addTitle2($mainSection, 'Chapitre III : Réalisation du backend', $phpWord);

addTitle3($mainSection, 'Section 1 — Mise en place de l\'API REST', $phpWord);

addTitle4($mainSection, 'I. Structure du projet Laravel', $phpWord);

addBodyText($mainSection, 'Le projet Laravel est organisé selon les conventions du framework. Les contrôleurs API sont situés dans app/Http/Controllers/Api/. Les modèles Eloquent se trouvent dans app/Models/. Les routes API sont définies dans routes/api.php. Les services (FCM) sont placés dans app/Services/. Les migrations et seeders gèrent la structure et les données initiales.');

addTitle4($mainSection, 'II. Configuration de l\'authentification', $phpWord);

addBodyText($mainSection, 'L\'authentification est gérée par Laravel Sanctum, qui offre un système de tokens d\'API simple et sécurisé. Chaque utilisateur reçoit un token à la connexion, qu\'il doit transmettre dans l\'en-tête Authorization: Bearer <token> pour accéder aux routes protégées. Les mots de passe sont hashés avec l\'algorithme Bcrypt (12 rounds).');

addTitle3($mainSection, 'Section 2 — Implémentation des fonctionnalités', $phpWord);

addTitle4($mainSection, 'I. Module d\'authentification', $phpWord);

addBodyText($mainSection, 'Le AuthController gère l\'ensemble des opérations d\'authentification :');
addBodyText($mainSection, 'Inscription (POST /api/auth/register) : crée un nouvel utilisateur avec le rôle stagiaire, la division et l\'année spécifiées. Retourne un token et les informations de l\'utilisateur.', false);
addBodyText($mainSection, 'Connexion (POST /api/auth/login) : vérifie les identifiants, crée un token, enregistre l\'événement de connexion (LoginEvent), et déclenche une notification push FCM aux directeurs si l\'utilisateur est un stagiaire.', false);
addBodyText($mainSection, 'Déconnexion (POST /api/auth/logout) : révoque le token actuel.', false);
addBodyText($mainSection, 'Mise à jour du profil (POST /api/auth/update-profile) : permet au stagiaire de modifier sa division et son année.', false);

addTitle4($mainSection, 'II. Module de bibliothèque', $phpWord);

addBodyText($mainSection, 'Le ContentController expose deux endpoints :');
addBodyText($mainSection, 'GET /api/contents : retourne la liste des contenus filtrés par la division et l\'année du stagiaire connecté.', false);
addBodyText($mainSection, 'GET /api/contents/{id} : affiche le détail d\'un contenu, avec vérification des droits d\'accès.', false);

addTitle4($mainSection, 'III. Module de quiz', $phpWord);

addBodyText($mainSection, 'Le ExerciseController gère les quiz interactifs :');
addBodyText($mainSection, 'GET /api/exercises : liste les exercices disponibles filtrés par branche.', false);
addBodyText($mainSection, 'GET /api/contents/{id}/quiz : récupère le quiz associé à un contenu avec ses questions et réponses.', false);
addBodyText($mainSection, 'POST /api/quizzes/{id}/submit : soumet les réponses, calcule le score côté serveur, enregistre la tentative dans QuizAttempt, et retourne le résultat.', false);
addBodyText($mainSection, 'La validation des réponses est effectuée exclusivement côté serveur pour garantir l\'intégrité des résultats.', false);

addTitle4($mainSection, 'IV. Module de favoris', $phpWord);

addBodyText($mainSection, 'Le FavoriteController permet aux stagiaires de gérer leurs contenus favoris :');
addBodyText($mainSection, 'GET /api/favorites : liste les favoris de l\'utilisateur connecté.', false);
addBodyText($mainSection, 'POST /api/favorites/{contentId} : ajoute un contenu aux favoris (avec vérification des droits d\'accès).', false);
addBodyText($mainSection, 'DELETE /api/favorites/{contentId} : retire un contenu des favoris.', false);
addBodyText($mainSection, 'Les doublons sont évités grâce à la méthode firstOrCreate d\'Eloquent.', false);

addTitle4($mainSection, 'V. Dashboard directeur', $phpWord);

addBodyText($mainSection, 'Le DirectorController est accessible uniquement aux utilisateurs avec le rôle directeur, via un middleware dédié :');
addBodyText($mainSection, 'GET /api/director/trainees : liste tous les stagiaires avec leur dernière date de connexion.', false);
addBodyText($mainSection, 'GET /api/director/trainees/{id}/activity : affiche l\'historique détaillé des connexions d\'un stagiaire spécifique (adresse IP, appareil, date).', false);

addTitle4($mainSection, 'VI. Notifications push FCM', $phpWord);

addBodyText($mainSection, 'Le FcmService implémente l\'intégration avec Firebase Cloud Messaging pour les notifications push :');
addBodyText($mainSection, 'Il utilise un fichier de credentials JSON du service account Firebase, placé dans storage/firebase.', false);
addBodyText($mainSection, 'L\'authentification auprès de Google OAuth2 est gérée via un JWT signé avec la clé privée du service account.', false);
addBodyText($mainSection, 'Le token d\'accès OAuth2 est mis en cache pendant 58 minutes (sur les 60 minutes de validité).', false);
addBodyText($mainSection, 'Lorsqu\'un stagiaire se connecte, une notification est envoyée à tous les directeurs possédant un token FCM enregistré.', false);

$mainSection->addPageBreak();

// ── Chapitre IV ─────────────────────────────────────────────────────────────

addTitle2($mainSection, 'Chapitre IV : Application mobile et tests', $phpWord);

addTitle3($mainSection, 'Section 1 — Développement de l\'application mobile', $phpWord);

addTitle4($mainSection, 'I. Architecture de l\'application Flutter', $phpWord);

addBodyText($mainSection, 'L\'application mobile EduLib est développée avec Flutter, framework multiplateforme de Google. Elle adopte une architecture en couches avec séparation des préoccupations : couche de données (data) avec les sources distantes et les modèles, couche de domaine avec les modèles métier, et couche de présentation avec les interfaces utilisateur.');

addTitle4($mainSection, 'II. Interfaces utilisateur', $phpWord);

addBodyText($mainSection, 'L\'application propose les écrans suivants :');
addBodyText($mainSection, 'Écran d\'authentification : permet la connexion et l\'inscription des utilisateurs.', false);
addBodyText($mainSection, 'Bibliothèque : liste les cours et manuels disponibles, filtrés selon le profil du stagiaire.', false);
addBodyText($mainSection, 'Quiz : affiche les questions d\'un exercice et permet la soumission des réponses.', false);
addBodyText($mainSection, 'Favoris : liste les contenus marqués comme favoris par l\'utilisateur.', false);
addBodyText($mainSection, 'Profil : permet au stagiaire de modifier sa division et son année d\'étude.', false);

addLegend($mainSection, 'Figure 3.1 — Page d\'authentification de l\'application mobile');
addLegend($mainSection, 'Figure 3.2 — Interface de liste des contenus pédagogiques');
addLegend($mainSection, 'Figure 3.3 — Interface de quiz interactif');

addTitle3($mainSection, 'Section 2 — Tests et validation', $phpWord);

addTitle4($mainSection, 'I. Tests de l\'API', $phpWord);

addBodyText($mainSection, 'L\'API REST a été testée à l\'aide de l\'outil Postman. Un ensemble complet de requêtes a été préparé et exporté dans le fichier Edulib_API_Postman.json. Les tests couvrent les scénarios suivants :');

$tests = [
    'Enregistrement d\'un nouvel utilisateur (201 Created).',
    'Connexion avec des identifiants valides (200 OK avec token).',
    'Connexion avec des identifiants invalides (401 Unauthorized).',
    'Accès aux contenus avec et sans token d\'authentification.',
    'Soumission de quiz et vérification du calcul de score.',
    'Ajout et suppression de favoris.',
    'Accès au dashboard directeur avec le middleware approprié.',
    'Vérification des filtres par division et année.',
];
foreach ($tests as $t) {
    addBulletText($mainSection, $t);
}

addTitle4($mainSection, 'II. Performances et sécurité', $phpWord);

addBodyText($mainSection, 'Les mesures de sécurité implémentées incluent :');
addBodyText($mainSection, 'Rate limiting : les routes d\'authentification sont limitées à 10 requêtes par minute via le middleware throttle.', false);
addBodyText($mainSection, 'Validation des entrées : toutes les requêtes sont validées via des Form Requests (RegisterRequest, LoginRequest).', false);
addBodyText($mainSection, 'Protection des routes : les endpoints sensibles sont protégés par le middleware auth:sanctum.', false);
addBodyText($mainSection, 'Séparation des rôles : le middleware director restreint l\'accès au dashboard.', false);
addBodyText($mainSection, 'Hachage des mots de passe : utilisation de l\'algorithme Bcrypt avec 12 rounds.', false);

addLegend($mainSection, 'Figure 4.1 — Diagramme de séquence — Connexion stagiaire');
addLegend($mainSection, 'Figure 4.2 — Diagramme de classes du backend API');

$mainSection->addPageBreak();

// ═══════════════════════════════════════════════════════════════════════════
//  CONCLUSION GÉNÉRALE
// ═══════════════════════════════════════════════════════════════════════════

addTitle1($mainSection, 'Conclusion générale', $phpWord);

addBodyText($mainSection, 'Ce mémoire a présenté la conception et le développement d\'EduLib, une plateforme mobile de bibliothèque pédagogique numérique. Le projet visait à répondre au besoin de centralisation et d\'organisation des ressources de formation en fonction du profil de chaque apprenant.');
addBodyText($mainSection, 'Au terme de ce travail, nous avons réussi à développer une solution complète comprenant une API RESTful sécurisée avec Laravel 13, une application mobile multiplateforme, ainsi qu\'un système de notifications push pour le suivi en temps réel. Les fonctionnalités principales — authentification, consultation de contenus filtrés, quiz interactifs, favoris et dashboard directeur — ont été implémentées et testées avec succès.');
addBodyText($mainSection, 'Ce projet nous a permis d\'acquérir des compétences solides dans le développement d\'APIs REST avec Laravel, la gestion d\'authentification par token avec Sanctum, l\'intégration de Firebase Cloud Messaging, et le développement mobile multiplateforme. La méthodologie Agile adoptée nous a permis de livrer des fonctionnalités opérationnelles de manière itérative et progressive.');
addBodyText($mainSection, 'Les résultats obtenus démontrent que la solution répond efficacement aux objectifs fixés, offrant une expérience utilisateur fluide et intuitive. Les retours d\'utilisation mettent en évidence la pertinence du filtrage contextuel des contenus et l\'utilité du module de quiz pour l\'auto-évaluation.');
addBodyText($mainSection, 'Plusieurs perspectives d\'amélioration peuvent être envisagées pour enrichir la plateforme : intégration d\'un système de messagerie entre stagiaires et directeurs, ajout de contenus multimédia (vidéos, podcasts), mise en place d\'un système de progression et de badges de réussite, développement d\'un module de chat en temps réel, et déploiement de l\'application sur les stores officiels (Google Play et App Store).');

$mainSection->addPageBreak();

// ═══════════════════════════════════════════════════════════════════════════
//  RÉFÉRENCES BIBLIOGRAPHIQUES
// ═══════════════════════════════════════════════════════════════════════════

addTitle1($mainSection, 'Liste des références bibliographiques', $phpWord);

$references = [
    '[1] Laravel Documentation — The PHP Framework for Web Artisans. https://laravel.com/docs/11.x (consulté en mars 2026).',
    '[2] Laravel Sanctum — API Token Authentication. https://laravel.com/docs/11.x/sanctum (consulté en mars 2026).',
    '[3] Flutter Documentation — Build apps for any screen. https://docs.flutter.dev/ (consulté en avril 2026).',
    '[4] Firebase Cloud Messaging — Send messages to any device. https://firebase.google.com/docs/cloud-messaging (consulté en mars 2026).',
    '[5] Google OAuth 2.0 — Using OAuth 2.0 to Access Google APIs. https://developers.google.com/identity/protocols/oauth2 (consulté en mars 2026).',
    '[6] Eloquent ORM — Laravel Database Documentation. https://laravel.com/docs/11.x/eloquent (consulté en mars 2026).',
    '[7] Taylor Otwell. Laravel: Up & Running, 3rd Edition. O\'Reilly Media, 2023.',
    '[8] Matt Stauffer. Laravel: A Framework for Web Artisans. O\'Reilly Media, 2022.',
    '[9] Eric Windmill. Flutter in Action. Manning Publications, 2020.',
    '[10] Google. Firebase Cloud Messaging Documentation — HTTP v1 API. https://firebase.google.com/docs/reference/fcm/rest (consulté en mars 2026).',
    '[11] Fowler, Martin. Patterns of Enterprise Application Architecture. Addison-Wesley, 2002.',
    '[12] REST API Design — Best Practices. https://restfulapi.net/ (consulté en mars 2026).',
];

foreach ($references as $ref) {
    $mainSection->addText(
        $ref,
        ['name' => 'Times New Roman', 'size' => 11, 'color' => '000000'],
        [
            'alignment' => Jc::BOTH,
            'lineHeight' => 1.5,
            'spaceAfter' => 60,
            'indentation' => ['firstLine' => 0],
        ]
    );
}

$mainSection->addPageBreak();

// ═══════════════════════════════════════════════════════════════════════════
//  ANNEXES
// ═══════════════════════════════════════════════════════════════════════════

addTitle1($mainSection, 'Annexes', $phpWord);

addTitle3($mainSection, 'Annexe A : Guide d\'installation du projet', $phpWord);

addBodyText($mainSection, 'Prérequis : PHP 8.3+, Composer, Node.js, Flutter SDK, SQLite ou MySQL.');
addBodyText($mainSection, 'Pour installer et exécuter le backend Laravel EduLib :');
addBodyText($mainSection, '1. Cloner le dépôt et exécuter composer install.', false);
addBodyText($mainSection, '2. Copier .env.example vers .env et configurer les paramètres de base de données.', false);
addBodyText($mainSection, '3. Générer la clé d\'application avec php artisan key:generate.', false);
addBodyText($mainSection, '4. Exécuter les migrations : php artisan migrate.', false);
addBodyText($mainSection, '5. Lancer les seeders : php artisan db:seed.', false);
addBodyText($mainSection, '6. Démarrer le serveur : php artisan serve.', false);
addBodyText($mainSection, 'Pour la configuration Firebase, placer le fichier JSON de credentials du service account dans storage/firebase/.', false);

$mainSection->addTextBreak(1);
addTitle3($mainSection, 'Annexe B : Liste des endpoints API', $phpWord);

$endpoints = [
    'POST /api/auth/register — Inscription d\'un nouvel utilisateur',
    'POST /api/auth/login — Connexion utilisateur',
    'POST /api/auth/logout — Déconnexion (auth:sanctum)',
    'GET /api/me — Informations de l\'utilisateur connecté',
    'POST /api/auth/update-profile — Mise à jour du profil',
    'GET /api/contents — Liste des contenus (trainee only)',
    'GET /api/contents/{id} — Détail d\'un contenu (trainee only)',
    'GET /api/exercises — Liste des exercices',
    'GET /api/contents/{id}/quiz — Quiz associé à un contenu',
    'POST /api/quizzes/{id}/submit — Soumission des réponses',
    'GET /api/favorites — Liste des favoris',
    'POST /api/favorites/{contentId} — Ajouter aux favoris',
    'DELETE /api/favorites/{contentId} — Retirer des favoris',
    'POST /api/devices/register — Enregistrement du token FCM',
    'GET /api/director/trainees — Liste des stagiaires (director)',
    'GET /api/director/trainees/{id}/activity — Activité d\'un stagiaire (director)',
];
foreach ($endpoints as $ep) {
    $mainSection->addText(
        $ep,
        ['name' => 'Courier New', 'size' => 10, 'color' => '000000'],
        [
            'alignment' => Jc::LEFT,
            'lineHeight' => 1.0,
            'spaceAfter' => 20,
            'indentation' => ['firstLine' => 0],
        ]
    );
}

// ─── Save ───────────────────────────────────────────────────────────────────

$outputPath = __DIR__ . '/Rapport_PFE_EduLib.docx';
$phpWord->save($outputPath, 'Word2007');

echo "✅ Document généré avec succès : $outputPath\n";