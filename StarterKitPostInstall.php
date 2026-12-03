<?php

use Illuminate\Console\Command;
use Statamic\Console\NullConsole;

/**
 * Prints the setup steps for the blog kit and the optional addons a new site was installed with.
 *
 * Statamic runs this after the chosen modules are installed but does not say
 * which were chosen, so the site's composer.json is read instead.
 */
class StarterKitPostInstall
{
    /**
     * Steps every site needs, whichever modules were chosen.
     *
     * @var list<string>
     */
    protected array $siteSteps = [
        'Build the front end: npm install && npm run build',
        'Scheduled posts go live from Laravel\'s scheduler, so add the schedule:run cron job on the server. On any queue other than sync, run a queue worker too.',
        'Alt Cookies shows the consent banner. Add analytics under Alt Tools > Privacy & security > Alt Cookies in the control panel, so nothing loads before consent.',
    ];

    /**
     * Each optional addon's name and setup steps, keyed by its Composer package.
     *
     * @var array<string, array{name: string, steps: list<string>}>
     */
    protected array $addonSteps = [
        'alt-design/alt-akismet' => ['name' => 'Alt Akismet', 'steps' => [
            'Add the Akismet key to .env as ALT_AKISMET_API_KEY.',
        ]],
        'alt-design/alt-riffraff' => ['name' => 'RiffRaff', 'steps' => [
            'Create a RiffRaff account at https://riff-raff.dev/register if the client does not have one.',
            'On the server, run: php please riffraff:connect "Site name"',
            'A manager of the RiffRaff team enters the code it prints at https://riff-raff.dev/connect. Check it worked with: php please riffraff:status',
            'Add content/riffraff to .gitignore, as held submissions contain what visitors typed.',
        ]],
        'alt-design/alt-inbound' => ['name' => 'Alt Inbound', 'steps' => [
            'Nothing to set up. Add addresses to block or allow under Alt Tools > Privacy & security > Alt Inbound in the control panel.',
        ]],
        'alt-design/alt-admin-bar' => ['name' => 'Alt Admin Bar', 'steps' => [
            'Add {{ alt_admin_bar }} straight after the {{ AltCookies:Toast }} tag in resources/views/layout.antlers.html, so the skip link stays first. It shows to signed-in super users only.',
        ]],
        'alt-design/alt-google-2fa' => ['name' => 'Alt Google 2FA', 'steps' => [
            'It installs switched off. Choose who needs it under Alt Tools > Privacy & security > Alt Google 2FA in the control panel.',
            'If users are stored in the database rather than files, run: php artisan vendor:publish --tag=alt-google-2fa-migrations && php artisan migrate',
            'If someone is locked out, turn it off in content/alt-google-2fa/settings.yaml.',
        ]],
        'alt-design/alt-password-protect' => ['name' => 'Alt Password Protect', 'steps' => [
            'Set the default password under Alt Tools > Privacy & security > Alt Password Protect in the control panel.',
            'Protect a page from the Alt Password Protect tab when editing it.',
            'Before removing the addon, run php artisan alt-password-protect:prepare-uninstall, or protected pages will return a 403.',
        ]],
        'alt-design/alt-live-editor' => ['name' => 'Alt Live Editor', 'steps' => [
            'Text fields can be edited from Live Preview straight away. To edit page builder rows too, wrap each row in {{ alt_live_editor:row }}.',
        ]],
    ];

    /**
     * Print the site steps, then the steps for every optional addon in the site's composer.json.
     */
    public function handle(Command|NullConsole $console): void
    {
        $console->newLine();
        $console->info('Alt Blog Kit setup');
        $this->printSteps($console, 'Every site', $this->siteSteps);

        $addonSteps = array_intersect_key($this->addonSteps, array_flip($this->requiredPackages()));

        foreach ($addonSteps as ['name' => $name, 'steps' => $steps]) {
            $this->printSteps($console, $name, $steps);
        }

        $console->newLine();
    }

    /**
     * Print one titled list of steps.
     *
     * @param  list<string>  $steps
     */
    protected function printSteps(Command|NullConsole $console, string $title, array $steps): void
    {
        $console->newLine();
        $console->line("<comment>{$title}</comment>");

        foreach ($steps as $step) {
            $console->line("  - {$step}");
        }
    }

    /**
     * The packages the site's composer.json requires.
     *
     * @return list<string>
     */
    protected function requiredPackages(): array
    {
        $composer = json_decode((string) file_get_contents(base_path('composer.json')), true);

        return array_keys($composer['require'] ?? []);
    }
}
