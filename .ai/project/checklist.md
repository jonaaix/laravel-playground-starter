# Checklist

## App shell <!-- chat:ffa47c7e -->

- [x] Warn before leaving a form with unsaved changes (requirement S-13)
- [ ] Frontend-Regeln in laravel-tall-architect aktualisieren
  Die Regeln in `aaix/laravel-tall-architect` nennen noch Filament als Shell.
- [ ] Online-Instanz nach dem Shell-Deploy aktualisieren
  Datenbank-Update ausführen und kompilierte Views leeren.
- [x] Weiteres Vorgehen bei der Shell klären 📅 2026-12-09
  Pausiert, bis das UI-Paket fertig ist; danach Dashboard-Inhalte und Dark-Mode-Review.

### Shell
- [ ] Shell-Branch selbst testen (Jonas)
  Branch feature/app-shell-inertia mit Cape UI (Commit 0b1e96c). Starten mit `composer preview`, dann http://127.0.0.1:8123/admin. Kein Merge vor diesem Test.
- [ ] laravel/ai auf 1.x heben
  Blockiert durch aaix/laravel-ai-costs v1.2.0, das nur laravel/ai ^0.10 || ^0.11 erlaubt. Sobald eine Version mit 1.x-Unterstützung erscheint: `composer require laravel/ai:^1.6 -W`, Tests laufen lassen.

## update bitte alle packages. <!-- chat:c3e7f986 -->

### Pakete
- [x] laravel-ai-costs v1.3.0 auf Packagist aktualisieren (Jonas)
  Auf https://packagist.org/packages/aaix/laravel-ai-costs anmelden und „Update“ klicken. Danach im Starter: `composer require laravel/ai:^1.7 aaix/laravel-ai-costs:^1.3 -W`, Tests, Commit auf feature/package-updates.
- [x] Packagist-Webhook von laravel-ai-costs erneuern (Jonas)
  Packagist lehnt den Webhook mit „Invalid github signature“ ab. Webhook in den GitHub-Einstellungen des Repos löschen, dann in Packagist den Konto-Sync auslösen: https://packagist.org/about#how-to-update-packages

## Redis 8 Umstellung und Laravel-Go Setup <!-- chat:bf4a86c6 -->

### Go-Starter
- [ ] Neue Log-Seite im Go-Starter testen und übernehmen
  Umstellung ist fertig auf dem Branch feature/log-viewer. Nach dem Test durch Jonas in main übernehmen und pushen.
