<?php

namespace App\Livewire;

use App\Forms\BaseForm;
use App\Forms\FormRegistry;
use App\Mail\FormSubmissionMail;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Component;

class FormRenderer extends Component implements HasForms
{
    use InteractsWithForms;

    #[Locked]
    public string $formSite;

    #[Locked]
    public string $formSlug;

    public array $data = [];
    public bool $submitted = false;

    public function mount(string $site, string $slug): void
    {
        $this->formSite = $site;
        $this->formSlug = $slug;
        $this->form->fill();
    }

    protected function getFormDefinition(): BaseForm
    {
        return FormRegistry::resolve($this->formSite, $this->formSlug);
    }

    public function form(Schema $schema): Schema
    {
        $definition = $this->getFormDefinition();

        // Pas de breakpoint Tailwind ('sm', 640px…) : l'iframe fait sa propre largeur, souvent
        // bien inférieure à 640px selon le site hôte. On applique les colonnes sans condition de
        // largeur ; le repli à 1 colonne sur mobile est géré en CSS pur (voir iframe-layout).
        return $schema
            ->columns(['default' => $definition->columns])
            ->components($definition->schemaWithCaptcha())
            ->statePath('data');
    }

    public function submit(): void
    {
        $key = 'form-submit:' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('rate_limit', 'Trop de tentatives. Veuillez réessayer dans quelques minutes.');
            return;
        }

        RateLimiter::hit($key, 300);

        $this->form->validate();

        $definition = $this->getFormDefinition();

        if (!filter_var($definition->notifyEmail, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        Mail::to($definition->notifyEmail)
            ->send(new FormSubmissionMail($definition, $this->data));

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.form-renderer', [
            'formDefinition' => $this->getFormDefinition(),
        ]);
    }
}
