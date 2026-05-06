<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'  => 'required',
            'title'        => 'required', 
            'author'       => 'required',
            'publisher'    => 'required',
            'year'         => 'required|integer',
            'stock'        => 'required|integer',
            'cover'        => 'image|mimes:jpg,jpeg,png|max:2048',
            'description'  => 'required',
        ];
    }

    public function messages()
    {
        return [
            'category_id.required'  => 'Kategori wajib diisi',
            'title.required'        => 'Judul Buku wajib diisi',
            'author.required'       => 'Penulis wajib diisi',
            'publisher.required'    => 'Penerbit wajib diisi',
            'year.required'         => 'Tahun wajib diisi',
            'year.integer'         => 'Tahun wajib angka',
            'stock.required'        => 'Stok wajib diisi',
            'stock.integer'        => 'Stok wajib angka',
            'cover.image'        => 'Cover harus dalam bentuk gambar',
            'cover.mimes'        => 'Format cover harus jpg/jpeg/png',
            'cover.max'        => 'Ukuran cover maksimal 2MB',
            'description.required'  => 'Deskripsi wajib diisi',
        ];
    }
}