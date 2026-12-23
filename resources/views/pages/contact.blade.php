<x-layout :profile="$profile">
<section class="split contact">
<div><h1>{{ __('site.contact') }}</h1><p>{{ __('site.form') }}</p></div>
<form method="POST" action="{{ route('submit',app()->getLocale()) }}">
@csrf
@if(session('received'))<p role="status">{{ __('site.received') }}</p>@endif
@if($errors->any())<p role="alert">{{ $errors->first('submission')?:__('site.invalid') }}</p>@endif
<div hidden aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
@foreach(['name'=>100,'email'=>254,'subject'=>160,'message'=>5000] as $key=>$max)
<label for="{{ $key }}">{{ __('site.'.$key) }}</label>
@if($key==='message')
<textarea rows="6" required maxlength="5000" name="message" id="message" @error('message') aria-invalid="true" aria-describedby="error-message" @enderror>{{ is_string(old('message'))?old('message'):'' }}</textarea>
@else
<input id="{{ $key }}" name="{{ $key }}" type="{{ $key==='email'?'email':'text' }}" maxlength="{{ $max }}" @required($key!=='subject') value="{{ is_string(old($key))?old($key):'' }}" @error($key) aria-invalid="true" aria-describedby="error-{{ $key }}" @enderror>
@endif
@error($key)<span class="error" id="error-{{ $key }}">{{ $message }}</span>@enderror
@endforeach
<div class="flex items-start gap-3 my-6">
<input type="checkbox" required name="privacy" id="privacy" value="1" @checked(old('privacy'))>
<label for="privacy">{{ __('site.agree') }} <a href="{{ route('privacy',app()->getLocale()) }}">{{ __('site.notice') }}</a>.</label></div>
@error('privacy')<span class="error">{{ $message }}</span>@enderror
<button class="button">{{ __('site.send') }} <x-arrow/></button>
</form>
</section>
</x-layout>
