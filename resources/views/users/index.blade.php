<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fs-5 text-muted">Users Management</h2>
        </div>
    </x-slot>

    {{-- Admin-only Create User button --}}
    @if(auth()->check() && auth()->user()->hasRole('admin'))
    <a href="{{ route('users.create') }}" class="btn btn-sm btn-success mb-3">
        <i class="bi bi-plus-circle"></i> Create User
    </a>
    @endif

    {{-- 
    @if (session('success'))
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

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Roles</th>
                            <th>Permissions</th>
                            @if(auth()->check() && auth()->user()->hasRole('admin'))
                            <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>

                            {{-- Roles --}}
                            <td>
                                @foreach($user->roles as $role)
                                    <span class="badge bg-primary">
                                        {{ $role->name }}
                                        @if(auth()->check() && auth()->user()->hasRole('admin'))
                                            <form action="{{ route('users.removeRole', [$user, $role->id]) }}" method="POST" class="d-inline ms-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-xs">x</button>
                                            </form>
                                        @endif
                                    </span>
                                @endforeach
                            </td>

                            {{-- Permissions --}}
                            <td>
                                @foreach($user->permissions as $permission)
                                    <span class="badge bg-secondary">
                                        {{ $permission->name }}
                                        @if(auth()->check() && auth()->user()->hasRole('admin'))
                                            <form action="{{ route('users.removePermission', [$user, $permission->id]) }}" method="POST" class="d-inline ms-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-xs">x</button>
                                            </form>
                                        @endif
                                    </span>
                                @endforeach
                            </td>

                            {{-- Admin-only assign forms --}}
                            @if(auth()->check() && auth()->user()->hasRole('admin'))
                            <td>
                                {{-- Assign Role --}}
                                <form method="POST" action="{{ route('users.assignRole', $user) }}" class="d-inline mb-1">
                                    @csrf
                                    <select name="role" class="form-select form-select-sm d-inline-block w-auto">
                                        <option value="">Select Role</option>
                                        @foreach($roles as $role)
                                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-success">Assign</button>
                                </form>

                                {{-- Assign Permission --}}
                                <form method="POST" action="{{ route('users.assignPermission', $user) }}" class="d-inline">
                                    @csrf
                                    <select name="permission" class="form-select form-select-sm d-inline-block w-auto">
                                        <option value="">Select Permission</option>
                                        @foreach($permissions as $perm)
                                        <option value="{{ $perm->name }}">{{ $perm->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-info">Add</button>
                                </form>
                            </td>
                            @endif

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
