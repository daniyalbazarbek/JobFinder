FROM php:8.3-fpm

ARG OH_MY_ZSH_COMMIT=b37dd49ca5bfe0d99b35607637152cb8cc8b29d7
ARG POWERLEVEL10K_COMMIT=9253fb1c5034410c43a0c681ff8294181c54016c
ARG ZSH_AUTOSUGGESTIONS_COMMIT=85919cd1ffa7d2d5412f6d3fe437ebdbeeec4fc5
ARG ZSH_SYNTAX_HIGHLIGHTING_COMMIT=1d85c692615a25fe2293bdd44b34c217d5d2bf04
ARG ZSH_COMPLETIONS_COMMIT=4f5416f5fd9b42822de3ff0cebb831843f655d1d

RUN apt-get update && apt-get install -y \
    git unzip zip curl zsh poppler-utils \
    libpng-dev libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Upload limits must stay in sync with the resume file validation rules (PDF, max 5 MB)
# and with client_max_body_size in the nginx configs.
RUN printf 'upload_max_filesize=8M\npost_max_size=10M\n' > /usr/local/etc/php/conf.d/uploads.ini

RUN install_repo() { \
        repository="$1"; commit="$2"; destination="$3"; \
        git init --quiet "$destination"; \
        git -C "$destination" remote add origin "$repository"; \
        git -C "$destination" fetch --quiet --depth 1 origin "$commit"; \
        git -C "$destination" checkout --quiet --detach FETCH_HEAD; \
        rm -rf "$destination/.git"; \
    }; \
    install_repo https://github.com/ohmyzsh/ohmyzsh.git "$OH_MY_ZSH_COMMIT" /root/.oh-my-zsh; \
    install_repo https://github.com/romkatv/powerlevel10k.git "$POWERLEVEL10K_COMMIT" /root/.oh-my-zsh/custom/themes/powerlevel10k; \
    install_repo https://github.com/zsh-users/zsh-autosuggestions.git "$ZSH_AUTOSUGGESTIONS_COMMIT" /root/.oh-my-zsh/custom/plugins/zsh-autosuggestions; \
    install_repo https://github.com/zsh-users/zsh-syntax-highlighting.git "$ZSH_SYNTAX_HIGHLIGHTING_COMMIT" /root/.oh-my-zsh/custom/plugins/zsh-syntax-highlighting; \
    install_repo https://github.com/zsh-users/zsh-completions.git "$ZSH_COMPLETIONS_COMMIT" /root/.oh-my-zsh/custom/plugins/zsh-completions; \
    mkdir -p /root/.zsh_history

RUN /root/.oh-my-zsh/custom/themes/powerlevel10k/gitstatus/install -f 2>/dev/null || true

COPY docker/php/zshrc /root/.zshrc
COPY docker/php/p10k.zsh /root/.p10k.zsh
COPY docker/php/welcome.zsh /root/.welcome.zsh

ENV SHELL=/bin/zsh

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY --from=ghcr.io/charmbracelet/gum:v0.17.0 /usr/local/bin/gum /usr/local/bin/gum

WORKDIR /var/www
