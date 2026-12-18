<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreReservasiRequest extends FormRequest { public function authorize(): bool { return $this->user() !== null; } public function rules(): array { return ['jadwal_dokter_id'=>['required','exists:jadwal_dokters,id'],'tanggal_kunjungan'=>['required','date','after_or_equal:today'],'keluhan'=>['required','string','max:1000'],'surat_rujukan'=>['nullable','file','mimes:pdf,jpg,jpeg','max:2048']]; } public function messages(): array { return ['jadwal_dokter_id.required'=>'Jadwal dokter wajib dipilih.','tanggal_kunjungan.after_or_equal'=>'Tanggal kunjungan tidak boleh sebelum hari ini.','surat_rujukan.mimes'=>'Surat rujukan harus PDF atau JPG.','surat_rujukan.max'=>'Ukuran surat rujukan maksimal 2 MB.']; } }
