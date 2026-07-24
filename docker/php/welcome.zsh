local php_version=$(php -v 2>/dev/null | head -1 | awk '{print $2}')
local laravel_version=$(php artisan --version 2>/dev/null | awk '{print $NF}')

print -P ""
print -P "%F{99}   PHP%f  %F{231}${php_version}%f    %F{203} Laravel%f  %F{231}${laravel_version}%f"
print -P "    %F{231}Node: отдельный контейнер%f"
print -P ""
print -P "  %F{220}✦%f  make shell     войти в контейнер"
print -P "  %F{220}✦%f  make test      запустить тесты"
print -P "  %F{220}✦%f  make artisan   php artisan"
print -P "  %F{220}✦%f  make migrate   миграции"
print -P "  %F{220}✦%f  make tinker    artisan tinker"
print -P "  %F{220}✦%f  make composer  composer"
print -P "  %F{220}✦%f  make npm       npm (через node)"
print -P "  %F{220}✦%f  make logs      логи контейнеров"
print -P ""
