<?php

return [
    'role' => 'Softwareentwickler',
    'intro' => 'Ich entwickle Erweiterungen, Integrationen und Automatisierungen für Geschäftsprozesse. Ich arbeite mit Dynamics 365 Customer Service, Power Platform, Dataverse und Azure.',
    'diagram' => 'Beispielarchitektur für CRM und Cloud',
    'reference' => 'Referenzarchitektur von Microsoft',
    'example' => 'In einem typischen Ablauf geht eine Anfrage im CRM ein. Geschäftsregeln prüfen die Daten, ein Workflow leitet die Aufgabe weiter und eine API verbindet die beteiligten Systeme.',
    'steps' => [
        'intake' => 'Eine Serviceanfrage erfassen und den Fall im CRM verfolgen.',
        'rules' => 'Daten prüfen und bei Änderungen die Geschäftsregeln anwenden.',
        'automation' => 'Die Anfrage zur Genehmigung oder an das zuständige Team weiterleiten.',
        'integration' => 'Ein anderes System über eine API anbinden.',
    ],
    'delivery' => [
        'title' => 'Infrastruktur und Observability',
        'body' => 'Ich nutze Pulumi für Infrastructure as Code und New Relic für Observability. Zudem habe ich Erfahrung mit CI/CD-Pipelines in Azure DevOps.',
        'stack' => 'Pulumi · New Relic · Azure DevOps',
    ],
    'data' => 'Geschäftsdaten und Regeln',
    'automation' => 'Workflows und Aufgaben',
    'integration' => 'APIs und Integrationen',
    'practice' => 'Was ich mache',
    'dynamics' => [
        'title' => 'CRM-Erweiterungen',
        'body' => 'Ich passe Dynamics 365 Customer Service mit Plugins und Code an Geschäftsprozesse an.',
        'stack' => 'Dynamics 365 · C# · JavaScript',
    ],
    'flows' => [
        'title' => 'Prozessautomatisierung',
        'body' => 'Ich verwende Dataverse-Daten, um Workflows auszulösen und Aufgaben mit Power Automate zu automatisieren.',
        'stack' => 'Power Platform · Dataverse',
    ],
    'azure' => [
        'title' => 'APIs und Integrationen',
        'body' => 'Ich entwickle und teste APIs und Integrationen in Azure mit Functions und API Management.',
        'stack' => 'Azure Functions · API Management · SQL',
    ],
];
