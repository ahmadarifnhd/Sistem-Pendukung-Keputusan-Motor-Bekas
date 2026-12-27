<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MotorStoreRequest extends FormRequest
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
        // Get all kriteria to dynamically add validation rules for C1-C20
        $kriteria = \App\Models\Kriteria::all();
        
        $rules = [
            'nopol' => ['required', Rule::unique('motors', 'nopol')],
            'nama' => 'required',  // Tidak perlu unique - bisa duplikat
            'slug' => 'nullable',  // Tidak perlu unique - bisa duplikat
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'pemilik' => 'required',
            'alamat_pemilik' => 'required',
            'deskripsi' => 'required',
            'ketersediaan' => 'required',
        ];
        
        // Add dynamic rules for C1-C20 kriteria
        foreach ($kriteria as $k) {
            $fieldName = strtolower($k->kode);
            $rules[$fieldName] = 'required';
        }
        
        return $rules;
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
        if ($nopol && \App\Models\Motor::where('nopol', $nopol)->exists()) {
            $messages['nopol.unique'] = "Nopol '{$nopol}' sudah digunakan oleh motor lain. Silakan gunakan nopol lain.";
        }

        return $messages;
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        $kriteria = \App\Models\Kriteria::all();
        $attributes = [];
        
        // Map kriteria code (c1, c2, ..., c20) ke nama kriteria
        foreach ($kriteria as $k) {
            $fieldName = strtolower($k->kode);
            $attributes[$fieldName] = $k->nama;  // c7 => "Harga", c8 => "Kondisi Mesin", etc
        }
        
        return $attributes;
    }
}
