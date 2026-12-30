@extends('includePage')

@section('content')
<main class="mx-auto max-w-2xl p-8 text-center">
    <h1 class="text-2xl font-semibold text-slate-900">Account pending approval</h1>
    <p class="mt-3 text-slate-600">Your account is awaiting administrator approval. You will be able to access the system after an administrator assigns your role.</p>
    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button type="submit" class="rounded bg-slate-900 px-4 py-2 font-semibold text-white">Sign out</button>
    </form>
</main>
@endsection
