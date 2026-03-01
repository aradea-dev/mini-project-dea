<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\ContactResource;

class ContactController extends Controller
{
    public function index(Request $request)
        {
            $query = Contact::query();

            // SEARCH
            if ($request->search) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%');
            }

            // PAGINATION
            $contacts = $query->latest()->paginate(5);

            return view('admin.contacts.index', compact('contacts'));
        }

    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }

    public function export()
    {
        $contacts = Contact::all();

        $filename = "contacts.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($contacts) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Name', 'Email', 'Message']);

            foreach ($contacts as $c) {
                fputcsv($file, [
                    $c->name,
                    $c->email,
                    $c->message
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function indexApi()
    {
        $contacts = Contact::latest()->get();
        // Menggunakan Resource untuk membungkus data
        return ContactResource::collection($contacts);
    }

    public function destroyApi($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kontak berhasil dihapus tanpa reload!'
        ]);
    }


    public function updateApi(Request $request, $id)
    {
        // 1. Validasi input agar data tidak ngawur
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        // 2. Cari datanya, jika tidak ada kirim error 404
        $contact = Contact::findOrFail($id);

        // 3. Update datanya
        $contact->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // 4. Kirim respon sukses ke JavaScript
        return response()->json([
            'status' => 'success',
            'message' => 'Kontak ' . $contact->name . ' berhasil diperbarui!'
        ]);
    }


}