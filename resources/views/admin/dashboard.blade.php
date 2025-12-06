@extends('templates.admin')

@section('content')
    @if (Session::get('success'))
        <div id="alert-success"
            class="flex items-start h-12 px-5 sm:items-center justify-between gap-3 mb-4 text-green-700 bg-green-100 border border-green-300 rounded-lg"
            role="alert">

            <div class="flex flex-row items-center gap-3">
                <i class="bi bi-info-circle text-lg"></i>
                <div class="text-md">
                    {{ Session::get('success') }}
                </div>
            </div>

            <button type="button" class="ml-auto text-green-700 hover:text-green-900 hover:bg-green-200 rounded p-1 transition"
                data-dismiss-target="#alert-success" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif
@endsection