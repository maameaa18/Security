@extends('layouts.app')

@section('title', 'Scan #'.$scan->id)

@section('content')
    <div class="page-heading"><div><p class="eyebrow">SCAN RESULT</p><h2 class="dashboard-heading">Scan #{{ $scan->id }}</h2><p class="dashboard-subtitle">Review the files, findings and status history from this analysis.</p></div><a class="btn btn--ghost" href="{{ route('scans.index') }}">← Scan history</a></div>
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
            <div class="notice notice--error">{{ $scan->error_message }}</div>
            <form method="POST" action="{{ route('scans.retry', $scan) }}">@csrf<button class="btn" type="submit">Retry scan</button></form>
        @elseif (in_array($scan->status, ['pending', 'running']))
            <p class="notice notice--info" role="status">{{ $scan->status === 'pending' ? 'Your scan is queued.' : 'Analyzing your PHP files.' }} This page refreshes automatically while you wait.</p>
        @endif
    </div>

    @foreach ($scan->scanFiles as $file)
        <div class="card">
            <div class="card__head">
                <h2 class="card__title">{{ $file->original_filename }}</h2>
                <span class="muted">{{ number_format($file->file_size / 1024, 1) }} KB · {{ $file->findings->count() }} findings</span>
            </div>

            @if ($file->findings->isEmpty())
                <p class="muted">{{ $scan->status === 'completed' ? 'No issues detected by the configured rules. This does not guarantee the file is secure.' : 'Results are not available for this file.' }}</p>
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
                        @if ($finding->history->isNotEmpty())
                            <details class="history"><summary>Status history</summary>
                                <ul>@foreach ($finding->history->sortByDesc('id') as $change)
                                    <li>{{ $change->created_at?->format('d M Y, H:i') }} UTC — {{ $change->user?->name ?? 'Deleted user' }}: {{ ucfirst($change->old_status) }} → {{ ucfirst($change->new_status) }}</li>
                                @endforeach</ul>
                            </details>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    @endforeach

    <a class="btn btn--ghost" href="{{ route('scans.index') }}">Back to scan history</a>
@endsection

@if (in_array($scan->status, ['pending', 'running']))
    @push('scripts')
        <script>setTimeout(() => window.location.reload(), 5000);</script>
    @endpush
@endif
