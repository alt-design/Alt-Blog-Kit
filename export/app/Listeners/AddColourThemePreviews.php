<?php

namespace App\Listeners;

use App\Support\ColourThemes;
use Statamic\Events\GlobalVariablesBlueprintFound;
use Statamic\Statamic;

class AddColourThemePreviews
{
    public function handle(GlobalVariablesBlueprintFound $event): void
    {
        if (! Statamic::isCpRoute() || ! $event->blueprint->hasField('colour_theme')) {
            return;
        }

        $themes = ColourThemes::fromThemeFile();
        $ownBrandColours = $themes->usesOwnBrandColours();

        foreach ($themes->all() as $theme => $colours) {
            $handle = "colour_theme_preview_{$theme}";

            if ($ownBrandColours) {
                $event->blueprint->removeField($handle);

                continue;
            }

            $event->blueprint->ensureFieldHasConfig($handle, [
                'html' => view('_cp.colour-theme-preview', ['theme' => $theme, 'colours' => $colours])->render(),
            ]);
        }
    }
}
