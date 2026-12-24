<?php

return [
    'lead' => 'Ich entwerfe und entwickle CRM-Lösungen, Automatisierungen und ereignisgesteuerte Integrationen mit Dynamics 365, Power Platform und Azure.',
    'title' => 'Integrationsübersicht',
    'theme_light' => 'Hellen Modus aktivieren',
    'theme_dark' => 'Dunklen Modus aktivieren',
    'motion_pause' => 'Hintergrundanimation anhalten',
    'motion_resume' => 'Hintergrundanimation fortsetzen',
    'scenario' => 'Automatisierungsszenario',
    'run' => 'Ablauf starten',
    'pause' => 'Pausieren',
    'resume' => 'Fortsetzen',
    'replay' => 'Ablauf wiederholen',
    'review' => 'Freigeben und fortsetzen',
    'complete' => 'Ablauf abgeschlossen',
    'architecture' => 'Architektur mit Dynamics 365 und Azure',
    'all' => 'Alle ansehen',
    'steps' => 'Ablaufschritte',
    'flows' => [
        'crm' => [
            'title' => 'CRM und Azure',
            'steps' => [
                ['Dynamics 365', 'Anfrage eingegangen', 'Eine Supportanfrage geht in Dynamics 365 Customer Service ein.'],
                ['Dataverse · C#', 'Daten prüfen', 'Ein Plug-in prüft die Felder vor der Auslösung des Ereignisses.'],
                ['Azure Service Bus', 'Ereignis verteilen', 'Die Warteschlange entkoppelt das CRM vom verarbeitenden Dienst.'],
                ['Azure Functions', 'Aufgabe erstellen', 'Eine Function erstellt eine Aufgabe für das zuständige Team.'],
            ],
        ],
        'transcription' => [
            'title' => 'Transkription und KI',
            'steps' => [
                ['Softr', 'Audio empfangen', 'Eine Audiodatei wird über das Formular hochgeladen.'],
                ['Make', 'Orchestrieren', 'Der Ablauf leitet die Datei zur Transkription weiter und erhält den Text.'],
                ['ChatGPT', 'Zusammenfassen', 'Das Modell fasst das Transkript zusammen.'],
                ['Airtable · Softr', 'Bereitstellen', 'Transkript und Zusammenfassung stehen in der Oberfläche bereit.'],
            ],
        ],
        'newsletter' => [
            'title' => 'Newsletter',
            'steps' => [
                ['Make', 'Sammeln', 'Der Ablauf sammelt Artikel und Neuigkeiten für die Ausgabe.'],
                ['Make', 'Ausgabe vorbereiten', 'Die Inhalte werden in einem Entwurf zusammengeführt.'],
                ['Redaktionelle Prüfung', 'Entwurf prüfen', 'Der Ablauf wartet auf die redaktionelle Freigabe.'],
                ['Substack', 'Ausgabe veröffentlichen', 'Die freigegebene Ausgabe wird auf Substack veröffentlicht.'],
            ],
            'review_step' => 2,
        ],
    ],
];
