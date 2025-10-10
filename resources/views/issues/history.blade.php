
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-5 text-muted">Issue History</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Total Items</th>
                    <th>Status</th>
                    <th>Items</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($history as $issue)
                    <tr>
                        <td>{{ $issue->id }}</td>
                        <td>{{ $issue->transaction_date }}</td>
                        <td>{{ $issue->total_items }}</td>
                        <td>
                            <span class="badge {{ $issue->status === 'approved' ? 'bg-success' : ($issue->status === 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                {{ ucfirst($issue->status) }}
                            </span>
                        </td>
                        <td>
                            <ul class="list-unstyled mb-0">
                                @foreach($issue->items as $item)
                                    <li>{{ $item->product->name }}: {{ $item->quantity }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-info">View Details</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No issue history found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $history->links() }}
</x-app-layout>