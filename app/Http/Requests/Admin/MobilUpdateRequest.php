<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MobilUpdateRequest extends FormRequest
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
        $mobilId = $this->route('mobil')->id;

        return [
            'nopol' => ['required', Rule::unique('mobils', 'nopol')->ignore($mobilId)],
            'nama' => 'required',  // Tidak perlu unique - bisa duplikat
            'slug' => 'nullable',  // Tidak perlu unique - bisa duplikat
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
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
        $mobilId = $this->route('mobil')->id;
        $nopol = $this->input('nopol');

        $messages = [];

        // Check if nopol already exists on other mobil
        if ($nopol && \App\Models\Mobil::where('nopol', $nopol)->where('id', '!=', $mobilId)->exists()) {
            $messages['nopol.unique'] = "Nopol '{$nopol}' sudah digunakan oleh mobil lain. Silakan gunakan nopol lain.";
        }

        return $messages;
    }
}
