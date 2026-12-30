@extends('includePage')

@section('content')
<main class="mx-auto max-w-4xl space-y-4 p-6">
    <h1 class="text-2xl font-bold text-slate-900">Laboratory reports</h1>
    <p class="text-slate-700">This legacy report template no longer displays placeholder metrics. The live, database-backed report is available from the reports center.</p>
    <a class="inline-block rounded bg-blue-700 px-4 py-2 text-white" href="{{ route('reports.lab') }}">Open laboratory report</a>
</main>
@endsection
