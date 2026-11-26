<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // POST = semua field wajib, PATCH/PUT = hanya field yang dikirim
        $isCreate = $this->isMethod('POST');
        $required = $isCreate ? ['required'] : ['sometimes', 'required'];

        return [
            'title' => array_merge($required, [
                'string',
                'max:255',
                // saat update, abaikan baris milik media itu sendiri
                Rule::unique('media', 'title')->ignore($this->route('media')),
            ]),
            'type' => array_merge($required, ['string', Rule::in(['anime', 'drama', 'manga', 'light_novel'])]),
            'genre' => array_merge($required, ['string', 'max:100']),
            'description' => ['nullable', 'string'],
            'release_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'cover_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique' => 'Judul media sudah terdaftar',
            'title.max' => 'Judul media maksimal 255 karakter',
            'type.required' => 'Jenis media wajib diisi',
            'type.in' => 'Jenis media harus salah satu dari: anime, drama, manga, light_novel',
            'genre.required' => 'Genre wajib diisi',
            'release_year.integer' => 'Tahun rilis harus berupa angka',
            'release_year.min' => 'Tahun rilis minimal 1900',
            'release_year.max' => 'Tahun rilis maksimal 2100',
            'cover_url.url' => 'Cover harus berupa URL yang valid',
        ];
    }
}
