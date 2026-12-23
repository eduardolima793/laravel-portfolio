<x-layout><article class="reading"><h1>{{ __('site.privacy') }}</h1>
<div class="prose">
@if(app()->isLocale('pt'))
<h2>Mensagens</h2><p>Eduardo Lima usa o nome, o email, o assunto opcional e a mensagem para responder ao seu contacto. O site guarda estes dados, a data de leitura desta informação e o estado da notificação numa base de dados de acesso restrito. Evite enviar dados sensíveis.</p>
<p>Quando o envio por email está ativo, o fornecedor de correio e o Gmail processam a notificação. As mensagens podem ser eliminadas pelo administrador. O prazo de conservação está em revisão. Para pedir acesso, correção ou eliminação, use o <a href="{{ route('contact','pt') }}">formulário de contacto</a>.</p>
<h2>Cookies e segurança</h2><p>Usamos cookies técnicos de sessão e proteção do formulário. O limite de pedidos usa temporariamente uma chave derivada do endereço IP. Não usamos publicidade nem ferramentas de análise de visitantes.</p>
@elseif(app()->isLocale('de'))
<h2>Nachrichten</h2><p>Eduardo Lima verwendet Ihren Namen, Ihre E-Mail-Adresse, den optionalen Betreff und Ihre Nachricht, um Ihre Anfrage zu beantworten. Die Website speichert diese Angaben, den Zeitpunkt Ihrer Bestätigung und den Benachrichtigungsstatus in einer zugriffsgeschützten Datenbank. Bitte übermitteln Sie keine sensiblen Daten.</p>
<p>Wenn der E-Mail-Versand aktiviert ist, verarbeiten der Versanddienst und Gmail die Benachrichtigung. Der Administrator kann Nachrichten löschen. Die Aufbewahrungsdauer wird derzeit geprüft. Für Auskunft, Berichtigung oder Löschung nutzen Sie das <a href="{{ route('contact','de') }}">Kontaktformular</a>.</p>
<h2>Cookies und Sicherheit</h2><p>Die Website verwendet technisch erforderliche Cookies für die Sitzung und den Formularschutz. Zur Begrenzung der Anfragen wird vorübergehend ein aus Ihrer IP-Adresse abgeleiteter Schlüssel verwendet. Die Website verwendet weder Werbung noch Besucheranalysen.</p>
@elseif(app()->isLocale('fr'))
<h2>Messages</h2><p>Eduardo Lima utilise votre nom, votre adresse e-mail, l’objet facultatif et votre message pour répondre à votre demande. Le site conserve ces informations, la date à laquelle vous avez confirmé avoir lu cette notice et l’état de la notification dans une base de données à accès restreint. Évitez de transmettre des données sensibles.</p>
<p>Lorsque l’envoi par e-mail est activé, le fournisseur de messagerie sortante et Gmail traitent la notification. L’administrateur peut supprimer les messages. La durée de conservation est en cours de révision. Pour demander l’accès à vos données, leur rectification ou leur suppression, utilisez le <a href="{{ route('contact','fr') }}">formulaire de contact</a>.</p>
<h2>Cookies et sécurité</h2><p>Le site utilise des cookies techniques pour la session et la protection du formulaire. La limitation des requêtes utilise temporairement une clé dérivée de votre adresse IP. Le site n’utilise ni publicité ni outil de mesure d’audience.</p>
@else
<h2>Messages</h2><p>Eduardo Lima uses your name, email address, optional subject and message to respond to your enquiry. The site stores these details, the time you acknowledged this notice and the notification status in a restricted database. Please leave out sensitive information.</p>
<p>When email delivery is enabled, the outgoing mail provider and Gmail process the notification. The administrator can delete messages. The retention period is under review. To request access, correction or deletion, use the <a href="{{ route('contact','en') }}">contact form</a>.</p>
<h2>Cookies and security</h2><p>This site uses technical cookies for sessions and form protection. Rate limiting temporarily uses a key derived from your IP address. There is no advertising or visitor analytics.</p>
@endif</div></article></x-layout>
