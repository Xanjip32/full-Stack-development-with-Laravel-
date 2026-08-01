<?php

namespace App\Filament\Resources\Admissions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

// use function Laravel\Prompts\select;

class AdmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('course_id')
                    ->required()
                    ->relationship('course','name'),
            ]);
    }
}
