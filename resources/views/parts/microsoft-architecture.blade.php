<figure class="architecture-hero">
    <figcaption>{{ __('home.diagram') }}</figcaption>
    <div class="architecture-map">
        <div class="architecture-model">
            <strong>Dynamics 365 · {{ __('home.model_driven') }}</strong>
            <div class="architecture-apps">
                @foreach(['dynamics-sales' => 'Sales', 'dynamics-customer-service' => 'Customer Service', 'dynamics-customer-insights' => 'Marketing'] as $icon => $appName)
                    <div><img src="/architecture-icons/{{ $icon }}.svg" alt="" width="28" height="28"><small>{{ $appName }}</small></div>
                @endforeach
            </div>
        </div>
        <div class="architecture-arrow" aria-hidden="true"></div>
        <div class="architecture-node architecture-core">
            <img src="/architecture-icons/dataverse.svg" alt="" width="42" height="42">
            <div><strong>Dataverse</strong><small>{{ __('home.data') }} · C# plugins</small></div>
        </div>
        <div class="architecture-fork" aria-hidden="true"></div>
        <div class="architecture-output">
            <div class="architecture-node">
                <img src="/architecture-icons/power-automate.svg" alt="" width="37" height="37">
                <div><strong>Power Automate</strong><small>{{ __('home.automation') }}</small></div>
            </div>
            <div class="architecture-node">
                <img src="/architecture-icons/azure-service-bus.svg" alt="" width="37" height="37">
                <div><strong>Azure Cloud</strong><small>Service Bus · Functions</small><small>{{ __('home.events') }}</small></div>
            </div>
        </div>
    </div>
    <a class="architecture-attribution" href="https://learn.microsoft.com/en-us/power-platform/developer/get-started" target="_blank" rel="noopener noreferrer">{{ __('home.reference') }} <span aria-hidden="true">↗</span></a>
</figure>