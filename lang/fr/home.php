<?php

return [
    'role' => 'Ingénieur logiciel',
    'intro' => 'Je développe des extensions, des intégrations et des automatisations pour les processus métier. Je travaille avec Dynamics 365 Customer Service, Power Platform, Dataverse et Azure.',
    'diagram' => 'Exemple d’architecture CRM et cloud',
    'reference' => 'Architecture de référence Microsoft',
    'example' => 'Dans un flux type, une demande arrive dans le CRM. Les règles métier valident les données, l’automatisation oriente la demande et une API relie les systèmes qui échangent des informations.',
    'steps' => [
        'intake' => 'Enregistrer une demande de service et suivre le dossier dans le CRM.',
        'rules' => 'Valider les données et appliquer les règles métier lors de la mise à jour.',
        'automation' => 'Envoyer la demande pour approbation ou l’orienter vers l’équipe responsable.',
        'integration' => 'Relier un autre système par une API.',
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
