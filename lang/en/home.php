<?php

return [
    'role' => 'Software engineer',
    'intro' => 'I build extensions, integrations and automations for business processes. I work with Dynamics 365 Customer Service, Power Platform, Dataverse and Azure.',
    'diagram' => 'Example CRM and cloud architecture',
    'reference' => 'Microsoft reference architecture',
    'example' => 'In a typical workflow, a request enters the CRM. Business rules validate the data, automation routes the work, and an API connects systems that need to exchange information.',
    'steps' => [
        'intake' => 'Record a service request and track the case in the CRM.',
        'rules' => 'Validate data and apply business rules when the record changes.',
        'automation' => 'Send the request for approval or route it to the responsible team.',
        'integration' => 'Run an integration with another system through an API.',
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
