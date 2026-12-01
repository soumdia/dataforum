<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SearchSynonymResource\Pages\ListSearchSynonyms;
use App\Models\SearchSynonym;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SearchSynonymResource extends Resource
{
    protected static ?string $model = SearchSynonym::class;

    protected static ?string $navigationLabel = 'Synonymes de recherche';

    protected static ?string $modelLabel = 'synonyme';

    protected static ?string $pluralModelLabel = 'synonymes';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-magnifying-glass';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('term')
                ->label('Terme principal')
                ->required()
                ->maxLength(120)
                ->unique(ignoreRecord: true),
            TagsInput::make('synonyms')
                ->label('Synonymes, sigles et variantes')
                ->required()
                ->placeholder('Ajouter une variante puis valider'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('term')->label('Terme principal')->searchable()->sortable(),
                TextColumn::make('synonyms')
                    ->label('Synonymes')
                    ->formatStateUsing(fn ($state): string => is_array($state) ? implode(', ', $state) : (string) $state),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()->label('Supprimer')->requiresConfirmation(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSearchSynonyms::route('/'),
        ];
    }
}
