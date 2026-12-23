<?php

return [
    'about_studies' => 'Projekte, die meine Arbeit geprägt haben',
    'role' => 'Softwareentwickler',
    'intro' => 'In meiner aktuellen Rolle entwerfe und entwickle ich Lösungen für Dynamics 365 Customer Service und Marketing. Dabei verbinde ich Prozesse, Daten und Ereignisse mit Azure-Diensten. Im Laufe meiner Laufbahn habe ich auch mit Dynamics 365 Sales gearbeitet.',
    'tools' => 'Technologien und Werkzeuge',
    'diagram' => 'Beispielarchitektur für CRM und Cloud',
    'reference' => 'Was ist Microsoft Power Platform?',
    'model_driven' => 'Modellgesteuerte Apps',
    'events' => 'Ereignisse · APIs · Integrationen',
    'workflow' => 'So funktioniert es',
    'example' => 'Beispielprozess. Eine Änderung in einer modellgesteuerten App kann ein Ereignis auslösen, eine Genehmigung starten und Arbeit an Azure weiterleiten.',
    'steps' => [
        'intake' => 'Eine Serviceanfrage erfassen und den Fall im CRM verfolgen.',
        'rules' => 'Daten prüfen und bei Änderungen die Geschäftsregeln anwenden.',
        'automation' => 'Die Anfrage zur Genehmigung oder an das zuständige Team weiterleiten.',
        'integration' => 'Eine relevante Änderung wird an Service Bus gesendet. Eine Azure Function verarbeitet das Ereignis und bindet die Ziel-API an.',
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
