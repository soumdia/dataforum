<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaxonomyResource\Pages\ListTaxonomies;
use App\Models\Taxonomy;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TaxonomyResource extends Resource
{
    public const TYPES = [
        'objectif' => 'Objectif',
        'etape' => 'Étape du projet',
        'outil' => 'Outil',
        'domaine' => 'Domaine',
    ];

    protected static ?string $model = Taxonomy::class;

    protected static ?string $navigationLabel = 'Taxonomie';

    protected static ?string $modelLabel = 'catégorie';

    protected static ?string $pluralModelLabel = 'catégories';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->label('Famille')
                ->options(self::TYPES)
                ->required(),
            TextInput::make('name')
                ->label('Nom affiché')
                ->required()
                ->maxLength(120)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set, callable $get, ?Taxonomy $record): void {
                    if ($record === null && filled($state) && filled($get('type'))) {
                        $set('slug', $get('type').'-'.Str::slug($state));
                    }
                }),
            TextInput::make('slug')
                ->label('Identifiant (dans les adresses)')
                ->helperText('Minuscules, chiffres et tirets. Préfixez par la famille : objectif-, etape-, outil- ou domaine-.')
                ->required()
                ->maxLength(120)
                ->regex('/^[a-z0-9-]+$/')
                ->unique(ignoreRecord: true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('type')
                    ->label('Famille')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::TYPES[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('slug')->label('Identifiant')->searchable(),
                TextColumn::make('fiches_count')->label('Fiches')->counts('fiches')->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Famille')->options(self::TYPES),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->requiresConfirmation()
                    ->modalDescription('Les fiches perdent cette catégorie, mais ne sont pas supprimées.'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTaxonomies::route('/'),
        ];
    }
}
