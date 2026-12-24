<?php

return [
    'lead' => 'Je conçois et développe des solutions CRM, des automatisations et des intégrations événementielles avec Dynamics 365, Power Platform et Azure.',
    'title' => 'Carte des intégrations',
    'theme_light' => 'Activer le mode clair',
    'theme_dark' => 'Activer le mode sombre',
    'motion_pause' => 'Mettre en pause l’animation de fond',
    'motion_resume' => 'Relancer l’animation de fond',
    'scenario' => 'Scénario d’automatisation',
    'run' => 'Lancer le flux',
    'pause' => 'Mettre en pause',
    'resume' => 'Reprendre',
    'replay' => 'Relancer le flux',
    'review' => 'Valider et continuer',
    'complete' => 'Flux terminé',
    'architecture' => 'Architecture Dynamics 365 et Azure',
    'all' => 'Tout voir',
    'steps' => 'Étapes du flux',
    'flows' => [
        'crm' => [
            'title' => 'CRM et Azure',
            'steps' => [
                ['Dynamics 365', 'Demande reçue', 'Une demande d’assistance arrive dans Dynamics 365 Customer Service.'],
                ['Dataverse · C#', 'Valider les données', 'Un plug-in vérifie les champs avant d’émettre l’événement.'],
                ['Azure Service Bus', 'Distribuer l’événement', 'La file sépare le CRM du service qui traite la demande.'],
                ['Azure Functions', 'Créer une tâche', 'Une fonction crée une tâche pour l’équipe responsable.'],
            ],
        ],
        'transcription' => [
            'title' => 'Transcription et IA',
            'steps' => [
                ['Softr', 'Recevoir l’audio', 'Un fichier audio est déposé via le formulaire.'],
                ['Make', 'Orchestrer', 'Le flux transmet l’audio pour transcription et récupère le texte.'],
                ['ChatGPT', 'Résumer', 'Le modèle produit un résumé à partir de la transcription.'],
                ['Airtable · Softr', 'Mettre à disposition', 'La transcription et le résumé deviennent accessibles dans l’interface.'],
            ],
        ],
        'newsletter' => [
            'title' => 'Newsletter',
            'steps' => [
                ['Make', 'Collecter', 'Le flux collecte les articles et les actualités du numéro.'],
                ['Make', 'Préparer le numéro', 'Les contenus sont réunis dans un brouillon.'],
                ['Validation éditoriale', 'Relire le brouillon', 'Le flux attend la validation avant publication.'],
                ['Substack', 'Publier le numéro', 'Le numéro validé est publié sur Substack.'],
            ],
            'review_step' => 2,
        ],
    ],
];
