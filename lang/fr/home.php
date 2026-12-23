<?php

return [
    'about_studies' => 'Projets qui ont marqué mon parcours',
    'role' => 'Ingénieur logiciel',
    'intro' => 'Dans mon poste actuel, je conçois et développe des solutions pour Dynamics 365 Customer Service et Marketing en reliant les processus, les données et les événements à des services Azure. J’ai également travaillé avec Dynamics 365 Sales au cours de mon parcours.',
    'tools' => 'Technologies et outils',
    'diagram' => 'Exemple d’architecture CRM et cloud',
    'reference' => 'Qu’est-ce que Microsoft Power Platform ?',
    'model_driven' => 'Applications pilotées par modèle',
    'events' => 'Événements · API · Intégrations',
    'workflow' => 'Comment ça marche',
    'example' => 'Exemple de processus métier. Une modification dans une application pilotée par modèle peut déclencher un événement, une approbation et un traitement dans Azure.',
    'steps' => [
        'intake' => 'Enregistrer une demande de service et suivre le dossier dans le CRM.',
        'rules' => 'Valider les données et appliquer les règles métier lors de la mise à jour.',
        'automation' => 'Envoyer la demande pour approbation ou l’orienter vers l’équipe responsable.',
        'integration' => 'Une modification pertinente est publiée dans Service Bus. Une Azure Function traite l’événement et appelle l’API cible.',
    ],
    'delivery' => [
        'title' => 'Infrastructure et observabilité',
        'body' => 'J’utilise Pulumi pour l’infrastructure en tant que code et New Relic pour l’observabilité. J’ai également travaillé sur des pipelines CI/CD dans Azure DevOps.',
        'stack' => 'Pulumi · New Relic · Azure DevOps',
    ],
    'data' => 'Données et règles métier',
    'automation' => 'Flux et tâches',
    'integration' => 'API et intégrations',
    'practice' => 'Ce que je fais',
    'dynamics' => [
        'title' => 'Extensions CRM',
        'body' => 'Je personnalise Dynamics 365 Customer Service à l’aide de plugins et de code adaptés aux processus métier.',
        'stack' => 'Dynamics 365 · C# · JavaScript',
    ],
    'flows' => [
        'title' => 'Automatisation des processus',
        'body' => 'J’utilise les données Dataverse pour déclencher des flux et automatiser des tâches avec Power Automate.',
        'stack' => 'Power Platform · Dataverse',
    ],
    'azure' => [
        'title' => 'API et intégrations',
        'body' => 'Je développe et teste des API et des intégrations dans Azure avec Functions et API Management.',
        'stack' => 'Azure Functions · API Management · SQL',
    ],
];
