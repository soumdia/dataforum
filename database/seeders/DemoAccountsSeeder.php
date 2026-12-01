<?php

namespace Database\Seeders;

use App\Models\Fiche;
use App\Models\FicheReport;
use App\Models\ReadingHistory;
use App\Models\Soumission;
use App\Models\Taxonomy;
use App\Models\User;
use App\Services\AdminAlerts;
use Illuminate\Database\Seeder;

/**
 * Comptes de démonstration pour tester le site en local (jamais en production).
 * Mot de passe commun : « password ».
 */
class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $base = [
            'password' => 'password',
            'email_verified_at' => now(),
        ];

        $member = User::firstOrCreate(['email' => 'membre@dataforum.test'], [
            ...$base,
            'name' => 'Awa Membre',
            'status' => 'etudiant',
            'organization' => 'Université de démonstration',
            'motivation' => 'Compte de démonstration : membre validé.',
            'account_status' => 'valide',
        ]);
        $member->syncRoles(['membre']);

        $reviewer = User::firstOrCreate(['email' => 'comite@dataforum.test'], [
            ...$base,
            'name' => 'Karim Comité',
            'status' => 'professionnel',
            'organization' => 'Data Forum',
            'motivation' => 'Compte de démonstration : relecteur du comité.',
            'account_status' => 'valide',
        ]);
        $reviewer->syncRoles(['membre', 'comite']);
        $reviewer->committeeDomains()->sync(
            Taxonomy::query()->whereIn('slug', ['domaine-statistique', 'domaine-machine-learning'])->pluck('id')->all(),
        );

        User::firstOrCreate(['email' => 'attente@dataforum.test'], [
            ...$base,
            'name' => 'Lina Attente',
            'status' => 'etudiant',
            'organization' => 'École de démonstration',
            'motivation' => 'Compte de démonstration : inscription à valider par l’administrateur.',
            'account_status' => 'en_attente',
        ]);

        $this->seedDemoActivity($member);
    }

    /**
     * Un peu d'activité fictive pour que le tableau de bord de l'administrateur ait des données.
     */
    private function seedDemoActivity(User $member): void
    {
        if (User::query()->where('email', 'like', 'demo%@dataforum.test')->exists()) {
            return;
        }

        $profiles = ['etudiant', 'etudiant', 'professionnel', 'enseignant', 'etudiant', 'professionnel', 'etudiant', 'enseignant'];
        $readers = collect($profiles)->map(function (string $profile, int $index): User {
            $user = User::query()->create([
                'name' => 'Membre démo '.($index + 1),
                'email' => 'demo'.($index + 1).'@dataforum.test',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => $profile,
                'organization' => 'Compte fictif de démonstration',
                'motivation' => 'Activité fictive pour le tableau de bord.',
                'account_status' => $index === 7 ? 'en_attente' : 'valide',
            ]);
            $user->forceFill(['created_at' => now()->subWeeks(10 - $index)->subDays($index % 3)])->save();
            $user->assignRole('membre');

            return $user;
        })->push($member);

        $fiches = Fiche::query()->published()->orderBy('id')->get();
        foreach ($readers as $readerIndex => $reader) {
            foreach ($fiches->shuffle($readerIndex + 1)->take(6) as $ficheIndex => $fiche) {
                ReadingHistory::query()->create([
                    'user_id' => $reader->id,
                    'fiche_id' => $fiche->id,
                    'views' => 1 + (($readerIndex + $ficheIndex) % 5),
                    'last_read_at' => now()->subDays(($readerIndex * 3 + $ficheIndex) % 40),
                ]);
                if ($ficheIndex < 2) {
                    $reader->favoriteFiches()->syncWithoutDetaching([$fiche->id]);
                }
            }
        }

        $anova = Fiche::query()->where('slug', 'anova')->first();
        if ($anova) {
            Soumission::query()->create([
                'author_id' => $readers[1]->id,
                'target_fiche_id' => $anova->id,
                'domain_taxonomy_id' => Taxonomy::query()->where('slug', 'domaine-statistique')->value('id'),
                'type' => 'variante',
                'content' => [
                    'language' => 'R',
                    'libraries' => ['stats'],
                    'code' => "modele <- aov(weight ~ group, data = PlantGrowth)\nsummary(modele)\nTukeyHSD(modele)",
                    'explanation' => 'Variante courte : ANOVA avec aov puis comparaisons de Tukey en une ligne.',
                    'parameters' => [],
                ],
                'status' => Soumission::STATUS_PENDING,
                'privacy_confirmed_at' => now(),
                'submitted_at' => now()->subDays(2),
            ]);

            $alerts = app(AdminAlerts::class);
            $alerts->newRegistration(User::query()->where('email', 'attente@dataforum.test')->firstOrFail());
            $alerts->newSubmission(Soumission::query()->latest('id')->firstOrFail());

            $report = FicheReport::query()->create([
                'fiche_id' => $anova->id,
                'user_id' => $readers[2]->id,
                'kind' => 'peu_clair',
                'section' => 'resultats',
                'message' => 'La lecture du tableau de Tukey mériterait un exemple chiffré.',
                'status' => 'ouvert',
            ]);
            $alerts->newReport($report);
        }
    }
}
