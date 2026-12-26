<?php

declare(strict_types=1);

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Magna\Forms\Filament\Pages\SubmissionsPage;
use Magna\Forms\FormsPlugin;
use Magna\Forms\FormSubmissionHandler;
use Magna\Forms\Models\Form;
use Magna\Forms\Models\Submission;
use Magna\Testing\PluginTestCase;
use Magna\Users\User;

uses(PluginTestCase::class);

beforeEach(function (): void {
    $this->enablePlugin('magna-cms/forms');
    $this->form = Form::query()->create([
        'handle' => 'contact',
        'name' => 'Contact',
        'fields' => [['handle' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true]],
        'store_submissions' => true,
    ]);
});

function formsPayload(array $extra = []): array
{
    return array_merge([
        '_ts' => FormSubmissionHandler::timestampToken(),
        'fields' => ['name' => 'Ada'],
    ], $extra);
}

it('throttles submissions per form across visitors', function (): void {
    $payload = formsPayload();
    $this->travel(5)->seconds();
    RateLimiter::clear('magna-forms:'.$this->form->id);

    // The route's own per-IP limiter (10/min) is a separate layer; fill the
    // per-form bucket directly so this pins the form-wide ceiling.
    for ($i = 0; $i < 30; $i++) {
        RateLimiter::hit('magna-forms:'.$this->form->id, 60);
    }

    $this->postJson('/forms/contact', $payload)
        ->assertStatus(422)
        ->assertJsonPath('errors.form.0', 'This form is receiving too many submissions. Please try again shortly.');

    expect(Submission::query()->count())->toBe(0);
});

it('declares the form endpoint as a captcha surface', function (): void {
    $surfaces = collect((new ReflectionClass(FormsPlugin::class))->newInstanceWithoutConstructor()->captchaSurfaces())->map->key->all();

    expect($surfaces)->toContain('magna-forms-submit');
});

it('refuses a submission delete from a user without forms.submissions', function (): void {
    $submission = Submission::query()->create(['form_id' => $this->form->id, 'data' => ['name' => 'Ada']]);
    $this->actingAs(User::factory()->create());

    expect(fn () => (new SubmissionsPage)->deleteSubmission($submission->id))
        ->toThrow(AuthorizationException::class);

    expect(Submission::query()->count())->toBe(1);
});

it('prunes only forms that opted into retention', function (): void {
    $keep = Form::query()->create(['handle' => 'keep', 'name' => 'Keep', 'fields' => []]);
    $this->form->update(['retention_days' => 30]);

    foreach ([$this->form, $keep] as $form) {
        Submission::query()->forceCreate(['form_id' => $form->id, 'data' => [], 'created_at' => Carbon::now()->subDays(40)]);
        Submission::query()->forceCreate(['form_id' => $form->id, 'data' => [], 'created_at' => Carbon::now()->subDays(5)]);
    }

    $this->artisan('forms:prune')->assertSuccessful();

    expect(Submission::query()->where('form_id', $this->form->id)->count())->toBe(1)
        ->and(Submission::query()->where('form_id', $keep->id)->count())->toBe(2);
});
