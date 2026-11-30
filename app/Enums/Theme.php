<?php

namespace App\Enums;

use Illuminate\Http\Request;

/**
 * Farbdesign der Oberfläche, pro Benutzer wählbar unter „Mein Konto“.
 * Die Farben selbst stehen in resources/css/app.css (Selektor [data-theme=…]).
 */
enum Theme: string
{
    /**
     * Helles Design nach der Catppuccin-Palette „Latte“. Der gespeicherte Wert heißt noch
     * wie das frühere Papier-Design, damit bestehende Einstellungen gültig bleiben.
     */
    case Latte = 'papier';

    /** Dunkles Design nach der Catppuccin-Palette „Mocha“. */
    case Mocha = 'mocha';

    /** Folgt dem Gerät: tagsüber Latte, im Dunkelmodus Mocha. */
    case Auto = 'auto';

    public const COOKIE = 'theme';

    public function label(): string
    {
        return match ($this) {
            self::Latte => 'Catppuccin Latte (hell)',
            self::Mocha => 'Catppuccin Mocha (dunkel)',
            self::Auto => 'Automatisch',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Latte => 'Helle, kühle Pastellfarben mit tomatenrotem Akzent.',
            self::Mocha => 'Dunkle, sanfte Pastellfarben. Angenehm abends in der Küche.',
            self::Auto => 'Richtet sich nach dem Gerät: Latte bei Tag, Mocha im Dunkelmodus.',
        };
    }

    /**
     * Vorschaufarben für die Auswahl unter „Mein Konto“, je Vorschau:
     * [Hintergrund, Karte, Schrift, Akzent, Kräutergrün]. „Automatisch“ zeigt beide.
     *
     * @return list<list<string>>
     */
    public function previews(): array
    {
        return match ($this) {
            self::Latte => [['#e6e9ef', '#eff1f5', '#4c4f69', '#d20f39', '#40a02b']],
            self::Mocha => [['#181825', '#1e1e2e', '#cdd6f4', '#fab387', '#a6e3a1']],
            self::Auto => [...self::Latte->previews(), ...self::Mocha->previews()],
        };
    }

    /**
     * Design für die aktuelle Anfrage: Einstellung des Benutzers, sonst das zuletzt
     * gewählte Design aus dem Cookie (z. B. auf der Anmeldeseite), sonst Latte.
     */
    public static function current(Request $request): self
    {
        return $request->user()?->theme
            ?? self::tryFrom((string) $request->cookie(self::COOKIE))
            ?? self::Latte;
    }
}
