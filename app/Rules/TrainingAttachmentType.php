<?php

namespace App\Rules;

use Illuminate\Validation\Rules\AnyOf;

class TrainingAttachmentType extends AnyOf
{
    private const TYPES = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'txt', 'png', 'jpg', 'jpeg'];

    private const TXT_MIME_TYPES = [
        'text/troff',
        'text/x-troff',
        'application/x-troff',
        'text/csv',
        'text/markdown',
        'text/x-log',
    ];

    public function __construct()
    {
        parent::__construct([
            'mimes:' . implode(',', self::TYPES),
            'extensions:txt|mimetypes:' . implode(',', self::TXT_MIME_TYPES),
        ]);
    }

    public function message(): array
    {
        return [__('validation.mimes', ['values' => implode(', ', self::TYPES)])];
    }
}
