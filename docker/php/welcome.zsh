local php_version=$(php -v 2>/dev/null | head -1 | awk '{print $2}')
local laravel_version=$(php artisan --version 2>/dev/null | awk '{print $NF}')

local mysql_status=$(php -r '$s=@fsockopen("mysql",3306,$e,$n,1); if($s){fclose($s);exit(0);}exit(1);' 2>/dev/null && echo "running" || echo "down")
local nginx_status=$(curl -sf -o /dev/null -m 1 http://nginx/ 2>/dev/null && echo "running" || echo "down")

print -P ""
gum style \
    --border double \
    --border-foreground 212 \
    --padding "1 2" \
    --width 56 \
    "$(gum style --align center --width 52 --bold --foreground 212 "╔═══ HH / Laravel API ═══╗")" \
    "" \
    "  $(gum style --foreground 99 " PHP") $(gum style --foreground 231 "$php_version")    $(gum style --foreground 203 " Laravel") $(gum style --foreground 231 "$laravel_version")" \
    "  $(gum style --foreground 2 " Node") $(gum style --foreground 231 "22 (tools)")    $(gum style --foreground 39 "http://localhost:8000")" \
    "" \
    "$(gum style --bold --foreground 220 "◆ Services")" \
    "    $(gum style --foreground "$([[ $mysql_status == running ]] && echo 2 || echo 1)" "●") MySQL  $(gum style --foreground "$([[ $mysql_status == running ]] && echo 119 || echo 1)" "$mysql_status")" \
    "    $(gum style --foreground "$([[ $nginx_status == running ]] && echo 2 || echo 1)" "●") Nginx  $(gum style --foreground "$([[ $nginx_status == running ]] && echo 119 || echo 1)" "$nginx_status")" \
    "" \
    "$(gum style --bold --foreground 220 "◆ Commands")" \
    "    $(gum style --foreground 220 "make shell")     войти в контейнер" \
    "    $(gum style --foreground 220 "make test")      запустить тесты" \
    "    $(gum style --foreground 220 "make artisan")   php artisan" \
    "    $(gum style --foreground 220 "make migrate")   миграции" \
    "    $(gum style --foreground 220 "make tinker")    artisan tinker" \
    "    $(gum style --foreground 220 "make composer")  composer" \
    "    $(gum style --foreground 220 "make npm")       npm (через node)" \
    "    $(gum style --foreground 220 "make logs")      логи контейнеров"
print -P ""
