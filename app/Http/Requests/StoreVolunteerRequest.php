<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVolunteerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'dob' => ['nullable', 'date'],
            'email' => ['nullable', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'blood_group' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'contact_no' => ['required', 'string', 'max:20'],
            'whatsapp_no' => ['required', 'string', 'max:20'],
            'qualification' => ['required', 'string', 'max:150'],
            'occupation' => ['required', 'string', 'max:150'],
            'address1' => ['required', 'string', 'max:200'],
            'address2' => ['nullable', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'zip' => ['required', 'string', 'max:10'],
            'donate' => ['required', 'in:Yes,No'],
            'days' => ['required', 'array', 'min:1'],
            'days.*' => ['in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'interests' => ['required', 'array', 'min:1'],
            'interests.*' => ['in:Awareness Programs,Children Welfare,Community Development,Disaster Relief,Education,Elderly Care,Environment,Healthcare'],
            'motto' => ['required', 'string'],
            'travel_km' => ['nullable', 'string', 'max:20'],
            'preferred_locations' => ['nullable', 'array'],
            'instagram' => ['nullable', 'string', 'max:200'],
            'facebook' => ['nullable', 'string', 'max:200'],
            'twitter' => ['nullable', 'string', 'max:200'],
            'linkedin' => ['nullable', 'string', 'max:200'],
            'social_repost' => ['nullable', 'string', 'max:200'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'consent' => ['accepted'],
            'terms' => ['accepted'],
        ];
    }
}
