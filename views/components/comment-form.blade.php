{{--
    Core's comment form, laid out this theme's way: the comment, then the name, email address and website on one line
    where there is room, with their help in their labels. Written against contract 1 of core's comment-form, and it keeps
    what core's script and checks need: the fields' names and ids, <x-teme::comment-form-fields>, the form's action, the
    status line and every data-teme-* hook.
--}}
@php($reply = $form->parentId !== null)
<div class="teme-respond" id="respond" data-teme-respond>
    @unless ($form->standalone)
        <h{{ $level }} class="teme-respond-title" id="respond-h" tabindex="-1">{{ __('Leave a comment') }}</h{{ $level }}>
    @endunless
    @if ($closedToGuests)
        <p class="teme-signed-in-only">{{ __('Only people signed in to this site can comment here.') }}</p>
    @else
        <form class="teme-comment-form" method="post" action="{{ $form->action }}" novalidate aria-labelledby="{{ $form->standalone ? 'page-h' : 'respond-h' }}" data-teme-form>
            @if ($form->errors !== [])
                <div class="teme-errors" id="respond-errors" tabindex="-1" @if ($form->standalone) autofocus @endif>
                    <div role="alert">
                        <h{{ $level + 1 }}>{{ __('There’s a problem') }}</h{{ $level + 1 }}>
                        <ul>@foreach ($form->errors as $error)<li><a href="#{{ $error['target'] }}">{{ $error['message'] }}</a></li>@endforeach</ul>
                    </div>
                </div>
            @endif
            @unless ($form->standalone)
                <p class="teme-replying" data-teme-replying hidden>{{ __('Replying to') }} <a href="#respond"></a></p>
            @endunless
            @include('theme::partials.comment-field', ['id' => 'c-text', 'name' => 'text', 'label' => $reply ? __('Your reply') : __('Your comment'), 'textarea' => true])
            <div class="teme-guest" data-teme-guest>
                @include('theme::partials.comment-field', ['id' => 'c-name', 'name' => 'name', 'label' => __('Name'), 'autocomplete' => 'name'])
                @include('theme::partials.comment-field', ['id' => 'c-email', 'name' => 'email', 'label' => __('Email, never shown'), 'type' => 'email', 'autocomplete' => 'email'])
                @if ($form->askWebsite)
                    @include('theme::partials.comment-field', ['id' => 'c-url', 'name' => 'url', 'label' => __('Website, optional'), 'type' => 'url', 'autocomplete' => 'url', 'optional' => true])
                @endif
                <div class="teme-remember" data-teme-remember hidden>
                    <label><input type="checkbox" name="remember" value="1"> {{ __('Remember me in this browser') }}</label>
                    <p class="teme-hint">{{ __('Either way, this browser keeps a random key, so it can show you your own comment while it waits.') }}</p>
                </div>
            </div>
            <p class="teme-as" data-teme-as hidden>{{ __('You’re signed in, so you’ll comment as') }} <strong></strong>.</p>
            <x-teme::comment-form-fields :form="$form" />
            <p class="teme-privacy">{{ __('To fight spam, we keep your IP address and browser details for :days days, then delete them.', ['days' => $form->keepIpDays]) }}</p>
            <div class="teme-submit">
                <button class="button" type="submit">{{ $reply ? __('Post reply') : __('Post comment') }}</button>
                @unless ($form->standalone)
                    <button class="button quiet" type="button" data-teme-cancel hidden>{{ __('Cancel reply') }}</button>
                @endunless
                <p class="teme-status" role="status" data-teme-status></p>
            </div>
        </form>
    @endif
</div>
