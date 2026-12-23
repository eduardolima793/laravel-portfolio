<?php

return [
    'role' => 'Engenheiro de software',
    'intro' => 'Desenvolvo extensões, integrações e automações para processos de negócio. Trabalho com Dynamics 365 Customer Service, Power Platform, Dataverse e Azure.',
    'diagram' => 'Exemplo de arquitetura CRM e cloud',
    'reference' => 'Arquitetura de referência da Microsoft',
    'example' => 'Num fluxo típico, um pedido entra no CRM. As regras validam os dados, a automação encaminha o trabalho e uma API liga os sistemas que precisam de trocar informação.',
    'steps' => [
        'intake' => 'Registar um pedido de serviço e acompanhar o caso no CRM.',
        'rules' => 'Validar dados e aplicar as regras de negócio quando o registo é atualizado.',
        'automation' => 'Enviar o pedido para aprovação ou para a equipa responsável.',
        'integration' => 'Executar a integração com outro sistema através de uma API.',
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
