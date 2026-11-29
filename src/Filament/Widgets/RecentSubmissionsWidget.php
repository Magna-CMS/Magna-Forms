<?php

declare(strict_types=1);

namespace Magna\Forms\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Magna\Forms\Filament\Pages\SubmissionsPage;
use Magna\Forms\Models\Form;
use Magna\Forms\Models\Submission;

/**
 * The latest form submissions, on the dashboard.
 *
 * Submissions used to live only under Forms > Submissions, so a message sat
 * unseen until someone went looking. This card shows the newest few, each
 * with its form, the first thing the visitor typed and how long ago it came
 * in, plus the total, and links through to the full list for that form.
 *
 * Only for people who may read submissions: a visitor's message is personal
 * data, and the dashboard admits anyone with panel access.
 */
class RecentSubmissionsWidget extends Widget
{
    /** How many submissions the card lists. */
    public const LIMIT = 5;

    protected static ?int $sort = 1;

    protected static bool $isLazy = true;

    protected string $view = 'magna-forms::filament.widgets.recent-submissions';

    public static function canView(): bool
    {
        if (! (auth()->user()?->can('forms.submissions') ?? false)) {
            return false;
        }

        // Before the plugin's migrations have run there is nothing to list.
        return Schema::hasTable('forms_submissions');
    }

    /** @return array{total: int, rows: list<array{form: string, preview: string, at: Carbon, url: string}>, url: string} */
    protected function getViewData(): array
    {
        $submissions = Submission::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(self::LIMIT)
            ->get();

        $forms = Form::query()
            ->whereIn('id', $submissions->pluck('form_id')->unique()->all())
            ->get()
            ->keyBy('id');

        $listUrl = SubmissionsPage::getUrl();
        $rows = [];

        foreach ($submissions as $submission) {
            $form = $forms->get($submission->form_id);
            $at = $submission->created_at;

            $rows[] = [
                'form' => $form instanceof Form ? $form->name : 'Deleted form',
                'preview' => $this->preview($form instanceof Form ? $form : null, $submission->data),
                'at' => $at instanceof Carbon ? $at : now(),
                'url' => $form instanceof Form ? $listUrl.'?form='.urlencode($form->handle) : $listUrl,
            ];
        }

        return ['total' => Submission::query()->count(), 'rows' => $rows, 'url' => $listUrl];
    }

    /**
     * The first thing the visitor typed: the first text-like field with a
     * value, in the form's own field order, falling back to any value.
     *
     * @param  array<array-key, mixed>  $data
     */
    private function preview(?Form $form, array $data): string
    {
        $textLike = ['text', 'textarea', 'email', 'tel', 'url'];

        foreach ($form?->normalizedFields() ?? [] as $field) {
            $value = $data[$field['handle']] ?? null;
            if (in_array($field['type'], $textLike, true) && is_string($value) && trim($value) !== '') {
                return $this->clip($value);
            }
        }

        foreach ($data as $value) {
            if (is_string($value) && trim($value) !== '') {
                return $this->clip($value);
            }
        }

        return '';
    }

    private function clip(string $value): string
    {
        return mb_strimwidth(trim((string) preg_replace('/\s+/', ' ', $value)), 0, 80, '…');
    }
}
