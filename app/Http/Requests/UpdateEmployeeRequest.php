<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class UpdateEmployeeRequest extends FormRequest
{
    use HasLocation;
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
     * @return array
     */
    public function rules()
    {
        return [
            'locations' => 'required|array|min:1',
            'first_name' => 'required|string',
            'phone' => 'nullable',
            'login_email' => 'required|email|unique:employees,email,'.$this->id,
            'employee_id' => 'required|string|unique:employees,employee_id,'.$this->id,
        ];
    }
}
