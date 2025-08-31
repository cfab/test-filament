<?php

namespace App\Filament\Admin\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Entrez le titre du post')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state)))
                    ->columnSpan(1),

                TextInput::make('slug')
                    ->label('Slug (URL)')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('url-amicale-du-post')
                    ->helperText('Généré automatiquement à partir du titre')
                    ->columnSpan(1),

                RichEditor::make('content')
                    ->label('Contenu')
                    ->required()
                    ->placeholder('Écrivez le contenu de votre post...')
                    ->columnSpanFull()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('posts/attachments'),

                FileUpload::make('image')
                    ->label('Image de couverture')
                    ->image()
                    ->directory('posts')
                    ->maxSize(5000)
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->helperText('Formats acceptés: JPEG, PNG, WebP. Taille max: 5MB')
                    ->columnSpanFull(),

                Toggle::make('is_published')
                    ->label('Publié')
                    ->helperText('Active ou désactive la publication du post')
                    ->default(false)
                    ->live(),

                DateTimePicker::make('published_at')
                    ->label('Date de publication')
                    ->helperText('Laissez vide pour utiliser la date actuelle')
                    ->nullable()
                    ->default(now())
                    ->visible(fn ($get) => $get('is_published')),
            ]);
    }
}
