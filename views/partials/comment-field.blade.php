{{-- One field of the comment form, given its $id, $name and $label, the form's $form, and optionally $type, $autocomplete, $optional and $textarea. When the form comes back refused, its error stands between its label and its box. --}}
@php
    $refused = collect($form->errors)->first(fn (array $error): bool => $error['field'] === $name);
    $optional ??= false;
    $type ??= 'text';
@endphp
<div class="teme-field">
    <label for="{{ $id }}">{{ $label }}</label>
    @if ($refused !== null)
        <p class="teme-error" id="{{ $id }}-error"><span class="teme-sr-only">{{ __('Error:') }} </span>{{ $refused['message'] }}</p>
    @endif
    @if ($textarea ?? false)
        <textarea id="{{ $id }}" name="{{ $name }}" rows="4"@if ($refused !== null) aria-invalid="true" aria-describedby="{{ $id }}-error"@endif required>{{ $form->values[$name] ?? '' }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"@if ($type !== 'text') spellcheck="false" autocapitalize="off"@endif @if ($refused !== null) aria-invalid="true" aria-describedby="{{ $id }}-error"@endif @unless ($optional) required @endunless value="{{ $form->values[$name] ?? '' }}">
    @endif
</div>
