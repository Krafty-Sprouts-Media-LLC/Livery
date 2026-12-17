{{-- A plain GET search, given its field's own id and value. --}}
<form class="search" role="search" action="{{ $site->url }}" method="get">
    <label for="{{ $id }}">{{ __('Search') }}</label>
    <div><input id="{{ $id }}" name="s" type="search" value="{{ $value }}"><button class="button" type="submit">{{ __('Search') }}</button></div>
</form>
