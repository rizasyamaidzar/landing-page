<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        // return $schema
        //     ->components([
        //         //
        //     ]);
        return $schema->schema([

            TextInput::make('title')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(
                    fn($state, $set) =>
                    $set('slug', Str::slug($state))
                ),

            TextInput::make('slug')
                ->required(),

            Toggle::make('is_published')
                ->default(true),

            Builder::make('sections')
                ->label('Page Sections')
                ->blocks([

                    // =====================
                    // HERO
                    // =====================
                    Block::make('hero')
                        ->label('Hero Section')
                        ->schema([

                            TextInput::make('title')->required(),
                            TextInput::make('subtitle'),

                            TextInput::make('button_text'),
                            TextInput::make('button_link'),

                            TextInput::make('variant')
                                ->default('centered')
                                ->helperText('centered | image_right'),

                        ]),

                    // =====================
                    // FEATURE
                    // =====================
                    Block::make('feature')
                        ->label('Feature Section')
                        ->schema([

                            TextInput::make('variant')
                                ->default('grid_3')
                                ->helperText('grid_2 | grid_3'),

                            Repeater::make('items')
                                ->schema([
                                    TextInput::make('title')->required(),
                                    TextInput::make('description'),
                                ])
                                ->minItems(1)
                                ->collapsed(),

                        ]),

                ])
                ->collapsed(),

        ]);
    }
}
