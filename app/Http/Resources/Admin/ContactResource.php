<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pengirim' => $this->name, // Mengubah 'name' jadi 'pengirim'
            'email_kontak' => $this->email,
            'isi_pesan' => $this->message,
            'tanggal' => $this->created_at->format('d M Y'), // Format tanggal rapi
        ];
    }
}
