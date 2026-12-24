@php($flows = __('automation.flows'))
@php($crmIcons = ['dynamics-customer-service', 'dataverse', 'azure-service-bus', 'azure-functions'])
<section class="workflow-console" aria-labelledby="workflow-console-title" data-workflow
    data-run="{{ __('automation.run') }}" data-pause="{{ __('automation.pause') }}"
    data-resume="{{ __('automation.resume') }}" data-replay="{{ __('automation.replay') }}"
    data-review="{{ __('automation.review') }}" data-complete="{{ __('automation.complete') }}">
    <div class="workflow-bar">
        <h2 id="workflow-console-title"><span class="workflow-signal" aria-hidden="true"></span>{{ __('automation.title') }}</h2>
        <button type="button" class="motion-toggle" data-motion-toggle
            data-pause="{{ __('automation.motion_pause') }}" data-play="{{ __('automation.motion_resume') }}" hidden>
            <svg class="motion-pause" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 5v14m6-14v14"/></svg>
            <svg class="motion-play" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 5l11 7-11 7z"/></svg>
        </button>
    </div>
    <div class="workflow-scenarios" role="group" aria-label="{{ __('automation.scenario') }}" data-scenarios hidden>
        @foreach($flows as $name => $flow)
            <button type="button" data-scenario="{{ $name }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-controls="flow-{{ $name }}">{{ $flow['title'] }}</button>
        @endforeach
    </div>
    @foreach($flows as $name => $flow)
        <div id="flow-{{ $name }}" class="workflow-flow" data-flow="{{ $name }}"
            @if(isset($flow['review_step'])) data-review-step="{{ $flow['review_step'] }}" @endif
            @unless($loop->first) hidden @endunless>
            <div class="workflow-stage">
                <svg class="workflow-wires" viewBox="0 0 640 270" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <path id="wire-{{ $name }}-0" d="M106 135H196Q212 135 212 119V61Q212 45 228 45H320" pathLength="100"/>
                        <path id="wire-{{ $name }}-1" d="M320 45H409Q425 45 425 61V119Q425 135 441 135H534" pathLength="100"/>
                        <path id="wire-{{ $name }}-2" d="M534 135H443Q427 135 427 151V209Q427 225 411 225H320" pathLength="100"/>
                    </defs>
                    <path class="workflow-branch" d="M0 180H120Q136 180 136 196V233Q136 249 152 249H246M394 23H512Q528 23 528 39V61Q528 77 544 77H640"/>
                    @foreach(range(0, 2) as $wire)
                        <use class="workflow-wire-bed" href="#wire-{{ $name }}-{{ $wire }}"/>
                        <use class="workflow-wire-ambient" href="#wire-{{ $name }}-{{ $wire }}"/>
                        <use class="workflow-wire" data-wire="{{ $wire }}" href="#wire-{{ $name }}-{{ $wire }}"/>
                    @endforeach
                </svg>
                <ol class="workflow-steps" aria-label="{{ __('automation.steps') }}">
                    @foreach($flow['steps'] as [$tool, $label, $description])
                        <li>
                            <span class="workflow-static-node" data-static-node>{{ $tool }}</span>
                            <button class="workflow-node" type="button" data-node="{{ $loop->index }}"
                                aria-controls="flow-copy-{{ $name }}-{{ $loop->index }}" hidden>
                                @if($name === 'crm')
                                    <img src="{{ asset('architecture-icons/'.$crmIcons[$loop->index].'.svg') }}" alt="" width="24" height="24">
                                @else
                                    <span class="workflow-node-port" aria-hidden="true"></span>
                                @endif
                                <span><strong>{{ $tool }}</strong><small>{{ $label }}</small></span>
                            </button>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="workflow-details">
                <div class="workflow-copy" aria-live="polite">
                    @foreach($flow['steps'] as [$tool, $label, $description])
                        <div id="flow-copy-{{ $name }}-{{ $loop->index }}" data-copy="{{ $loop->index }}">
                            <strong>{{ $label }}</strong>
                            <p>{{ $description }}</p>
                        </div>
                    @endforeach
                    <span class="workflow-complete" data-done hidden>{{ __('automation.complete') }}</span>
                </div>
                <button class="workflow-run" type="button" data-play hidden>
                    <span aria-hidden="true">▷</span><span data-play-label>{{ __('automation.run') }}</span>
                </button>
            </div>
        </div>
    @endforeach
</section>
