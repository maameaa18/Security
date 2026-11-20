@extends('layouts.app')

@section('title', 'Scan #'.$scan->id)

@section('content')
    <div class="card">
        <div class="card__head">
            <h2 class="card__title">Summary</h2>
            <span class="badge badge--{{ $scan->status }}">{{ ucfirst($scan->status) }}</span>
        </div>

        <p class="muted">
            Uploaded {{ $scan->created_at?->format('d M Y, H:i') }}
            @if ($scan->completed_at)
                · finished {{ $scan->completed_at->format('H:i:s') }}
            @endif
        </p>

        @if ($scan->status === 'failed')
            <div class="notice notice--error">
                {{ $scan->error_message ?: 'The scan could not be completed.' }}
                Any results below may be incomplete, so do not treat this code as safe.
            </div>
        @elseif ($scan->status !== 'completed')
            <div class="notice notice--error">This scan has not finished yet.</div>
        @endif
    </div>

    @foreach ($scan->scanFiles as $file)
        <div class="card">
            <div class="card__head">
                <h2 class="card__title">{{ $file->original_filename }}</h2>
                <span class="muted">{{ number_format($file->file_size / 1024, 1) }} KB · {{ $file->findings->count() }} findings</span>
            </div>

            @if ($file->findings->isEmpty())
                {{-- "No problems" is only true when the scan actually completed. --}}
                @if ($scan->status === 'completed')
                    <p class="muted">No problems found in this file.</p>
                @else
                    <p class="muted">This file was not fully scanned, so there are no results for it.</p>
                @endif
            @else
                @foreach ($file->findings->sortBy('line_number') as $finding)
                    <div class="finding">
                        <div class="finding__head">
                            <span class="badge badge--{{ $finding->severity }}">{{ ucfirst($finding->severity) }}</span>
                            <strong>{{ $finding->title }}</strong>
                            @if ($finding->line_number)
                                <span class="muted">line {{ $finding->line_number }}</span>
                            @endif
                            <span class="muted">{{ $finding->rule_id }}</span>
                        </div>
                        <p>{{ $finding->description }}</p>
                        @if ($finding->recommendation)
                            <p class="muted"><strong>How to fix:</strong> {{ $finding->recommendation }}</p>
                        @endif

                        @include('partials.finding-status', ['finding' => $finding])
                    </div>
                @endforeach
            @endif
        </div>
    @endforeach

    <a class="btn btn--ghost" href="{{ route('scans.index') }}">Back to scan history</a>
@endsection
