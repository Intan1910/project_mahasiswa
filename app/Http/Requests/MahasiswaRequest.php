<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|max:100',
            'nim' => 'required|max:20|unique:mahasiswas,nim,' . $this->id,
            'jurusan' => 'required|max:50',
            'alamat' => 'required|max:255',
            'no_hp' => 'required|max:15',
        ];
    }
}
