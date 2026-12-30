@props(['query', 'prefix' => null])

@foreach ($query as $key => $value)
    @php($name = $prefix === null ? $key : $prefix.'['.$key.']')
    @if (is_array($value))
        <x-query-inputs :query="$value" :prefix="$name" />
    @elseif (is_scalar($value))
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endif
@endforeach
