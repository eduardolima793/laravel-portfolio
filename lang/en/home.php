<?php

return [
    'about_studies' => 'Projects that shaped my work',
    'role' => 'Software engineer',
    'intro' => 'In my current role, I design and develop solutions for Dynamics 365 Customer Service and Marketing, connecting processes, data and events to Azure services. I have also worked with Dynamics 365 Sales in my career.',
    'tools' => 'Technologies and tools',
    'diagram' => 'Example CRM and cloud architecture',
    'reference' => 'What is Microsoft Power Platform?',
    'model_driven' => 'Model-driven apps',
    'events' => 'Events · APIs · Integrations',
    'workflow' => 'How it works',
    'example' => 'Illustrative business process. A change in a model-driven app can raise an event, trigger an approval and send work to Azure.',
    'steps' => [
        'intake' => 'Record a service request and track the case in the CRM.',
        'rules' => 'Validate data and apply business rules when the record changes.',
        'automation' => 'Send the request for approval or route it to the responsible team.',
        'integration' => 'A relevant change is published to Service Bus. An Azure Function processes the event and integrates with the target API.',
    ],
    'delivery' => [
        'title' => 'Infrastructure and observability',
        'body' => 'I use Pulumi for infrastructure as code and New Relic in observability work. I also have experience with CI/CD pipelines in Azure DevOps.',
        'stack' => 'Pulumi · New Relic · Azure DevOps',
    ],
    'data' => 'Business data and rules',
    'automation' => 'Flows and tasks',
    'integration' => 'APIs and integrations',
    'practice' => 'What I do',
    'dynamics' => [
        'title' => 'CRM extensions',
        'body' => 'I customise Dynamics 365 Customer Service with plugins and code that support business processes.',
        'stack' => 'Dynamics 365 · C# · JavaScript',
    ],
    'flows' => [
        'title' => 'Process automation',
        'body' => 'I use Dataverse data to trigger flows and automate tasks with Power Automate.',
        'stack' => 'Power Platform · Dataverse',
    ],
    'azure' => [
        'title' => 'APIs and integrations',
        'body' => 'I build and test APIs and integrations in Azure using functions and API management.',
        'stack' => 'Azure Functions · API Management · SQL',
    ],
];
