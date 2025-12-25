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
            'nama' => ['required', Rule::unique('mobils', 'nama')->ignore($mobilId)],
            'slug' => ['nullable', Rule::unique('mobils', 'slug')->ignore($mobilId)],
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
        $nama = $this->input('nama');
        $nopol = $this->input('nopol');
        $slug = $this->input('slug');

        $messages = [];

        // Check if nama already exists on other mobil and get the duplicate mobil name
        if ($nama && \App\Models\Mobil::where('nama', $nama)->where('id', '!=', $mobilId)->exists()) {
            $messages['nama.unique'] = "Nama '{$nama}' sudah digunakan oleh mobil lain. Silakan gunakan nama lain.";
        }

        // Check if nopol already exists on other mobil
        if ($nopol && \App\Models\Mobil::where('nopol', $nopol)->where('id', '!=', $mobilId)->exists()) {
            $messages['nopol.unique'] = "Nopol '{$nopol}' sudah digunakan oleh mobil lain. Silakan gunakan nopol lain.";
        }

        // Check if slug already exists on other mobil
        if ($slug && \App\Models\Mobil::where('slug', $slug)->where('id', '!=', $mobilId)->exists()) {
            $messages['slug.unique'] = "Slug '{$slug}' sudah digunakan oleh mobil lain. Silakan gunakan slug lain.";
        }

        return $messages;
    }
