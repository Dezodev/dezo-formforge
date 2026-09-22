<?php

namespace App\Forms;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class YemvContactForm extends BaseForm
{
    public string $site = 'yemv';
    public string $slug = 'contact';
    public string $title = '[YEMV] Demande de devis';
    public string $notifyEmail = 'contact@yemv.fr';
    public int $columns = 2;
    public string $submitLabel = 'Envoyer ma demande';
    public string $successMessage = 'Votre demande a bien été envoyée. Je reviens vers vous sous 48 h en général. Merci !';

    public function schema(): array
    {
        return [
            TextInput::make('nom')
                ->label('Nom et prénom')
                ->autocomplete('name')
                ->required(),
            TextInput::make('email')
                ->label('Email')
                ->email()
                ->autocomplete('email')
                ->required(),
            TextInput::make('telephone')
                ->label('Téléphone')
                ->tel()
                ->autocomplete('tel'),
            TextInput::make('ville')
                ->label('Ville du chantier')
                ->autocomplete('address-level2'),
            // Libellés identiques aux prestations du site (src/content/services de yemv-astro).
            Select::make('prestation')
                ->label('Type de prestation')
                ->placeholder('Choisir une prestation')
                ->options([
                    'Maçonnerie' => [
                        'Pose de carrelage' => 'Pose de carrelage',
                        'Murs et piliers' => 'Murs et piliers',
                        'Rénovation intérieur' => 'Rénovation intérieur',
                        'Béton désactivé' => 'Béton désactivé',
                        'Clôture et pose de portail' => 'Clôture et pose de portail',
                        'Ravalement de façade' => 'Ravalement de façade',
                        'Création de terrasse' => 'Création de terrasse',
                    ],
                    'Espaces verts' => [
                        'Allées extérieures' => 'Allées extérieures',
                        'Dallage extérieur' => 'Dallage extérieur',
                        'Élagage et dessouchage' => 'Élagage et dessouchage',
                    ],
                    'Autre' => [
                        'Autre' => 'Autre / je ne sais pas encore',
                    ],
                ])
                ->columnSpanFull(),
            Textarea::make('projet')
                ->label('Votre projet')
                ->placeholder('Surface approximative, état actuel, contraintes d\'accès, délais souhaités, budget indicatif...')
                ->rows(5)
                ->required()
                ->columnSpanFull(),
        ];
    }
}
