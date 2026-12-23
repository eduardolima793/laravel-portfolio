@foreach(['github_url' => 'GitHub', 'linkedin_url' => 'LinkedIn'] as $key => $label)
    @if($profile->$key)
        <a class="profile-link" href="{{ $profile->$key }}">{{ $label }} <span aria-hidden="true">↗</span></a>
    @endif
@endforeach
