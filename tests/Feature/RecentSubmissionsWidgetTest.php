<?php

declare(strict_types=1);

/**
 * Forms 0.4.1: the latest submissions on the dashboard.
 *
 * Submissions lived only under Forms > Submissions, so a message sat unseen
 * until someone went looking. The card lists the newest few with their form,
 * the first thing the visitor typed and how long ago, shows the total, and
 * links through to that form's list. It is for submission readers only.
 */

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Magna\Auth\Role;
use Magna\Forms\Filament\Pages\SubmissionsPage;
use Magna\Forms\Filament\Widgets\RecentSubmissionsWidget;
use Magna\Forms\Models\Form;
use Magna\Forms\Models\Submission;
use Magna\Testing\PluginTestCase;
use Magna\Users\User;

uses(PluginTestCase::class);

beforeEach(function (): void {
    $this->enablePlugin('magna-cms/forms');
    Filament::setCurrentPanel(Filament::getPanel('magna'));
    // The panel registers plugin pages' routes at boot, before a test can
    // enable the plugin; stand in the Submissions route the card links to.
    if (! Route::has('filament.magna.pages.forms-submissions')) {
        Route::get('/forms-submissions', fn (): string => '')->name('filament.magna.pages.forms-submissions');
        app('router')->getRoutes()->refreshNameLookups();
    }
});

function widgetReader(string ...$permissions): User
{
    $user = User::factory()->create();
    $role = Role::factory()->create();
    $role->grant('panel.access', ...$permissions);
    $user->assignRole($role);

    return $user;
}

function widgetForm(string $handle, string $name): Form
{
    return Form::query()->create([
        'handle' => $handle,
        'name' => $name,
        'fields' => [
            ['handle' => 'topic', 'label' => 'Topic', 'type' => 'select', 'required' => false, 'options' => ['Sales']],
            ['handle' => 'name', 'label' => 'Your name', 'type' => 'text', 'required' => true],
            ['handle' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true],
        ],
    ]);
}

it('lists the newest submissions with their form, first typed value and age, and the total', function (): void {
    $this->actingAs(widgetReader('forms.submissions'));
    $contact = widgetForm('contact', 'Contact us');
    $quote = widgetForm('quote', 'Get a quote');

    $this->travelTo(now()->subDays(3));
    Submission::query()->create(['form_id' => $contact->id, 'data' => ['topic' => 'Sales', 'name' => 'Old Ada', 'message' => 'Hi']]);
    $this->travelBack();
    for ($i = 1; $i <= RecentSubmissionsWidget::LIMIT; $i++) {
        $this->travel(1)->minutes();
        Submission::query()->create(['form_id' => $quote->id, 'data' => ['topic' => 'Sales', 'name' => "Ravi {$i}", 'message' => 'Price?']]);
    }

    Livewire::withoutLazyLoading()->test(RecentSubmissionsWidget::class)
        ->assertSee('Recent form submissions')
        ->assertSee('Get a quote')
        // The preview is the first TEXT field with a value, not the select before it.
        ->assertSee('Ravi '.RecentSubmissionsWidget::LIMIT)
        ->assertDontSee('Old Ada')            // only the newest LIMIT are listed
        ->assertSee((string) (RecentSubmissionsWidget::LIMIT + 1)) // but the total counts all
        ->assertSee('ago')
        ->assertSee(SubmissionsPage::getUrl().'?form=quote', escape: false);
});

it('says so when nothing has come in', function (): void {
    $this->actingAs(widgetReader('forms.submissions'));

    Livewire::withoutLazyLoading()->test(RecentSubmissionsWidget::class)
        ->assertSee('No submissions yet.');
});

it('is only for people who may read submissions', function (): void {
    $this->actingAs(widgetReader('forms.manage'));
    expect(RecentSubmissionsWidget::canView())->toBeFalse();

    $this->actingAs(widgetReader('forms.submissions'));
    expect(RecentSubmissionsWidget::canView())->toBeTrue();
});

it('opens the Submissions page on the form the card linked to', function (): void {
    $this->actingAs(widgetReader('forms.submissions'));
    widgetForm('contact', 'Contact us');
    $quote = widgetForm('quote', 'Get a quote');
    Submission::query()->create(['form_id' => $quote->id, 'data' => ['name' => 'Ravi', 'message' => 'Price?']]);

    Livewire::withQueryParams(['form' => 'quote'])
        ->test(SubmissionsPage::class)
        ->assertSet('formHandle', 'quote')
        ->assertSee('Ravi');
});
