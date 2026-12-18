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
