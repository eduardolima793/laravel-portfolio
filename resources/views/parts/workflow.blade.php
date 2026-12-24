@php($flows = __('automation.flows'))
<section class="workflow-console" aria-labelledby="workflow-console-title" data-workflow
    data-run="{{ __('automation.run') }}" data-pause="{{ __('automation.pause') }}"
    data-resume="{{ __('automation.resume') }}" data-replay="{{ __('automation.replay') }}"
    data-review="{{ __('automation.review') }}" data-complete="{{ __('automation.complete') }}">
    <div class="workflow-bar">
        <h2 id="workflow-console-title"><span class="workflow-signal" aria-hidden="true"></span>{{ __('automation.title') }}</h2>
        <span>{{ __('automation.demo') }}</span>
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
                <img src="{{ asset('visuals/workflow-sculpture.webp') }}" width="1536" height="1024" alt="">
                <code class="workflow-event">{{ $flow['event'] }}</code>
                <svg class="workflow-wires" viewBox="0 0 640 86" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M80 28C124 28 142 53 187 53H209C218 53 231 42 240 42 M240 42C288 42 301 62 336 62H360C377 62 383 31 400 31 M400 31C433 31 436 59 469 59H514C536 59 537 45 560 45" class="workflow-wire-bed"/>
                    <path d="M80 28C124 28 142 53 187 53H209C218 53 231 42 240 42" class="workflow-wire" data-wire="0" pathLength="100"/>
                    <path d="M240 42C288 42 301 62 336 62H360C377 62 383 31 400 31" class="workflow-wire" data-wire="1" pathLength="100"/>
                    <path d="M400 31C433 31 436 59 469 59H514C536 59 537 45 560 45" class="workflow-wire" data-wire="2" pathLength="100"/>
                    <path d="M470 59C495 59 502 76 536 76H606" class="workflow-wire-branch"/>
                    <g class="workflow-terminals">
                        <circle cx="80" cy="28" r="4"/><circle cx="240" cy="42" r="4"/>
                        <circle cx="400" cy="31" r="4"/><circle cx="560" cy="45" r="4"/><circle cx="606" cy="76" r="2"/>
                    </g>
                </svg>
            </div>
            <ol class="workflow-steps" aria-label="{{ __('automation.steps') }}">
                @foreach($flow['steps'] as [$tool, $label, $description])
                    <li>
                        <span class="workflow-static-node" data-static-node>{{ $tool }}</span>
                        <button class="workflow-node" type="button" data-node="{{ $loop->index }}" aria-controls="flow-copy-{{ $name }}-{{ $loop->index }}" hidden>{{ $tool }}</button>
                    </li>
                @endforeach
            </ol>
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
