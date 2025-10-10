
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-5 text-muted">Donations</h2>
    </x-slot>

    @can('create', \App\Models\DonationTransaction::class)
        <div class="mb-3">
            <a href="{{ route('donations.create') }}" class="btn btn-primary">New Donation</a>
            <a href="{{ route('donations.history') }}" class="btn btn-outline-primary">My History</a>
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
                    <th>Donator</th>
                    <th>Date</th>
                    <th style="text-align: center">Total Items</th>
                    <th style="text-align: center">Status</th>
                    {{-- <th>Actions</th> --}}
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $donation)
                    <tr>
                        <td>{{ $donation->id }}</td>
                        <td>{{ $donation->user->name }}</td>
                        <td>{{ $donation->transaction_date }}</td>
                        <td style="text-align: right">{{ $donation->total_items }}</td>
                        <td style="text-align: center">
                            <span class="badge {{ $donation->status === 'approved' ? 'bg-success' : ($donation->status === 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                {{ ucfirst($donation->status) }}
                            </span>
                        </td>
                        {{-- <td>
                            @if (auth()->id() === $donation->user_id || auth()->user()->hasRole('admin'))
                                <a href="#" class="btn btn-sm btn-outline-info">View</a>
                            @endif
                        </td> --}}
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No donations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $donations->links() }}
</x-app-layout>