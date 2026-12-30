<x-listing-header
    :title="$title ?? 'Appointments'"
    :description="$subtitle ?? 'Manage patient appointments'"
    section="Appointments"
    :total="$total ?? null"
    record-label="appointment"
>
    <x-slot:actions>
        @foreach($actions ?? [] as $action)
            <a href="{{ $action['url'] }}" 
               class="{{ $loop->first ? 'listing-primary-action' : 'listing-secondary-action' }}">
                {{ $action['label'] }}
            </a>
        @endforeach
    </x-slot:actions>
</x-listing-header>
