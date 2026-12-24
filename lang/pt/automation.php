<?php

return [
    'lead' => 'Desenho e implemento soluções de CRM, automações e integrações orientadas a eventos com Dynamics 365, Power Platform e Azure.',
    'title' => 'Mapa de integrações',
    'theme_light' => 'Ativar modo claro',
    'theme_dark' => 'Ativar modo escuro',
    'motion_pause' => 'Pausar animação de fundo',
    'motion_resume' => 'Retomar animação de fundo',
    'scenario' => 'Cenário de automação',
    'run' => 'Executar fluxo',
    'pause' => 'Pausar',
    'resume' => 'Continuar',
    'replay' => 'Repetir fluxo',
    'review' => 'Aprovar e continuar',
    'complete' => 'Fluxo concluído',
    'architecture' => 'Arquitetura Dynamics 365 e Azure',
    'all' => 'Ver todos',
    'steps' => 'Etapas do fluxo',
    'flows' => [
        'crm' => [
            'title' => 'CRM e Azure',
            'steps' => [
                ['Dynamics 365', 'Pedido recebido', 'Um pedido de suporte entra no Dynamics 365 Customer Service.'],
                ['Dataverse · C#', 'Validar dados', 'Um plugin valida os campos antes de emitir o evento.'],
                ['Azure Service Bus', 'Distribuir evento', 'A fila separa o CRM do serviço que trata o pedido.'],
                ['Azure Functions', 'Criar tarefa', 'Uma função recebe o evento e cria uma tarefa para a equipa responsável.'],
            ],
        ],
        'transcription' => [
            'title' => 'Transcrição e IA',
            'steps' => [
                ['Softr', 'Receber áudio', 'Um ficheiro de áudio entra pelo formulário.'],
                ['Make', 'Orquestrar', 'O fluxo encaminha o áudio para transcrição e recebe o texto.'],
                ['ChatGPT', 'Resumir', 'O modelo gera um resumo a partir do texto.'],
                ['Airtable · Softr', 'Disponibilizar', 'A transcrição e o resumo ficam disponíveis na interface.'],
            ],
        ],
        'newsletter' => [
            'title' => 'Newsletter',
            'steps' => [
                ['Make', 'Recolher', 'O fluxo recolhe os artigos e as novidades da edição.'],
                ['Make', 'Preparar edição', 'Os conteúdos ficam reunidos num rascunho.'],
                ['Revisão editorial', 'Rever rascunho', 'A automação espera pela aprovação de quem publica.'],
                ['Substack', 'Publicar edição', 'A edição aprovada é publicada no Substack.'],
            ],
            'review_step' => 2,
        ],
    ],
];
