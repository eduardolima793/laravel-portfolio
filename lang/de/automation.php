<?php

return [
    'lead' => 'Ich entwerfe und entwickle CRM-Lösungen, Automatisierungen und ereignisgesteuerte Integrationen mit Dynamics 365, Power Platform und Azure.',
    'title' => 'Vom Signal zur Aktion',
    'scenario' => 'Automatisierungsszenario',
    'demo' => 'Simulation mit Beispieldaten',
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
            'event' => 'case.created',
            'steps' => [
                ['Dynamics 365', 'Anfrage eingegangen', 'Eine Supportanfrage geht in Dynamics 365 Customer Service ein.'],
                ['Dataverse · C#', 'Daten prüfen', 'Ein Plug-in prüft die Felder vor der Auslösung des Ereignisses.'],
                ['Azure Service Bus', 'Ereignis verteilen', 'Die Warteschlange entkoppelt das CRM vom verarbeitenden Dienst.'],
                ['Azure Functions', 'Aufgabe erstellen', 'Eine Function erstellt eine Aufgabe für das zuständige Team.'],
            ],
        ],
        'transcription' => [
            'title' => 'Transkription und KI',
            'event' => 'audio.uploaded',
            'steps' => [
                ['Softr', 'Audio empfangen', 'Eine Beispieldatei wird über das Formular hochgeladen.'],
                ['Make', 'Orchestrieren', 'Der Ablauf leitet die Datei zur Transkription weiter und erhält den Text.'],
                ['ChatGPT', 'Zusammenfassen', 'Das Modell fasst das Transkript zusammen.'],
                ['Airtable · Softr', 'Bereitstellen', 'Transkript und Zusammenfassung stehen in der Oberfläche bereit.'],
            ],
        ],
        'newsletter' => [
            'title' => 'Newsletter',
            'event' => 'issue.prepared',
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
