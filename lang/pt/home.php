<?php

return [
    'about_studies' => 'Projetos que explicam o meu percurso',
    'role' => 'Engenheiro de software',
    'intro' => 'No meu trabalho atual, faço arquitetura e desenvolvimento de soluções para Dynamics 365 Customer Service e Marketing, ligando processos, dados e eventos a serviços em Azure. Ao longo do meu percurso, também trabalhei com Dynamics 365 Sales.',
    'tools' => 'Tecnologias e ferramentas',
    'diagram' => 'Exemplo de arquitetura CRM e cloud',
    'reference' => 'O que é a Microsoft Power Platform',
    'model_driven' => 'Aplicações model-driven',
    'events' => 'Eventos · APIs · Integrações',
    'workflow' => 'Como funciona',
    'example' => 'Processo de negócio ilustrativo. Uma alteração numa aplicação model-driven pode gerar um evento, desencadear uma aprovação e enviar trabalho para Azure.',
    'steps' => [
        'intake' => 'Registar um pedido de serviço e acompanhar o caso no CRM.',
        'rules' => 'Validar dados e aplicar as regras de negócio quando o registo é atualizado.',
        'automation' => 'Enviar o pedido para aprovação ou para a equipa responsável.',
        'integration' => 'Uma alteração relevante é publicada no Service Bus. Uma Azure Function processa o evento e integra com a API de destino.',
    ],
    'delivery' => [
        'title' => 'Infraestrutura e observabilidade',
        'body' => 'Uso Pulumi como ferramenta de infraestrutura como código e New Relic no trabalho de observabilidade. Também tenho experiência com pipelines de CI/CD em Azure DevOps.',
        'stack' => 'Pulumi · New Relic · Azure DevOps',
    ],
    'data' => 'Dados e regras de negócio',
    'automation' => 'Fluxos e tarefas',
    'integration' => 'APIs e integrações',
    'practice' => 'O que faço',
    'dynamics' => [
        'title' => 'Extensões CRM',
        'body' => 'Personalizo o Dynamics 365 Customer Service com plugins e código ligados a processos de negócio.',
        'stack' => 'Dynamics 365 · C# · JavaScript',
    ],
    'flows' => [
        'title' => 'Automação de processos',
        'body' => 'Uso dados do Dataverse para desencadear fluxos e automatizar tarefas com Power Automate.',
        'stack' => 'Power Platform · Dataverse',
    ],
    'azure' => [
        'title' => 'APIs e integrações',
        'body' => 'Desenvolvo e testo APIs e integrações em Azure, incluindo funções e gestão de APIs.',
        'stack' => 'Azure Functions · API Management · SQL',
    ],
];
