import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('wordFeed', ({
    isAuthenticated = false,
    initialFavorites = [],
    initialWordIds = [],
    feedUrl = '',
    csrfToken = '',
} = {}) => ({
    isAuthenticated,
    feedUrl,
    csrfToken,
    favoriteIds: [...initialFavorites],
    seenWordIds: [...initialWordIds],
    loadingMore: false,
    hasFeedContent: initialWordIds.length > 0,
    pendingFavoriteId: null,
    showMeaning: true,
    revealedIds: [],
    activeInfo: null,
    guestModalOpen: false,
    speakingKey: null,
    toastMessage: '',
    toastTimer: null,

    init() {
        try {
            const savedPreference = window.localStorage.getItem('gloapp:showMeaning');

            if (savedPreference !== null) {
                this.showMeaning = savedPreference === 'true';
            }
        } catch {
            // Si el navegador bloquea localStorage, dejamos el valor por defecto.
        }
    },

    handleScroll() {
        if (!this.hasFeedContent || this.loadingMore || !this.feedUrl) {
            return;
        }

        const feed = this.$refs.feed;

        if (!feed || feed.clientHeight === 0) {
            return;
        }

        const remainingDistance = feed.scrollHeight - feed.scrollTop - feed.clientHeight;

        if (remainingDistance <= feed.clientHeight * 3) {
            this.loadMore();
        }
    },

    async loadMore() {
        if (this.loadingMore || !this.feedUrl || !this.$refs.feed) {
            return;
        }

        this.loadingMore = true;

        try {
            const url = new URL(this.feedUrl, window.location.origin);

            if (this.seenWordIds.length > 0) {
                url.searchParams.set('exclude', this.seenWordIds.join(','));
            }

            const response = await fetch(url.toString(), {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('Feed request failed');
            }

            const data = await response.json();

            if (!data.html || !Array.isArray(data.word_ids) || data.word_ids.length === 0) {
                this.hasFeedContent = false;
                return;
            }

            this.$refs.feed.insertAdjacentHTML('beforeend', data.html);

            if (data.reset_cycle) {
                this.seenWordIds = [...data.word_ids];
            } else {
                this.seenWordIds = [...this.seenWordIds, ...data.word_ids];
            }

            if (Array.isArray(data.favorite_word_ids)) {
                data.favorite_word_ids.forEach((id) => {
                    if (!this.favoriteIds.includes(id)) {
                        this.favoriteIds.push(id);
                    }
                });
            }
        } catch {
            // Reintentará automáticamente en el próximo scroll si falló la red.
        } finally {
            this.loadingMore = false;
        }
    },

    isMeaningVisible(wordId) {
        return this.showMeaning || this.revealedIds.includes(wordId);
    },

    revealMeaning(wordId) {
        if (!this.revealedIds.includes(wordId)) {
            this.revealedIds.push(wordId);
        }
    },

    toggleMeaningMode() {
        this.showMeaning = !this.showMeaning;
        this.revealedIds = [];

        try {
            window.localStorage.setItem('gloapp:showMeaning', String(this.showMeaning));
        } catch {
            // Ignorar si no se puede persistir la preferencia.
        }

        this.notify(this.showMeaning ? 'Significado en español visible' : 'Modo estudio: toca para revelar');
    },

    isFavorite(wordId) {
        return this.favoriteIds.includes(wordId);
    },

    async toggleFavorite(word) {
        if (!this.isAuthenticated) {
            this.guestModalOpen = true;
            return;
        }

        if (this.pendingFavoriteId === word.id) {
            return;
        }

        this.pendingFavoriteId = word.id;

        try {
            const response = await fetch(word.favorite_url, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
            });

            if (response.status === 401) {
                this.guestModalOpen = true;
                return;
            }

            if (!response.ok) {
                throw new Error('Request failed');
            }

            const data = await response.json();

            if (data.is_favorite) {
                if (!this.favoriteIds.includes(word.id)) {
                    this.favoriteIds.push(word.id);
                }
                this.notify('Guardada en Favoritos');
            } else {
                this.favoriteIds = this.favoriteIds.filter((id) => id !== word.id);
                this.notify('Quitada de Favoritos');
            }
        } catch {
            this.notify('No pudimos actualizar tu favorito. Inténtalo de nuevo.');
        } finally {
            this.pendingFavoriteId = null;
        }
    },

    speak(text, accentCode = 'en-US', key = null) {
        if (!('speechSynthesis' in window)) {
            this.notify('Tu navegador no soporta audio de pronunciación.');
            return;
        }

        window.speechSynthesis.cancel();

        const utterance = new SpeechSynthesisUtterance(text);
        const targetLang = accentCode || 'en-US';
        utterance.lang = targetLang;
        utterance.rate = 0.95;

        const voices = window.speechSynthesis.getVoices();
        const exactVoice = voices.find((voice) => voice.lang.toLowerCase() === targetLang.toLowerCase());
        const englishVoice = voices.find((voice) => voice.lang.toLowerCase().startsWith('en'));

        if (exactVoice || englishVoice) {
            utterance.voice = exactVoice || englishVoice;
        }

        this.speakingKey = key;
        utterance.onend = () => {
            if (this.speakingKey === key) {
                this.speakingKey = null;
            }
        };
        utterance.onerror = () => {
            if (this.speakingKey === key) {
                this.speakingKey = null;
            }
        };

        window.speechSynthesis.speak(utterance);
    },

    openInfo(word) {
        this.activeInfo = word;
    },

    closeInfo() {
        this.activeInfo = null;
    },

    async shareWord(word) {
        const parts = [`"${word.term_en}"`];

        if (word.phonetic) {
            parts.push(`(${word.phonetic})`);
        }

        parts.push(`= ${word.translation_es}`);

        if (word.example_en) {
            parts.push(`\nEjemplo: "${word.example_en}"`);
        }

        parts.push('\nAprendido en GloApp');

        const shareText = parts.join(' ');

        if (navigator.share) {
            try {
                await navigator.share({
                    title: `${word.term_en} — GloApp`,
                    text: shareText,
                });
                return;
            } catch (error) {
                if (error?.name === 'AbortError') {
                    return;
                }
            }
        }

        if (navigator.clipboard?.writeText) {
            try {
                await navigator.clipboard.writeText(shareText);
                this.notify('¡Palabra copiada para compartir!');
                return;
            } catch {
                // Continuar al fallback visual.
            }
        }

        this.notify('No pudimos copiar automáticamente en este navegador.');
    },

    scrollStep(direction) {
        if (this.activeInfo !== null || this.guestModalOpen) {
            return;
        }

        const feed = this.$refs.feed;

        if (!feed) {
            return;
        }

        feed.scrollBy({
            top: direction * feed.clientHeight,
            behavior: 'smooth',
        });

        if (direction > 0) {
            this.handleScroll();
        }
    },

    notify(message) {
        this.toastMessage = message;

        if (this.toastTimer) {
            window.clearTimeout(this.toastTimer);
        }

        this.toastTimer = window.setTimeout(() => {
            this.toastMessage = '';
        }, 2400);
    },
}));

Alpine.start();
