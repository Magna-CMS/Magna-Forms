<?php

declare(strict_types=1);

namespace Magna\Forms;

use Illuminate\Console\Scheduling\Schedule;
use Magna\Admin\Nav\NavGroup;
use Magna\Admin\Nav\NavItem;
use Magna\Blocks\BlockDefinition;
use Magna\Blocks\Resolution\BlockDataResolver;
use Magna\Contracts\CaptchaKeypair;
use Magna\Contracts\CaptchaSurface;
use Magna\Contracts\RegistersAdminNavigation;
use Magna\Contracts\RegistersBlocks;
use Magna\Contracts\RegistersCaptchaSurfaces;
use Magna\Contracts\RegistersCommands;
use Magna\Contracts\RegistersDashboardWidgets;
use Magna\Contracts\RegistersSettingsPages;
use Magna\Contracts\RegistersSiteKitSections;
use Magna\Contracts\RemovesSiteKitRows;
use Magna\Forms\Blocks\FormBlockResolver;
use Magna\Forms\Blocks\FormOptions;
use Magna\Forms\Console\PruneSubmissionsCommand;
use Magna\Forms\Filament\Pages\FormsPage;
use Magna\Forms\Filament\Pages\SubmissionsPage;
use Magna\Forms\Filament\Widgets\RecentSubmissionsWidget;
use Magna\Forms\SiteKit\FormsSection;
use Magna\Forms\SiteKit\RemovableFormsSection;
use Magna\Plugins\Plugin;

/**
 * Magna Forms: build a form in the admin, drop it anywhere with the form
 * block, collect submissions.
 *
 * The plugin owns no rendering of its own beyond one block view — the
 * form appears wherever Pages puts it, styled by the active theme, which
 * is the whole point of contributing a block instead of a page.
 */
class FormsPlugin extends Plugin implements RegistersAdminNavigation, RegistersBlocks, RegistersCaptchaSurfaces, RegistersCommands, RegistersDashboardWidgets, RegistersSettingsPages, RegistersSiteKitSections
{
    public function boot(): void
    {
        $this->loadViewsFrom('resources/views', 'magna-forms');

        // Also on the shared magna:: namespace so the theme → magna block
        // view chain finds the form view.
        $this->loadViewsFrom('resources/views', 'magna');

        app(BlockDataResolver::class)->register(app(FormBlockResolver::class));

        $register = static fn (Schedule $schedule) => $schedule->command('forms:prune')->daily();

        $this->app->afterResolving(Schedule::class, $register);

        if ($this->app->resolved(Schedule::class)) {
            $register($this->app->make(Schedule::class));
        }
    }

    /** @return list<class-string> */
    public function commands(): array
    {
        return [PruneSubmissionsCommand::class];
    }

    /**
     * The public form endpoint as a captcha surface. Off until a site owner
     * turns it on; without a captcha plugin nothing reads it.
     *
     * @return list<CaptchaSurface>
     */
    public function captchaSurfaces(): array
    {
        return [
            new CaptchaSurface(
                key: FormSubmissionHandler::CAPTCHA_SURFACE,
                label: 'Public forms',
                group: 'Forms',
                keypair: CaptchaKeypair::Portal,
                defaultEnabled: false,
            ),
        ];
    }

    /** @return list<BlockDefinition> */
    public function blocks(): array
    {
        return [
            BlockDefinition::fromArray([
                'handle' => 'form',
                'label' => 'Form',
                'icon' => 'core:envelope',
                'category' => 'site',
                'fields' => [
                    ['handle' => 'heading', 'type' => 'text', 'label' => 'Heading', 'required' => false],
                    [
                        'handle' => 'form',
                        'type' => 'select',
                        'label' => 'Form',
                        'required' => true,
                        'optionsFrom' => FormOptions::class,
                    ],
                ],
            ]),
        ];
    }

    public function adminNavigation(): NavGroup
    {
        return NavGroup::make('Forms', icon: 'heroicon-o-envelope')->items([
            NavItem::page('Forms', route: 'filament.admin.pages.forms-index')
                ->can('forms.manage'),
            NavItem::page('Submissions', route: 'filament.admin.pages.forms-submissions')
                ->can('forms.submissions'),
        ]);
    }

    /**
     * Public form submissions as a captcha surface, on the public (Portal)
     * keypair, so a security plugin can offer the toggle and its keys. Until
     * one is installed and enabled, nothing changes: the rule passes.
     *
     * @return list<CaptchaSurface>
     */
    public function captchaSurfaces(): array
    {
        return [
            new CaptchaSurface(
                key: FormSubmissionHandler::CAPTCHA_SURFACE,
                label: 'Public form submissions',
                group: 'Magna Forms',
                keypair: CaptchaKeypair::Portal,
            ),
        ];
    }

    /**
     * The latest submissions on the dashboard, so a message is seen without
     * going to Forms > Submissions.
     *
     * @return list<class-string>
     */
    public function dashboardWidgets(): array
    {
        return [RecentSubmissionsWidget::class];
    }

    /** @return list<class-string> */
    public function settingsPages(): array
    {
        return [FormsPage::class, SubmissionsPage::class];
    }

    /**
     * Forms travel in the site kit: the form block selects by handle, so a
     * promoted site must carry the forms its pages reference or it applies
     * cleanly and renders a hole.
     *
     * @return list<FormsSection>
     */
    public function siteKitSections(): array
    {
        // The removable variant needs an SDK that defines RemovesSiteKitRows;
        // on an older one, forms simply stay when a theme's demo is removed.
        return [interface_exists(RemovesSiteKitRows::class) ? new RemovableFormsSection : new FormsSection];
    }
}
