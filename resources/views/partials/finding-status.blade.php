{{-- A small form to change one finding's status. --}}
<form class="status-form" method="POST" action="{{ route('findings.update', $finding) }}">
    @csrf
    @method('PATCH')
    <select name="status" aria-label="Status">
        @foreach (\App\Models\Finding::STATUSES as $status)
            <option value="{{ $status }}" @selected($finding->status === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <button class="btn btn--small" type="submit">Save</button>
</form>
