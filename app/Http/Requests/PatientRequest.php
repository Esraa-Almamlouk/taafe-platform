<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatientRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'id_number' => 'required|numeric|digits:12',
            'birthdate' => 'required|date', 
            'gender' => 'required|in:ذكر,أنثى',
            'marital_status' => 'required|in:أعزب / عزباء,متزوجـ/ـة,مطلقـ/ـة,أرملـ/ـة',
            'employment_status' => 'required|in:موظف,غير موظف',
            'city' => 'required|in:طرابلس,الخمس,مصراتة,بنغازي,طبرق,سبها',
            'primary_phone' => 'required|numeric|digits:9',
            'secondary_phone' => 'nullable|numeric|digits:9',
            'cancer_type' => 'required|string',
            'cancer_stage' => 'required|in:المرحلة الاولى,المرحلة الثانية,المرحلة الثالثة,المرحلة الرابعة',
            'diagnosis_date' => 'required|date',
            'treatment_plan' => 'required|in:العلاج الكيماوي,العلاج الاشعاعي,عملية جراحية,أخرى',
            'request_type' => 'required|in:مساعدة مالية,أدوية,أدوات طبية,أخرى',
            'medical_reports' => 'nullable|file',
        ];
    }
}
