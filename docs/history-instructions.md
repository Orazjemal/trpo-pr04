> Исторический отчёт этапа подготовки до создания локальных коммитов. Сейчас история Git создана локально; отправка на GitHub не выполнялась.

# Подготовка коммитов и репозиториев для контрольных

Агент не выполнял git add, commit, switch, tag или push. Все новые решения пока находятся в рабочем дереве Tech3. Сообщения коммитов подготовлены на русском. Сценарий CREATE-HISTORY.ps1 — текст команд для вашего ручного запуска: при запуске он действительно создаёт локальные репозитории и коммиты.

## Рекомендуемая сдача

По заданиям нужны отдельные репозитории самостоятельных приложений. Предлагается 6 репозиториев:

| Имя | Практические | История |
| --- | --- | --- |
| trpo-pr04 | 4 | 4 содержательных коммита |
| trpo-pr05 | 5 | 5 коммитов |
| trpo-pr06 | 6 | 4 коммита |
| trpo-shop | 7–11 | 5 коммитов на этапы 7–10, 4 на этап 11; теги всех этапов |
| trpo-vue-items | 12–14 | 5 коммитов на этап; main, composition-api, quality; теги |
| trpo-weather | 15 | 5 коммитов |

## Команды

Сначала откройте docs/CREATE-HISTORY.ps1 и проверьте команды. Скрипт копирует только исходники в новую папку submission, игнорируя node_modules, dist, var и .git. Исходные папки control-X сохраняются. Повторный запуск в уже существующую папку запрещён, чтобы не перезаписать вашу историю.

Выполнять из D:\Tech3. Git должен знать ваше имя и email (обычные git config user.name и user.email). Каждая команда ниже создаёт локальный репозиторий и коммиты — запускайте, когда готовы их зафиксировать:

```powershell
powershell -File docs/CREATE-HISTORY.ps1 -Project pr04
powershell -File docs/CREATE-HISTORY.ps1 -Project pr05
powershell -File docs/CREATE-HISTORY.ps1 -Project pr06
powershell -File docs/CREATE-HISTORY.ps1 -Project shop
powershell -File docs/CREATE-HISTORY.ps1 -Project vue-items
powershell -File docs/CREATE-HISTORY.ps1 -Project weather
```

Для магазина последовательно копируются снимки pr07 → pr08 → pr09 → pr10 → pr11 в один репозиторий, сохраняя диффы между этапами. Перед pr11 ставится резервный тег before-pr11-refactor. Для Vue сначала фиксируется Options API, затем создаётся ветка composition-api с заменой исходников на pr13, затем quality с pr14. Снимки используются для подготовки проверяемой истории; это не утверждение, что эти коммиты уже существовали во время разработки.

Проверить, например:

```powershell
git -C submission/shop log --oneline --decorate
git -C submission/vue-items log --all --graph --oneline --decorate
git -C submission/vue-items branch --all
```

## Отправка

Создайте на GitHub шесть пустых репозиториев (без автоматически созданного README). Затем для каждого выполните команды ниже, подставив настоящий URL. Пример для магазина:

```powershell
git -C submission/shop remote add origin https://github.com/FIdorik/trpo-shop.git
git -C submission/shop push -u origin main
git -C submission/shop push origin --tags
```

Для Vue отправляются все три ветки:

```powershell
git -C submission/vue-items remote add origin https://github.com/FIdorik/trpo-vue-items.git
git -C submission/vue-items push -u origin main
git -C submission/vue-items push -u origin composition-api
git -C submission/vue-items push -u origin quality
git -C submission/vue-items push origin --tags
```

Приведённые URL — предполагаемые имена будущих репозиториев, их существование не проверялось и они не создавались агентом. PR для сдачи не указан в заданиях; достаточно ссылки на корень репозитория и доступных тегов/веток. Если нужен PR, сначала отправьте ветки, затем создайте его на GitHub. После push обязательно повторите запуск из чистого клона и проверьте доступ преподавателя.

Альтернатива — хранить весь набор в Tech3, но это требует согласования с преподавателем, поскольку задания самостоятельных приложений просят отдельные репозитории.
