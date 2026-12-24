<?php

return [
    'lead' => 'I design and build CRM solutions, automations and event-driven integrations with Dynamics 365, Power Platform and Azure.',
    'title' => 'Integration map',
    'theme_light' => 'Switch to light mode',
    'theme_dark' => 'Switch to dark mode',
    'motion_pause' => 'Pause background animation',
    'motion_resume' => 'Resume background animation',
    'scenario' => 'Automation scenario',
    'run' => 'Run workflow',
    'pause' => 'Pause',
    'resume' => 'Resume',
    'replay' => 'Replay workflow',
    'review' => 'Approve and continue',
    'complete' => 'Workflow completed',
    'architecture' => 'Dynamics 365 and Azure architecture',
    'all' => 'View all',
    'steps' => 'Workflow steps',
    'flows' => [
        'crm' => [
            'title' => 'CRM and Azure',
            'steps' => [
                ['Dynamics 365', 'Request received', 'A support request arrives in Dynamics 365 Customer Service.'],
                ['Dataverse · C#', 'Validate data', 'A plugin validates the fields before emitting the event.'],
                ['Azure Service Bus', 'Route the event', 'The queue decouples the CRM from the service handling the request.'],
                ['Azure Functions', 'Create a task', 'A function receives the event and creates a task for the relevant team.'],
            ],
        ],
        'transcription' => [
            'title' => 'Transcription and AI',
            'steps' => [
                ['Softr', 'Receive audio', 'An audio file enters through the form.'],
                ['Make', 'Orchestrate', 'The workflow routes the audio for transcription and receives the text.'],
                ['ChatGPT', 'Summarise', 'The model generates a summary from the transcript.'],
                ['Airtable · Softr', 'Make available', 'The transcript and summary become available in the interface.'],
            ],
        ],
        'newsletter' => [
            'title' => 'Newsletter',
            'steps' => [
                ['Make', 'Collect', 'The workflow collects articles and updates for the issue.'],
                ['Make', 'Prepare the issue', 'The content is assembled in a draft.'],
                ['Editorial review', 'Review the draft', 'The automation waits for approval from the publisher.'],
                ['Substack', 'Publish the issue', 'The approved issue is published on Substack.'],
            ],
            'review_step' => 2,
        ],
    ],
];
