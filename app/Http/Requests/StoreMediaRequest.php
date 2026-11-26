<?php

namespace App\Http\Requests;

use App\Models\Media;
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

        $media    = $this->route('media');
        $isUpdate = $this->isMethod('PATCH') || $this->isMethod('PUT');


        $presence = $isUpdate ? ['sometimes', 'required'] : ['required'];

        return [
            'title' => [
                ...$presence,
                'string',
                'max:255',

                Rule::unique('media', 'title')->ignore($media?->id),
            ],
            'genre'    => [...$presence, 'string', 'max:100'],
            'year'     => [...$presence, 'integer', 'between:1900,2100'],
            'category' => [...$presence, Rule::in(Media::CATEGORIES)],
            'rating'   => [...$presence, 'numeric', 'between:0,10'],
            'total'    => [...$presence, 'integer', 'min:1', 'max:100000'],
            'creator'  => [...$presence, 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Judul media wajib diisi',
            'title.unique'      => 'Media dengan judul tersebut sudah ada di library',
            'genre.required'    => 'Genre wajib diisi',
            'year.required'     => 'Tahun rilis wajib diisi',
            'year.between'      => 'Tahun rilis harus di antara 1900 sampai 2100',
            'category.required' => 'Kategori wajib diisi',
            'category.in'       => 'Kategori harus salah satu dari: ' . implode(', ', Media::CATEGORIES),
            'rating.required'   => 'Rating wajib diisi',
            'rating.numeric'    => 'Rating harus berupa angka',
            'rating.between'    => 'Rating harus di antara 0 dan 10',
            'total.required'    => 'Jumlah episode/chapter/volume wajib diisi',
            'total.min'         => 'Jumlah minimal 1',
            'creator.required'  => 'Studio / negara asal / penulis wajib diisi',
        ];
    }
}
