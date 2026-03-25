<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssetRequest extends FormRequest
{
    public function authorize()
    {
        // Pastikan hanya superadmin yang dapat mengakses
        return true; 
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|in:fasilitas,ruangan,laboratorium',
            'status' => 'required|in:aktif,non-aktif',
            'description' => 'nullable|string',
        ];
    }
    
    // Menambahkan pesan validasi kustom jika diperlukan
    public function messages()
    {
        return [
            'name.required' => 'Nama aset harus diisi.',
            'category.required' => 'Kategori aset harus dipilih.',
            'status.required' => 'Status aset harus dipilih.',
        ];
    }
}
