<?php

namespace App\Enums;

enum RegistrationFieldType: string
{
    case TEXT = 'text';

    case TEXTAREA = 'textarea';

    case SELECT = 'select';

    case NUMBER = 'number';

    case EMAIL = 'email';

    case FILE = 'file';

    public function label(): string
    {
        return match ($this) {

            self::TEXT => 'Text',

            self::TEXTAREA => 'Textarea',

            self::SELECT => 'Select',

            self::NUMBER => 'Number',

            self::EMAIL => 'Email',

            self::FILE => 'File Upload',
        };
    }
}
