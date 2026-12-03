<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\ActivityLog;
use App\Models\Taxonomy;
use App\Models\User;
use App\Notifications\AccountStatusChanged;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'Comptes et comité';

    protected static ?string $modelLabel = 'compte';

    protected static ?string $pluralModelLabel = 'comptes';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('organization')->label('Établissement / entreprise'),
                TextColumn::make('motivation')
                    ->label('Motivation')
                    ->limit(55)
                    ->tooltip(fn (User $record): string => $record->motivation),
                TextColumn::make('status')->label('Profil'),
                TextColumn::make('account_status')
                    ->label('État du compte')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'valide' => 'success',
                        'refuse', 'suspendu' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('committeeDomains.name')->label('Domaines du comité')->badge()->placeholder('Aucun'),
                TextColumn::make('created_at')->label('Inscription')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('account_status')
                    ->label('État du compte')
                    ->options([
                        'en_attente' => 'En attente',
                        'valide' => 'Validé',
                        'refuse' => 'Refusé',
                        'suspendu' => 'Suspendu',
                    ]),
                SelectFilter::make('roles')
                    ->label('Rôle')
                    ->relationship('roles', 'name'),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Valider')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => $record->account_status === 'en_attente')
                    ->action(function (User $record): void {
                        DB::transaction(function () use ($record): void {
                            $record->forceFill([
                                'account_status' => 'valide',
                                'reviewed_by' => auth()->id(),
                                'reviewed_at' => now(),
                                'rejection_reason' => null,
                            ])->save();

                            $record->notify(new AccountStatusChanged('valide'));
                            ActivityLog::record('compte.valide', $record, $record->email);
                        });
                    }),
                Action::make('reject')
                    ->label('Refuser')
                    ->color('danger')
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Motif du refus')
                            ->required()
                            ->minLength(5)
                            ->maxLength(2000),
                    ])
                    ->visible(fn (User $record): bool => $record->account_status === 'en_attente')
                    ->action(function (User $record, array $data): void {
                        DB::transaction(function () use ($record, $data): void {
                            $record->forceFill([
                                'account_status' => 'refuse',
                                'rejection_reason' => $data['rejection_reason'],
                                'reviewed_by' => auth()->id(),
                                'reviewed_at' => now(),
                            ])->save();

                            $record->notify(new AccountStatusChanged('refuse', $data['rejection_reason']));
                            ActivityLog::record('compte.refuse', $record, $record->email, $data['rejection_reason']);
                        });
                    }),
                Action::make('toggleCommittee')
                    ->label(fn (User $record): string => $record->hasRole('comite') ? 'Retirer du comité' : 'Nommer au comité')
                    ->icon('heroicon-o-user-group')
                    ->requiresConfirmation()
                    ->schema(fn (User $record): array => $record->hasRole('comite') ? [] : [
                        CheckboxList::make('domains')
                            ->label('Domaines de relecture (facultatif)')
                            ->helperText('Les soumissions de ces domaines lui seront présentées en priorité.')
                            ->options(fn (): array => self::domainOptions()),
                    ])
                    ->visible(fn (User $record): bool => $record->account_status === 'valide')
                    ->action(function (User $record, array $data): void {
                        if ($record->hasRole('comite')) {
                            $record->removeRole('comite');
                            $record->committeeDomains()->detach();
                            ActivityLog::record('comite.retire', $record, $record->email);

                            return;
                        }

                        $record->assignRole('comite');
                        $record->committeeDomains()->sync($data['domains'] ?? []);
                        ActivityLog::record('comite.nomme', $record, $record->email, self::domainSummary($record));
                    }),
                Action::make('committeeDomains')
                    ->label('Domaines')
                    ->icon('heroicon-o-tag')
                    ->visible(fn (User $record): bool => $record->hasRole('comite'))
                    ->fillForm(fn (User $record): array => ['domains' => $record->committeeDomains()->pluck('taxonomies.id')->all()])
                    ->schema([
                        CheckboxList::make('domains')
                            ->label('Domaines de relecture')
                            ->options(fn (): array => self::domainOptions()),
                    ])
                    ->action(function (User $record, array $data): void {
                        $record->committeeDomains()->sync($data['domains'] ?? []);
                        ActivityLog::record('comite.domaines', $record, $record->email, self::domainSummary($record));
                    }),
                Action::make('suspend')
                    ->label('Suspendre')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => $record->account_status === 'valide' && $record->getKey() !== auth()->id())
                    ->action(function (User $record): void {
                        $record->forceFill([
                            'account_status' => 'suspendu',
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                        ])->save();

                        $record->notify(new AccountStatusChanged('suspendu'));
                        ActivityLog::record('compte.suspendu', $record, $record->email);
                    }),
                Action::make('reactivate')
                    ->label('Réactiver')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => $record->account_status === 'suspendu')
                    ->action(function (User $record): void {
                        $record->forceFill([
                            'account_status' => 'valide',
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                        ])->save();

                        $record->notify(new AccountStatusChanged('reactive'));
                        ActivityLog::record('compte.reactive', $record, $record->email);
                    }),
            ]);
    }

    /**
     * @return array<int, string>
     */
    public static function domainOptions(): array
    {
        return Taxonomy::query()->where('type', 'domaine')->orderBy('name')->pluck('name', 'id')->all();
    }

    private static function domainSummary(User $user): string
    {
        $names = $user->committeeDomains()->orderBy('name')->pluck('name');

        return $names->isEmpty() ? 'Tous domaines' : 'Domaines : '.$names->implode(', ');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['roles', 'committeeDomains']);
    }
}
