@foreach(['github_url' => 'GitHub', 'linkedin_url' => 'LinkedIn'] as $key => $label)
    @if($profile->$key)
        <a class="profile-link" href="{{ $profile->$key }}" target="_blank" rel="noopener noreferrer">{{ $label }} <span aria-hidden="true">↗</span></a>
    @endif
@endforeach
