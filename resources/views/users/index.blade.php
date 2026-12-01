@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
    <h1 class="mb-4 text-2xl font-semibold">Daftar User</h1>

    <input type="text" id="cari" placeholder="Cari nama..."
        class="mb-4 w-full rounded border border-gray-300 px-3 py-2 text-sm">

    <table class="w-full overflow-hidden rounded bg-white text-left text-sm shadow">
        <thead class="bg-gray-100 text-gray-600">
            <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Role</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr class="border-t border-gray-100">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3">
                        @switch($user->role)
                            @case('admin')
                                <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">Admin</span>
                                @break

                            @case('operator')
                                <span class="rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">Operator</span>
                                @break

                            @default
                                <span class="rounded-full bg-gray-200 px-2 py-1 text-xs font-medium text-gray-700">User</span>
                        @endswitch
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada user.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@push('scripts')
    <script>
        const kolomCari = document.getElementById('cari');

        kolomCari.addEventListener('input', () => {
            const kata = kolomCari.value.toLowerCase();

            document.querySelectorAll('tbody tr').forEach((baris) => {
                baris.hidden = !baris.textContent.toLowerCase().includes(kata);
            });
        });
    </script>
@endpush
