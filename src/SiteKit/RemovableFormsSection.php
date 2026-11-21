<?php

declare(strict_types=1);

namespace Magna\Forms\SiteKit;

use Magna\Contracts\RemovesSiteKitRows;
use Magna\Forms\Models\Form;

/**
 * Forms that can also leave with a theme's demo content.
 *
 * Magna core hands over only forms the site still has exactly as the theme
 * shipped them. A form that has collected submissions stays anyway: they
 * are real people's messages, and deleting the form would take them too.
 *
 * A separate class so FormsPlugin can register it only when the SDK on this
 * site defines RemovesSiteKitRows, and keep running on one that does not.
 */
class RemovableFormsSection extends FormsSection implements RemovesSiteKitRows
{
    public function keep(array $row): ?string
    {
        $form = $this->form($row);

        if ($form === null) {
            return null;
        }

        if ($form->submissions()->exists()) {
            return 'has submissions';
        }

        // Recipients are not compared with the kit, so a form someone set up to
        // notify them would otherwise look untouched.
        return ($form->notify_emails ?? []) !== [] ? 'sends notifications' : null;
    }

    public function remove(array $rows, ?string $actorId = null): int
    {
        $removed = 0;

        foreach ($rows as $row) {
            $form = $this->form($row);

            if ($form !== null && $this->keep($row) === null) {
                $form->delete();
                $removed++;
            }
        }

        return $removed;
    }

    /** @param array<string, mixed> $row */
    private function form(array $row): ?Form
    {
        $handle = $row['handle'] ?? null;

        return is_string($handle) && $handle !== '' ? Form::query()->where('handle', $handle)->first() : null;
    }
}
