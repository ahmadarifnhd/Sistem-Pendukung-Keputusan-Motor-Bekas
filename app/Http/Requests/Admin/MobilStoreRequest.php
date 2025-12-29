<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MobilStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'nopol' => ['required', Rule::unique('mobils', 'nopol')],
            'nama' => 'required',  // Tidak perlu unique - bisa duplikat
            'slug' => 'nullable',  // Tidak perlu unique - bisa duplikat
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'harga' => 'required|numeric',
            'tahun' => 'required|numeric',
            'merek' => 'required',
            'kilometer' => 'required',
            'bahan_bakar' => 'required',
            'kapasitas_mesin' => 'required',
            'tipe_mobil' => 'required',
            'jml_kursi' => 'required',
            'transmisi' => 'required',
            'warna' => 'required',
            'pemilik' => 'required',
            'alamat_pemilik' => 'required',
            'deskripsi' => 'required',
            'ketersediaan' => 'required',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        $nopol = $this->input('nopol');
        $messages = [];

        // Check if nopol already exists
        if ($nopol && \App\Models\Mobil::where('nopol', $nopol)->exists()) {
            $messages['nopol.unique'] = "Nopol '{$nopol}' sudah digunakan oleh mobil lain. Silakan gunakan nopol lain.";
        }

        return $messages;
    }
}
