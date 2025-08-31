<?php

namespace App\Filament\Admin\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Entrez le titre du post'),
                Textarea::make('content')
                    ->required()
                    ->rows(10)
                    ->placeholder('Écrivez le contenu de votre post...')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->directory('posts')
                    ->maxSize(5000)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->helperText('Formats acceptés: JPEG, PNG, WebP. Taille max: 5MB'),
                Toggle::make('is_published')
                    ->label('Publié')
                    ->helperText('Active ou désactive la publication du post')
                    ->default(false),
                DateTimePicker::make('published_at')
                    ->label('Date de publication')
                    ->helperText('Laissez vide pour utiliser la date actuelle')
                    ->nullable(),
            ]);
    }
}
