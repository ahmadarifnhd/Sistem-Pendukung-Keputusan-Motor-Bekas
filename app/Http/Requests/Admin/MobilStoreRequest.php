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
            'nama' => ['required', Rule::unique('mobils', 'nama')],
            'slug' => ['nullable', Rule::unique('mobils', 'slug')],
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
        $nama = $this->input('nama');
        $nopol = $this->input('nopol');
        $slug = $this->input('slug');

        $messages = [];

        // Check if nama already exists and get the duplicate mobil name
        if ($nama && \App\Models\Mobil::where('nama', $nama)->exists()) {
            $messages['nama.unique'] = "Nama '{$nama}' sudah digunakan oleh mobil lain. Silakan gunakan nama lain.";
        }

        // Check if nopol already exists and get the duplicate mobil nopol
        if ($nopol && \App\Models\Mobil::where('nopol', $nopol)->exists()) {
            $messages['nopol.unique'] = "Nopol '{$nopol}' sudah digunakan oleh mobil lain. Silakan gunakan nopol lain.";
        }

        // Check if slug already exists
        if ($slug && \App\Models\Mobil::where('slug', $slug)->exists()) {
            $messages['slug.unique'] = "Slug '{$slug}' sudah digunakan oleh mobil lain. Silakan gunakan slug lain.";
        }

        return $messages;
    }
