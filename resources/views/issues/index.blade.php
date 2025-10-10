
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-5 text-muted">Issues</h2>
    </x-slot>

    @can('create', \App\Models\IssueTransaction::class)
        <div class="mb-3">
            <a href="{{ route('issues.create') }}" class="btn btn-primary">New Issue</a>
            <a href="{{ route('issues.history') }}" class="btn btn-outline-primary">My History</a>
        </div>
    @endcan

    {{-- @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif --}}

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Issuer</th>
                    <th>Date</th>
                    <th style="text-align: center">Total Items</th>
                    <th style="text-align: center">Status</th>
                    {{-- <th>Actions</th> --}}
                </tr>
            </thead>
            <tbody>
                @forelse($issues as $issue)
                    <tr>
                        <td>{{ $issue->id }}</td>
                        <td>{{ $issue->user->name }}</td>
                        <td>{{ $issue->transaction_date }}</td>
                        <td style="text-align: right">{{ $issue->total_items }}</td>
                        <td style="text-align: center">
                            <span class="badge {{ $issue->status === 'approved' ? 'bg-success' : ($issue->status === 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                {{ ucfirst($issue->status) }}
                            </span>
                        </td>
                        {{-- <td>
                            @if (auth()->id() === $issue->user_id || auth()->user()->hasRole('admin'))
                                <a href="#" class="btn btn-sm btn-outline-info">View</a>
                            @endif
                        </td> --}}
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No issues found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $issues->links() }}
</x-app-layout>