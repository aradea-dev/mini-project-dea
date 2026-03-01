

@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">📩 Data Contact</h1>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" class="mb-5">
        <input type="text" name="search" placeholder="Cari nama/email..."
               value="{{ request('search') }}"
               class="border p-2 rounded w-1/3">
        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Search
        </button>
    </form>

    {{-- TABLE --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <a href="/admin/contacts/export"
           class="bg-green-500 text-white px-4 py-2 rounded mb-3 inline-block">
           Export to CSV
        </a>
        <table class="w-full text-sm">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Pesan</th>
                    <th class="p-3 text-center" colspan="2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($contacts as $contact)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">{{ $contact->name }}</td>
                    <td class="p-3">{{ $contact->email }}</td>
                    <td class="p-3">{{ $contact->message }}</td>
                    <td class="p-3">
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs" 
                                onclick="openEditModal({{ $contact->id }}, '{{ $contact->name }}', '{{ $contact->email }}', '{{ $contact->message }}')">
                            Edit
                        </button>
                    </td>
                    <td class="p-3 text-center">

                        <form action="/admin/contacts/{{ $contact->id }}" method="POST"
                              onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center p-4 text-gray-500">
                        Belum ada data
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-5">
        {{ $contacts->links() }}
    </div>


    <div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" onclick="closeEditModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                
                <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                    <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Edit Contact</h3>
                    
                    <div class="mt-4 space-y-4">
                        <input type="hidden" id="edit_id">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" id="edit_name" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="edit_email" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="updateContact()" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Simpan Perubahan
                    </button>
                    <button type="button" onclick="closeEditModal()" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection


 @push('scripts')
    <script src="{{ asset('js/admin-contacts.js') }}"></script>
@endpush

<!-- <!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body style="background:#f9fafb; font-family:sans-serif;">

<div style="max-width:900px; margin:50px auto; background:white; padding:20px; border-radius:10px; box-shadow:0 5px 20px rgba(0,0,0,0.1);">

    <h2 style="margin-bottom:20px;">📩 Data Contact</h2>

    @if (session('success'))
        <div style="background:#d1fae5; padding:10px; margin-bottom:15px; border-radius:5px;">
            {{ session('success') }}
        </div>
    @endif

    <table width="100%" cellspacing="0">
        <tr style="background:#f3f4f6;">
            <th align="left" style="padding:10px;">Name</th>
            <th align="left" style="padding:10px;">Email</th>
            <th align="left" style="padding:10px;">Message</th>
            <th style="padding:10px;">Action</th>
        </tr>

        @foreach ($contacts as $contact)
        <tr style="border-top:1px solid #eee;">
            <td style="padding:10px;">{{ $contact->name }}</td>
            <td style="padding:10px;">{{ $contact->email }}</td>
            <td style="padding:10px;">{{ $contact->message }}</td>
            <td style="padding:10px; text-align:center;">
                <form action="/admin/contacts/{{ $contact->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button style="background:red; color:white; border:none; padding:5px 10px; border-radius:5px;">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html> -->



<!-- <x-app-layout>
    <div class="max-w-5xl mx-auto py-10">

        <h2 class="text-2xl font-bold mb-6">📩 Data Contact</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-lg rounded-xl overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Pesan</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($contacts as $contact)
                    <tr class="border-t hover:bg-gray-50 transition">
                        <td class="p-3">{{ $contact->name }}</td>
                        <td class="p-3">{{ $contact->email }}</td>
                        <td class="p-3">{{ $contact->message }}</td>
                        <td class="p-3 text-center">
                            <form action="/admin/contacts/{{ $contact->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>
</x-app-layout> -->