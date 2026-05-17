<?php

namespace Modules\Sounds\Http\Requests;

use Orion\Http\Requests\Request;
use Modules\Media\Rules\ImageRule;


class SoundRequest extends Request
{
    // Validation rules for creating a sound
    public function storeRules(): array
    {

        return [
            "name" => "required",
            "name.*" => "required",
            "url" => "required|url",
           // "access" => "nullable|string|max:255",
            "available" => "nullable|boolean",
            "categories" => "nullable|array",
            "categories.*" => "integer|exists:categories,id",
            "image" => ['sometimes',new ImageRule]            
           // "memberships" => "nullable|array",
           // "memberships.*" => "integer|exists:roles,id",
        ];
    }

    // Validation rules for updating a sound
    public function updateRules(): array
    {
        return [
            "name" => "sometimes",
            "name.*" => "sometimes",
            "url" => "sometimes|required|url",
           // "access" => "nullable|string|max:255",
          //  "available" => "nullable|boolean",
            "categories" => "nullable|array",
            "categories.*" => "integer|exists:categories,id",
            "image" => new ImageRule,
           // "memberships" => "nullable|array",
           // "memberships.*" => "integer|exists:roles,id",
        ];
    }

    // Validation rules for marking a sound as seen
    public function seenRules(): array
    {
        return [
            "seen" => "required|boolean",
        ];
    }

    // Custom error messages
    public function messages(): array
    {
        return [
            "name.required" => "Navn er påkrævet.",
            "name.array" => "Navn skal være en liste af værdier.",
            "url.required" => "URL er påkrævet.",
            "url.url" => "Indtast en gyldig URL.",
            "access.string" => "Adgangsniveau skal være en tekstværdi.",
            "access.max" => "Adgangsniveau må ikke overstige 255 tegn.",
            "available.boolean" => "Tilgængelighed skal være sand eller falsk.",
            "categories.array" => "Kategorier skal være en liste.",
            "categories.*.integer" => "Hver kategori skal være et tal.",
            "categories.*.exists" => "En eller flere valgte kategorier findes ikke.",
            "images.array" => "Billeder skal være en liste.",
            "images.*.string" => "Hver billed-URL skal være en tekststreng.",
            "images.*.url" => "Hver billed-URL skal være en gyldig URL.",
            "memberships.array" => "Medlemskaber skal være en liste.",
            "memberships.*.integer" => "Hvert medlemskab skal være et tal.",
            "memberships.*.exists" => "Et eller flere valgte medlemskaber findes ikke.",
            "seen.required" => "Set-status er påkrævet.",
            "seen.boolean" => "Set-status skal være sand eller falsk.",
        ];
    }
}
