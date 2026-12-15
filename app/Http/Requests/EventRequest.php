<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validace formuláře akce (použije se při vytvoření i úpravě).
 * Pokud pravidla neprojdou, Laravel automaticky vrátí uživatele zpět s chybami.
 */
class EventRequest extends FormRequest
{
    /** Přihlašování se v zadání nevyžaduje, každý smí akci spravovat. */
    public function authorize(): bool
    {
        return true;
    }

    /** Nezaškrtnutý checkbox se neodešle – převedeme ho na false. */
    protected function prepareForValidation(): void
    {
        $this->merge(['published' => $this->boolean('published')]);
    }

    /** Pravidla: název a místo povinné, kapacita celé číslo nejméně 1. */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'published' => ['boolean'],
        ];
    }

    /** České chybové hlášky. */
    public function messages(): array
    {
        return [
            'title.required' => 'Název akce je povinný.',
            'location.required' => 'Místo konání je povinné.',
            'starts_at.required' => 'Datum a čas začátku je povinný.',
            'starts_at.date' => 'Datum a čas začátku není platný.',
            'capacity.required' => 'Kapacita je povinná.',
            'capacity.integer' => 'Kapacita musí být celé číslo.',
            'capacity.min' => 'Kapacita musí být alespoň 1.',
        ];
    }
}
