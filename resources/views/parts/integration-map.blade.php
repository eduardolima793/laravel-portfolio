@php
    $nodes = [
        'event' => [__('automation.event'), null],
        'bus' => ['Azure Service Bus', 'azure-service-bus'],
        'trigger' => ['Azure Functions', 'azure-functions'],
        'crm' => ['Dynamics 365', null],
        'data' => ['Dataverse', 'dataverse'],
        'plugin' => [__('automation.plugin'), null],
        'automation' => ['Power Automate', 'power-automate'],
        'outbound' => [__('automation.outbound'), null],
    ];
    $paths = [
        'M110 45H330',
        'M330 45H550',
        'M550 45V127Q550 135 542 135H330',
        'M330 135V225',
        'M330 225V270H118Q110 270 110 278V315',
        'M330 225V315',
        'M330 225V270H542Q550 270 550 278V315',
    ];
@endphp
<figure class="integration-map" role="img" aria-label="{{ __('automation.map_description') }}">
    <svg class="integration-map-lines" viewBox="0 0 660 360" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            @foreach($paths as $path)
                <path id="integration-edge-{{ $loop->index }}" d="{{ $path }}" pathLength="100" vector-effect="non-scaling-stroke"/>
            @endforeach
        </defs>
        <g class="integration-map-cables">
            @foreach($paths as $path)
                <use href="#integration-edge-{{ $loop->index }}"/>
            @endforeach
        </g>
        <g class="integration-map-packets">
            @foreach($paths as $path)
                <use href="#integration-edge-{{ $loop->index }}"/>
            @endforeach
        </g>
    </svg>
    <ol class="integration-map-nodes" aria-hidden="true">
        @foreach($nodes as $node => [$name, $icon])
            <li data-node="{{ $node }}">
                <span class="integration-node">
                    @if($icon)
                        <img src="{{ asset('architecture-icons/'.$icon.'.svg') }}" alt="" width="24" height="24">
                    @else
                        <span class="integration-node-mark" aria-hidden="true"></span>
                    @endif
                    <span>{{ $name }}</span>
                </span>
            </li>
        @endforeach
    </ol>
</figure>
