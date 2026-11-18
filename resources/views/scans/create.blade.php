@extends('layouts.app')

@section('title', 'Upload')

@section('content')
    <div class="card">
        <h2 class="card__title">Scan PHP files</h2>
        <p class="muted">Choose up to 10 files ending in .php, each 1 MB or smaller. Files are read as text and never run.</p>

        @if ($errors->any())
            <div class="notice notice--error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- enctype="multipart/form-data" is what lets a form send files. --}}
        <form class="form" method="POST" action="{{ route('scans.store') }}" enctype="multipart/form-data">
            @csrf

            <label class="form__label" for="files">PHP files</label>
            <input class="form__file" type="file" id="files" name="files[]" accept=".php" multiple required>

            <button class="btn" type="submit">Upload and scan</button>
        </form>
    </div>
@endsection
