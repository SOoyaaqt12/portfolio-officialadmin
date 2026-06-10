<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Projek')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, $set) => 
                        $operation === 'create' ? $set('slug', Str::slug($state)) : null
                    ),

                TextInput::make('slug')
                    ->label('Slug URL')
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi Projek')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('tech_stack')
                    ->label('Tech Stack')
                    ->placeholder('Contoh: Laravel, Next.js, Tailwind')
                    ->required(),

                FileUpload::make('image_path')
                    ->label('Mockup / Gambar Projek')
                    ->image()
                    ->directory('projects')
                    ->required(),

                TextInput::make('github_link')
                    ->label('Link GitHub')
                    ->url(),

                TextInput::make('demo_link')
                    ->label('Link Demo Live')
                    ->url(),
            ]);
    }
}